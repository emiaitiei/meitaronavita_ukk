@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="container-fluid">
    <h2 style="color: var(--teks-gelap); font-weight: 700; margin-bottom: 2rem;">
        <i class="fas fa-history" style="color: var(--biru-utama);"></i> Riwayat Peminjaman Saya
    </h2>

    <div class="row mb-3">
        <div class="col-md-3">
            <select id="filterStatus" class="form-select">
                <option value="">-- Semua Status --</option>
                <option value="dipinjam">Sedang Dipinjam</option>
                <option value="menunggu_persetujuan">Menunggu Persetujuan</option>
                <option value="dikembalikan">Sudah Dikembalikan</option>
                <option value="hilang">Hilang</option>
            </select>
        </div>
    </div>

    @if($transaksi->count() > 0)
        @foreach($transaksi as $item)
        <div class="card card-custom mb-3 transaksi-card" data-status="{{ $item->status }}">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="card-title mb-1">{{ $item->buku->judul }}</h5>
                        <p class="text-muted mb-2">
                            <i class="fas fa-user-circle"></i> {{ $item->buku->pengarang }}<br>
                            <i class="fas fa-barcode"></i> {{ $item->buku->isbn }}
                        </p>
                    </div>
                    <div class="col-md-3">
                        <p class="mb-1">
                            <small class="text-muted">Tanggal Pinjam</small><br>
                            <strong>{{ $item->tanggal_pinjam->format('d M Y') }}</strong>
                        </p>
                        <p class="mb-0">
                            <small class="text-muted">Harus Dikembalikan</small><br>
                            <strong>{{ $item->tanggal_kembali_rencanakan->format('d M Y') }}</strong>
                        </p>
                    </div>
                    <div class="col-md-3 text-end">
                        @if($item->status === 'dipinjam')
                            <span class="badge badge-dipinjam" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                                <i class="fas fa-hourglass-end"></i> Sedang Dipinjam
                            </span>
                            <div class="mt-2">
                                @if(auth()->user()->role === 'siswa')
                                    <form action="{{ route('transaksi.kembalikan', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Ajukan pengembalian buku ini?')">
                                            <i class="fas fa-undo"></i> Kembalikan Buku
                                        </button>
                                    </form>
                                @elseif(in_array(auth()->user()->role, ['admin', 'superadmin', 'petugas']))
                                    <form action="{{ route('transaksi.terima-kembali', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Tandai buku ini sudah dikembalikan ke perpustakaan?')">
                                            <i class="fas fa-check"></i> Tandai Dikembalikan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @elseif($item->status === 'menunggu_persetujuan')
                            <span class="badge bg-warning text-dark" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                                <i class="fas fa-clock"></i> Menunggu Persetujuan
                            </span>
                            <div class="mt-2">
                                @if(in_array(auth()->user()->role, ['admin', 'superadmin', 'petugas']))
                                    <form action="{{ route('transaksi.terima-kembali', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setuju dan terima buku ini dikembalikan?')">
                                            <i class="fas fa-check"></i> Setuju & Terima
                                        </button>
                                    </form>
                                @else
                                    <small class="text-muted">Menunggu persetujuan petugas</small>
                                @endif
                            </div>
                        @elseif($item->status === 'dikembalikan')
                            <span class="badge badge-dikembalikan" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                                <i class="fas fa-check"></i> Sudah Dikembalikan
                            </span>
                            <p class="text-muted mt-2 mb-0">
                                <small>Dikembalikan: {{ $item->tanggal_kembali_aktual->format('d M Y') }}</small>
                            </p>
                        @else
                            <span class="badge badge-hilang" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                                <i class="fas fa-exclamation-circle"></i> Hilang
                            </span>
                        @endif

                        @php
                            $dendaTerkini = $item->denda_terkini ?? $item->denda;
                            $hariTerlambat = $item->hari_terlambat ?? 0;
                        @endphp
                        @if($dendaTerkini > 0)
                            <p class="mt-2 mb-0">
                                <strong class="text-danger">Denda: Rp {{ number_format($dendaTerkini) }}</strong><br>
                                <small class="text-muted">{{ $hariTerlambat }} hari terlambat</small>
                            </p>
                        @endif
                    </div>
                </div>

                @if($item->catatan)
                <div class="mt-2 pt-2" style="border-top: 1px solid #eee;">
                    <small class="text-muted">Catatan: {{ $item->catatan }}</small>
                </div>
                @endif
            </div>
        </div>
        @endforeach

        @if($transaksi->hasPages())
        <nav>
            {{ $transaksi->links() }}
        </nav>
        @endif
    @else
        <div class="card card-custom">
            <div class="card-body py-5 text-center">
                <i class="fas fa-folder-open" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">Anda belum pernah meminjam buku</p>
                <a href="{{ route('buku.katalog') }}" class="btn btn-biru mt-2">
                    <i class="fas fa-book"></i> Jelajahi Katalog Buku
                </a>
            </div>
        </div>
    @endif
</div>

@section('scripts')
<script>
document.getElementById('filterStatus')?.addEventListener('change', function(e) {
    const status = e.target.value;
    const cards = document.querySelectorAll('.transaksi-card');
    
    cards.forEach(card => {
        if (status === '') {
            card.style.display = '';
        } else {
            card.style.display = card.dataset.status === status ? '' : 'none';
        }
    });
});
</script>
@endsection
@endsection
