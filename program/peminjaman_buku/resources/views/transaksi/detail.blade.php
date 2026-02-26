@extends('layouts.app')

@section('title', 'Detail Transaksi Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <a href="{{ route('transaksi.daftar') }}" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h2 style="color: var(--teks-gelap); font-weight: 700;">
                <i class="fas fa-exchange-alt" style="color: var(--biru-utama);"></i> Detail Peminjaman
            </h2>
        </div>
        <div class="col-md-4 text-end">
            @if($transaksi->status === 'dipinjam')
                <form action="{{ route('transaksi.terima-kembali', $transaksi->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('Proses penerimaan buku kembali?')">
                        <i class="fas fa-check-circle"></i> Terima Kembali
                    </button>
                </form>
            @endif
            <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('transaksi.hapus', $transaksi->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus transaksi ini?')">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <!-- Info Siswa -->
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5 class="mb-0"><i class="fas fa-user-graduate"></i> Informasi Siswa</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-1">Nama Siswa</p>
                    <p class="fw-bold mb-3">{{ $transaksi->user->name }}</p>

                    <p class="text-muted mb-1">Nomor Induk</p>
                    <p class="fw-bold mb-3">{{ $transaksi->user->no_induk }}</p>

                    @if($transaksi->user->kelas)
                    <p class="text-muted mb-1">Kelas</p>
                    <p class="fw-bold mb-3">{{ $transaksi->user->kelas }}</p>
                    @endif

                    @if($transaksi->user->no_telepon)
                    <p class="text-muted mb-1">Nomor Telepon</p>
                    <p class="fw-bold">{{ $transaksi->user->no_telepon }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Info Buku -->
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5 class="mb-0"><i class="fas fa-book"></i> Informasi Buku</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-1">Judul Buku</p>
                    <p class="fw-bold mb-3">{{ $transaksi->buku->judul }}</p>

                    <p class="text-muted mb-1">Pengarang</p>
                    <p class="fw-bold mb-3">{{ $transaksi->buku->pengarang }}</p>

                    <p class="text-muted mb-1">ISBN</p>
                    <p class="font-monospace fw-bold">{{ $transaksi->buku->isbn }}</p>

                    <p class="text-muted mb-1">Kategori</p>
                    <p><span class="badge bg-info">{{ $transaksi->buku->kategori->nama }}</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tanggal & Status -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h5 class="mb-0"><i class="fas fa-hourglass-end"></i> Informasi Peminjaman</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <p class="text-muted mb-1">Tanggal Pinjam</p>
                            <p class="fw-bold">{{ $transaksi->tanggal_pinjam->format('d M Y') }}</p>
                            <small class="text-muted">{{ $transaksi->tanggal_pinjam->format('H:i') }}</small>
                        </div>

                        <div class="col-md-3">
                            <p class="text-muted mb-1">Tgl. Kembali Rencana</p>
                            <p class="fw-bold">{{ $transaksi->tanggal_kembali_rencanakan->format('d M Y') }}</p>
                            @php
                                $hariTersisa = now()->diffInDays($transaksi->tanggal_kembali_rencanakan, false);
                            @endphp
                            @if($transaksi->status === 'dipinjam')
                                @if($hariTersisa > 0)
                                    <small class="text-success"><i class="fas fa-check"></i> {{ $hariTersisa }} hari lagi</small>
                                @elseif($hariTersisa === 0)
                                    <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Hari ini</small>
                                @else
                                    <small class="text-danger"><i class="fas fa-exclamation-circle"></i> {{ abs($hariTersisa) }} hari terlewat</small>
                                @endif
                            @endif
                        </div>

                        <div class="col-md-3">
                            <p class="text-muted mb-1">Tgl. Kembali Aktual</p>
                            @if($transaksi->tanggal_kembali_aktual)
                                <p class="fw-bold">{{ $transaksi->tanggal_kembali_aktual->format('d M Y') }}</p>
                                <small class="text-muted">{{ $transaksi->tanggal_kembali_aktual->format('H:i') }}</small>
                            @else
                                <p class="text-muted">-</p>
                            @endif
                        </div>

                        <div class="col-md-3">
                            <p class="text-muted mb-1">Durasi Peminjaman</p>
                            <p class="fw-bold">
                                @if($transaksi->durasi_peminjaman_hari)
                                    {{ $transaksi->durasi_peminjaman_hari }} Hari
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Status Peminjaman</p>
                            @if($transaksi->status === 'dipinjam')
                                <p><span class="badge badge-dipinjam" style="font-size: 1rem; padding: 0.5rem 1rem;"><i class="fas fa-hourglass-end"></i> Sedang Dipinjam</span></p>
                            @elseif($transaksi->status === 'menunggu_persetujuan')
                                <p><span class="badge bg-warning text-dark" style="font-size: 1rem; padding: 0.5rem 1rem;"><i class="fas fa-clock"></i> Menunggu Persetujuan</span></p>
                            @elseif($transaksi->status === 'dikembalikan')
                                <p><span class="badge badge-dikembalikan" style="font-size: 1rem; padding: 0.5rem 1rem;"><i class="fas fa-check"></i> Sudah Dikembalikan</span></p>
                            @else
                                <p><span class="badge badge-hilang" style="font-size: 1rem; padding: 0.5rem 1rem;"><i class="fas fa-exclamation-circle"></i> Hilang</span></p>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <p class="text-muted mb-1">Denda Terkini</p>
                            @php
                                $dendaTerkini = $transaksi->denda_terkini ?? $transaksi->denda;
                                $hariTerlambat = $transaksi->hari_terlambat ?? 0;
                            @endphp
                            @if($dendaTerkini > 0)
                                <p class="fw-bold text-danger"><i class="fas fa-money-bill"></i> Rp {{ number_format($dendaTerkini) }}</p>
                                <small class="text-muted">{{ $hariTerlambat }} hari terlambat × Rp 5.000</small>
                            @else
                                <p class="text-success"><i class="fas fa-check"></i> Tidak ada denda</p>
                            @endif
                        </div>
                    </div>

                    @if($transaksi->catatan)
                    <div class="mt-3 pt-3" style="border-top: 1px solid #eee;">
                        <p class="text-muted mb-1">Catatan</p>
                        <p>{{ $transaksi->catatan }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
