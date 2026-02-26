@extends('layouts.app')

@section('title', isset($transaksi) ? 'Edit Transaksi' : 'Buat Transaksi')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <h2 style="color: var(--teks-gelap); font-weight: 700; margin-bottom: 2rem;">
                <i class="fas fa-exchange-alt" style="color: var(--biru-utama);"></i>
                {{ isset($transaksi) ? 'Edit Transaksi Peminjaman' : 'Buat Transaksi Peminjaman Baru' }}
            </h2>

            <div class="card card-custom">
                <div class="card-body" style="padding: 2rem;">
                    <form action="{{ isset($transaksi) ? route('transaksi.perbarui', $transaksi->id) : route('transaksi.simpan') }}" method="POST">
                        @csrf
                        @if(isset($transaksi))
                            @method('PUT')
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="user_id" class="form-label">Siswa *</label>
                                <select class="form-select @error('user_id') is-invalid @enderror"
                                    id="user_id" name="user_id" required {{ isset($transaksi) ? 'disabled' : '' }}>
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $transaksi->user_id ?? '') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->no_induk }})
                                        </option>
                                    @endforeach
                                </select>
                                @if(isset($transaksi))
                                    <input type="hidden" name="user_id" value="{{ $transaksi->user_id }}">
                                @endif
                                @error('user_id') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="buku_id" class="form-label">Buku *</label>
                                <select class="form-select @error('buku_id') is-invalid @enderror"
                                    id="buku_id" name="buku_id" required {{ isset($transaksi) ? 'disabled' : '' }}>
                                    <option value="">-- Pilih Buku --</option>
                                    @foreach($bukus as $buku)
                                        <option value="{{ $buku->id }}" {{ old('buku_id', $transaksi->buku_id ?? '') == $buku->id ? 'selected' : '' }}>
                                            {{ $buku->judul }} (Stok: {{ $buku->stok }})
                                        </option>
                                    @endforeach
                                </select>
                                @if(isset($transaksi))
                                    <input type="hidden" name="buku_id" value="{{ $transaksi->buku_id }}">
                                @endif
                                @error('buku_id') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam *</label>
                                <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                    id="tanggal_pinjam" name="tanggal_pinjam" 
                                    value="{{ old('tanggal_pinjam', isset($transaksi) ? $transaksi->tanggal_pinjam->format('Y-m-d') : '') }}" required>
                                @error('tanggal_pinjam') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tanggal_kembali_rencanakan" class="form-label">Tgl. Kembali Rencana *</label>
                                <input type="date" class="form-control @error('tanggal_kembali_rencanakan') is-invalid @enderror"
                                    id="tanggal_kembali_rencanakan" name="tanggal_kembali_rencanakan"
                                    value="{{ old('tanggal_kembali_rencanakan', isset($transaksi) ? $transaksi->tanggal_kembali_rencanakan->format('Y-m-d') : '') }}" required>
                                @error('tanggal_kembali_rencanakan') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        @if(isset($transaksi))
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_kembali_aktual" class="form-label">Tgl. Kembali Aktual</label>
                                <input type="date" class="form-control @error('tanggal_kembali_aktual') is-invalid @enderror"
                                    id="tanggal_kembali_aktual" name="tanggal_kembali_aktual"
                                    value="{{ old('tanggal_kembali_aktual', isset($transaksi->tanggal_kembali_aktual) ? $transaksi->tanggal_kembali_aktual->format('Y-m-d') : '') }}">
                                @error('tanggal_kembali_aktual') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                    <option value="dipinjam" {{ old('status', $transaksi->status ?? '') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="menunggu_persetujuan" {{ old('status', $transaksi->status ?? '') == 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                                    <option value="dikembalikan" {{ old('status', $transaksi->status ?? '') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                    <option value="hilang" {{ old('status', $transaksi->status ?? '') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                                </select>
                                @error('status') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        @if(isset($transaksi))
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Denda Terkini</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control" 
                                        value="{{ number_format($transaksi->denda_terkini ?? $transaksi->denda, 0, ',', '.') }}" 
                                        disabled>
                                </div>
                                <small class="text-muted">
                                    @php
                                        $hariTerlambat = $transaksi->hari_terlambat ?? 0;
                                    @endphp
                                    {{ $hariTerlambat }} hari terlambat × Rp 5.000
                                </small>
                            </div>
                            <div class="col-md-6">
                                <label for="denda_manual" class="form-label">Denda Manual (Rp) <small class="text-muted">(opsional)</small></label>
                                <input type="number" class="form-control @error('denda') is-invalid @enderror"
                                    id="denda_manual" name="denda" min="0" 
                                    value="{{ old('denda', isset($transaksi) ? $transaksi->denda : 0) }}"
                                    placeholder="Biarkan kosong untuk auto-calculate">
                                <small class="text-muted">Kosongkan untuk menggunakan perhitungan otomatis</small>
                                @error('denda') 
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        @endif
                        @endif

                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror"
                                id="catatan" name="catatan" rows="3">{{ old('catatan', $transaksi->catatan ?? '') }}</textarea>
                            @error('catatan') 
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-biru">
                                <i class="fas fa-save"></i> {{ isset($transaksi) ? 'Perbarui' : 'Simpan' }}
                            </button>
                            <a href="{{ route('transaksi.daftar') }}" class="btn btn-secondary">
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
