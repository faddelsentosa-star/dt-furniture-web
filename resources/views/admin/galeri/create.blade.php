@extends('layouts.admin')

@section('title', 'Tambah Galeri')
@section('page-title', 'Tambah Foto Galeri Proyek')

@section('content')
<div class="card card-admin" style="max-width: 720px;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-cloud-upload me-2"></i>Form Galeri Baru</h6>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-3 p-md-4">
        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="judul" class="form-label fw-semibold">Judul Kegiatan / Proyek Furniture <span class="text-danger">*</span></label>
                <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" placeholder="Contoh: Instalasi Kitchen Set Minimalis Villa Dago" required>
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label fw-semibold">Keterangan Singkat</label>
                <textarea name="keterangan" id="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Deskripsikan lokasi, material, atau detail singkat pengerjaan proyek...">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="foto" class="form-label fw-semibold">Upload Foto Galeri <span class="text-danger">*</span> (JPG, PNG, WEBP maks. 2MB)</label>
                <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*" required>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2 d-sm-flex">
                <button type="submit" class="btn btn-dark px-4">
                    <i class="bi bi-save me-1"></i> Simpan Galeri
                </button>
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
