@extends('layouts.frontend')

@section('title', 'Hubungi Kami — ' . ($profil->nama_perusahaan ?? 'DT Furniture'))

@section('content')
<section class="page-hero-dt">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kontak</li>
            </ol>
        </nav>
        <h1 class="font-serif-brand display-5 fw-bold mb-2">Hubungi {{ $profil->nama_perusahaan ?? 'DT Furniture' }}</h1>
        <p class="text-white-50 mb-0">Kunjungi showroom kami atau konsultasikan kebutuhan furniture custom Anda secara langsung.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="p-4 p-lg-5 rounded-4 text-white h-100" style="background: linear-gradient(145deg, #1f1a17 0%, #3b2d24 100%);">
                    <span class="text-uppercase small fw-bold text-gold" style="letter-spacing: 0.1em;">Informasi Kontak Resmi</span>
                    <h2 class="font-serif-brand fw-bold mt-2 mb-4">{{ $profil->nama_perusahaan ?? 'DT Furniture' }}</h2>

                    <div class="d-grid gap-4">
                        <div class="d-flex gap-3 align-items-start">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 44px; height: 44px; background-color: rgba(184, 134, 75, 0.2); color: #f0c993;">
                                <i class="bi bi-geo-alt-fill fs-5"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-1">Alamat Showroom &amp; Workshop</h6>
                                <p class="text-white-50 mb-0 text-break">{{ $profil->alamat ?? 'Jl. Raya Furniture No. 88, Jepara, Jawa Tengah' }}</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 align-items-start">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 44px; height: 44px; background-color: rgba(184, 134, 75, 0.2); color: #f0c993;">
                                <i class="bi bi-whatsapp fs-5"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-1">Telepon / WhatsApp</h6>
                                <p class="text-white-50 mb-0">{{ $profil->telepon ?? '0812-3456-7890' }}</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 align-items-start">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 44px; height: 44px; background-color: rgba(184, 134, 75, 0.2); color: #f0c993;">
                                <i class="bi bi-envelope-fill fs-5"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-1">Email Resmi</h6>
                                <p class="text-white-50 mb-0 text-break">{{ $profil->email ?? 'info@dtfurniture.com' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-top border-secondary">
                        @php
                            $waMsg = urlencode('Halo ' . ($profil->nama_perusahaan ?? 'DT Furniture') . ', saya ingin berkonsultasi mengenai produk & layanan furniture.');
                        @endphp
                        <a href="https://wa.me/{{ $waDigits }}?text={{ $waMsg }}" target="_blank" class="btn btn-gold btn-lg rounded-pill px-4 w-100">
                            <i class="bi bi-whatsapp me-2"></i>Chat Langsung via WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="p-4 p-lg-5 rounded-4 bg-white border shadow-sm h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-uppercase small fw-bold text-gold" style="letter-spacing: 0.1em;">Waktu Layanan</span>
                        <h3 class="font-serif-brand fw-bold mt-2 mb-4">Jam Operasional Showroom</h3>

                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item px-0 py-3 d-flex flex-wrap justify-content-between gap-1">
                                <span class="fw-semibold">Senin – Jumat</span>
                                <span class="text-muted">08.30 – 17.00 WIB</span>
                            </li>
                            <li class="list-group-item px-0 py-3 d-flex flex-wrap justify-content-between gap-1">
                                <span class="fw-semibold">Sabtu</span>
                                <span class="text-muted">09.00 – 16.00 WIB</span>
                            </li>
                            <li class="list-group-item px-0 py-3 d-flex flex-wrap justify-content-between gap-1">
                                <span class="fw-semibold">Minggu &amp; Hari Libur</span>
                                <span class="badge text-bg-light border">Dengan Janji Temu</span>
                            </li>
                        </ul>
                    </div>

                    <div class="p-4 rounded-4 bg-light border">
                        <h6 class="fw-bold mb-2"><i class="bi bi-info-circle text-gold me-2"></i>Layanan Survei &amp; Custom</h6>
                        <p class="small text-muted mb-3">
                            Untuk pemesanan interior custom seperti kitchen set, wardrobe, atau pengadaan kafe/kantor, kami menyediakan jadwal survei pengukuran lokasi.
                        </p>
                        <a href="{{ route('produk.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                            Jelajahi Katalog Produk <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
