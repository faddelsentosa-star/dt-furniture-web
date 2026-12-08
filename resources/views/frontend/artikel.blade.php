@extends('layouts.frontend')

@section('title', 'Artikel & Berita — ' . ($profil->nama_perusahaan ?? 'DT Furniture'))

@push('styles')
<style>
    .article-img-box {
        height: 210px;
        background-color: #f3ede4;
        overflow: hidden;
    }
    .article-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .card-furniture:hover .article-img-box img {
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
                <li class="breadcrumb-item active" aria-current="page">Artikel &amp; Berita</li>
            </ol>
        </nav>
        <h1 class="font-serif-brand display-5 fw-bold mb-2">Artikel, Tips &amp; Inspirasi</h1>
        <p class="text-white-50 mb-0">Panduan memilih material kayu, merawat furniture, serta tren desain interior terkini.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        {{-- Filter & Pencarian Real-Time via REST API /api/artikel --}}
        <div class="card border rounded-4 shadow-sm mb-4">
            <div class="card-body p-3 p-md-4">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-md-7">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input
                                type="text"
                                id="artikelSearch"
                                class="form-control"
                                placeholder="Cari judul atau topik artikel..."
                                value="{{ request('search') }}"
                            >
                        </div>
                    </div>
                    <div class="col-12 col-md-5 d-flex justify-content-between justify-content-md-end align-items-center gap-2">
                        <span class="small text-muted">Menampilkan <strong id="artikelCount">{{ $artikels->count() }}</strong> artikel</span>
                        <button type="button" id="artikelResetBtn" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Reset</button>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                    @php $activeKat = request('kategori', 'all'); @endphp
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-pill filter-artikel-kategori {{ $activeKat === 'all' || $activeKat === '' ? 'active' : '' }}" data-kategori="all">Semua</button>
                    @foreach($kategoriList as $kat)
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-pill filter-artikel-kategori {{ $activeKat === $kat ? 'active' : '' }}" data-kategori="{{ $kat }}">{{ $kat }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <div id="artikelLoading" class="text-center py-4 d-none">
            <div class="spinner-border text-warning" role="status"></div>
            <div class="small text-muted mt-2">Memuat artikel...</div>
        </div>

        <div class="row g-4" id="artikelGrid">
            @forelse($artikels as $artikel)
                <div class="col-md-6 col-lg-4">
                    <article class="card card-furniture h-100">
                        <div class="article-img-box">
                            @if($artikel->thumbnail)
                                <img src="{{ asset($artikel->thumbnail) }}" alt="{{ $artikel->judul }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                    <i class="bi bi-newspaper fs-1"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                                <span class="badge badge-category rounded-pill px-2 py-1">{{ $artikel->kategori }}</span>
                                <span><i class="bi bi-calendar3 me-1"></i>{{ $artikel->tanggal_publikasi?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h5 class="fw-bold mb-2">
                                <a href="{{ route('artikel.show', $artikel->slug) }}" class="text-decoration-none text-dark">{{ $artikel->judul }}</a>
                            </h5>
                            <p class="text-muted small flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit(strip_tags($artikel->konten), 120) }}</p>
                            <a href="{{ route('artikel.show', $artikel->slug) }}" class="text-decoration-none fw-semibold text-gold small">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5 rounded-4">
                        <i class="bi bi-newspaper fs-1 text-muted d-block mb-2"></i>
                        Belum ada artikel yang dipublikasikan.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('artikelSearch');
    const kategoriButtons = document.querySelectorAll('.filter-artikel-kategori');
    const resetBtn = document.getElementById('artikelResetBtn');
    const grid = document.getElementById('artikelGrid');
    const countEl = document.getElementById('artikelCount');
    const loadingEl = document.getElementById('artikelLoading');

    let activeKategori = '{{ request('kategori', 'all') }}' || 'all';
    let debounceTimer = null;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function renderArtikelList(items) {
        countEl.textContent = items.length;

        if (!items.length) {
            grid.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5 rounded-4">
                        <i class="bi bi-newspaper fs-1 text-muted d-block mb-2"></i>
                        Tidak ada artikel yang sesuai dengan kata kunci atau kategori tersebut.
                    </div>
                </div>
            `;
            return;
        }

        grid.innerHTML = items.map(item => {
            const imgHtml = item.thumbnail_url
                ? `<img src="${escapeHtml(item.thumbnail_url)}" alt="${escapeHtml(item.judul)}">`
                : `<div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-newspaper fs-1"></i></div>`;

            return `
                <div class="col-md-6 col-lg-4">
                    <article class="card card-furniture h-100">
                        <div class="article-img-box">${imgHtml}</div>
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                                <span class="badge badge-category rounded-pill px-2 py-1">${escapeHtml(item.kategori)}</span>
                                <span><i class="bi bi-calendar3 me-1"></i>${escapeHtml(item.tanggal_format ?? '')}</span>
                            </div>
                            <h5 class="fw-bold mb-2">
                                <a href="${escapeHtml(item.detail_url)}" class="text-decoration-none text-dark">${escapeHtml(item.judul)}</a>
                            </h5>
                            <p class="text-muted small flex-grow-1 mb-3">${escapeHtml(item.ringkasan ?? '')}</p>
                            <a href="${escapeHtml(item.detail_url)}" class="text-decoration-none fw-semibold text-gold small">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                </div>
            `;
        }).join('');
    }

    async function fetchArtikel() {
        const params = new URLSearchParams();
        const searchVal = searchInput.value.trim();

        if (searchVal) params.set('search', searchVal);
        if (activeKategori && activeKategori !== 'all') params.set('kategori', activeKategori);

        loadingEl.classList.remove('d-none');

        try {
            const response = await fetch('/api/artikel?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            const payload = await response.json();
            if (payload.success && Array.isArray(payload.data)) {
                renderArtikelList(payload.data);
            }
        } catch (err) {
            console.error('Gagal memuat API artikel:', err);
        } finally {
            loadingEl.classList.add('d-none');
        }
    }

    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchArtikel, 250);
    });

    kategoriButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            kategoriButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeKategori = btn.getAttribute('data-kategori');
            fetchArtikel();
        });
    });

    resetBtn.addEventListener('click', () => {
        searchInput.value = '';
        activeKategori = 'all';
        kategoriButtons.forEach(b => b.classList.remove('active'));
        document.querySelector('.filter-artikel-kategori[data-kategori="all"]')?.classList.add('active');
        fetchArtikel();
    });
});
</script>
@endpush
