@extends('layouts.app')

@section('title', 'Detail Kategori: ' . $kategori->nama)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <a href="{{ route('kategori.daftar') }}" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h2 style="color: var(--teks-gelap); font-weight: 700;">
                <i class="fas fa-tags" style="color: var(--biru-utama);"></i> {{ $kategori->nama }}
            </h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('kategori.hapus', $kategori->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus kategori ini?')">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Info Kategori -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-body">
                    <h5 class="card-title mb-3">Informasi Kategori</h5>
                    
                    <p class="text-muted mb-1">Nama Kategori</p>
                    <p class="fw-bold mb-3">{{ $kategori->nama }}</p>

                    @if($kategori->deskripsi)
                    <p class="text-muted mb-1">Deskripsi</p>
                    <p style="line-height: 1.6;">{{ $kategori->deskripsi }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-box">
                <i class="fas fa-book" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <div class="stat-number">{{ $kategori->buku()->count() }}</div>
                <div class="stat-label">Total Buku</div>
            </div>
        </div>
    </div>

    <!-- Daftar Buku di Kategori -->
    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5 class="mb-0"><i class="fas fa-book-open"></i> Buku dalam Kategori Ini</h5>
                </div>

                @if($kategori->buku()->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Pengarang</th>
                                    <th>ISBN</th>
                                    <th>Tahun</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kategori->buku()->get() as $buku)
                                <tr>
                                    <td><strong>{{ $buku->judul }}</strong></td>
                                    <td>{{ $buku->pengarang }}</td>
                                    <td><code>{{ $buku->isbn }}</code></td>
                                    <td>{{ $buku->tahun_terbit }}</td>
                                    <td>
                                        @if($buku->stok > 0)
                                            <span class="badge bg-success">{{ $buku->stok }}</span>
                                        @else
                                            <span class="badge bg-danger">Habis</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('buku.detail', $buku->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="card-body py-4 text-center text-muted">
                        <i class="fas fa-inbox" style="font-size: 2rem;"></i>
                        <p class="mt-2">Belum ada buku dalam kategori ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
