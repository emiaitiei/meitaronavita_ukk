@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('styles')
<style>
    /* Pagination - Smaller Size */
    .pagination {
        margin: 0;
        gap: 2px;
    }
    
    .pagination .page-item .page-link {
        padding: 0.2rem 0.4rem;
        font-size: 0.7rem;
        min-width: 25px;
        line-height: 1;
        border-radius: 4px;
    }
    
    /* Smaller SVG icons */
    .pagination svg {
        width: 10px !important;
        height: 10px !important;
    }
    
    .pagination .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .pagination-wrapper {
        padding: 0.5rem !important;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header Katalog -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 style="color: var(--teks-gelap); font-weight: 700; margin-bottom: 0.5rem;">
                <i class="fas fa-book-open" style="color: var(--biru-utama);"></i> Katalog Buku
            </h2>
            <p class="text-muted">Jelajahi koleksi buku perpustakaan kami. Pilih buku dan pinjam sekarang!</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="stat-box" style="background: linear-gradient(135deg, var(--biru-utama) 0%, var(--biru-terang) 100%); display: inline-block;">
                <div style="color: white; font-size: 1.5rem; font-weight: 700;">{{ $bukus->total() }}</div>
                <div style="color: rgba(255,255,255,0.9); font-size: 0.9rem;">Total Buku</div>
            </div>
        </div>
    </div>

    <!-- Search dan Filter -->
    <div class="card card-custom mb-4">
        <div class="card-body" style="padding: 1.5rem;">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text" style="background: white; border-color: #ddd;">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control" placeholder="Cari judul, pengarang, atau ISBN...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="filterKategori" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->nama }}">{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="filterStatus" class="form-select">
                        <option value="">-- Status Stok --</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Buku Grid -->
    <div class="row" id="bukuContainer">
        @if($bukus->count() > 0)
            @foreach($bukus as $buku)
            <div class="col-md-6 col-lg-4 mb-4 buku-item" data-kategori="{{ $buku->kategori->nama }}" data-status="{{ $buku->stok > 0 ? 'Tersedia' : 'Habis' }}">
                <div class="card card-custom" style="height: 100%; display: flex; flex-direction: column; overflow: hidden; transition: all 0.3s ease;">
                    <!-- Cover Buku -->
                    <div style="position: relative; height: 250px; background: linear-gradient(135deg, var(--biru-utama), var(--biru-terang)); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        @if($buku->cover)
                            <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div style="text-align: center; color: white;">
                                <i class="fas fa-book" style="font-size: 4rem; opacity: 0.8;"></i>
                                <p style="margin-top: 1rem; font-weight: 600;">{{ $buku->judul }}</p>
                            </div>
                        @endif
                        
                        <!-- Status Badge -->
                        <div style="position: absolute; top: 10px; right: 10px;">
                            @if($buku->stok > 0)
                                <span class="badge bg-success" style="padding: 0.5rem 0.8rem; font-size: 0.85rem;">
                                    <i class="fas fa-check-circle"></i> Tersedia
                                </span>
                            @else
                                <span class="badge bg-danger" style="padding: 0.5rem 0.8rem; font-size: 0.85rem;">
                                    <i class="fas fa-times-circle"></i> Habis
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="card-body" style="flex: 1; display: flex; flex-direction: column;">
                        <!-- Judul -->
                        <h5 class="card-title" style="font-weight: 700; color: var(--teks-gelap); margin-bottom: 0.5rem; line-height: 1.4;">
                            {{ $buku->judul }}
                        </h5>
                        
                        <!-- Pengarang & Penerbit -->
                        <p class="text-muted mb-2" style="font-size: 0.9rem;">
                            <small><strong>{{ $buku->pengarang }}</strong></small><br>
                            <small style="opacity: 0.8;">{{ $buku->penerbit }}</small>
                        </p>
                        
                        <!-- Kategori & Tahun -->
                        <div class="mb-3">
                            <span class="badge" style="background: linear-gradient(135deg, var(--biru-utama), var(--biru-terang)); color: white;">
                                {{ $buku->kategori->nama }}
                            </span>
                            @if($buku->tahun_terbit)
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-calendar"></i> {{ $buku->tahun_terbit }}
                                </span>
                            @endif
                        </div>

                        <!-- ISBN & Deskripsi -->
                        <p class="text-muted mb-2" style="font-size: 0.85rem;">
                            <i class="fas fa-barcode"></i> {{ $buku->isbn }}
                        </p>

                        @if($buku->deskripsi)
                            <p class="small mb-auto" style="color: #666; line-height: 1.5;">
                                {{ Str::limit($buku->deskripsi, 100) }}
                            </p>
                        @endif

                        <!-- Stok Info -->
                        <div class="mt-3 pt-3" style="border-top: 1px solid #eee;">
                            <div class="d-flex justify-content-between align-items-center">
                                @if($buku->stok > 0)
                                    <small class="text-muted">
                                        <i class="fas fa-box"></i> Stok: <strong>{{ $buku->stok }}</strong>
                                    </small>
                                @else
                                    <small class="text-danger">
                                        <i class="fas fa-exclamation-circle"></i> Stok Habis
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Footer Button -->
                    <div class="card-footer" style="background: transparent; padding: 1rem; border-top: 1px solid #eee;">
                        @if($buku->stok > 0)
                            <button class="btn btn-biru w-100 btn-sm" onclick="pinjamBuku({{ $buku->id }}, '{{ addslashes($buku->judul) }}', '{{ route('buku.pinjam', $buku->id) }}')">
                                <i class="fas fa-bookmark"></i> Pinjam Buku
                            </button>
                        @else
                            <button class="btn btn-secondary w-100 btn-sm" disabled>
                                <i class="fas fa-lock"></i> Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-body py-5 text-center">
                        <i class="fas fa-search" style="font-size: 3rem; color: #ccc;"></i>
                        <h5 class="text-muted mt-3">Tidak ada buku yang ditemukan</h5>
                        <p class="text-muted small">Coba ubah filter atau cari dengan kata kunci lain</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Pagination -->
    @if($bukus->hasPages())
    <nav class="mt-4 d-flex justify-content-center">
        <div class="pagination-wrapper" style="background: white; padding: 0.5rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            {{ $bukus->links() }}
        </div>
    </nav>
    @endif
</div>

<!-- Modal Pinjam -->
<div class="modal fade" id="pinjamModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-top: 4px solid var(--biru-utama);">
            <div class="modal-header" style="background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%); border-bottom: 1px solid #eee;">
                <h5 class="modal-title" style="font-weight: 700; color: var(--teks-gelap);">
                    <i class="fas fa-bookmark" style="color: var(--biru-utama);"></i> Form Peminjaman Buku
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="pinjamForm" action="" method="POST">
                @csrf
                <div class="modal-body" style="padding: 2rem;">
                    <input type="hidden" id="bukuId" name="buku_id">
                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                    
                    <!-- Judul Buku Info -->
                    <div class="alert alert-info" style="border: none; background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border-left: 4px solid var(--biru-utama);">
                        <p style="margin-bottom: 0; font-weight: 600; color: var(--teks-gelap);">
                            <i class="fas fa-book"></i> <span id="judul-buku"></span>
                        </p>
                    </div>

                    <!-- Durasi Peminjaman -->
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: var(--teks-gelap);">
                            <i class="fas fa-calendar"></i> Durasi Peminjaman <span style="color: red;">*</span>
                        </label>
                        <div class="input-group" style="border-radius: 8px; overflow: hidden;">
                            <input type="number" id="durasi" name="durasi_peminjaman_hari" class="form-control" min="1" max="30" value="7" required style="border-radius: 8px 0 0 8px;">
                            <span class="input-group-text" style="background: var(--biru-utama); color: white; border-radius: 0 8px 8px 0; font-weight: 600;">Hari</span>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Durasi peminjaman hingga 30 hari
                        </small>
                    </div>

                    <!-- Catatan -->
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: var(--teks-gelap);">
                            <i class="fas fa-sticky-note"></i> Catatan Tambahan
                        </label>
                        <textarea class="form-control" name="catatan" rows="3" placeholder="Tulis catatan khusus jika ada (opsional)" style="border-radius: 8px; border-color: #ddd;"></textarea>
                        <small class="text-muted">
                            Opsional - Bisa ditinggalkan kosong
                        </small>
                    </div>

                    <!-- Info Penting -->
                    <div class="alert alert-warning" style="border: none; background: linear-gradient(135deg, #fffde7 0%, #fff9c4 100%); border-left: 4px solid #fbc02d;">
                        <small style="color: #856404;">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Catatan Penting:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Pastikan Anda sudah siap untuk meminjam buku ini</li>
                                <li>Jangan lupa kembalikan buku tepat waktu</li>
                                <li>Jika terlambat, ada denda Rp 5.000 per hari</li>
                            </ul>
                        </small>
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8f9fa; border-top: 1px solid #eee;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-biru">
                        <i class="fas fa-check"></i> Pinjam Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Render initial books from server
    function renderBuku() {
        const search = document.getElementById('searchInput')?.value.toLowerCase() || '';
        const kategori = document.getElementById('filterKategori')?.value || '';
        const status = document.getElementById('filterStatus')?.value || '';
        
        const items = document.querySelectorAll('.buku-item');
        let visible = 0;
        
        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            const itemKategori = item.dataset.kategori;
            const itemStatus = item.dataset.status;
            
            const matchSearch = !search || text.includes(search);
            const matchKategori = !kategori || itemKategori === kategori;
            const matchStatus = !status || itemStatus === status;
            
            if (matchSearch && matchKategori && matchStatus) {
                item.style.display = '';
                visible++;
            } else {
                item.style.display = 'none';
            }
        });
        
        // Show no results message if needed
        const container = document.getElementById('bukuContainer');
        if (visible === 0 && items.length > 0) {
            container.innerHTML += `
                <div class="col-12" id="noResults">
                    <div class="card card-custom">
                        <div class="card-body py-5 text-center">
                            <i class="fas fa-search" style="font-size: 3rem; color: #ccc;"></i>
                            <h5 class="text-muted mt-3">Tidak ada buku yang sesuai</h5>
                            <p class="text-muted small">Coba ubah filter atau cari dengan kata kunci lain</p>
                        </div>
                    </div>
                </div>
            `;
        } else if (visible > 0) {
            const noResults = document.getElementById('noResults');
            if (noResults) noResults.remove();
        }
    }

    // Event listeners
    document.getElementById('searchInput')?.addEventListener('keyup', renderBuku);
    document.getElementById('filterKategori')?.addEventListener('change', renderBuku);
    document.getElementById('filterStatus')?.addEventListener('change', renderBuku);

    // Pinjam Buku
    function pinjamBuku(bukuId, judul, actionUrl) {
        document.getElementById('bukuId').value = bukuId;
        document.getElementById('judul-buku').textContent = judul;
        document.getElementById('pinjamForm').action = actionUrl;
        new bootstrap.Modal(document.getElementById('pinjamModal')).show();
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Show all books initially
        document.querySelectorAll('.buku-item').forEach(item => {
            item.style.display = '';
        });
    });
</script>
@endsection
@endsection
