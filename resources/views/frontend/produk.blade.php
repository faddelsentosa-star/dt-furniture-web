@extends('layouts.frontend')

@section('title', 'Katalog Produk — ' . ($profil->nama_perusahaan ?? 'DT Furniture'))

@push('styles')
<style>
    .product-img-box {
        height: 230px;
        background-color: #f3ede4;
        overflow: hidden;
    }
    .product-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .card-furniture:hover .product-img-box img {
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
                <li class="breadcrumb-item active" aria-current="page">Produk &amp; Layanan</li>
            </ol>
        </nav>
        <h1 class="font-serif-brand display-5 fw-bold mb-2">Katalog Produk Furniture</h1>
        <p class="text-white-50 mb-0">Temukan koleksi sofa, meja, lemari, kursi, tempat tidur, hingga layanan custom interior terbaik kami.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        {{-- Filter & Pencarian Real-Time via REST API --}}
        <div class="card border rounded-4 shadow-sm mb-4">
            <div class="card-body p-3 p-md-4">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input
                                type="text"
                                id="produkSearch"
                                class="form-control"
                                placeholder="Cari nama produk atau deskripsi..."
                                value="{{ request('search') }}"
                            >
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <select id="produkStatus" class="form-select">
                            <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Tersedia</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Pre-Order</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-between justify-content-lg-end align-items-center gap-2">
                        <span class="small text-muted">Menampilkan <strong id="produkCount">{{ $produks->count() }}</strong> produk</span>
                        <button type="button" id="produkResetBtn" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Reset</button>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top" id="produkKategoriGroup">
                    @php $activeKat = request('kategori', 'all'); @endphp
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-pill filter-kategori {{ $activeKat === 'all' || $activeKat === '' ? 'active' : '' }}" data-kategori="all">Semua</button>
                    @foreach($kategoriList as $kat)
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-pill filter-kategori {{ $activeKat === $kat ? 'active' : '' }}" data-kategori="{{ $kat }}">{{ $kat }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <div id="produkLoading" class="text-center py-4 d-none">
            <div class="spinner-border text-warning" role="status">
                <span class="visually-hidden">Memuat produk...</span>
            </div>
            <div class="small text-muted mt-2">Memuat katalog produk...</div>
        </div>

        <div class="row g-4" id="produkGrid">
            @forelse($produks as $produk)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-furniture h-100">
                        <div class="product-img-box position-relative">
                            @if($produk->foto)
                                <img src="{{ asset($produk->foto) }}" alt="{{ $produk->nama_produk }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            @endif
                            <span class="badge badge-category position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">{{ $produk->kategori }}</span>
                            @if($produk->status_tersedia)
                                <span class="badge text-bg-success position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill">Tersedia</span>
                            @else
                                <span class="badge text-bg-secondary position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill">Pre-Order</span>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="fw-bold mb-2">
                                <a href="{{ route('produk.show', $produk->id) }}" class="text-decoration-none text-dark">{{ $produk->nama_produk }}</a>
                            </h5>
                            <p class="text-muted small flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 110) }}</p>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
                                <div>
                                    <small class="text-muted d-block">Harga</small>
                                    <span class="fs-5 fw-bold text-gold text-nowrap">{{ $produk->harga_format }}</span>
                                </div>
                                <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 text-nowrap">
                                    Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5 rounded-4">
                        <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                        Produk tidak ditemukan.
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
    const searchInput = document.getElementById('produkSearch');
    const statusSelect = document.getElementById('produkStatus');
    const kategoriButtons = document.querySelectorAll('.filter-kategori');
    const resetBtn = document.getElementById('produkResetBtn');
    const grid = document.getElementById('produkGrid');
    const countEl = document.getElementById('produkCount');
    const loadingEl = document.getElementById('produkLoading');

    let activeKategori = '{{ request('kategori', 'all') }}' || 'all';
    let debounceTimer = null;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function truncateText(text, limit = 110) {
        if (!text) return '';
        return text.length > limit ? text.slice(0, limit) + '...' : text;
    }

    function renderProdukList(items) {
        countEl.textContent = items.length;

        if (!items.length) {
            grid.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5 rounded-4">
                        <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                        Tidak ada produk yang sesuai dengan filter pencarian.
                    </div>
                </div>
            `;
            return;
        }

        grid.innerHTML = items.map(item => {
            const imgHtml = item.foto_url
                ? `<img src="${escapeHtml(item.foto_url)}" alt="${escapeHtml(item.nama_produk)}">`
                : `<div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image fs-1"></i></div>`;

            const statusBadge = item.status_tersedia
                ? `<span class="badge text-bg-success position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill">Tersedia</span>`
                : `<span class="badge text-bg-secondary position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill">Pre-Order</span>`;

            return `
                <div class="col-md-6 col-lg-4">
                    <div class="card card-furniture h-100">
                        <div class="product-img-box position-relative">
                            ${imgHtml}
                            <span class="badge badge-category position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">${escapeHtml(item.kategori)}</span>
                            ${statusBadge}
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="fw-bold mb-2">
                                <a href="${escapeHtml(item.detail_url)}" class="text-decoration-none text-dark">${escapeHtml(item.nama_produk)}</a>
                            </h5>
                            <p class="text-muted small flex-grow-1 mb-3">${escapeHtml(truncateText(item.deskripsi, 110))}</p>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
                                <div>
                                    <small class="text-muted d-block">Harga</small>
                                    <span class="fs-5 fw-bold text-gold text-nowrap">${escapeHtml(item.harga_format)}</span>
                                </div>
                                <a href="${escapeHtml(item.detail_url)}" class="btn btn-sm btn-outline-dark rounded-pill px-3 text-nowrap">
                                    Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    async function fetchProduk() {
        const params = new URLSearchParams();
        const searchVal = searchInput.value.trim();
        const statusVal = statusSelect.value;

        if (searchVal) params.set('search', searchVal);
        if (activeKategori && activeKategori !== 'all') params.set('kategori', activeKategori);
        if (statusVal !== '') params.set('status', statusVal);

        loadingEl.classList.remove('d-none');

        try {
            const response = await fetch('/api/produk?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            const payload = await response.json();
            if (payload.success && Array.isArray(payload.data)) {
                renderProdukList(payload.data);
            }
        } catch (err) {
            console.error('Gagal memuat API produk:', err);
        } finally {
            loadingEl.classList.add('d-none');
        }
    }

    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchProduk, 250);
    });

    statusSelect.addEventListener('change', fetchProduk);

    kategoriButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            kategoriButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeKategori = btn.getAttribute('data-kategori');
            fetchProduk();
        });
    });

    resetBtn.addEventListener('click', () => {
        searchInput.value = '';
        statusSelect.value = '';
        activeKategori = 'all';
        kategoriButtons.forEach(b => b.classList.remove('active'));
        document.querySelector('.filter-kategori[data-kategori="all"]')?.classList.add('active');
        fetchProduk();
    });
});
</script>
@endpush
