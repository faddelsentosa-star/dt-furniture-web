@extends('layouts.frontend')

@section('title', 'Tentang Kami — ' . ($profil->nama_perusahaan ?? 'DT Furniture'))

@section('content')
<section class="page-hero-dt">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
            </ol>
        </nav>
        <h1 class="font-serif-brand display-5 fw-bold mb-2">Tentang {{ $profil->nama_perusahaan ?? 'DT Furniture' }}</h1>
        <p class="text-white-50 mb-0" style="max-width: 680px;">
            {{ $profil->tagline ?? 'Dedikasi tinggi dalam mengolah kayu pilihan menjadi karya furniture yang nyaman, estetis, dan tahan lama.' }}
        </p>
    </div>
</section>

<section class="section-padding bg-white border-bottom">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 text-center">
                <div class="p-4 p-md-5 rounded-4 border bg-light">
                    @if(!empty($profil?->logo))
                        <img src="{{ asset($profil->logo) }}" alt="Logo {{ $profil->nama_perusahaan }}" class="img-fluid rounded-3 mb-3 bg-white p-2 object-fit-contain" style="max-height: 220px;">
                    @else
                        <div class="display-1 text-gold mb-3"><i class="bi bi-building"></i></div>
                    @endif
                    <h3 class="font-serif-brand fw-bold mb-1">{{ $profil->nama_perusahaan ?? 'DT Furniture' }}</h3>
                    <p class="small text-muted mb-3">{{ $profil->tagline ?? 'Fine Woodcraft & Custom Interior' }}</p>
                    <div class="row g-2 pt-3 border-top">
                        <div class="col-4">
                            <div class="fw-bold fs-5 text-gold">{{ $totalProduk }}</div>
                            <div class="small text-muted">Produk</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold fs-5 text-gold">{{ $totalGaleri }}</div>
                            <div class="small text-muted">Proyek</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold fs-5 text-gold">{{ $totalArtikel }}</div>
                            <div class="small text-muted">Artikel</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <span class="text-uppercase fw-bold small text-gold" style="letter-spacing: 0.1em;">Profil Perusahaan</span>
                <h2 class="font-serif-brand fw-bold mt-2 mb-3">Cerita &amp; Komitmen Kami</h2>
                <p class="text-secondary lh-lg mb-4" style="white-space: pre-line;">{{ $profil->tentang_kami ?? 'DT Furniture adalah perusahaan manufaktur dan desain furniture yang memadukan keahlian pengrajin kayu berpengalaman dengan desain interior modern.' }}</p>

                <div class="d-grid gap-2 d-sm-flex flex-sm-wrap">
                    <a href="{{ route('produk.index') }}" class="btn btn-gold rounded-pill px-4">
                        <i class="bi bi-grid me-1"></i> Lihat Katalog Produk
                    </a>
                    <a href="{{ route('kontak') }}" class="btn btn-outline-dark rounded-pill px-4">
                        <i class="bi bi-telephone me-1"></i> Konsultasi Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="p-4 p-lg-5 rounded-4 bg-white border shadow-sm h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white" style="width: 48px; height: 48px; background-color: #b8864b;">
                            <i class="bi bi-eye fs-5"></i>
                        </span>
                        <h4 class="font-serif-brand fw-bold mb-0">Visi Perusahaan</h4>
                    </div>
                    <p class="text-secondary lh-lg mb-0">
                        {{ $profil->visi ?? 'Menjadi mitra furniture dan solusi interior custom terpercaya di Indonesia.' }}
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-4 p-lg-5 rounded-4 bg-white border shadow-sm h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white" style="width: 48px; height: 48px; background-color: #3b2d24;">
                            <i class="bi bi-bullseye fs-5"></i>
                        </span>
                        <h4 class="font-serif-brand fw-bold mb-0">Misi Perusahaan</h4>
                    </div>
                    <p class="text-secondary lh-lg mb-0" style="white-space: pre-line;">{{ $profil->misi ?? "1. Menggunakan material kayu solid legal berkualitas tinggi.\n2. Menghadirkan desain custom yang ergonomis.\n3. Memberikan pelayanan dan garansi terbaik." }}</p>
                </div>
            </div>
        </div>

        <div class="text-center mb-4">
            <h3 class="font-serif-brand fw-bold">Mengapa Memilih {{ $profil->nama_perusahaan ?? 'DT Furniture' }}?</h3>
        </div>
        <div class="row g-4">
            <div class="col-sm-6 col-lg-3">
                <div class="p-4 bg-white rounded-4 border h-100">
                    <i class="bi bi-shield-check text-gold fs-3 mb-3 d-block"></i>
                    <h6 class="fw-bold">Garansi Konstruksi</h6>
                    <p class="small text-muted mb-0">Sambungan kayu presisi dan rangka kokoh dengan jaminan kualitas.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="p-4 bg-white rounded-4 border h-100">
                    <i class="bi bi-tree text-gold fs-3 mb-3 d-block"></i>
                    <h6 class="fw-bold">Material Legal &amp; Oven</h6>
                    <p class="small text-muted mb-0">Menggunakan kayu jati &amp; mahoni pilihan yang melalui proses kiln-dry.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="p-4 bg-white rounded-4 border h-100">
                    <i class="bi bi-pencil-square text-gold fs-3 mb-3 d-block"></i>
                    <h6 class="fw-bold">Bebas Custom</h6>
                    <p class="small text-muted mb-0">Ukuran, warna kain, hingga finishing dapat disesuaikan ruangan Anda.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="p-4 bg-white rounded-4 border h-100">
                    <i class="bi bi-truck text-gold fs-3 mb-3 d-block"></i>
                    <h6 class="fw-bold">Pengiriman &amp; Instalasi</h6>
                    <p class="small text-muted mb-0">Tim kami memastikan unit terpasang rapi dan siap pakai di lokasi Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
