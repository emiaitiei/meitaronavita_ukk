@extends('layouts.app')

@section('title', 'Transaksi Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: var(--teks-gelap); font-weight: 700;">
            <i class="fas fa-exchange-alt" style="color: var(--biru-utama);"></i> Transaksi Peminjaman
        </h2>
        <a href="{{ route('transaksi.buat') }}" class="btn btn-biru">
            <i class="fas fa-plus"></i> Buat Transaksi
        </a>
    </div>

    <!-- Filter -->
    <div class="row mb-3">
        <div class="col-md-3">
            <select id="filterStatus" class="form-select">
                <option value="">-- Semua Status --</option>
                <option value="dipinjam">Dipinjam</option>
                <option value="menunggu_persetujuan">Menunggu Persetujuan</option>
                <option value="dikembalikan">Dikembalikan</option>
                <option value="hilang">Hilang</option>
            </select>
        </div>
    </div>

    <div class="card card-custom">
        <div class="table-responsive">
            <table class="table table-custom mb-0" id="transaksiTable">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Buku</th>
                        <th>Tgl. Pinjam</th>
                        <th>Tgl. Kembali Rencana</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($transaksi->count() > 0)
                        @foreach($transaksi as $item)
                    <tr>
                            <td>
                                <strong>{{ $item->user->name }}</strong>
                                <br><small class="text-muted">{{ $item->user->no_induk }}</small>
                            </td>
                            <td>
                                <strong>{{ $item->buku->judul }}</strong>
                                <br><small class="text-muted">{{ $item->buku->pengarang }}</small>
                            </td>
                            <td>{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                            <td>{{ $item->tanggal_kembali_rencanakan->format('d M Y') }}</td>
                            <td>
                                @if($item->status === 'dipinjam')
                                    <span class="badge badge-status badge-dipinjam">
                                        <i class="fas fa-hourglass-end"></i> Dipinjam
                                    </span>
                                @elseif($item->status === 'menunggu_persetujuan')
                                    <span class="badge badge-status bg-warning text-dark">
                                        <i class="fas fa-clock"></i> Menunggu Persetujuan
                                    </span>
                                @elseif($item->status === 'dikembalikan')
                                    <span class="badge badge-status badge-dikembalikan">
                                        <i class="fas fa-check"></i> Dikembalikan
                                    </span>
                                @elseif($item->status === 'hilang')
                                    <span class="badge badge-status badge-hilang">
                                        <i class="fas fa-exclamation"></i> Hilang
                                    </span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $dendaAktuall = $item->denda_terkini ?? $item->denda;
                                    $hariTerlambat = $item->hari_terlambat ?? 0;
                                @endphp
                                @if($dendaAktuall > 0)
                                    <span class="badge bg-danger">Rp {{ number_format($dendaAktuall) }}</span>
                                    <br><small class="text-muted">{{ $hariTerlambat }} hari terlambat</small>
                                @else
                                    <span class="badge bg-success">-</span>
                                @endif
                            </td>
                            <td>
                                @if(in_array($item->status, ['dipinjam', 'menunggu_persetujuan']) && in_array(auth()->user()->role, ['admin', 'superadmin', 'petugas']))
                                    <form action="{{ route('transaksi.terima-kembali', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Proses penerimaan buku kembali?')" title="Terima Kembali Buku">
                                            <i class="fas fa-check-circle"></i> Terima
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('transaksi.detail', $item->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('transaksi.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('transaksi.hapus', $item->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    @else
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-inbox" style="font-size: 2rem; color: #ccc;"></i>
                            <p class="text-muted mt-2">Belum ada transaksi</p>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    @if($transaksi->hasPages())
    <nav>
        {{ $transaksi->links() }}
    </nav>
    @endif
</div>

@section('scripts')
<script>
document.getElementById('filterStatus')?.addEventListener('change', function(e) {
    const status = e.target.value;
    const rows = document.querySelectorAll('#transaksiTable tbody tr');
    
    rows.forEach(row => {
        if (status === '') {
            row.style.display = '';
        } else {
            const rowStatus = row.textContent.toLowerCase();
            row.style.display = rowStatus.includes(status) ? '' : 'none';
        }
    });
});
</script>
@endsection
@endsection
