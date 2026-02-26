@extends('layouts.app')

@section('title', 'Detail User - ' . $user->name)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 style="color: var(--teks-gelap); font-weight: 700;">
                <i class="fas fa-user-circle"></i> Detail User
            </h2>
            <p class="text-muted">Informasi lengkap tentang user</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('user.daftar') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- User Detail -->
    <div class="row">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5 class="mb-0"><i class="fas fa-user"></i> {{ $user->name }}</h5>
                </div>

                <div class="card-body">
                    <!-- Basic Info -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 style="color: var(--biru-utama); font-weight: 700; margin-top: 1rem;">
                                <i class="fas fa-info-circle"></i> Informasi Dasar
                            </h6>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label" style="font-weight: 600;">Nama Lengkap</label>
                        </div>
                        <div class="col-md-8">
                            <p style="color: var(--teks-gelap);">{{ $user->name }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label" style="font-weight: 600;">Email</label>
                        </div>
                        <div class="col-md-8">
                            <p style="color: var(--teks-gelap);">
                                <i class="fas fa-envelope" style="color: var(--biru-utama);"></i> 
                                <a href="mailto:{{ $user->email }}" style="text-decoration: none; color: var(--biru-utama);">
                                    {{ $user->email }}
                                </a>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label" style="font-weight: 600;">Nomor Induk</label>
                        </div>
                        <div class="col-md-8">
                            <p style="color: var(--teks-gelap);">{{ $user->no_induk }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label" style="font-weight: 600;">Kelas/Jabatan</label>
                        </div>
                        <div class="col-md-8">
                            <p style="color: var(--teks-gelap);">
                                {{ $user->kelas ?? '<span class="text-muted">-</span>' }}
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label" style="font-weight: 600;">Alamat</label>
                        </div>
                        <div class="col-md-8">
                            <p style="color: var(--teks-gelap); white-space: pre-wrap;">
                                {{ $user->alamat ?? '<span class="text-muted">-</span>' }}
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label" style="font-weight: 600;">Nomor Telepon</label>
                        </div>
                        <div class="col-md-8">
                            <p style="color: var(--teks-gelap);">
                                @if($user->no_telepon)
                                    <i class="fas fa-phone" style="color: var(--biru-utama);"></i> 
                                    <a href="tel:{{ $user->no_telepon }}" style="text-decoration: none; color: var(--biru-utama);">
                                        {{ $user->no_telepon }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Role Info -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label" style="font-weight: 600;">Role/Peran</label>
                        </div>
                        <div class="col-md-8">
                            @if($user->role === 'admin')
                                <span class="badge" style="background-color: #e74c3c; color: white; padding: 0.6rem 1rem;">
                                    <i class="fas fa-crown"></i> Administrator
                                </span>
                                <p class="text-muted small mt-2">
                                    Akses penuh ke sistem dengan hak mengelola semua data
                                </p>
                            @elseif($user->role === 'petugas')
                                <span class="badge" style="background-color: #3498db; color: white; padding: 0.6rem 1rem;">
                                    <i class="fas fa-briefcase"></i> Petugas Perpustakaan
                                </span>
                                <p class="text-muted small mt-2">
                                    Dapat mengelola buku, kategori, dan transaksi peminjaman
                                </p>
                            @else
                                <span class="badge" style="background-color: #27ae60; color: white; padding: 0.6rem 1rem;">
                                    <i class="fas fa-graduation-cap"></i> Siswa
                                </span>
                                <p class="text-muted small mt-2">
                                    Dapat melihat katalog, meminjam buku, dan melihat riwayat peminjaman
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Timestamps -->
                    <div class="row">
                        <div class="col-md-12">
                            <h6 style="color: var(--biru-utama); font-weight: 700; margin-top: 1.5rem; margin-bottom: 1rem;">
                                <i class="fas fa-clock"></i> Riwayat
                            </h6>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label" style="font-weight: 600;">Tanggal Dibuat</label>
                        </div>
                        <div class="col-md-8">
                            <p style="color: var(--teks-gelap);">
                                {{ $user->created_at->format('d M Y - H:i') }}
                                <span class="text-muted small">({{ $user->created_at->diffForHumans() }})</span>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label" style="font-weight: 600;">Terakhir Diperbarui</label>
                        </div>
                        <div class="col-md-8">
                            <p style="color: var(--teks-gelap);">
                                {{ $user->updated_at->format('d M Y - H:i') }}
                                <span class="text-muted small">({{ $user->updated_at->diffForHumans() }})</span>
                            </p>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Action Buttons -->
                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('user.edit', $user) }}" class="btn btn-warning text-white">
                            <i class="fas fa-edit"></i> Edit User
                        </a>
                        @if(auth()->id() !== $user->id)
                            <button class="btn btn-danger" onclick="confirmDelete()">
                                <i class="fas fa-trash"></i> Hapus User
                            </button>
                            <form id="delete-user" action="{{ route('user.hapus', $user) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endif
                        <a href="{{ route('user.daftar') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Card -->
        <div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Ringkasan</h5>
                </div>
                <div class="card-body">
                    <div style="text-align: center; padding: 1rem 0;">
                        <i class="fas fa-user-circle" style="font-size: 4rem; color: var(--biru-utama);"></i>
                    </div>

                    <div class="mt-3">
                        <p style="color: var(--teks-gelap); margin-bottom: 0.5rem;">
                            <strong>Status</strong>
                        </p>
                        <p style="color: #27ae60; font-weight: 600;">
                            <i class="fas fa-check-circle"></i> Aktif
                        </p>
                    </div>

                    @if($user->role === 'siswa')
                        <div class="mt-3">
                            <p style="color: var(--teks-gelap); margin-bottom: 0.5rem;">
                                <strong>Peminjaman Aktif</strong>
                            </p>
                            <p style="color: var(--biru-utama); font-size: 1.5rem; font-weight: 700;">
                                {{ \App\Models\Transaksi::where('user_id', $user->id)->where('status', 'dipinjam')->count() }}
                            </p>
                        </div>
                    @endif

                    <div class="mt-3">
                        <p style="color: var(--teks-gelap); margin-bottom: 0.5rem;">
                            <strong>Member Sejak</strong>
                        </p>
                        <p style="color: var(--teks-gelap);">
                            {{ $user->created_at->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete() {
        if (confirm('Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan!')) {
            document.getElementById('delete-user').submit();
        }
    }
</script>
@endsection
