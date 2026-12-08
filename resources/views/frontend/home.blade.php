@extends('layouts.frontend')

@section('title', ($profil->nama_perusahaan ?? 'DT Furniture') . ' — Beranda')

@push('styles')
<style>
    .hero-dt {
        background: linear-gradient(125deg, #1f1a17 0%, #372920 55%, #5c4330 100%);
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .hero-dt::after {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(184, 134, 75, 0.22) 0%, transparent 70%);
        top: -120px;
        right: -80px;
        pointer-events: none;
    }
    .img-box-cover {
        height: 215px;
        background-color: #f3ede4;
        overflow: hidden;
    }
    .img-box-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .card-furniture:hover .img-box-cover img {
        transform: scale(1.04);
    }
</style>
@endpush

@section('content')
{{-- Hero Section --}}
<section class="hero-dt py-5">
    <div class="container py-lg-5 position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge rounded-pill px-3 py-2 mb-3 text-uppercase" style="background-color: rgba(184, 134, 75, 0.2); color: #f0c993; letter-spacing: 0.08em;">
                    <i class="bi bi-award me-1"></i> Pengrajin &amp; Interior Furniture Terpercaya
                </span>
                <h1 class="font-serif-brand display-4 fw-bold mb-3">
                    {{ $profil->nama_perusahaan ?? 'DT Furniture' }}
                </h1>
                <p class="lead text-white-50 mb-4">
                    {{ $profil->tagline ?? 'Menghadirkan kehangatan kayu solid berkualitas tinggi dan desain furniture modern untuk setiap ruang Anda.' }}
                </p>
                <div class="d-grid gap-2 d-sm-flex flex-sm-wrap">
                    <a href="{{ route('produk.index') }}" class="btn btn-gold btn-lg px-4 rounded-pill">
                        <i class="bi bi-grid me-2"></i>Jelajahi Katalog
                    </a>
                    <a href="{{ route('tentang') }}" class="btn btn-outline-light btn-lg px-4 rounded-pill">
                        Tentang Kami
                    </a>
                </div>
                <div class="row g-2 g-sm-3 mt-4 pt-3 border-top border-secondary-subtle">
                    <div class="col-4">
                        <div class="fs-5 fs-sm-4 fw-bold text-gold">{{ $totalProduk }}+</div>
                        <div class="small text-white-50">Varian Produk</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-5 fs-sm-4 fw-bold text-gold">{{ $totalGaleri }}+</div>
                        <div class="small text-white-50">Proyek Selesai</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-5 fs-sm-4 fw-bold text-gold">100%</div>
                        <div class="small text-white-50">Kayu Pilihan</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 rounded-4 overflow-hidden shadow-lg bg-dark text-white">
                    <div class="p-4 p-md-5 text-center" style="background: linear-gradient(160deg, #2d231d 0%, #1a1411 100%);">
                        @if(!empty($profil?->logo))
                            <img src="{{ asset($profil->logo) }}" alt="Logo {{ $profil->nama_perusahaan }}" class="img-fluid rounded-3 mb-4 bg-white p-2 object-fit-contain" style="max-height: 145px;">
                        @else
                            <div class="display-1 text-gold mb-3"><i class="bi bi-lamp"></i></div>
                        @endif
                        <h4 class="font-serif-brand mb-2">Kualitas Kayu &amp; Presisi Desain</h4>
                        <p class="small text-white-50 mb-3">
                            Konsultasikan kebutuhan sofa, meja makan, lemari, hingga custom interior hunian dan kantor Anda bersama tim kami.
                        </p>
                        <a href="{{ route('kontak') }}" class="btn btn-outline-gold btn-sm rounded-pill px-4">
                            <i class="bi bi-telephone me-1"></i> Hubungi Konsultan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Ringkasan Singkat Tentang Kami --}}
<section class="section-padding bg-white border-bottom">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="text-uppercase fw-bold small text-gold" style="letter-spacing: 0.1em;">Sekilas Perusahaan</span>
                <h2 class="font-serif-brand display-6 fw-bold mt-2 mb-3">
                    Keahlian Woodcraft dari {{ $profil->nama_perusahaan ?? 'DT Furniture' }}
                </h2>
                <p class="text-secondary lh-lg mb-4">
                    {{ \Illuminate\Support\Str::limit($profil->tentang_kami ?? 'DT Furniture adalah perusahaan manufaktur dan desain furniture yang mengutamakan keindahan alami material kayu solid pilihan dan kenyamanan ergonomi.', 280) }}
                </p>
                <a href="{{ route('tentang') }}" class="btn btn-dark rounded-pill px-4">
                    Selengkapnya Tentang Kami <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-light border h-100">
                            <i class="bi bi-patch-check-fill text-gold fs-3 mb-2 d-block"></i>
                            <h6 class="fw-bold mb-1">Kayu Grade A</h6>
                            <p class="small text-muted mb-0">Jati &amp; mahoni kering oven tahan lama.</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-light border h-100">
                            <i class="bi bi-rulers text-gold fs-3 mb-2 d-block"></i>
                            <h6 class="fw-bold mb-1">Custom Desain</h6>
                            <p class="small text-muted mb-0">Bebas sesuaikan ukuran &amp; warna.</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-light border h-100">
                            <i class="bi bi-shield-check text-gold fs-3 mb-2 d-block"></i>
                            <h6 class="fw-bold mb-1">Garansi Resmi</h6>
                            <p class="small text-muted mb-0">Jaminan konstruksi rangka kokoh.</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-light border h-100">
                            <i class="bi bi-truck text-gold fs-3 mb-2 d-block"></i>
                            <h6 class="fw-bold mb-1">Kirim &amp; Pasang</h6>
                            <p class="small text-muted mb-0">Pengiriman aman ke seluruh kota.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4 Produk Unggulan --}}
