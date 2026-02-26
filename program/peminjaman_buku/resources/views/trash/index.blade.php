@extends('layouts.app')

@section('title', 'Manajemen Data Terhapus')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: var(--teks-gelap); font-weight: 700;">
            <i class="fas fa-trash-alt" style="color: var(--biru-utama);"></i> Manajemen Data Terhapus (Trash)
        </h2>
        @if($totalDeleted > 0)
        <form action="{{ route('trash.empty') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-danger" onclick="return confirm('Kosongkan semua data berhapus? Ini tidak dapat dibatalkan!')">
                <i class="fas fa-trash"></i> Kosongkan Trash
            </button>
        </form>
        @endif
    </div>

    @if($totalDeleted === 0)
    <div class="alert alert-info" role="alert">
        <i class="fas fa-info-circle"></i> Tidak ada data yang terhapus. Trash kosong.
    </div>
    @else
    <div class="alert alert-warning" role="alert">
        <i class="fas fa-exclamation-triangle"></i> Total data terhapus: <strong>{{ $totalDeleted }}</strong>
    </div>
    @endif

    <!-- Buku Deleted -->
    @if($bukuDeleted->count() > 0)
    <div class="card card-custom mb-4">
        <div class="card-header-custom">
            <h5 class="mb-0"><i class="fas fa-book"></i> Buku Terhapus ({{ $bukuDeleted->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>ISBN</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bukuDeleted as $buku)
                    <tr>
                        <td><strong>{{ $buku->judul }}</strong></td>
                        <td>{{ $buku->pengarang }}</td>
                        <td><code>{{ $buku->isbn }}</code></td>
                        <td>{{ $buku->deleted_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <form action="{{ route('trash.restore-buku', $buku->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                    <i class="fas fa-undo"></i> Pulihkan
                                </button>
                            </form>
                            <form action="{{ route('trash.force-delete-buku', $buku->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen? Ini tidak dapat dibatalkan!')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Hapus Permanen
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Kategori Deleted -->
    @if($kategoriDeleted->count() > 0)
    <div class="card card-custom mb-4">
        <div class="card-header-custom">
            <h5 class="mb-0"><i class="fas fa-tag"></i> Kategori Terhapus ({{ $kategoriDeleted->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kategoriDeleted as $kategori)
                    <tr>
                        <td><strong>{{ $kategori->nama }}</strong></td>
                        <td>{{ Str::limit($kategori->deskripsi, 50) }}</td>
                        <td>{{ $kategori->deleted_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <form action="{{ route('trash.restore-kategori', $kategori->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                    <i class="fas fa-undo"></i> Pulihkan
                                </button>
                            </form>
                            <form action="{{ route('trash.force-delete-kategori', $kategori->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen? Ini tidak dapat dibatalkan!')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Hapus Permanen
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- User Deleted -->
    @if($userDeleted->count() > 0)
    <div class="card card-custom mb-4">
        <div class="card-header-custom">
            <h5 class="mb-0"><i class="fas fa-user"></i> User Terhapus ({{ $userDeleted->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($userDeleted as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge bg-info">{{ $user->role }}</span></td>
                        <td>{{ $user->deleted_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <form action="{{ route('trash.restore-user', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                    <i class="fas fa-undo"></i> Pulihkan
                                </button>
                            </form>
                            <form action="{{ route('trash.force-delete-user', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen? Ini tidak dapat dibatalkan!')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Hapus Permanen
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Transaksi Deleted -->
    @if($transaksiDeleted->count() > 0)
    <div class="card card-custom mb-4">
        <div class="card-header-custom">
            <h5 class="mb-0"><i class="fas fa-exchange-alt"></i> Transaksi Terhapus ({{ $transaksiDeleted->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Buku</th>
                        <th>Status</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksiDeleted as $transaksi)
                    <tr>
                        <td><strong>{{ $transaksi->user->name ?? 'N/A' }}</strong></td>
                        <td>{{ $transaksi->buku->judul ?? 'N/A' }}</td>
                        <td><span class="badge bg-secondary">{{ $transaksi->status }}</span></td>
                        <td>{{ $transaksi->deleted_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <form action="{{ route('trash.restore-transaksi', $transaksi->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                    <i class="fas fa-undo"></i> Pulihkan
                                </button>
                            </form>
                            <form action="{{ route('trash.force-delete-transaksi', $transaksi->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen? Ini tidak dapat dibatalkan!')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Hapus Permanen
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Log Deleted -->
    @if($logDeleted->count() > 0)
    <div class="card card-custom mb-4">
        <div class="card-header-custom">
            <h5 class="mb-0"><i class="fas fa-list"></i> Log Aktivitas Terhapus ({{ $logDeleted->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logDeleted as $log)
                    <tr>
                        <td><strong>{{ $log->user->name ?? 'System' }}</strong></td>
                        <td>{{ $log->aksi }}</td>
                        <td>{{ Str::limit($log->deskripsi, 40) }}</td>
                        <td>{{ $log->deleted_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <form action="{{ route('trash.restore-log', $log->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                    <i class="fas fa-undo"></i> Pulihkan
                                </button>
                            </form>
                            <form action="{{ route('trash.force-delete-log', $log->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen? Ini tidak dapat dibatalkan!')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Hapus Permanen
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Pengaturan Deleted -->
    @if($pengaturanDeleted->count() > 0)
    <div class="card card-custom mb-4">
        <div class="card-header-custom">
            <h5 class="mb-0"><i class="fas fa-cog"></i> Pengaturan Terhapus ({{ $pengaturanDeleted->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Kunci</th>
                        <th>Nilai</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengaturanDeleted as $pengaturan)
                    <tr>
                        <td><strong>{{ $pengaturan->kunci }}</strong></td>
                        <td><code>{{ Str::limit($pengaturan->nilai, 50) }}</code></td>
                        <td>{{ $pengaturan->deleted_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <form action="{{ route('trash.restore-pengaturan', $pengaturan->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                    <i class="fas fa-undo"></i> Pulihkan
                                </button>
                            </form>
                            <form action="{{ route('trash.force-delete-pengaturan', $pengaturan->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen? Ini tidak dapat dibatalkan!')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Hapus Permanen
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
