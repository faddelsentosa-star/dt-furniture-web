<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — {{ $profil->nama_perusahaan ?? 'DT Furniture' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        html,
        body {
            overflow-x: hidden;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1f1a17 0%, #3b2d24 55%, #694d36 100%);
        }
        .font-serif-brand {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .btn-gold {
            background-color: #b8864b;
            border-color: #b8864b;
            color: #fff;
            font-weight: 600;
        }
        .btn-gold:hover {
            background-color: #9a6d38;
            border-color: #9a6d38;
            color: #fff;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="container" style="max-width: 440px;">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-body p-3 p-sm-4 p-md-5 bg-white">
                <div class="text-center mb-4">
                    @if(!empty($profil?->logo))
                        <img src="{{ asset($profil->logo) }}" alt="Logo" width="68" height="68" class="rounded mb-2 object-fit-contain bg-white p-1">
                    @else
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2 fw-bold text-white" style="width: 56px; height: 56px; background-color: #b8864b; font-size: 1.25rem;">DT</div>
                    @endif
                    <h3 class="font-serif-brand fw-bold mb-1">{{ $profil->nama_perusahaan ?? 'DT Furniture' }}</h3>
                    <p class="text-muted small mb-0">Masuk ke Panel Administrator</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success small py-2" role="alert">
                        <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger small py-2" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Email Admin</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="admin@dtfurniture.com"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold small">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password"
                                required
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 py-2 rounded-3 mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login ke Dashboard
                    </button>
                </form>

                <div class="alert alert-warning bg-light border border-warning-subtle rounded-3 p-3 mb-3 text-break" role="note">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div class="small fw-bold text-dark">
                            <i class="bi bi-key-fill text-warning-emphasis me-1"></i> Akun Demo Admin
                        </div>
                        <button type="button" id="btnFillDemo" class="btn btn-sm btn-outline-dark rounded-pill px-3 text-nowrap">
                            <i class="bi bi-magic me-1"></i> Isi Otomatis
                        </button>
                    </div>
                    <div class="small text-secondary lh-base">
                        <div>Email: <code class="text-dark">admin@dtfurniture.com</code></div>
                        <div>Password: <code class="text-dark">password123</code></div>
                    </div>
                </div>

                <div class="text-center border-top pt-3">
                    <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Utama
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnFill = document.getElementById('btnFillDemo');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            if (btnFill && emailInput && passwordInput) {
                btnFill.addEventListener('click', function () {
                    emailInput.value = 'admin@dtfurniture.com';
                    passwordInput.value = 'password123';
                    emailInput.classList.remove('is-invalid');
                    passwordInput.classList.remove('is-invalid');

                    btnFill.innerHTML = '<i class="bi bi-check2 me-1"></i> Terisi!';
                    setTimeout(function () {
                        btnFill.innerHTML = '<i class="bi bi-magic me-1"></i> Isi Otomatis';
                    }, 1500);
                });
            }
        });
    </script>
</body>
</html>
