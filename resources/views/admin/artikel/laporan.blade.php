@extends('layouts.admin')

@section('title', 'Preview Laporan Artikel')
@section('page-title', 'Preview Laporan Artikel & Berita')

@section('content')
<div class="card card-admin mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h6 class="fw-bold mb-1">Pratinjau Laporan Publikasi Artikel</h6>
            <p class="small text-muted mb-0">Periksa daftar artikel DT Furniture sebelum melakukan Export PDF.</p>
        </div>
        <div class="d-grid gap-2 d-sm-flex flex-sm-wrap">
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Artikel
            </a>
            <a href="{{ route('admin.artikel.pdf') }}" target="_blank" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-eye me-1"></i> Buka PDF di Tab Baru
            </a>
            <a href="{{ route('admin.artikel.pdf', ['download' => 1]) }}" class="btn btn-danger btn-sm">
                <i class="bi bi-download me-1"></i> Export PDF (Download)
            </a>
        </div>
    </div>
</div>

<div class="card card-admin">
    <div class="card-body p-3 p-sm-4 p-lg-5">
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
                <div class="fw-bold text-uppercase">Laporan Artikel &amp; Berita</div>
                <div class="text-muted">Tanggal Cetak: {{ $tanggalCetak }}</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Judul Artikel</th>
                        <th width="140" class="text-nowrap">Kategori</th>
                        <th width="140" class="text-nowrap">Tanggal Publikasi</th>
                        <th>Ringkasan Konten</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($artikels as $i => $artikel)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $artikel->judul }}</td>
                            <td>{{ $artikel->kategori }}</td>
                            <td>{{ $artikel->tanggal_publikasi?->translatedFormat('d F Y') }}</td>
                            <td class="small text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($artikel->konten), 120) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="4" class="text-end">Total Artikel Terpublikasi</th>
                        <th>{{ $totalArtikel }} Artikel</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
