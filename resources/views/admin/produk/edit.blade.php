@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk Furniture')

@section('content')
<div class="card card-admin" style="max-width: 820px;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i>Edit: {{ $produk->nama_produk }}</h6>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-3 p-md-4">
        <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="nama_produk" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" name="nama_produk" id="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                    @error('nama_produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $produk->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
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
                        <input type="number" name="harga" id="harga" min="0" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $produk->harga) }}" required>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="status_tersedia" class="form-label fw-semibold">Status Ketersediaan <span class="text-danger">*</span></label>
                    <select name="status_tersedia" id="status_tersedia" class="form-select @error('status_tersedia') is-invalid @enderror" required>
                        <option value="1" {{ old('status_tersedia', $produk->status_tersedia ? '1' : '0') == '1' ? 'selected' : '' }}>Tersedia</option>
                        <option value="0" {{ old('status_tersedia', $produk->status_tersedia ? '1' : '0') == '0' ? 'selected' : '' }}>Pre-Order / Habis</option>
                    </select>
                    @error('status_tersedia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="foto" class="form-label fw-semibold">Ganti Foto Produk (Opsional)</label>
                    @if($produk->foto)
                        <div class="mb-2">
                            <img src="{{ asset($produk->foto) }}" alt="Foto Saat Ini" width="140" class="img-fluid rounded border p-1 bg-light">
                            <div class="small text-muted text-break">Foto saat ini: <code>{{ $produk->foto }}</code></div>
                        </div>
                    @endif
                    <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-grid gap-2 d-sm-flex">
                <button type="submit" class="btn btn-dark px-4">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
