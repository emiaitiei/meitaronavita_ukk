@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: var(--teks-gelap); font-weight: 700;">
            <i class="fas fa-tags" style="color: var(--biru-utama);"></i> Kategori Buku
        </h2>
        <a href="{{ route('kategori.buat') }}" class="btn btn-biru">
            <i class="fas fa-plus"></i> Tambah Kategori
        </a>
    </div>

    <div class="card card-custom">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Buku</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($kategori->count() > 0)
                        @foreach($kategori as $item)
                        <tr>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td>{{ Str::limit($item->deskripsi, 50) }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $item->buku_count }}</span>
                            </td>
                            <td>
                                <a href="{{ route('kategori.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('kategori.hapus', $item->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    @else
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <i class="fas fa-inbox" style="font-size: 2rem; color: #ccc;"></i>
                            <p class="text-muted mt-2">Belum ada kategori</p>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    @if($kategori->hasPages())
    <nav>
        {{ $kategori->links() }}
    </nav>
    @endif
</div>
@endsection
