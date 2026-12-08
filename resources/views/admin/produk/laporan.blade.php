@extends('layouts.admin')

@section('title', 'Preview Laporan Produk')
@section('page-title', 'Preview Laporan Produk & Layanan Furniture')

@section('content')
<div class="card card-admin mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h6 class="fw-bold mb-1">Pratinjau Laporan Katalog Produk</h6>
            <p class="small text-muted mb-0">Periksa kelengkapan data sebelum mengunduh dokumen PDF resmi DT Furniture.</p>
        </div>
        <div class="d-grid gap-2 d-sm-flex flex-sm-wrap">
            <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Produk
            </a>
            <a href="{{ route('admin.produk.pdf') }}" target="_blank" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-eye me-1"></i> Buka PDF di Tab Baru
            </a>
            <a href="{{ route('admin.produk.pdf', ['download' => 1]) }}" class="btn btn-danger btn-sm">
                <i class="bi bi-download me-1"></i> Export PDF (Download)
            </a>
        </div>
    </div>
</div>

<div class="card card-admin">
    <div class="card-body p-3 p-sm-4 p-lg-5">
        {{-- Kop Perusahaan --}}
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between border-bottom border-3 border-dark pb-3 mb-4 gap-3">
            <div class="d-flex align-items-center gap-3">
                @if(!empty($profil?->logo))
                    <img src="{{ asset($profil->logo) }}" alt="Logo" width="64" height="64" class="rounded bg-white p-1 object-fit-contain">
                @endif
                <div>
                    <h4 class="fw-bold mb-0">{{ $profil->nama_perusahaan ?? 'DT Furniture' }}</h4>
                    <div class="small text-muted">{{ $profil->tagline ?? 'Spesialis Furniture Kayu & Interior Custom' }}</div>
                    <div class="small text-muted">
                        {{ $profil->alamat ?? '-' }} | Telp: {{ $profil->telepon ?? '-' }} | {{ $profil->email ?? '-' }}
                    </div>
                </div>
            </div>
            <div class="text-md-end small">
                <div class="fw-bold text-uppercase">Laporan Produk Furniture</div>
                <div class="text-muted">Tanggal Cetak: {{ $tanggalCetak }}</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Nama Produk</th>
                        <th width="120" class="text-nowrap">Kategori</th>
                        <th width="160" class="text-end text-nowrap">Harga</th>
                        <th width="120" class="text-center text-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $i => $produk)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>
                                <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 90) }}</small>
                            </td>
                            <td>{{ $produk->kategori }}</td>
                            <td class="text-end fw-semibold text-nowrap">{{ $produk->harga_format }}</td>
                            <td class="text-center text-nowrap">
                                {{ $produk->status_tersedia ? 'Tersedia' : 'Pre-Order' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="3" class="text-end">Total Produk ({{ $totalTersedia }} Tersedia)</th>
                        <th class="text-end">{{ $totalProduk }} Unit</th>
                        <th class="text-center">Aktif</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
