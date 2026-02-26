@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 style="color: var(--teks-gelap); font-weight: 700;">
                <i class="fas fa-users"></i> Manajemen User
            </h2>
            <p class="text-muted">Kelola semua user dalam sistem</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('user.buat') }}" class="btn btn-biru">
                <i class="fas fa-plus"></i> Tambah User Baru
            </a>
        </div>
    </div>

    <!-- User List Card -->
    <div class="card card-custom">
        <div class="card-header-custom">
            <h5 class="mb-0"><i class="fas fa-list"></i> Daftar User</h5>
        </div>
        
        <div class="card-body">
            <!-- Search Box -->
            <form action="{{ route('user.daftar') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari user berdasarkan nama atau email..." value="{{ request('search') }}">
                    <button class="btn btn-biru" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>

            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th style="width: 50px">#</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. Induk</th>
                                <th>Role</th>
                                <th style="width: 150px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $no => $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $no }}</td>
                                    <td><strong>{{ $user->name }}</strong></td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->no_induk }}</td>
                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="badge" style="background-color: #e74c3c; color: white;">Admin</span>
                                        @elseif($user->role === 'petugas')
                                            <span class="badge" style="background-color: #3498db; color: white;">Petugas</span>
                                        @else
                                            <span class="badge" style="background-color: #27ae60; color: white;">Siswa</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('user.detail', $user) }}" class="btn btn-sm btn-biru" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('user.edit', $user) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if(auth()->id() !== $user->id)
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $user->id }})" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <form id="delete-{{ $user->id }}" action="{{ route('user.hapus', $user) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $users->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Tidak ada user ditemukan</p>
                    <a href="{{ route('user.buat') }}" class="btn btn-biru mt-3">
                        <i class="fas fa-plus"></i> Tambah User Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function confirmDelete(userId) {
        if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
            document.getElementById('delete-' + userId).submit();
        }
    }
</script>
@endsection
