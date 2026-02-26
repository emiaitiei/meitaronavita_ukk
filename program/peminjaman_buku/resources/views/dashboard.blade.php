@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- HEADER --}}
    <div class="p-4 mb-4 bg-danger text-white rounded shadow">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-1">Dashboard Perpustakaan SD</h3>
                <p class="mb-0">
                    Selamat datang, <strong>{{ auth()->user()->nama }}</strong>
                    ({{ ucfirst(auth()->user()->role) }})
                </p>
            </div>
            <div class="text-end">
                <small>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</small>
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-4">

        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center">
                    <div class="mb-2 fs-1 text-danger">📚</div>
                    <h6 class="text-muted">Total Buku</h6>
                    <h3 class="fw-bold">{{ $totalBuku }}</h3>
                </div>
            </div>
        </div>

        @if(auth()->user()->role != 'siswa')
        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center">
                    <div class="mb-2 fs-1 text-primary">👨‍🎓</div>
                    <h6 class="text-muted">Total Siswa</h6>
                    <h3 class="fw-bold">{{ $totalSiswa }}</h3>
                </div>
            </div>
        </div>
        @endif

        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center">
                    <div class="mb-2 fs-1 text-success">📖</div>
                    <h6 class="text-muted">Sedang Dipinjam</h6>
                    <h3 class="fw-bold">{{ $totalDipinjam }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center">
                    <div class="mb-2 fs-1 text-warning">⏰</div>
                    <h6 class="text-muted">Terlambat</h6>
                    <h3 class="fw-bold text-warning">{{ $totalTerlambat }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- MENU CEPAT --}}
    <div class="mt-5">
        <h5 class="fw-bold text-danger mb-3">Menu Cepat</h5>
        <div class="row g-3">

            @if(auth()->user()->role == 'admin' || auth()->user()->role == 'petugas')
            <div class="col-md-3">
                <a href="{{ route('buku.daftar') }}" class="btn btn-danger w-100 shadow-sm">
                    📚 Kelola Buku
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('kategori.daftar') }}" class="btn btn-outline-danger w-100 shadow-sm">
                    🗂 Kelola Kategori
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('transaksi.daftar') }}" class="btn btn-danger w-100 shadow-sm">
                    🔄 Data Transaksi
                </a>
            </div>
            @endif

            @if(auth()->user()->role == 'admin')
            <div class="col-md-3">
                <a href="{{ route('user.daftar') }}" class="btn btn-outline-danger w-100 shadow-sm">
                    👥 Kelola User
                </a>
            </div>
            @endif

            @if(auth()->user()->role == 'siswa')
            <div class="col-md-3">
                <a href="{{ route('riwayat-peminjaman') }}" class="btn btn-danger w-100 shadow-sm">
                    📖 Riwayat Peminjaman Saya
                </a>
            </div>
            @endif

        </div>
    </div>

    {{-- INFORMASI TAMBAHAN --}}
    <div class="mt-5">
        <div class="card shadow border-0">
            <div class="card-body">
                <h6 class="fw-bold text-danger mb-3">Informasi Sistem</h6>
                <ul class="mb-0">
                    <li>Pastikan buku dikembalikan tepat waktu.</li>
                    <li>Keterlambatan dapat dikenakan denda.</li>
                    <li>Gunakan menu cepat untuk akses fitur utama.</li>
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection