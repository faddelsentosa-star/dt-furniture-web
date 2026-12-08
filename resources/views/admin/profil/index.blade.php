@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('page-title', 'Kelola Profil Perusahaan')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-admin">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-building me-2"></i>
                    {{ $profil ? 'Edit Data Profil Perusahaan' : 'Tambah Data Profil Perusahaan' }}
                </h6>
                @if($profil)
                    <span class="badge text-bg-success">Data Aktif</span>
                @else
                    <span class="badge text-bg-warning">Belum Diisi</span>
                @endif
            </div>
            <div class="card-body p-3 p-md-4">
                <form action="{{ $profil ? route('admin.profil.update', $profil) : route('admin.profil.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if($profil)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama_perusahaan" class="form-label fw-semibold">Nama Perusahaan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_perusahaan" id="nama_perusahaan" class="form-control @error('nama_perusahaan') is-invalid @enderror" value="{{ old('nama_perusahaan', $profil->nama_perusahaan ?? '') }}" required>
                            @error('nama_perusahaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tagline" class="form-label fw-semibold">Tagline</label>
                            <input type="text" name="tagline" id="tagline" class="form-control @error('tagline') is-invalid @enderror" value="{{ old('tagline', $profil->tagline ?? '') }}" placeholder="Contoh: Solusi Furniture Kayu Berkualitas">
                            @error('tagline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="tentang_kami" class="form-label fw-semibold">Tentang Kami <span class="text-danger">*</span></label>
                            <textarea name="tentang_kami" id="tentang_kami" rows="4" class="form-control @error('tentang_kami') is-invalid @enderror" required>{{ old('tentang_kami', $profil->tentang_kami ?? '') }}</textarea>
                            @error('tentang_kami')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="visi" class="form-label fw-semibold">Visi <span class="text-danger">*</span></label>
                            <textarea name="visi" id="visi" rows="4" class="form-control @error('visi') is-invalid @enderror" required>{{ old('visi', $profil->visi ?? '') }}</textarea>
                            @error('visi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="misi" class="form-label fw-semibold">Misi <span class="text-danger">*</span></label>
                            <textarea name="misi" id="misi" rows="4" class="form-control @error('misi') is-invalid @enderror" required>{{ old('misi', $profil->misi ?? '') }}</textarea>
                            @error('misi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" id="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $profil->alamat ?? '') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="telepon" class="form-label fw-semibold">Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="telepon" id="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon', $profil->telepon ?? '') }}" required>
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email Perusahaan <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $profil->email ?? '') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="logo" class="form-label fw-semibold">Upload Logo Perusahaan (JPG, PNG, WEBP maks. 2MB)</label>
                            <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4 d-grid gap-2 d-sm-flex">
                        <button type="submit" class="btn btn-dark px-4">
                            <i class="bi bi-save me-1"></i> {{ $profil ? 'Simpan Perubahan' : 'Simpan Profil' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-admin mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-image me-2"></i>Pratinjau Logo</h6>
            </div>
            <div class="card-body text-center p-3 p-md-4">
                @if(!empty($profil?->logo))
                    <img src="{{ asset($profil->logo) }}" alt="Logo Perusahaan" class="img-fluid rounded border p-2 mb-3 bg-light object-fit-contain" style="max-height: 180px;">
                    <div class="small text-muted text-break">Lokasi file: <code>{{ $profil->logo }}</code></div>
                @else
                    <div class="py-5 text-muted bg-light rounded border">
                        <i class="bi bi-building fs-1 d-block mb-2"></i>
                        Belum ada logo diupload
                    </div>
                @endif
            </div>
        </div>

        @if($profil)
            <div class="card card-admin border border-danger-subtle">
                <div class="card-body">
                    <h6 class="fw-bold text-danger mb-2">Reset / Hapus Profil</h6>
                    <p class="small text-muted mb-3">Menghapus data profil juga akan menghapus file logo yang tersimpan.</p>
                    <form action="{{ route('admin.profil.destroy', $profil) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data profil perusahaan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="bi bi-trash me-1"></i> Hapus Profil Perusahaan
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
