@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <div class="mb-4">
        <h2 style="color: var(--teks-gelap); font-weight: 700;">
            <i class="fas fa-book" style="color: var(--biru-utama);"></i> Dashboard Siswa
        </h2>
        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}! Kelas: <strong>{{ auth()->user()->kelas }}</strong></p>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-6 col-sm-12 mb-3">
            <div class="stat-box">
                <i class="fas fa-book-open" style="font-size: 2rem; opacity: 0.9;"></i>
                <div class="stat-number">{{ $buku_dipinjam }}</div>
                <div class="stat-label">Buku Sedang Dipinjam</div>
            </div>
        </div>

        <div class="col-md-6 col-sm-12 mb-3">
            <div class="stat-box" style="background: linear-gradient(135deg, #27AE60 0%, #229954 100%);">
                <i class="fas fa-search" style="font-size: 2rem; opacity: 0.9;"></i>
                <div class="stat-label">Jelajahi Perpustakaan</div>
            </div>
        </div>
    </div>

    <!-- Quick Access -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-search"></i> Cari Buku
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <p class="text-muted">Temukan buku favorit Anda di katalog perpustakaan</p>
                    <a href="{{ route('katalog-buku') }}" class="btn btn-biru btn-sm">
                        <i class="fas fa-search"></i> Jelajahi Katalog
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-history"></i> Riwayat Peminjaman
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <p class="text-muted">Lihat riwayat penuh peminjaman dan pengembalian buku Anda</p>
                    <a href="{{ route('riwayat-peminjaman') }}" class="btn btn-biru btn-sm">
                        <i class="fas fa-history"></i> Lihat Riwayat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Borrowings -->
    @if($riwayat_peminjaman->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-star"></i> Peminjaman Terbaru
                </div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>Tgl. Pinjam</th>
                                <th>Tgl. Kembali Rencana</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayat_peminjaman as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->buku->judul }}</strong>
                                    <br>
                                    <small class="text-muted">Pengarang: {{ $item->buku->pengarang }}</small>
                                </td>
                                <td>{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                                <td>{{ $item->tanggal_kembali_rencanakan->format('d M Y') }}</td>
                                <td>
                                    @if($item->status === 'dipinjam')
                                        <span class="badge badge-status badge-dipinjam">
                                            <i class="fas fa-hourglass-end"></i> Dipinjam
                                        </span>
                                    @elseif($item->status === 'dikembalikan')
                                        <span class="badge badge-status badge-dikembalikan">
                                            <i class="fas fa-check"></i> Dikembalikan
                                        </span>
                                    @else
                                        <span class="badge badge-status badge-hilang">
                                            <i class="fas fa-exclamation"></i> Hilang
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-info alert-custom">
                <i class="fas fa-info-circle"></i> Anda belum memiliki riwayat peminjaman. 
                <a href="{{ route('katalog-buku') }}">Mulai jelajahi katalog sekarang</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
