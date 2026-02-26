@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: var(--teks-gelap); font-weight: 700;">
            <i class="fas fa-book" style="color: var(--biru-utama);"></i> Daftar Buku
        </h2>
        <a href="{{ route('buku.buat') }}" class="btn btn-biru">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
    </div>

    <!-- Search -->
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" id="searchBuku" class="form-control" placeholder="Cari judul atau pengarang...">
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card card-custom">
        <div class="table-responsive">
            <table class="table table-custom mb-0" id="bukuTable">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                        <th>ISBN</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($buku->count() > 0)
                        @foreach($buku as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->judul }}</strong>
                                @if($item->tahun_terbit)
                                    <br><small class="text-muted">{{ $item->tahun_terbit }}</small>
                                @endif
                            </td>
                            <td>{{ $item->pengarang }}</td>
                            <td>
                                <span class="badge bg-info">{{ $item->kategori->nama }}</span>
                            </td>
                            <td><code>{{ $item->isbn }}</code></td>
                            <td>
                                @if($item->stok > 0)
                                    <span class="badge bg-success">{{ $item->stok }}</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('buku.detail', $item->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('buku.hapus', $item->id) }}" method="POST" style="display:inline;">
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
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-inbox" style="font-size: 2rem; color: #ccc;"></i>
                            <p class="text-muted mt-2">Belum ada data buku</p>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($buku->hasPages())
    <nav>
        {{ $buku->links() }}
    </nav>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.getElementById('searchBuku')?.addEventListener('keyup', function(e) {
    const searchText = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#bukuTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchText) ? '' : 'none';
    });
});
</script>
@endsection
