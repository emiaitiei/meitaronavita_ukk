<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Buku;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $data = [];

        // Admin dan Superadmin mendapatkan statistik admin yang sama
        if (in_array($user->role, ['admin', 'superadmin'])) {
            $data = [
                'total_siswa' => User::where('role', 'siswa')->count(),
                'total_petugas' => User::where('role', 'petugas')->count(),
                'total_buku' => Buku::count(),
                'total_peminjaman' => Transaksi::count(),
            ];
        } elseif ($user->role === 'petugas') {
            $data = [
                'peminjaman_aktif' => Transaksi::where('status', 'dipinjam')->count(),
                'peminjaman_bulan_ini' => Transaksi::whereMonth('tanggal_pinjam', date('m'))->count(),
                'buku_total' => Buku::count(),
                'buku_habis' => Buku::where('stok', 0)->count(),
            ];
        } else {
            $userId = Auth::user()->id;
            $data = [
                'buku_dipinjam' => Transaksi::where('user_id', $userId)
                    ->where('status', 'dipinjam')
                    ->count(),
                'recent_borrowed' => Transaksi::where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get(),
            ];
        }

        return view('dashboard.index', $data);
    }
}
