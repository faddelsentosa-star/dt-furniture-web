@extends('layouts.frontend')

@section('title', $artikel->judul . ' — ' . ($profil->nama_perusahaan ?? 'DT Furniture'))

@section('content')
<section class="page-hero-dt py-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('artikel.index') }}">Artikel</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($artikel->judul, 45) }}</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <article class="bg-white p-3 p-sm-4 p-lg-5 rounded-4 border shadow-sm">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge badge-category rounded-pill px-3 py-2">{{ $artikel->kategori }}</span>
                        <span class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $artikel->tanggal_publikasi?->translatedFormat('d F Y') }}
                        </span>
                    </div>

                    <h1 class="font-serif-brand fw-bold mb-4">{{ $artikel->judul }}</h1>

                    @if($artikel->thumbnail)
                        <div class="mb-4 rounded-4 overflow-hidden bg-light">
                            <img src="{{ asset($artikel->thumbnail) }}" alt="{{ $artikel->judul }}" class="img-fluid w-100 object-fit-cover" style="max-height: 430px;">
                        </div>
                    @endif

                    <div class="lh-lg text-secondary fs-6 text-break" style="white-space: pre-line;">{{ $artikel->konten }}</div>

                    <div class="mt-5 pt-4 border-top d-grid d-sm-inline-flex">
                        <a href="{{ route('artikel.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Artikel
                        </a>
                    </div>
                </article>
            </div>

            <div class="col-lg-4">
                <div class="bg-white p-4 rounded-4 border shadow-sm mb-4">
                    <h5 class="font-serif-brand fw-bold mb-3">Artikel Lainnya</h5>
                    @if($artikelLainnya->isEmpty())
                        <p class="small text-muted mb-0">Belum ada artikel lainnya.</p>
                    @else
                        <div class="d-grid gap-3">
                            @foreach($artikelLainnya as $lain)
                                <a href="{{ route('artikel.show', $lain->slug) }}" class="text-decoration-none text-dark d-flex gap-3 align-items-center p-2 rounded-3 bg-light">
                                    @if($lain->thumbnail)
                                        <img src="{{ asset($lain->thumbnail) }}" alt="{{ $lain->judul }}" width="72" height="72" class="rounded object-fit-cover flex-shrink-0">
                                    @endif
                                    <div>
                                        <div class="small text-gold fw-semibold">{{ $lain->kategori }}</div>
                                        <div class="fw-semibold small lh-sm">{{ \Illuminate\Support\Str::limit($lain->judul, 55) }}</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="p-4 rounded-4 text-white" style="background-color: #1f1a17;">
                    <h5 class="font-serif-brand fw-bold mb-2">Butuh Furniture Custom?</h5>
                    <p class="small text-white-50 mb-3">
                        Konsultasikan desain sofa, lemari, atau meja kerja sesuai ukuran ruangan Anda.
                    </p>
                    <a href="{{ route('kontak') }}" class="btn btn-gold btn-sm rounded-pill px-3">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
