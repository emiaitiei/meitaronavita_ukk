@extends('layouts.app')

@section('title', isset($buku) ? 'Edit Buku' : 'Tambah Buku')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 style="color: var(--teks-gelap); font-weight: 700; margin-bottom: 2rem;">
                <i class="fas fa-book" style="color: var(--biru-utama);"></i>
                {{ isset($buku) ? 'Edit Buku' : 'Tambah Buku Baru' }}
            </h2>

            <div class="card card-custom">
                <div class="card-body" style="padding: 2rem;">
                    <form action="{{ isset($buku) ? route('buku.perbarui', $buku->id) : route('buku.simpan') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(isset($buku))
                            @method('PUT')
                        @endif

                        <!-- Judul -->
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Buku *</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                                id="judul" name="judul" value="{{ old('judul', $buku->judul ?? '') }}" required>
                            @error('judul') 
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Pengarang & Penerbit -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pengarang" class="form-label">Pengarang *</label>
                                <input type="text" class="form-control @error('pengarang') is-invalid @enderror"
                                    id="pengarang" name="pengarang" value="{{ old('pengarang', $buku->pengarang ?? '') }}" required>
                                @error('pengarang') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="penerbit" class="form-label">Penerbit *</label>
                                <input type="text" class="form-control @error('penerbit') is-invalid @enderror"
                                    id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit ?? '') }}" required>
                                @error('penerbit') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- ISBN & Tahun Terbit -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="isbn" class="form-label">ISBN *</label>
                                <input type="text" class="form-control @error('isbn') is-invalid @enderror"
                                    id="isbn" name="isbn" value="{{ old('isbn', $buku->isbn ?? '') }}" required>
                                @error('isbn') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tahun_terbit" class="form-label">Tahun Terbit *</label>
                                <input type="number" class="form-control @error('tahun_terbit') is-invalid @enderror"
                                    id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit ?? '') }}" required>
                                @error('tahun_terbit') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Kategori & Stok -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kategori_id" class="form-label">Kategori *</label>
                                <select class="form-select @error('kategori_id') is-invalid @enderror"
                                    id="kategori_id" name="kategori_id" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($kategori as $k)
                                        <option value="{{ $k->id }}" 
                                            {{ old('kategori_id', $buku->kategori_id ?? '') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori_id') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label">Stok *</label>
                                <input type="number" class="form-control @error('stok') is-invalid @enderror"
                                    id="stok" name="stok" value="{{ old('stok', $buku->stok ?? 0) }}" required min="0">
                                @error('stok') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Rak & Cover -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="rak" class="form-label">Lokasi Rak</label>
                                <input type="text" class="form-control @error('rak') is-invalid @enderror"
                                    id="rak" name="rak" placeholder="Contoh: A1, B2" value="{{ old('rak', $buku->rak ?? '') }}">
                                @error('rak') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cover" class="form-label">Cover Buku</label>
                                <input type="file" class="form-control @error('cover') is-invalid @enderror"
                                    id="cover" name="cover" accept="image/*">
                                @error('cover') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                                <small class="form-text">Max 2MB, format: JPEG, PNG, JPG, GIF</small>
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $buku->deskripsi ?? '') }}</textarea>
                            @error('deskripsi') 
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-biru">
                                <i class="fas fa-save"></i> {{ isset($buku) ? 'Perbarui' : 'Simpan' }}
                            </button>
                            <a href="{{ route('buku.daftar') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
