@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Ringkasan')

@section('content')
<div class="row g-3 g-md-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-admin h-100 border-start border-4 border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">Total Produk</span>
                    <span class="badge text-bg-warning-subtle text-warning-emphasis rounded-circle p-2">
                        <i class="bi bi-box-seam fs-5"></i>
                    </span>
                </div>
                <div class="display-6 fw-bold mb-1">{{ $totalProduk }}</div>
                <small class="text-muted">{{ $produkTersedia }} produk berstatus tersedia</small>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-admin h-100 border-start border-4 border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">Total Artikel</span>
                    <span class="badge text-bg-primary-subtle text-primary-emphasis rounded-circle p-2">
                        <i class="bi bi-newspaper fs-5"></i>
                    </span>
                </div>
                <div class="display-6 fw-bold mb-1">{{ $totalArtikel }}</div>
                <small class="text-muted">Berita &amp; tips interior</small>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-admin h-100 border-start border-4 border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">Total Galeri</span>
                    <span class="badge text-bg-success-subtle text-success-emphasis rounded-circle p-2">
                        <i class="bi bi-images fs-5"></i>
                    </span>
                </div>
                <div class="display-6 fw-bold mb-1">{{ $totalGaleri }}</div>
                <small class="text-muted">Dokumentasi proyek furniture</small>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-admin h-100 border-start border-4 {{ $profilLengkap ? 'border-dark' : 'border-danger' }}">
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold text-uppercase">Profil Perusahaan</span>
                    <span class="badge text-bg-secondary-subtle text-secondary-emphasis rounded-circle p-2">
                        <i class="bi bi-building fs-5"></i>
                    </span>
                </div>
                <div class="fs-4 fw-bold mb-1">
                    @if($profilLengkap)
                        <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Lengkap</span>
                    @else
                        <span class="text-danger"><i class="bi bi-exclamation-circle-fill me-1"></i>Belum Diisi</span>
                    @endif
                </div>
                <small class="text-muted mb-3">{{ $profil->nama_perusahaan ?? 'Segera lengkapi profil' }}</small>
                <a href="{{ route('admin.profil.index') }}" class="btn btn-sm btn-outline-dark mt-auto w-100">
                    <i class="bi bi-building-gear me-1"></i> Kelola Profil Perusahaan
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Aksi Cepat & Export PDF --}}
<div class="card card-admin mb-4">
    <div class="card-body d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <h6 class="fw-bold mb-1">Aksi Cepat &amp; Cetak Laporan</h6>
            <p class="text-muted small mb-0">Kelola profil, katalog DT Furniture, atau cetak laporan PDF secara instan.</p>
        </div>
        <div class="d-grid gap-2 d-sm-flex flex-sm-wrap">
            <a href="{{ route('admin.profil.index') }}" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-building me-1"></i> Profil Perusahaan
            </a>
            <a href="{{ route('admin.produk.create') }}" class="btn btn-dark btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
            </a>
            <a href="{{ route('admin.artikel.create') }}" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Tulis Artikel
            </a>
            <a href="{{ route('admin.galeri.create') }}" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-cloud-upload me-1"></i> Upload Galeri
            </a>
            <a href="{{ route('admin.produk.laporan') }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Report PDF Produk
            </a>
            <a href="{{ route('admin.artikel.laporan') }}" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-file-earmark-text me-1"></i> Report PDF Artikel
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="card card-admin h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center gap-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-box-seam me-2"></i>Produk Terbaru</h6>
                <a href="{{ route('admin.produk.index') }}" class="small text-decoration-none text-nowrap">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-nowrap">Harga</th>
                            <th class="text-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produkTerbaru as $produk)
                            <tr>
                                <td class="fw-semibold">{{ $produk->nama_produk }}</td>
                                <td><span class="badge text-bg-light border">{{ $produk->kategori }}</span></td>
                                <td class="text-nowrap">{{ $produk->harga_format }}</td>
                                <td class="text-nowrap">
                                    @if($produk->status_tersedia)
                                        <span class="badge text-bg-success">Tersedia</span>
                                    @else
                                        <span class="badge text-bg-secondary">Habis</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card card-admin h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center gap-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-newspaper me-2"></i>Artikel Terbaru</h6>
                <a href="{{ route('admin.artikel.index') }}" class="small text-decoration-none text-nowrap">Lihat Semua</a>
            </div>
            <div class="card-body">
                @forelse($artikelTerbaru as $artikel)
                    <div class="d-flex justify-content-between align-items-start gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div style="min-width: 0;">
                            <div class="fw-semibold">{{ $artikel->judul }}</div>
                            <small class="text-muted">
                                {{ $artikel->kategori }} &bull; {{ $artikel->tanggal_publikasi?->translatedFormat('d M Y') }}
                            </small>
                        </div>
                        <a href="{{ route('admin.artikel.edit', $artikel) }}" class="btn btn-sm btn-outline-secondary flex-shrink-0 text-nowrap">Edit</a>
                    </div>
                @empty
                    <p class="text-center text-muted mb-0 py-3">Belum ada artikel.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
