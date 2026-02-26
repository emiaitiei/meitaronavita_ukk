<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrashController extends Controller
{
    /**
     * Middleware untuk hanya superadmin
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'superadmin') {
                return redirect()->route('dashboard')->with('gagal', 'Anda tidak memiliki akses ke halaman ini');
            }
            return $next($request);
        });
    }

    /**
     * Tampilkan semua deleted data dari semua tabel
     */
    public function index()
    {
        $bukuDeleted = Buku::onlyTrashed()->get();
        $kategoriDeleted = Kategori::onlyTrashed()->get();
        $userDeleted = User::onlyTrashed()->get();
        $transaksiDeleted = Transaksi::onlyTrashed()->with(['user', 'buku'])->get();
        $logDeleted = LogAktivitas::onlyTrashed()->with('user')->get();
        $pengaturanDeleted = Pengaturan::onlyTrashed()->get();

        $totalDeleted = $bukuDeleted->count() + $kategoriDeleted->count() + $userDeleted->count() + 
                       $transaksiDeleted->count() + $logDeleted->count() + $pengaturanDeleted->count();

        return view('trash.index', compact(
            'bukuDeleted',
            'kategoriDeleted',
            'userDeleted',
            'transaksiDeleted',
            'logDeleted',
            'pengaturanDeleted',
            'totalDeleted'
        ));
    }

    /**
     * Restore Buku
     */
    public function restoreBuku($id)
    {
        $buku = Buku::onlyTrashed()->findOrFail($id);
        $buku->restore();

        LogAktivitas::catat(
            'restore',
            'buku',
            $buku->id,
            'Buku "' . $buku->judul . '" dipulihkan dari trash'
        );

        return back()->with('sukses', 'Buku "' . $buku->judul . '" berhasil dipulihkan');
    }

    /**
     * Restore Kategori
     */
    public function restoreKategori($id)
    {
        $kategori = Kategori::onlyTrashed()->findOrFail($id);
        $kategori->restore();

        LogAktivitas::catat(
            'restore',
            'kategori',
            $kategori->id,
            'Kategori "' . $kategori->nama . '" dipulihkan dari trash'
        );

        return back()->with('sukses', 'Kategori "' . $kategori->nama . '" berhasil dipulihkan');
    }

    /**
     * Restore User
     */
    public function restoreUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        LogAktivitas::catat(
            'restore',
            'users',
            $user->id,
            'User "' . $user->name . '" dipulihkan dari trash'
        );

        return back()->with('sukses', 'User "' . $user->name . '" berhasil dipulihkan');
    }

    /**
     * Restore Transaksi
     */
    public function restoreTransaksi($id)
    {
        $transaksi = Transaksi::onlyTrashed()->findOrFail($id);
        $transaksi->restore();

        LogAktivitas::catat(
            'restore',
            'transaksi',
            $transaksi->id,
            'Transaksi peminjaman dipulihkan dari trash'
        );

        return back()->with('sukses', 'Data transaksi berhasil dipulihkan');
    }

    /**
     * Restore LogAktivitas
     */
    public function restoreLog($id)
    {
        $log = LogAktivitas::onlyTrashed()->findOrFail($id);
        $log->restore();

        // Create new log instead of restoring deleted one to avoid recursion
        LogAktivitas::catat(
            'restore',
            'log_aktivitas',
            $log->id,
            'Log aktivitas dipulihkan dari trash'
        );

        return back()->with('sukses', 'Log aktivitas berhasil dipulihkan');
    }

    /**
     * Restore Pengaturan
     */
    public function restorePengaturan($id)
    {
        $pengaturan = Pengaturan::onlyTrashed()->findOrFail($id);
        $pengaturan->restore();

        LogAktivitas::catat(
            'restore',
            'pengaturan',
            $pengaturan->id,
            'Pengaturan "' . $pengaturan->kunci . '" dipulihkan dari trash'
        );

        return back()->with('sukses', 'Pengaturan "' . $pengaturan->kunci . '" berhasil dipulihkan');
    }

    /**
     * Permanent delete Buku
     */
    public function forceDeleteBuku($id)
    {
        $buku = Buku::onlyTrashed()->findOrFail($id);
        $judulBuku = $buku->judul;
        $buku->forceDelete();

        LogAktivitas::catat(
            'force_delete',
            'buku',
            $id,
            'Buku "' . $judulBuku . '" dihapus secara permanen dari trash'
        );

        return back()->with('sukses', 'Buku "' . $judulBuku . '" berhasil dihapus secara permanen');
    }

    /**
     * Permanent delete Kategori
     */
    public function forceDeleteKategori($id)
    {
        $kategori = Kategori::onlyTrashed()->findOrFail($id);
        $namaKategori = $kategori->nama;
        $kategori->forceDelete();

        LogAktivitas::catat(
            'force_delete',
            'kategori',
            $id,
            'Kategori "' . $namaKategori . '" dihapus secara permanen dari trash'
        );

        return back()->with('sukses', 'Kategori "' . $namaKategori . '" berhasil dihapus secara permanen');
    }

    /**
     * Permanent delete User
     */
    public function forceDeleteUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $namaUser = $user->name;
        $user->forceDelete();

        LogAktivitas::catat(
            'force_delete',
            'users',
            $id,
            'User "' . $namaUser . '" dihapus secara permanen dari trash'
        );

        return back()->with('sukses', 'User "' . $namaUser . '" berhasil dihapus secara permanen');
    }

    /**
     * Permanent delete Transaksi
     */
    public function forceDeleteTransaksi($id)
    {
        $transaksi = Transaksi::onlyTrashed()->findOrFail($id);
        $transaksi->forceDelete();

        LogAktivitas::catat(
            'force_delete',
            'transaksi',
            $id,
            'Transaksi peminjaman dihapus secara permanen dari trash'
        );

        return back()->with('sukses', 'Data transaksi berhasil dihapus secara permanen');
    }

    /**
     * Permanent delete LogAktivitas
     */
    public function forceDeleteLog($id)
    {
        $log = LogAktivitas::onlyTrashed()->findOrFail($id);
        $log->forceDelete();

        LogAktivitas::catat(
            'force_delete',
            'log_aktivitas',
            $id,
            'Log aktivitas dihapus secara permanen dari trash'
        );

        return back()->with('sukses', 'Log aktivitas berhasil dihapus secara permanen');
    }

    /**
     * Permanent delete Pengaturan
     */
    public function forceDeletePengaturan($id)
    {
        $pengaturan = Pengaturan::onlyTrashed()->findOrFail($id);
        $kunciPengaturan = $pengaturan->kunci;
        $pengaturan->forceDelete();

        LogAktivitas::catat(
            'force_delete',
            'pengaturan',
            $id,
            'Pengaturan "' . $kunciPengaturan . '" dihapus secara permanen dari trash'
        );

        return back()->with('sukses', 'Pengaturan "' . $kunciPengaturan . '" berhasil dihapus secara permanen');
    }

    /**
     * Empty trash (Delete all)
     */
    public function emptyTrash()
    {
        // Force delete all soft deleted records
        Buku::onlyTrashed()->forceDelete();
        Kategori::onlyTrashed()->forceDelete();
        User::onlyTrashed()->forceDelete();
        Transaksi::onlyTrashed()->forceDelete();
        LogAktivitas::onlyTrashed()->forceDelete();
        Pengaturan::onlyTrashed()->forceDelete();

        LogAktivitas::catat(
            'empty_trash',
            'trash',
            null,
            'Trash dikosongkan - semua data dihapus secara permanen'
        );

        return back()->with('sukses', 'Trash berhasil dikosongkan');
    }
}
