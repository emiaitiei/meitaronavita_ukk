<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransaksiRequest;
use App\Http\Requests\PinjamRequest;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Buku;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    /**
     * Tampilkan daftar transaksi peminjaman
     */
    public function index()
    {
        $transaksi = Transaksi::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('transaksi.daftar', compact('transaksi'));
    }

    /**
     * Tampilkan form tambah transaksi
     */
    public function create()
    {
        $users = User::where('role', 'siswa')->get();
        $bukus = Buku::where('stok', '>', 0)->get();

        return view('transaksi.form', compact('users', 'bukus'));
    }

    /**
     * Simpan transaksi baru
     */
    public function store(TransaksiRequest $request)
    {
        $data = $request->validated();

        // Cek stok buku
        $buku = Buku::find($data['buku_id']);
        if ($buku->stok <= 0) {
            return back()->with('gagal', 'Stok buku tidak tersedia');
        }

        // Set default tanggal jika kosong
        if (empty($data['tanggal_pinjam'])) {
            $data['tanggal_pinjam'] = now();
        }
        if (empty($data['tanggal_kembali_rencanakan'])) {
            $durasi = $data['durasi_peminjaman_hari'] ?? 7;
            $data['tanggal_kembali_rencanakan'] = now()->addDays($durasi);
        }
        $data['status'] = 'dipinjam';
        $data['denda'] = 0; // Inisialisasi denda 0

        // Simpan transaksi
        Transaksi::create($data);

        // Kurangi stok buku
        $buku->decrement('stok');

        return redirect()->route('transaksi.daftar')
            ->with('sukses', 'Peminjaman berhasil dicatat');
    }

    /**
     * Tampilkan detail transaksi
     */
    public function show(Transaksi $transaksi)
    {
        return view('transaksi.detail', compact('transaksi'));
    }

    /**
     * Tampilkan form edit transaksi
     */
    public function edit(Transaksi $transaksi)
    {
        $users = User::where('role', 'siswa')->get();
        $bukus = Buku::get();

        return view('transaksi.form', compact('transaksi', 'users', 'bukus'));
    }

    /**
     * Update transaksi
     */
    public function update(TransaksiRequest $request, Transaksi $transaksi)
    {
        $data = $request->validated();

        // Jika status diubah menjadi dikembalikan
        if ($data['status'] === 'dikembalikan' && $transaksi->status !== 'dikembalikan') {
            // Tambah stok buku
            $transaksi->buku()->increment('stok');
        }

        $transaksi->update($data);

        return redirect()->route('transaksi.daftar')
            ->with('sukses', 'Data peminjaman berhasil diperbarui');
    }

    /**
     * Hapus transaksi
     */
    public function destroy(Transaksi $transaksi)
    {
        // Jika belum dikembalikan, kembalikan stok
        if ($transaksi->status === 'dipinjam') {
            $transaksi->buku()->increment('stok');
        }

        $transaksi->delete();

        return redirect()->route('transaksi.daftar')
            ->with('sukses', 'Data peminjaman berhasil dihapus');
    }

    /**
     * Tampilkan riwayat peminjaman siswa
     */
    public function riwayatSiswa()
    {
        $transaksi = Transaksi::where('user_id', '=', auth()->check() ? auth()->user()->id : null)
            ->with(['buku', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('transaksi.riwayat', compact('transaksi'));
    }

    /**
     * Terima kembali buku dari siswa
     */
    public function terimaKembali(Transaksi $transaksi)
    {
        try {
            // Cek apakah buku dalam status dipinjam atau menunggu persetujuan
            if (!in_array($transaksi->status, ['dipinjam', 'menunggu_persetujuan'])) {
                return back()->with('peringatan', 'Buku ini sudah dikembalikan sebelumnya');
            }

            // Set tanggal kembali aktual
            $transaksi->tanggal_kembali_aktual = now();

            // Update status jadi dikembalikan
            $transaksi->status = 'dikembalikan';

            // Hitung denda otomatis menggunakan method model
            $denda = $transaksi->hitungDenda();
            $transaksi->denda = $denda;

            // Simpan transaksi
            $transaksi->save();

            // Tambah stok buku
            $transaksi->buku()->increment('stok');

            // Log activity
            LogAktivitas::catat(
                'return_book',
                'transaksi',
                $transaksi->id,
                'Buku "' . $transaksi->buku->judul . '" dikembalikan oleh ' . $transaksi->user->name . 
                ($denda > 0 ? ' dengan denda Rp ' . number_format($denda, 0, ',', '.') : '')
            );

            // Pesan sukses dengan info denda jika ada
            $message = 'Buku berhasil diterima kembali!';
            if ($denda > 0) {
                $message .= ' Denda: Rp ' . number_format($denda, 0, ',', '.');
            }

            return redirect()->back()->with('sukses', $message);
        } catch (\Exception $e) {
            return back()->with('gagal', 'Gagal menerima buku kembali: ' . $e->getMessage());
        }
    }

    /**
     * Siswa meminjam buku dari katalog
     */
    public function pinjamFromKatalog(PinjamRequest $request, Buku $buku)
    {
        try {
            // Cek apakah user adalah siswa
            if (Auth::user()->role !== 'siswa') {
                return back()->with('gagal', 'Hanya siswa yang dapat meminjam buku');
            }

            // Cek stok buku
            if ($buku->stok <= 0) {
                return back()->with('gagal', 'Stok buku tidak tersedia');
            }

            // Cek apakah siswa sudah meminjam buku ini dan belum mengembalikan
            $existingBorrow = Transaksi::where('user_id', Auth::id())
                ->where('buku_id', $buku->id)
                ->where('status', 'dipinjam')
                ->first();

            if ($existingBorrow) {
                return back()->with('gagal', 'Anda sudah meminjam buku ini. Harap kembalikan terlebih dahulu!');
            }

            // Tentukan default durasi peminjaman (dari pengaturan atau default 7 hari)
            $durasi = \App\Models\Pengaturan::ambil('durasi_peminjaman_default', 7);

            // Buat transaksi peminjaman
            $transaksi = Transaksi::create([
                'user_id' => Auth::id(),
                'buku_id' => $buku->id,
                'tanggal_pinjam' => now(),
                'tanggal_kembali_rencanakan' => now()->addDays($durasi),
                'status' => 'dipinjam',
                'durasi_peminjaman_hari' => $durasi,
                'denda' => 0, // Inisialisasi denda 0
            ]);

            // Kurangi stok buku
            $buku->decrement('stok');

            // Log activity
            LogAktivitas::catat(
                'borrow_book',
                'transaksi',
                $transaksi->id,
                'Siswa ' . Auth::user()->name . ' meminjam buku "' . $buku->judul . '"'
            );

            return redirect()->route('riwayat-peminjaman')
                ->with('sukses', 'Buku berhasil dipinjam! Batas pengembalian: ' . $transaksi->tanggal_kembali_rencanakan->format('d-m-Y'));

        } catch (\Exception $e) {
            return back()->with('gagal', 'Gagal meminjam buku: ' . $e->getMessage());
        }
    }

    /**
     * Siswa meminta pengembalian buku (butuh persetujuan admin/petugas)
     */
    public function kembalikan(Transaksi $transaksi)
    {
        try {
            // Cek apakah user adalah siswa
            if (Auth::user()->role !== 'siswa') {
                return back()->with('gagal', 'Hanya siswa yang dapat meminta pengembalian buku');
            }

            // Cek apakah transaksi milik siswa ini
            if ($transaksi->user_id !== Auth::id()) {
                return back()->with('gagal', 'Transaksi tidak ditemukan');
            }

            // Cek status buku
            if ($transaksi->status !== 'dipinjam') {
                return back()->with('peringatan', 'Buku ini tidak dalam status dipinjam');
            }

            // Ubah status menjadi menunggu persetujuan
            $transaksi->status = 'menunggu_persetujuan';
            $transaksi->save();

            // Log activity
            LogAktivitas::catat(
                'return_request',
                'transaksi',
                $transaksi->id,
                'Siswa ' . Auth::user()->name . ' mengajukan permintaan pengembalian buku "' . $transaksi->buku->judul . '"'
            );

            return redirect()->route('riwayat-peminjaman')
                ->with('sukses', 'Permintaan pengembalian buku telah dikirim. Menunggu persetujuan petugas.');
        } catch (\Exception $e) {
            return back()->with('gagal', 'Gagal mengembalikan buku: ' . $e->getMessage());
        }
    }
}

