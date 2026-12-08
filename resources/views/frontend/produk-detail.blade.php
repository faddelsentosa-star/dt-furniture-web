@extends('layouts.frontend')

@section('title', $produk->nama_produk . ' — ' . ($profil->nama_perusahaan ?? 'DT Furniture'))

@section('content')
<section class="page-hero-dt py-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($produk->nama_produk, 45) }}</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="card border rounded-4 shadow-sm overflow-hidden mb-5">
            <div class="row g-0">
                <div class="col-lg-6 bg-light d-flex align-items-center justify-content-center p-3 p-md-4">
                    @if($produk->foto)
                        <img src="{{ asset($produk->foto) }}" alt="{{ $produk->nama_produk }}" class="img-fluid rounded-3 w-100 object-fit-cover" style="max-height: 440px;">
                    @else
                        <div class="py-5 text-muted text-center">
                            <i class="bi bi-image display-1 d-block mb-2"></i>
                            Belum ada foto produk
                        </div>
                    @endif
                </div>
                <div class="col-lg-6 p-4 p-lg-5 d-flex flex-column justify-content-center bg-white">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge badge-category rounded-pill px-3 py-2">{{ $produk->kategori }}</span>
                        @if($produk->status_tersedia)
                            <span class="badge text-bg-success rounded-pill px-3 py-2">
                                <i class="bi bi-check-circle me-1"></i>Tersedia
                            </span>
                        @else
                            <span class="badge text-bg-secondary rounded-pill px-3 py-2">
                                <i class="bi bi-clock me-1"></i>Pre-Order
                            </span>
                        @endif
                    </div>

                    <h1 class="font-serif-brand fw-bold mb-3">{{ $produk->nama_produk }}</h1>
                    <div class="display-6 fw-bold text-gold mb-4">{{ $produk->harga_format }}</div>

                    <h6 class="fw-bold text-uppercase small text-muted mb-2">Deskripsi &amp; Spesifikasi</h6>
                    <p class="text-secondary lh-lg mb-4" style="white-space: pre-line;">{{ $produk->deskripsi }}</p>

                    <div class="d-grid gap-2 d-sm-flex flex-sm-wrap pt-3 border-top">
                        @php
                            $waText = urlencode("Halo {$profil?->nama_perusahaan}, saya tertarik memesan produk: {$produk->nama_produk} ({$produk->harga_format}).");
                        @endphp
                        <a href="https://wa.me/{{ $waDigits }}?text={{ $waText }}" target="_blank" class="btn btn-gold btn-lg rounded-pill px-4">
                            <i class="bi bi-whatsapp me-2"></i>Pesan via WhatsApp
                        </a>
                        <a href="{{ route('produk.index') }}" class="btn btn-outline-dark btn-lg rounded-pill px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if($produkTerkait->isNotEmpty())
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <h3 class="font-serif-brand fw-bold mb-0">Produk Terkait</h3>
                <a href="{{ route('produk.index') }}" class="text-decoration-none text-gold fw-semibold small">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-4">
                @foreach($produkTerkait as $item)
                    <div class="col-md-4">
                        <div class="card card-furniture h-100">
                            <div style="height: 200px; overflow: hidden; background-color: #f3ede4;">
                                @if($item->foto)
                                    <img src="{{ asset($item->foto) }}" alt="{{ $item->nama_produk }}" class="w-100 h-100 object-fit-cover">
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <span class="badge badge-category rounded-pill align-self-start mb-2">{{ $item->kategori }}</span>
                                <h5 class="fw-bold mb-2">{{ $item->nama_produk }}</h5>
                                <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                                    <span class="fw-bold text-gold">{{ $item->harga_format }}</span>
                                    <a href="{{ route('produk.show', $item->id) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
