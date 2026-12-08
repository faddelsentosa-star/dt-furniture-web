@extends('layouts.frontend')

@section('title', 'Galeri Proyek — ' . ($profil->nama_perusahaan ?? 'DT Furniture'))

@push('styles')
<style>
    .gallery-img-box {
        height: 240px;
        background-color: #f3ede4;
        overflow: hidden;
        cursor: pointer;
    }
    .gallery-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .card-furniture:hover .gallery-img-box img {
        transform: scale(1.04);
    }
</style>
@endpush

@section('content')
<section class="page-hero-dt">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Galeri</li>
            </ol>
        </nav>
        <h1 class="font-serif-brand display-5 fw-bold mb-2">Galeri Proyek &amp; Portofolio</h1>
        <p class="text-white-50 mb-0">Dokumentasi pemasangan furniture dan pengerjaan interior oleh tim {{ $profil->nama_perusahaan ?? 'DT Furniture' }}.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        {{-- Search Bar terhubung ke REST API /api/galeri --}}
        <div class="card border rounded-4 shadow-sm mb-4">
            <div class="card-body p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="input-group w-100" style="max-width: 480px;">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="galeriSearch" class="form-control" placeholder="Cari proyek atau lokasi galeri..." value="{{ request('search') }}">
                    <button type="button" id="galeriResetBtn" class="btn btn-outline-secondary">Reset</button>
                </div>
                <div class="small text-muted">
                    Menampilkan <strong id="galeriCount">{{ $galeris->count() }}</strong> dokumentasi proyek
                </div>
            </div>
        </div>

        <div id="galeriLoading" class="text-center py-4 d-none">
            <div class="spinner-border text-warning" role="status"></div>
            <div class="small text-muted mt-2">Memuat galeri proyek...</div>
        </div>

        <div class="row g-4" id="galeriGrid">
            @forelse($galeris as $item)
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-furniture h-100">
                        <div
                            class="gallery-img-box btn-gallery-preview"
                            data-bs-toggle="modal"
                            data-bs-target="#galleryModal"
                            data-judul="{{ $item->judul }}"
                            data-keterangan="{{ $item->keterangan }}"
                            data-foto="{{ asset($item->foto) }}"
                        >
                            <img src="{{ asset($item->foto) }}" alt="{{ $item->judul }}">
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-1">{{ $item->judul }}</h6>
                            @if($item->keterangan)
                                <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::limit($item->keterangan, 90) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5 rounded-4">
                        <i class="bi bi-images fs-1 text-muted d-block mb-2"></i>
                        Belum ada foto galeri proyek.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Modal Lightbox --}}
<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 overflow-hidden">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="galleryModalTitle">Detail Galeri</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <img id="galleryModalImg" src="" alt="Preview Galeri" class="w-100 object-fit-cover" style="max-height: 480px;">
                <div class="p-4">
                    <p id="galleryModalCaption" class="text-secondary mb-0"></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('galeriSearch');
    const resetBtn = document.getElementById('galeriResetBtn');
    const grid = document.getElementById('galeriGrid');
    const countEl = document.getElementById('galeriCount');
    const loadingEl = document.getElementById('galeriLoading');

    let debounceTimer = null;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function truncateText(text, limit = 90) {
        if (!text) return '';
        return text.length > limit ? text.slice(0, limit) + '...' : text;
    }

    // Event delegation untuk lightbox modal (bekerja untuk SSR dan hasil API)
    grid.addEventListener('click', function (e) {
        const trigger = e.target.closest('.btn-gallery-preview');
        if (!trigger) return;

        document.getElementById('galleryModalTitle').textContent = trigger.getAttribute('data-judul') || 'Detail Galeri';
        document.getElementById('galleryModalImg').src = trigger.getAttribute('data-foto') || '';
        document.getElementById('galleryModalCaption').textContent = trigger.getAttribute('data-keterangan') || '';
    });

    function renderGaleri(items) {
        countEl.textContent = items.length;

        if (!items.length) {
            grid.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5 rounded-4">
                        <i class="bi bi-images fs-1 text-muted d-block mb-2"></i>
                        Tidak ada dokumentasi galeri yang sesuai dengan pencarian.
                    </div>
                </div>
            `;
            return;
        }

        grid.innerHTML = items.map(item => `
            <div class="col-sm-6 col-lg-3">
                <div class="card card-furniture h-100">
                    <div
                        class="gallery-img-box btn-gallery-preview"
                        data-bs-toggle="modal"
                        data-bs-target="#galleryModal"
                        data-judul="${escapeHtml(item.judul)}"
                        data-keterangan="${escapeHtml(item.keterangan ?? '')}"
                        data-foto="${escapeHtml(item.foto_url ?? '')}"
                    >
                        <img src="${escapeHtml(item.foto_url ?? '')}" alt="${escapeHtml(item.judul)}">
                    </div>
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-1">${escapeHtml(item.judul)}</h6>
                        ${item.keterangan ? `<p class="text-muted small mb-0">${escapeHtml(truncateText(item.keterangan, 90))}</p>` : ''}
                    </div>
                </div>
            </div>
        `).join('');
    }

    async function fetchGaleri() {
        const params = new URLSearchParams();
        const searchVal = searchInput.value.trim();
        if (searchVal) params.set('search', searchVal);

        loadingEl.classList.remove('d-none');

        try {
            const response = await fetch('/api/galeri?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            const payload = await response.json();
            if (payload.success && Array.isArray(payload.data)) {
                renderGaleri(payload.data);
            }
        } catch (err) {
            console.error('Gagal memuat API galeri:', err);
        } finally {
            loadingEl.classList.add('d-none');
        }
    }

    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchGaleri, 250);
    });

    resetBtn.addEventListener('click', () => {
        searchInput.value = '';
        fetchGaleri();
    });
});
</script>
@endpush
