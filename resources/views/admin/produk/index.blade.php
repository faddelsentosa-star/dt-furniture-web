@extends('layouts.admin')

@section('title', 'Produk & Layanan')
@section('page-title', 'Kelola Produk & Layanan Furniture')

@section('content')
<div class="card card-admin mb-4">
    <div class="card-body">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-lg-8">
                <form action="{{ route('admin.produk.index') }}" method="GET" class="row g-2">
                    <div class="col-sm-5">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama atau deskripsi produk..." value="{{ request('search') }}">
                    </div>
                    <div class="col-sm-4">
                        <select name="kategori" class="form-select form-select-sm">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-3 d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-outline-dark w-100">
                            <i class="bi bi-search me-1"></i>Filter
                        </button>
                        @if(request()->filled('search') || request()->filled('kategori'))
                            <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
            <div class="col-12 col-lg-4 d-grid gap-2 d-sm-flex justify-content-lg-end">
                <a href="{{ route('admin.produk.laporan') }}" class="btn btn-sm btn-outline-danger text-nowrap">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Preview &amp; Export PDF
                </a>
                <a href="{{ route('admin.produk.create') }}" class="btn btn-sm btn-dark text-nowrap">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Produk
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card card-admin">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th width="90">Foto</th>
                    <th>Nama Produk</th>
                    <th class="text-nowrap">Kategori</th>
                    <th class="text-nowrap">Harga</th>
                    <th class="text-nowrap">Status</th>
                    <th width="160" class="text-end text-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $index => $produk)
                    <tr>
                        <td>{{ $produks->firstItem() + $index }}</td>
                        <td>
                            @if($produk->foto)
                                <img src="{{ asset($produk->foto) }}" alt="{{ $produk->nama_produk }}" width="64" height="48" class="rounded object-fit-cover border">
                            @else
                                <span class="badge text-bg-light border text-muted">No Photo</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 60) }}</small>
                        </td>
                        <td><span class="badge text-bg-light border text-nowrap">{{ $produk->kategori }}</span></td>
                        <td class="fw-semibold text-nowrap">{{ $produk->harga_format }}</td>
                        <td class="text-nowrap">
                            @if($produk->status_tersedia)
                                <span class="badge text-bg-success">Tersedia</span>
                            @else
                                <span class="badge text-bg-secondary">Pre-Order / Habis</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk {{ $produk->nama_produk }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                            Belum ada data produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($produks->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $produks->links() }}
        </div>
    @endif
</div>
@endsection
