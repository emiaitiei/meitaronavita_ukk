@extends('layouts.app')

@section('title', 'User Terhapus')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 style="color: var(--teks-gelap); font-weight: 700;">
                <i class="fas fa-recycle"></i> User Terhapus (Recycle Bin)
            </h2>
            <p class="text-muted">Daftar user yang telah dihapus (soft delete). Hanya Superadmin yang dapat mengelola data di sini.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('user.daftar') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Manajemen User
            </a>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list"></i> Daftar User Terhapus
            </h5>
        </div>

        <div class="card-body">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Dihapus Pada</th>
                                <th style="width: 220px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $index => $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $index }}</td>
                                    <td><strong>{{ $user->name }}</strong></td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->role === 'superadmin')
                                            <span class="badge bg-dark"><i class="fas fa-crown"></i> Superadmin</span>
                                        @elseif($user->role === 'admin')
                                            <span class="badge" style="background-color: #e74c3c; color: white;">Admin</span>
                                        @elseif($user->role === 'petugas')
                                            <span class="badge" style="background-color: #3498db; color: white;">Petugas</span>
                                        @else
                                            <span class="badge" style="background-color: #27ae60; color: white;">Siswa</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $user->deleted_at?->format('d M Y H:i') }}
                                        <br>
                                        <small class="text-muted">{{ $user->deleted_at?->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <form action="{{ route('user.restore', $user->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Restore user ini?')">
                                                <i class="fas fa-undo"></i> Restore
                                            </button>
                                        </form>

                                        <form action="{{ route('user.force-delete', $user->id) }}" method="POST" style="display:inline-block; margin-left: 4px;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Hapus permanen user ini? Tindakan ini tidak dapat dibatalkan!')">
                                                <i class="fas fa-times-circle"></i> Hapus Permanen
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $users->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Tidak ada user yang berada di Recycle Bin.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

