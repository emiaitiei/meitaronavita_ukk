<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\TrashController;

// ============================================
// Route Publik (Halaman Awal)
// ============================================
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');


// ============================================
// Route Autentikasi (Tidak Perlu Login)
// ============================================                                                                                                                    
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'prosesLogin'])->name('proses-login');
    Route::get('register', [AuthController::class, 'register'])->name('register');
    Route::post('register', [AuthController::class, 'prosesRegister'])->name('proses-register');
});

// ============================================
// Route yang Memerlukan Login
// ============================================
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Buku (Admin & Petugas)
    Route::middleware('cek.role:admin,petugas')->group(function () {
        Route::prefix('buku')->name('buku.')->group(function () {
            Route::get('/', [BukuController::class, 'index'])->name('daftar');
            Route::get('buat', [BukuController::class, 'create'])->name('buat');
            Route::post('/', [BukuController::class, 'store'])->name('simpan');
            Route::get('katalog', [BukuController::class, 'katalog'])->name('katalog');
            Route::get('{buku}', [BukuController::class, 'show'])->name('detail');
            Route::get('{buku}/edit', [BukuController::class, 'edit'])->name('edit');
            Route::put('{buku}', [BukuController::class, 'update'])->name('perbarui');
            Route::delete('{buku}', [BukuController::class, 'destroy'])->name('hapus');
        });
    });

    // CRUD Kategori (Admin & Petugas)
    Route::middleware('cek.role:admin,petugas')->group(function () {
        Route::prefix('kategori')->name('kategori.')->group(function () {
            Route::get('/', [KategoriController::class, 'index'])->name('daftar');
            Route::get('buat', [KategoriController::class, 'create'])->name('buat');
            Route::post('/', [KategoriController::class, 'store'])->name('simpan');
            Route::get('{kategori}', [KategoriController::class, 'show'])->name('detail');
            Route::get('{kategori}/edit', [KategoriController::class, 'edit'])->name('edit');
            Route::put('{kategori}', [KategoriController::class, 'update'])->name('perbarui');
            Route::delete('{kategori}', [KategoriController::class, 'destroy'])->name('hapus');
        });
    });

    // CRUD Transaksi (Admin & Petugas)
    Route::middleware('cek.role:admin,petugas')->group(function () {
        Route::prefix('transaksi')->name('transaksi.')->group(function () {
            Route::get('/', [TransaksiController::class, 'index'])->name('daftar');
            Route::get('buat', [TransaksiController::class, 'create'])->name('buat');
            Route::post('/', [TransaksiController::class, 'store'])->name('simpan');
            Route::get('{transaksi}', [TransaksiController::class, 'show'])->name('detail');
            Route::get('{transaksi}/edit', [TransaksiController::class, 'edit'])->name('edit');
            Route::put('{transaksi}', [TransaksiController::class, 'update'])->name('perbarui');
            Route::delete('{transaksi}', [TransaksiController::class, 'destroy'])->name('hapus');
            // Terima kembali buku
            Route::post('{transaksi}/terima-kembali', [TransaksiController::class, 'terimaKembali'])->name('terima-kembali');
        });
    });

    // CRUD User (Admin Only, Superadmin otomatis bisa karena middleware CekRole)
    Route::middleware('cek.role:admin')->group(function () {
        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('daftar');
            Route::get('buat', [UserController::class, 'create'])->name('buat');
            Route::post('/', [UserController::class, 'store'])->name('simpan');
            Route::get('{user}', [UserController::class, 'show'])->name('detail');
            Route::get('{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('{user}', [UserController::class, 'update'])->name('perbarui');
            Route::delete('{user}', [UserController::class, 'destroy'])->name('hapus');
        });
    });

    // Fitur khusus Superadmin: log aktivitas dan soft delete / restore data
    Route::middleware('cek.role:superadmin')->group(function () {
        // Log aktivitas
        Route::get('log-aktivitas', [LogAktivitasController::class, 'index'])->name('log-aktivitas.daftar');

        // Manajemen data terhapus (soft delete) - Trash Management
        Route::prefix('trash')->name('trash.')->group(function () {
            Route::get('/', [TrashController::class, 'index'])->name('index');
            
            // Restore routes
            Route::post('buku/{id}/restore', [TrashController::class, 'restoreBuku'])->name('restore-buku');
            Route::post('kategori/{id}/restore', [TrashController::class, 'restoreKategori'])->name('restore-kategori');
            Route::post('user/{id}/restore', [TrashController::class, 'restoreUser'])->name('restore-user');
            Route::post('transaksi/{id}/restore', [TrashController::class, 'restoreTransaksi'])->name('restore-transaksi');
            Route::post('log/{id}/restore', [TrashController::class, 'restoreLog'])->name('restore-log');
            Route::post('pengaturan/{id}/restore', [TrashController::class, 'restorePengaturan'])->name('restore-pengaturan');
            
            // Force Delete routes
            Route::delete('buku/{id}/force-delete', [TrashController::class, 'forceDeleteBuku'])->name('force-delete-buku');
            Route::delete('kategori/{id}/force-delete', [TrashController::class, 'forceDeleteKategori'])->name('force-delete-kategori');
            Route::delete('user/{id}/force-delete', [TrashController::class, 'forceDeleteUser'])->name('force-delete-user');
            Route::delete('transaksi/{id}/force-delete', [TrashController::class, 'forceDeleteTransaksi'])->name('force-delete-transaksi');
            Route::delete('log/{id}/force-delete', [TrashController::class, 'forceDeleteLog'])->name('force-delete-log');
            Route::delete('pengaturan/{id}/force-delete', [TrashController::class, 'forceDeletePengaturan'])->name('force-delete-pengaturan');
            
            // Empty trash
            Route::post('empty', [TrashController::class, 'emptyTrash'])->name('empty');
        });
    });

    // Riwayat Peminjaman Siswa
    Route::get('riwayat-peminjaman', [TransaksiController::class, 'riwayatSiswa'])->name('riwayat-peminjaman');

    // Siswa meminta pengembalian buku (butuh persetujuan admin/petugas)
    Route::post('transaksi/{transaksi}/kembalikan', [TransaksiController::class, 'kembalikan'])->name('transaksi.kembalikan');

    // Browsing & Katalog Buku (Siswa)
    Route::prefix('buku')->name('buku.')->group(function () {
        Route::get('katalog', [BukuController::class, 'katalog'])->name('katalog');
        Route::get('cari', [BukuController::class, 'cari'])->name('cari');
        Route::post('{buku}/pinjam', [TransaksiController::class, 'pinjamFromKatalog'])->name('pinjam');
    });
});

