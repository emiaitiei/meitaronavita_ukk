@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <div class="mb-4">
        <h2 style="color: var(--teks-gelap); font-weight: 700;">
            <i class="fas fa-chart-line" style="color: var(--biru-utama);"></i> Dashboard Petugas
        </h2>
        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-box">
                <i class="fas fa-exchange-alt" style="font-size: 2rem; opacity: 0.9;"></i>
                <div class="stat-number">{{ $peminjaman_aktif }}</div>
                <div class="stat-label">Peminjaman Aktif</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-box">
                <i class="fas fa-calendar-alt" style="font-size: 2rem; opacity: 0.9;"></i>
                <div class="stat-number">{{ $peminjaman_bulan_ini }}</div>
                <div class="stat-label">Peminjaman Bulan Ini</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-box">
                <i class="fas fa-book" style="font-size: 2rem; opacity: 0.9;"></i>
                <div class="stat-number">{{ $buku_total }}</div>
                <div class="stat-label">Total Buku</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-box" style="background: linear-gradient(135deg, #1976D2 0%, #1565C0 100%);">
                <i class="fas fa-exclamation-circle" style="font-size: 2rem; opacity: 0.9;"></i>
                <div class="stat-number">{{ $buku_habis }}</div>
                <div class="stat-label">Buku Habis Stok</div>
            </div>
        </div>
    </div>

    <!-- Quick Access -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-exchange-alt"></i> Kelola Peminjaman
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <p class="text-muted">Pencatatan dan pengelolaan peminjaman buku</p>
                    <a href="{{ route('transaksi.daftar') }}" class="btn btn-biru btn-sm">
                        <i class="fas fa-list"></i> Lihat Semua Transaksi
                    </a>
                    <a href="{{ route('transaksi.buat') }}" class="btn btn-biru btn-sm" style="background-color: #6c757d; border-color: #6c757d; margin-left: 0.5rem;">
                        <i class="fas fa-plus"></i> Buat Transaksi Baru
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-book"></i> Manajemen Buku
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <p class="text-muted">Kelola data koleksi buku</p>
                    <a href="{{ route('buku.daftar') }}" class="btn btn-biru btn-sm">
                        <i class="fas fa-list"></i> Lihat Semua Buku
                    </a>
                    <a href="{{ route('buku.buat') }}" class="btn btn-biru btn-sm" style="background-color: #6c757d; border-color: #6c757d; margin-left: 0.5rem;">
                        <i class="fas fa-plus"></i> Tambah Buku
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-tags"></i> Kategori Buku
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <p class="text-muted">Kelola kategori buku</p>
                    <a href="{{ route('kategori.daftar') }}" class="btn btn-biru btn-sm">
                        <i class="fas fa-list"></i> Lihat Kategori
                    </a>
                    <a href="{{ route('kategori.buat') }}" class="btn btn-biru btn-sm" style="background-color: #6c757d; border-color: #6c757d; margin-left: 0.5rem;">
                        <i class="fas fa-plus"></i> Tambah Kategori
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-riwayat"></i> Riwayat Peminjaman
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <p class="text-muted">Melihat riwayat peminjaman Anda</p>
                    <a href="{{ route('riwayat-peminjaman') }}" class="btn btn-biru btn-sm">
                        <i class="fas fa-history"></i> Lihat Riwayat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
