@extends('layouts.app')

@section('title', 'Detail Buku: ' . $buku->judul)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <a href="{{ route('buku.daftar') }}" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h2 style="color: var(--teks-gelap); font-weight: 700;">
                <i class="fas fa-book" style="color: var(--biru-utama);"></i> {{ $buku->judul }}
            </h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('buku.hapus', $buku->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus buku ini?')">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <!-- Cover -->
        <div class="col-md-4">
            <div class="card card-custom">
                @if($buku->cover)
                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="card-img-top" style="height: 400px; object-fit: cover;">
                @else
                    <div style="height: 400px; background: linear-gradient(135deg, var(--biru-utama), var(--biru-terang)); display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="fas fa-book" style="font-size: 4rem;"></i>
                    </div>
                @endif
                
                <div class="card-body">
                    <div class="mb-3">
                        <p class="text-muted mb-1">Stok Tersedia</p>
                        @if($buku->stok > 0)
                            <h3 class="text-success"><i class="fas fa-check-circle"></i> {{ $buku->stok }} Eksemplar</h3>
                        @else
                            <h3 class="text-danger"><i class="fas fa-times-circle"></i> Habis</h3>
                        @endif
                    </div>

                    <hr>

                    <p class="text-muted mb-1">ISBN</p>
                    <p class="font-monospace">{{ $buku->isbn }}</p>

                    <p class="text-muted mb-1">Rak Penyimpanan</p>
                    <p class="fw-bold">{{ $buku->rak ?? 'Tidak ditentukan' }}</p>
                </div>
            </div>
        </div>

        <!-- Detail Info -->
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-body">
                    <h5 class="card-title mb-4">Informasi Buku</h5>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Pengarang</p>
                            <p class="fw-bold">{{ $buku->pengarang }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Penerbit</p>
                            <p class="fw-bold">{{ $buku->penerbit }}</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Tahun Terbit</p>
                            <p class="fw-bold">{{ $buku->tahun_terbit }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Kategori</p>
                            <p>
                                <span class="badge bg-info" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                                    {{ $buku->kategori->nama }}
                                </span>
                            </p>
                        </div>
                    </div>

                    @if($buku->deskripsi)
                    <div class="mb-4">
                        <p class="text-muted mb-1">Deskripsi</p>
                        <p style="line-height: 1.6;">{{ $buku->deskripsi }}</p>
                    </div>
                    @endif

                    <hr>

                    <div class="mt-4">
                        <p class="text-muted mb-2">Statistik</p>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="p-3" style="background: var(--putih-abu); border-radius: 8px; text-align: center;">
                                    <h5 class="text-success mb-1">{{ $buku->transaksi()->where('status', 'dipinjam')->count() }}</h5>
                                    <small class="text-muted">Sedang Dipinjam</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3" style="background: var(--putih-abu); border-radius: 8px; text-align: center;">
                                    <h5 class="text-info mb-1">{{ $buku->transaksi()->count() }}</h5>
                                    <small class="text-muted">Total Peminjaman</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3" style="background: var(--putih-abu); border-radius: 8px; text-align: center;">
                                    <h5 class="text-muted mb-1">{{ $buku->stok }}</h5>
                                    <small class="text-muted">Stok Tersisa</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat Peminjaman Buku Ini</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tgl. Kembali Rencana</th>
                                <th>Tgl. Kembali Aktual</th>
                                <th>Status</th>
                                <th>Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($buku->transaksi()->count() > 0)
                                @foreach($buku->transaksi()->orderBy('created_at', 'desc')->take(10)->get() as $transak)
                                <tr>
                                    <td>
                                        <strong>{{ $transak->user->name }}</strong>
                                        <br><small class="text-muted">{{ $transak->user->no_induk }}</small>
                                    </td>
                                    <td>{{ $transak->tanggal_pinjam->format('d M Y') }}</td>
                                    <td>{{ $transak->tanggal_kembali_rencanakan->format('d M Y') }}</td>
                                    <td>
                                        @if($transak->tanggal_kembali_aktual)
                                            {{ $transak->tanggal_kembali_aktual->format('d M Y') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transak->status === 'dipinjam')
                                            <span class="badge badge-dipinjam"><i class="fas fa-hourglass-end"></i> Dipinjam</span>
                                        @elseif($transak->status === 'dikembalikan')
                                            <span class="badge badge-dikembalikan"><i class="fas fa-check"></i> Dikembalikan</span>
                                        @else
                                            <span class="badge badge-hilang"><i class="fas fa-exclamation"></i> Hilang</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transak->denda > 0)
                                            <span class="badge bg-danger">Rp {{ number_format($transak->denda) }}</span>
                                        @else
                                            <span class="badge bg-success">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            @else
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">
                                    <i class="fas fa-inbox"></i> Belum ada riwayat peminjaman
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
