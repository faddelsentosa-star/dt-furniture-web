<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — DT Furniture</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        html,
        body {
            overflow-x: hidden;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f4f1ec;
        }
        .admin-sidebar {
            width: 265px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1f1a17 0%, #2d231d 100%);
            color: #fff;
        }
        .admin-nav .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 0.65rem;
            padding: 0.65rem 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .admin-nav .nav-link:hover,
        .admin-nav .nav-link:focus {
            background-color: rgba(184, 134, 75, 0.18);
            color: #fff;
        }
        .admin-nav .nav-link.active {
            background-color: #b8864b;
            color: #fff;
            font-weight: 600;
        }
        .sidebar-heading {
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.45);
            margin: 1rem 0.9rem 0.4rem;
        }
        .card-admin {
            border: none;
            border-radius: 0.9rem;
            box-shadow: 0 0.15rem 0.85rem rgba(31, 26, 23, 0.06);
        }
    </style>
    @stack('styles')
</head>
<body>
    @php($sidebarProfil = \App\Models\ProfilPerusahaan::first())
    <div class="d-flex">
        {{-- Desktop Sidebar --}}
        <aside class="admin-sidebar d-none d-lg-flex flex-column p-3 flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white px-2 py-2 mb-3 border-bottom border-secondary-subtle">
                @if(!empty($sidebarProfil?->logo))
                    <img src="{{ asset($sidebarProfil->logo) }}" alt="Logo {{ $sidebarProfil->nama_perusahaan ?? 'DT Furniture' }}" width="40" height="40" class="rounded bg-white p-1 object-fit-contain flex-shrink-0">
                @else
                    <span class="d-inline-flex align-items-center justify-content-center rounded fw-bold flex-shrink-0" style="width: 38px; height: 38px; background-color: #b8864b; color: #fff;">DT</span>
                @endif
                <div class="text-truncate">
                    <div class="fw-bold lh-sm text-truncate">{{ $sidebarProfil->nama_perusahaan ?? 'DT Furniture' }}</div>
                    <small class="text-white-50">Admin Panel</small>
                </div>
            </a>

            <ul class="nav admin-nav flex-column gap-1 flex-grow-1">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>

                <li class="sidebar-heading">Kelola Konten</li>
                <li class="nav-item">
                    <a href="{{ route('admin.profil.index') }}" class="nav-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                        <i class="bi bi-building me-2"></i> Profil Perusahaan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.produk.index') }}" class="nav-link {{ request()->routeIs('admin.produk.index', 'admin.produk.create', 'admin.produk.edit') ? 'active' : '' }}">
                        <i class="bi bi-box-seam me-2"></i> Produk &amp; Layanan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.artikel.index') }}" class="nav-link {{ request()->routeIs('admin.artikel.index', 'admin.artikel.create', 'admin.artikel.edit') ? 'active' : '' }}">
                        <i class="bi bi-newspaper me-2"></i> Artikel &amp; Berita
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.galeri.index') }}" class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                        <i class="bi bi-images me-2"></i> Galeri Proyek
                    </a>
                </li>

                <li class="sidebar-heading">Cetak Report PDF</li>
                <li class="nav-item">
                    <a href="{{ route('admin.produk.laporan') }}" class="nav-link {{ request()->routeIs('admin.produk.laporan') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-pdf me-2"></i> Laporan Produk PDF
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.artikel.laporan') }}" class="nav-link {{ request()->routeIs('admin.artikel.laporan') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text me-2"></i> Laporan Artikel PDF
                    </a>
                </li>

                <li class="sidebar-heading">Akses Cepat</li>
                <li class="nav-item">
                    <a href="{{ route('home') }}" target="_blank" class="nav-link">
                        <i class="bi bi-globe2 me-2"></i> Lihat Website
                    </a>
                </li>
            </ul>

            <div class="pt-3 border-top border-secondary-subtle">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile Offcanvas Sidebar --}}
        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="background: linear-gradient(180deg, #1f1a17 0%, #2d231d 100%); max-width: 280px;">
            <div class="offcanvas-header border-bottom border-secondary-subtle">
                <div class="d-flex align-items-center gap-2">
                    @if(!empty($sidebarProfil?->logo))
                        <img src="{{ asset($sidebarProfil->logo) }}" alt="Logo {{ $sidebarProfil->nama_perusahaan ?? 'DT Furniture' }}" width="34" height="34" class="rounded bg-white p-1 object-fit-contain flex-shrink-0">
                    @else
                        <span class="d-inline-flex align-items-center justify-content-center rounded fw-bold flex-shrink-0" style="width: 34px; height: 34px; background-color: #b8864b; color: #fff;">DT</span>
                    @endif
                    <h5 class="offcanvas-title fw-bold mb-0 fs-6" id="mobileSidebarLabel">{{ $sidebarProfil->nama_perusahaan ?? 'DT Furniture' }} Admin</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup Menu"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column">
                <ul class="nav admin-nav flex-column gap-1 flex-grow-1">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>

                    <li class="sidebar-heading">Kelola Konten</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.profil.index') }}" class="nav-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                            <i class="bi bi-building me-2"></i> Profil Perusahaan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.produk.index') }}" class="nav-link {{ request()->routeIs('admin.produk.index', 'admin.produk.create', 'admin.produk.edit') ? 'active' : '' }}">
                            <i class="bi bi-box-seam me-2"></i> Produk &amp; Layanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.artikel.index') }}" class="nav-link {{ request()->routeIs('admin.artikel.index', 'admin.artikel.create', 'admin.artikel.edit') ? 'active' : '' }}">
                            <i class="bi bi-newspaper me-2"></i> Artikel &amp; Berita
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.galeri.index') }}" class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                            <i class="bi bi-images me-2"></i> Galeri Proyek
                        </a>
                    </li>

                    <li class="sidebar-heading">Cetak Report PDF</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.produk.laporan') }}" class="nav-link {{ request()->routeIs('admin.produk.laporan') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-pdf me-2"></i> Laporan Produk PDF
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.artikel.laporan') }}" class="nav-link {{ request()->routeIs('admin.artikel.laporan') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text me-2"></i> Laporan Artikel PDF
                        </a>
                    </li>

                    <li class="sidebar-heading">Akses Cepat</li>
                    <li class="nav-item">
                        <a href="{{ route('home') }}" target="_blank" class="nav-link">
                            <i class="bi bi-globe2 me-2"></i> Lihat Website
                        </a>
                    </li>
                </ul>
                <form action="{{ route('logout') }}" method="POST" class="mt-3 pt-3 border-top border-secondary-subtle">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width: 0;">
            <header class="bg-white border-bottom px-3 px-lg-4 py-2 py-lg-3 d-flex justify-content-between align-items-center gap-2 sticky-top">
                <div class="d-flex align-items-center gap-2 gap-sm-3" style="min-width: 0;">
                    <button class="btn btn-dark btn-sm d-lg-none flex-shrink-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Buka Menu Admin">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h5 class="mb-0 fw-bold fs-6 fs-md-5 text-truncate">@yield('page-title', 'Dashboard')</h5>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-up-right"></i> Website
                    </a>
                    <span class="badge rounded-pill text-bg-dark px-2 px-sm-3 py-2 text-truncate" style="max-width: 155px;">
                        <i class="bi bi-person-circle me-1"></i> <span class="d-none d-sm-inline">{{ session('admin_name', 'Admin') }}</span><span class="d-inline d-sm-none">Admin</span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-none d-md-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger text-nowrap">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-top px-3 px-lg-4 py-3 text-muted small d-flex flex-column flex-sm-row justify-content-between gap-1">
                <span>DT Furniture — Backend Admin System</span>
                <span>Laravel {{ app()->version() }}</span>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
