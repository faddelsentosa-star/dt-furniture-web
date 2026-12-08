<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($profil->nama_perusahaan ?? 'DT Furniture') . ' — Karya Furniture Berkelas')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --dt-dark: #1f1a17;
            --dt-walnut: #3b2d24;
            --dt-gold: #b8864b;
            --dt-gold-dark: #9a6d38;
            --dt-cream: #faf7f2;
            --dt-border: #eadfce;
        }
        html,
        body {
            overflow-x: hidden;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--dt-cream);
            color: var(--dt-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1 0 auto;
        }
        .font-serif-brand {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .navbar-dt {
            background-color: rgba(31, 26, 23, 0.97);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(184, 134, 75, 0.25);
        }
        .navbar-dt .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            position: relative;
            padding-bottom: 0.45rem;
            transition: color 0.2s ease;
        }
        .navbar-dt .nav-link:hover,
        .navbar-dt .nav-link:focus {
            color: #f0c993;
        }
        .navbar-dt .nav-link.active {
            color: #f0c993;
            font-weight: 700;
        }
        .navbar-dt .nav-link.active::after {
            content: "";
            position: absolute;
            left: 0.5rem;
            right: 0.5rem;
            bottom: 0;
            height: 2px;
            background-color: var(--dt-gold);
            border-radius: 2px;
        }
        .page-hero-dt {
            background: linear-gradient(125deg, #1f1a17 0%, #372920 60%, #5c4330 100%);
            color: #fff;
            padding: 3.25rem 0;
            border-bottom: 3px solid rgba(184, 134, 75, 0.45);
        }
        .page-hero-dt .breadcrumb-item,
        .page-hero-dt .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.72);
            text-decoration: none;
        }
        .page-hero-dt .breadcrumb-item.active {
            color: #f0c993;
        }
        .page-hero-dt .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255, 255, 255, 0.45);
        }
        .btn-gold {
            background-color: var(--dt-gold);
            border-color: var(--dt-gold);
            color: #fff;
            font-weight: 600;
        }
        .btn-gold:hover,
        .btn-gold:focus {
            background-color: var(--dt-gold-dark);
            border-color: var(--dt-gold-dark);
            color: #fff;
        }
        .btn-outline-gold {
            border-color: var(--dt-gold);
            color: var(--dt-gold);
            font-weight: 600;
        }
        .btn-outline-gold:hover {
            background-color: var(--dt-gold);
            border-color: var(--dt-gold);
            color: #fff;
        }
        .text-gold {
            color: var(--dt-gold) !important;
        }
        .bg-dt-dark {
            background-color: var(--dt-dark);
        }
        .section-padding {
            padding: 4rem 0;
        }
        .card-furniture {
            border: 1px solid var(--dt-border);
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            background-color: #fff;
        }
        .card-furniture:hover {
            transform: translateY(-4px);
            box-shadow: 0 1rem 2rem rgba(31, 26, 23, 0.08);
        }
        .badge-category {
            background-color: #f3eadc;
            color: var(--dt-walnut);
            font-weight: 600;
        }
        .filter-pill.active {
            background-color: var(--dt-gold) !important;
            color: #fff !important;
            border-color: var(--dt-gold) !important;
        }
        @media (max-width: 991.98px) {
            .navbar-dt .nav-link {
                padding-top: 0.55rem;
                padding-bottom: 0.55rem;
            }
            .navbar-dt .nav-link.active::after {
                left: 0;
                right: auto;
                width: 2.25rem;
            }
        }
        @media (max-width: 575.98px) {
            .section-padding {
                padding: 2.75rem 0;
            }
            .page-hero-dt {
                padding: 2.25rem 0;
            }
            .display-4 {
                font-size: 2rem;
            }
            .display-5 {
                font-size: 1.75rem;
            }
            .display-6 {
                font-size: 1.45rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-dt sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 me-2" href="{{ route('home') }}">
                @if(!empty($profil?->logo))
                    <img src="{{ asset($profil->logo) }}" alt="Logo {{ $profil->nama_perusahaan ?? 'DT Furniture' }}" width="36" height="36" class="rounded object-fit-contain bg-white p-1 flex-shrink-0">
                @else
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-warning-subtle text-dark fw-bold flex-shrink-0" style="width: 36px; height: 36px;">DT</span>
                @endif
                <span class="font-serif-brand fs-5 fs-md-4 fw-bold text-white text-nowrap">{{ $profil->nama_perusahaan ?? 'DT Furniture' }}</span>
            </a>

            <button class="navbar-toggler border-0 p-1" type="button" data-bs-toggle="collapse" data-bs-target="#frontendNavbar" aria-controls="frontendNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="frontendNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galeri.*') ? 'active' : '' }}" href="{{ route('galeri.index') }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('artikel.*') ? 'active' : '' }}" href="{{ route('artikel.index') }}">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                    </li>
                </ul>
                <div class="d-grid d-lg-flex align-items-center gap-2 mt-3 mt-lg-0 pb-2 pb-lg-0">
                    @if(session('admin_logged_in'))
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-gold btn-sm px-3 py-2 py-lg-1 rounded-pill">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-gold btn-sm px-3 py-2 py-lg-1 rounded-pill">
                            <i class="bi bi-shield-lock me-1"></i> Login Admin
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-dt-dark text-white pt-5 pb-4 mt-auto border-top border-secondary-subtle">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        @if(!empty($profil?->logo))
                            <img src="{{ asset($profil->logo) }}" alt="Logo" width="42" height="42" class="rounded bg-white p-1 object-fit-contain">
                        @endif
                        <h4 class="font-serif-brand mb-0 text-white">{{ $profil->nama_perusahaan ?? 'DT Furniture' }}</h4>
                    </div>
                    <p class="text-white-50 mb-3">
                        {{ $profil->tagline ?? 'Menghadirkan keanggunan kayu pilihan dan desain interior modern untuk setiap ruang Anda.' }}
                    </p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-uppercase fw-bold text-gold mb-3">Navigasi Halaman</h6>
                    <ul class="list-unstyled d-grid gap-2 small">
                        <li><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li><a href="{{ route('tentang') }}" class="text-white-50 text-decoration-none">Tentang Kami</a></li>
                        <li><a href="{{ route('produk.index') }}" class="text-white-50 text-decoration-none">Katalog Produk</a></li>
                        <li><a href="{{ route('galeri.index') }}" class="text-white-50 text-decoration-none">Galeri Proyek</a></li>
                        <li><a href="{{ route('artikel.index') }}" class="text-white-50 text-decoration-none">Artikel &amp; Berita</a></li>
                        <li><a href="{{ route('kontak') }}" class="text-white-50 text-decoration-none">Hubungi Kami</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6 class="text-uppercase fw-bold text-gold mb-3">Hubungi Kami</h6>
                    <ul class="list-unstyled d-grid gap-2 small text-white-50">
                        <li><i class="bi bi-geo-alt text-gold me-2"></i>{{ $profil->alamat ?? 'Jl. Raya Furniture No. 88, Jepara, Jawa Tengah' }}</li>
                        <li><i class="bi bi-whatsapp text-gold me-2"></i>{{ $profil->telepon ?? '0812-3456-7890' }}</li>
                        <li><i class="bi bi-envelope text-gold me-2"></i>{{ $profil->email ?? 'info@dtfurniture.com' }}</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50">
                <span>&copy; {{ date('Y') }} {{ $profil->nama_perusahaan ?? 'DT Furniture' }}. Seluruh hak cipta dilindungi.</span>
                <span>Company Profile &amp; REST API Furniture System</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
