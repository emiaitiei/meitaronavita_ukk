@extends('layouts.app')

@section('title', isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 style="color: var(--teks-gelap); font-weight: 700; margin-bottom: 2rem;">
                <i class="fas fa-tags" style="color: var(--biru-utama);"></i>
                {{ isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
            </h2>

            <div class="card card-custom">
                <div class="card-body" style="padding: 2rem;">
                    <form action="{{ isset($kategori) ? route('kategori.perbarui', $kategori->id) : route('kategori.simpan') }}" method="POST">
                        @csrf
                        @if(isset($kategori))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Kategori *</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                id="nama" name="nama" value="{{ old('nama', $kategori->nama ?? '') }}" required>
                            @error('nama') 
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
                            @error('deskripsi') 
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-biru">
                                <i class="fas fa-save"></i> {{ isset($kategori) ? 'Perbarui' : 'Simpan' }}
                            </button>
                            <a href="{{ route('kategori.daftar') }}" class="btn btn-secondary">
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