<section class="section-padding">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="text-uppercase fw-bold small text-gold" style="letter-spacing: 0.1em;">Pilihan Terbaik</span>
                <h2 class="font-serif-brand display-6 fw-bold mt-1 mb-0">Produk Unggulan</h2>
            </div>
            <a href="{{ route('produk.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                Lihat Semua Produk <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($produkUnggulan as $produk)
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-furniture h-100">
                        <div class="img-box-cover position-relative">
                            @if($produk->foto)
                                <img src="{{ asset($produk->foto) }}" alt="{{ $produk->nama_produk }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            @endif
                            <span class="badge badge-category position-absolute top-0 start-0 m-2 px-2 py-1 rounded-pill">{{ $produk->kategori }}</span>
                        </div>
                        <div class="card-body d-flex flex-column p-3">
                            <h6 class="fw-bold mb-1">{{ $produk->nama_produk }}</h6>
                            <p class="small text-muted flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 75) }}</p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="fw-bold text-gold">{{ $produk->harga_format }}</span>
                                <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-4">Belum ada produk unggulan.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Cuplikan Galeri --}}
<section class="section-padding bg-white border-top border-bottom">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="text-uppercase fw-bold small text-gold" style="letter-spacing: 0.1em;">Portofolio Proyek</span>
                <h2 class="font-serif-brand display-6 fw-bold mt-1 mb-0">Cuplikan Galeri Karya</h2>
            </div>
            <a href="{{ route('galeri.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                Lihat Semua Galeri <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($galeriCuplikan as $item)
                <div class="col-sm-6 col-lg-3">
                    <a href="{{ route('galeri.index') }}" class="text-decoration-none text-dark">
                        <div class="card card-furniture h-100">
                            <div class="img-box-cover">
                                <img src="{{ asset($item->foto) }}" alt="{{ $item->judul }}">
                            </div>
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-1">{{ $item->judul }}</h6>
                                @if($item->keterangan)
                                    <p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($item->keterangan, 70) }}</p>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-4">Belum ada foto galeri.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 3 Artikel Terbaru --}}
<section class="section-padding">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="text-uppercase fw-bold small text-gold" style="letter-spacing: 0.1em;">Wawasan &amp; Tips</span>
                <h2 class="font-serif-brand display-6 fw-bold mt-1 mb-0">Artikel Terbaru</h2>
            </div>
            <a href="{{ route('artikel.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                Lihat Semua Artikel <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($artikelTerbaru as $artikel)
                <div class="col-md-4">
                    <article class="card card-furniture h-100">
                        <div class="img-box-cover">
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
                                <span>{{ $artikel->tanggal_publikasi?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h5 class="fw-bold mb-2">
                                <a href="{{ route('artikel.show', $artikel->slug) }}" class="text-decoration-none text-dark">{{ $artikel->judul }}</a>
                            </h5>
                            <p class="text-muted small flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit(strip_tags($artikel->konten), 100) }}</p>
                            <a href="{{ route('artikel.show', $artikel->slug) }}" class="text-decoration-none fw-semibold text-gold small">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-4">Belum ada artikel terbaru.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- CTA Kontak --}}
<section class="pb-5">
    <div class="container">
        <div class="p-4 p-lg-5 rounded-4 text-white d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4" style="background: linear-gradient(135deg, #1f1a17 0%, #3b2d24 100%);">
            <div>
                <h3 class="font-serif-brand fw-bold mb-2">Siap Mewujudkan Interior Impian Anda?</h3>
                <p class="text-white-50 mb-0">Hubungi tim konsultan {{ $profil->nama_perusahaan ?? 'DT Furniture' }} untuk diskusi desain, harga, dan jadwal pengerjaan.</p>
            </div>
            <div class="d-grid d-sm-inline-flex flex-shrink-0">
                <a href="{{ route('kontak') }}" class="btn btn-gold btn-lg rounded-pill px-4">
                    <i class="bi bi-chat-dots me-2"></i>Hubungi Kami Sekarang
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
