@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <div class="mb-4">
        <h2 style="color: var(--teks-gelap); font-weight: 700;">
            <i class="fas fa-chart-line" style="color: var(--biru-utama);"></i> Dashboard Admin
        </h2>
        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-box">
                <i class="fas fa-users" style="font-size: 2rem; opacity: 0.9;"></i>
                <div class="stat-number">{{ $total_siswa }}</div>
                <div class="stat-label">Total Siswa</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-box">
                <i class="fas fa-user-tie" style="font-size: 2rem; opacity: 0.9;"></i>
                <div class="stat-number">{{ $total_petugas }}</div>
                <div class="stat-label">Total Petugas</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-box">
                <i class="fas fa-book" style="font-size: 2rem; opacity: 0.9;"></i>
                <div class="stat-number">{{ $total_buku }}</div>
                <div class="stat-label">Total Buku</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-box">
                <i class="fas fa-exchange-alt" style="font-size: 2rem; opacity: 0.9;"></i>
                <div class="stat-number">{{ $total_peminjaman }}</div>
                <div class="stat-label">Total Peminjaman</div>
            </div>
        </div>
    </div>

    <!-- Quick Access -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-book"></i> Manajemen Buku
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <p class="text-muted">Kelola data buku perpustakaan</p>
                    <a href="{{ route('buku.daftar') }}" class="btn btn-biru btn-sm">
                        <i class="fas fa-list"></i> Lihat Semua Buku
                    </a>
                    <a href="{{ route('buku.buat') }}" class="btn btn-biru btn-sm" style="background-color: #6c757d; border-color: #6c757d; margin-left: 0.5rem;">
                        <i class="fas fa-plus"></i> Tambah Buku
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-tags"></i> Kategori Buku
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <p class="text-muted">Kelola kategori buku</p>
                    <a href="{{ route('kategori.daftar') }}" class="btn btn-biru btn-sm">
                        <i class="fas fa-list"></i> Lihat Semua Kategori
                    </a>
                    <a href="{{ route('kategori.buat') }}" class="btn btn-biru btn-sm" style="background-color: #6c757d; border-color: #6c757d; margin-left: 0.5rem;">
                        <i class="fas fa-plus"></i> Tambah Kategori
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-exchange-alt"></i> Peminjaman
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <p class="text-muted">Kelola transaksi peminjaman buku</p>
                    <a href="{{ route('transaksi.daftar') }}" class="btn btn-biru btn-sm">
                        <i class="fas fa-list"></i> Lihat Transaksi
                    </a>
                    <a href="{{ route('transaksi.buat') }}" class="btn btn-biru btn-sm" style="background-color: #6c757d; border-color: #6c757d; margin-left: 0.5rem;">
                        <i class="fas fa-plus"></i> Buat Transaksi
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-info-circle"></i> Informasi
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <p class="text-muted">Sistem Manajemen Perpustakaan v1.0</p>
                    <small class="text-muted">Dibuat untuk memudahkan pengelolaan perpustakaan sekolah</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
