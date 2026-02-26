@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 style="color: var(--teks-gelap); font-weight: 700;">
                <i class="fas fa-clipboard-list"></i> Log Aktivitas Sistem
            </h2>
            <p class="text-muted">Riwayat aktivitas penting yang terjadi di sistem (khusus Superadmin)</p>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list"></i> Daftar Log
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('log-aktivitas.daftar') }}" method="GET" class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Filter Aksi</label>
                    <select name="aksi" class="form-select">
                        <option value="">-- Semua Aksi --</option>
                        <option value="register" {{ request('aksi') === 'register' ? 'selected' : '' }}>Register</option>
                        <option value="login" {{ request('aksi') === 'login' ? 'selected' : '' }}>Login</option>
                        <option value="logout" {{ request('aksi') === 'logout' ? 'selected' : '' }}>Logout</option>
                        <option value="borrow_book" {{ request('aksi') === 'borrow_book' ? 'selected' : '' }}>Peminjaman Buku</option>
                        <option value="return_book" {{ request('aksi') === 'return_book' ? 'selected' : '' }}>Pengembalian Buku</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Cari User</label>
                    <input type="text" name="user" class="form-control" placeholder="Nama atau email user..."
                           value="{{ request('user') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-biru me-2">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('log-aktivitas.daftar') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>

            @if($logAktivitas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Waktu</th>
                                <th>User</th>
                                <th>Aksi</th>
                                <th>Tabel</th>
                                <th>Record ID</th>
                                <th>Deskripsi</th>
                                <th>IP / User Agent</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logAktivitas as $index => $log)
                                <tr>
                                    <td>{{ $logAktivitas->firstItem() + $index }}</td>
                                    <td>
                                        {{ $log->created_at->format('d M Y H:i') }}
                                        <br>
                                        <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $log->user->name ?? '-' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $log->user->email ?? 'User tidak tersedia' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $log->aksi }}</span>
                                    </td>
                                    <td>{{ $log->table_name ?? '-' }}</td>
                                    <td>{{ $log->record_id ?? '-' }}</td>
                                    <td style="max-width: 250px;">
                                        <small>{{ $log->deskripsi ?? '-' }}</small>
                                    </td>
                                    <td style="max-width: 260px;">
                                        <small class="text-muted">
                                            IP: {{ $log->ip_address ?? '-' }}<br>
                                            UA: {{ Str::limit($log->user_agent ?? '-', 60) }}
                                        </small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $logAktivitas->withQueryString()->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Belum ada data log aktivitas yang tercatat.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

