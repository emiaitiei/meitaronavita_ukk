@extends('layouts.app')

@section('title', ($user ?? null) ? 'Edit User' : 'Tambah User Baru')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 style="color: var(--teks-gelap); font-weight: 700;">
                <i class="fas fa-{{ ($user ?? null) ? 'edit' : 'plus' }}"></i> {{ ($user ?? null) ? 'Edit User' : 'Tambah User Baru' }}
            </h2>
            <p class="text-muted">{{ ($user ?? null) ? 'Perbarui informasi user' : 'Buat akun user baru' }}</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('user.daftar') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5 class="mb-0"><i class="fas fa-input-numeric"></i> Informasi User</h5>
                </div>

                <div class="card-body">
                    <form action="{{ ($user ?? null) ? route('user.perbarui', $user) : route('user.simpan') }}" method="POST">
                        @csrf
                        @if($user ?? null)
                            @method('PUT')
                        @endif

                        <!-- Name Field -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span style="color: red;">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                id="name" name="name" value="{{ old('name', $user?->name) }}" 
                                placeholder="Masukkan nama lengkap" required>
                            @error('name')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span style="color: red;">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                id="email" name="email" value="{{ old('email', $user?->email) }}" 
                                placeholder="Masukkan email" required>
                            @error('email')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- No. Induk Field -->
                        <div class="mb-3">
                            <label for="no_induk" class="form-label">Nomor Induk (NIS/NIK) <span style="color: red;">*</span></label>
                            <input type="text" class="form-control @error('no_induk') is-invalid @enderror" 
                                id="no_induk" name="no_induk" value="{{ old('no_induk', $user?->no_induk) }}" 
                                placeholder="Masukkan nomor induk" required>
                            @error('no_induk')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Role Field -->
                        <div class="mb-3">
                            <label for="role" class="form-label">Role/Peran <span style="color: red;">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror" 
                                id="role" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin" {{ old('role', $user?->role) === 'admin' ? 'selected' : '' }}>Admin (Pusat)</option>
                                <option value="petugas" {{ old('role', $user?->role) === 'petugas' ? 'selected' : '' }}>Petugas Perpustakaan</option>
                                <option value="siswa" {{ old('role', $user?->role) === 'siswa' ? 'selected' : '' }}>Siswa</option>
                                <option value="superadmin" {{ old('role', $user?->role) === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Kelas Field (for students) -->
                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas/Jabatan</label>
                            <input type="text" class="form-control @error('kelas') is-invalid @enderror" 
                                id="kelas" name="kelas" value="{{ old('kelas', $user?->kelas) }}" 
                                placeholder="Contoh: X-A atau Manager">
                            @error('kelas')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Alamat Field -->
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                id="alamat" name="alamat" rows="3" 
                                placeholder="Masukkan alamat lengkap">{{ old('alamat', $user?->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- No. Telepon Field -->
                        <div class="mb-3">
                            <label for="no_telepon" class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control @error('no_telepon') is-invalid @enderror" 
                                id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $user?->no_telepon) }}" 
                                placeholder="Contoh: 08123456789">
                            @error('no_telepon')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <!-- Password Field -->
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Sandi 
                                @if($user ?? null)
                                    <span class="text-muted">(Kosongkan jika tidak ingin mengubah)</span>
                                @else
                                    <span style="color: red;">*</span>
                                @endif
                            </label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                id="password" name="password" 
                                placeholder="Masukkan sandi (minimal 6 karakter, kombinasi huruf besar, huruf kecil, dan angka)"
                                {{ !($user ?? null) ? 'required' : '' }}>
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Minimum 6 karakter, mengandung huruf besar, huruf kecil, dan angka
                            </small>
                            @error('password')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password Confirmation Field -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Konfirmasi Sandi
                                @if(!($user ?? null))
                                    <span style="color: red;">*</span>
                                @endif
                            </label>
                            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                id="password_confirmation" name="password_confirmation" 
                                placeholder="Masukkan ulang sandi"
                                {{ !($user ?? null) ? 'required' : '' }}>
                            @error('password_confirmation')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="mt-4 d-flex gap-3">
                            <button type="submit" class="btn btn-biru">
                                <i class="fas fa-save"></i> {{ ($user ?? null) ? 'Perbarui User' : 'Simpan User Baru' }}
                            </button>
                            <a href="{{ route('user.daftar') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Box -->
            <div class="alert alert-info mt-3" style="border: none; border-left: 4px solid #17a2b8;">
                <i class="fas fa-lightbulb"></i> <strong>Tips:</strong>
                <ul class="mb-0 mt-2">
                    <li>Gunakan nomor induk siswa (NIS) untuk siswa, atau nomor induk karyawan untuk petugas</li>
                    <li>Email harus unik dan belum terdaftar di sistem</li>
                    <li>Sandi harus kuat: kombinasi huruf besar, kecil, dan angka</li>
                </ul>
            </div>
        </div>

        <!-- Role Description -->
        <div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5 class="mb-0"><i class="fas fa-shield-alt"></i> Role/Peran</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 style="color: #e74c3c; font-weight: 700;"><i class="fas fa-crown"></i> Admin</h6>
                        <p class="text-muted small">
                            Akses penuh ke sistem. Dapat mengelola semua data, user, dan laporan.
                        </p>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <h6 style="color: #3498db; font-weight: 700;"><i class="fas fa-briefcase"></i> Petugas</h6>
                        <p class="text-muted small">
                            Dapat mengelola buku, kategori, dan transaksi peminjaman. Tidak dapat mengelola user.
                        </p>
                    </div>

                    <hr>

                    <div>
                        <h6 style="color: #27ae60; font-weight: 700;"><i class="fas fa-graduation-cap"></i> Siswa</h6>
                        <p class="text-muted small">
                            Dapat melihat katalog buku, meminjam buku, dan melihat riwayat peminjaman mereka.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
