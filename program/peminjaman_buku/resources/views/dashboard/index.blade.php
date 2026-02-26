@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card card-custom" style="background: linear-gradient(135deg, var(--biru-utama) 0%, var(--biru-terang) 100%); color: white; border: none;">
                <div class="card-body" style="padding: 2.5rem;">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                                <i class="fas fa-hand-paper"></i> Selamat Datang, {{ explode(' ', auth()->user()->name)[0] }}!
                            </h1>
                            <p style="font-size: 1rem; opacity: 0.95;">
                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'superadmin')
                                    Anda login sebagai <strong>{{ auth()->user()->role === 'superadmin' ? 'Superadmin' : 'Administrator' }}</strong>. Kelola semua aspek perpustakaan dari sini.
                                @elseif(auth()->user()->role === 'petugas')
                                    Anda login sebagai <strong>Petugas Perpustakaan</strong>. Kelola peminjaman dan koleksi buku.
                                @else
                                    Anda login sebagai <strong>Siswa</strong>. Jelajahi katalog buku dan kelola peminjaman Anda.
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <img src="{{ asset('images/logo-smp.jpeg') }}" alt="PinjaM Buku" style="height: 100px; width: auto; opacity: 0.8;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'superadmin')
        <!-- Admin Dashboard -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-users"></i>
                    <div class="stat-number">{{ $total_siswa }}</div>
                    <div class="stat-label">Total Siswa</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-id-card"></i>
                    <div class="stat-number">{{ $total_petugas }}</div>
                    <div class="stat-label">Total Petugas</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-book"></i>
                    <div class="stat-number">{{ $total_buku }}</div>
                    <div class="stat-label">Total Buku</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-exchange-alt"></i>
                    <div class="stat-number">{{ $total_peminjaman }}</div>
                    <div class="stat-label">Total Peminjaman</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions for Admin -->
        <div class="row">
            <div class="col-md-6">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-book"></i> Manajemen Buku</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Kelola koleksi buku perpustakaan</p>
                        <a href="{{ route('buku.daftar') }}" class="btn btn-biru">
                            <i class="fas fa-list"></i> Lihat Daftar Buku
                        </a>
                        <a href="{{ route('buku.buat') }}" class="btn btn-outline-merah">
                            <i class="fas fa-plus"></i> Tambah Buku Baru
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-tag"></i> Kategori Buku</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Kelola kategori koleksi buku</p>
                        <a href="{{ route('kategori.daftar') }}" class="btn btn-biru">
                            <i class="fas fa-list"></i> Lihat Kategori
                        </a>
                        <a href="{{ route('kategori.buat') }}" class="btn btn-outline-merah">
                            <i class="fas fa-plus"></i> Tambah Kategori
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-exchange-alt"></i> Transaksi Peminjaman</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Kelola peminjaman dan pengembalian buku</p>
                        <a href="{{ route('transaksi.daftar') }}" class="btn btn-biru">
                            <i class="fas fa-list"></i> Lihat Semua Transaksi
                        </a>
                        <a href="{{ route('transaksi.buat') }}" class="btn btn-outline-merah">
                            <i class="fas fa-plus"></i> Catat Peminjaman Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>

    @elseif(auth()->user()->role === 'petugas')
        <!-- Petugas Dashboard -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-hourglass-end"></i>
                    <div class="stat-number">{{ $peminjaman_aktif }}</div>
                    <div class="stat-label">Peminjaman Aktif</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-calendar"></i>
                    <div class="stat-number">{{ $peminjaman_bulan_ini }}</div>
                    <div class="stat-label">Peminjaman Bulan Ini</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <i class="fas fa-book"></i>
                    <div class="stat-number">{{ $buku_total }}</div>
                    <div class="stat-label">Total Buku</div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="stat-box" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
                    <i class="fas fa-exclamation-circle"></i>
                    <div class="stat-number">{{ $buku_habis }}</div>
                    <div class="stat-label">Buku Stok Habis</div>
                </div>
            </div>
        </div>

        <!-- Petugas Actions -->
        <div class="row">
            <div class="col-md-6">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-exchange-alt"></i> Transaksi</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('transaksi.daftar') }}" class="btn btn-biru w-100 mb-2">
                            <i class="fas fa-list"></i> Kelola Transaksi
                        </a>
                        <a href="{{ route('transaksi.buat') }}" class="btn btn-outline-merah w-100">
                            <i class="fas fa-plus"></i> Catat Peminjaman Baru
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-book"></i> Buku</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('buku.daftar') }}" class="btn btn-biru w-100 mb-2">
                            <i class="fas fa-list"></i> Daftar Buku
                        </a>
                        <a href="{{ route('buku.buat') }}" class="btn btn-outline-merah w-100">
                            <i class="fas fa-plus"></i> Tambah Buku
                        </a>
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- Siswa Dashboard -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="stat-box">
                    <i class="fas fa-book-reader"></i>
                    <div class="stat-number">{{ $buku_dipinjam }}</div>
                    <div class="stat-label">Buku Sedang Dipinjam</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-box">
                    <i class="fas fa-search"></i>
                    <div class="stat-number">{{ \App\Models\Buku::count() }}</div>
                    <div class="stat-label">Buku Tersedia</div>
                </div>
            </div>
        </div>

        <!-- Student Actions -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-book"></i> Jelajahi Katalog</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Temukan dan pinjam buku favorit Anda</p>
                        <a href="{{ route('buku.katalog') }}" class="btn btn-biru w-100">
                            <i class="fas fa-search"></i> Buka Katalog Buku
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat Peminjaman</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Lihat riwayat peminjaman Anda</p>
                        <a href="{{ route('riwayat-peminjaman') }}" class="btn btn-biru w-100">
                            <i class="fas fa-history"></i> Lihat Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if($recent_borrowed->count() > 0)
        <!-- Recent Borrowings -->
        <div class="row">
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-clock"></i> Peminjaman Terakhir</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tgl. Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_borrowed as $t)
                                <tr>
                                    <td><strong>{{ $t->buku->judul }}</strong></td>
                                    <td>{{ $t->tanggal_pinjam->format('d M Y') }}</td>
                                    <td>{{ $t->tanggal_kembali_rencanakan->format('d M Y') }}</td>
                                    <td>
                                        @if($t->status === 'dipinjam')
                                            <span class="badge badge-dipinjam"><i class="fas fa-hourglass-end"></i> Dipinjam</span>
                                        @elseif($t->status === 'dikembalikan')
                                            <span class="badge badge-dikembalikan"><i class="fas fa-check"></i> Dikembalikan</span>
                                        @else
                                            <span class="badge badge-hilang"><i class="fas fa-exclamation"></i> Hilang</span>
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
        <div class="row">
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-body py-5 text-center">
                        <i class="fas fa-book" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">Anda belum pernah meminjam buku</p>
                        <a href="{{ route('buku.katalog') }}" class="btn btn-biru mt-3">
                            <i class="fas fa-search"></i> Jelajahi Katalog Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    @endif
</div>

<style>
    .btn-outline-merah {
        color: var(--biru-utama);
        border: 2px solid var(--biru-utama);
        background: transparent;
    }

    .btn-outline-merah:hover {
        background: var(--biru-utama);
        color: white;
    }
</style>
@endsection
