@extends('layouts.admin')

@section('title', 'Galeri Proyek')
@section('page-title', 'Kelola Galeri Proyek Furniture')

@section('content')
<div class="card card-admin mb-4">
    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-3">
        <form action="{{ route('admin.galeri.index') }}" method="GET" class="d-flex gap-2 w-100" style="max-width: 460px;">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari judul atau keterangan galeri..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-sm btn-outline-dark text-nowrap">Cari</button>
            @if(request()->filled('search'))
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-sm btn-outline-secondary text-nowrap">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-sm btn-dark text-nowrap">
            <i class="bi bi-cloud-upload me-1"></i> Tambah Foto Galeri
        </a>
    </div>
</div>

@if($galeris->isEmpty())
    <div class="card card-admin">
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-images fs-1 d-block mb-2"></i>
            Belum ada foto galeri proyek.
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach($galeris as $item)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card card-admin h-100 overflow-hidden">
                    <img src="{{ asset($item->foto) }}" alt="{{ $item->judul }}" class="card-img-top object-fit-cover" style="height: 200px;">
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold mb-1">{{ $item->judul }}</h6>
                        <p class="small text-muted flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($item->keterangan, 90) }}</p>
                        <div class="d-flex gap-2 pt-2 border-top">
                            <a href="{{ route('admin.galeri.edit', $item) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                            <form action="{{ route('admin.galeri.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($galeris->hasPages())
        <div class="mt-4">
            {{ $galeris->links() }}
        </div>
    @endif
@endif
@endsection
