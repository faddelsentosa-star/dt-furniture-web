@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Furniture')

@section('content')
<div class="card card-admin" style="max-width: 820px;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2"></i>Form Produk Baru</h6>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-3 p-md-4">
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="nama_produk" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" name="nama_produk" id="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk') }}" placeholder="Contoh: Sofa L Minimalis Jati" required>
                    @error('nama_produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="harga" class="form-label fw-semibold">Harga (Rupiah) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="harga" id="harga" min="0" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}" placeholder="4500000" required>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="status_tersedia" class="form-label fw-semibold">Status Ketersediaan <span class="text-danger">*</span></label>
                    <select name="status_tersedia" id="status_tersedia" class="form-select @error('status_tersedia') is-invalid @enderror" required>
                        <option value="1" {{ old('status_tersedia', '1') == '1' ? 'selected' : '' }}>Tersedia</option>
                        <option value="0" {{ old('status_tersedia') === '0' ? 'selected' : '' }}>Pre-Order / Habis</option>
                    </select>
                    @error('status_tersedia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Jelaskan material kayu, dimensi, finishing, dan keunggulan produk..." required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="foto" class="form-label fw-semibold">Foto Produk (JPG, PNG, WEBP maks. 2MB)</label>
                    <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-grid gap-2 d-sm-flex">
                <button type="submit" class="btn btn-dark px-4">
                    <i class="bi bi-save me-1"></i> Simpan Produk
                </button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
