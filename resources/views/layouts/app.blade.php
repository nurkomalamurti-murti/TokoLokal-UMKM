<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokoLokal — Toko Online UMKM Nusantara')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --toko-cream: #faf6f0;
            --toko-cream-soft: #f3ece1;
            --toko-border: #e7d9c7;
            --toko-brown-dark: #3d2416;
            --toko-brown-primary: #6f4e37;
            --toko-brown-hover: #583c29;
            --toko-caramel: #c89b6e;
            --toko-text: #3a2b22;
        }

        body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            background-color: var(--toko-cream);
            color: var(--toko-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .toko-navbar {
            background: rgba(255, 253, 249, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--toko-border);
        }

        .toko-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #6f4e37 0%, #a47148 100%);
            color: #fffaf3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px rgba(111, 78, 55, 0.25);
        }

        .toko-nav-link {
            color: var(--toko-brown-dark);
            font-weight: 500;
            font-size: 0.92rem;
            border-radius: 999px;
            padding: 0.5rem 1rem !important;
            transition: all 0.2s ease;
        }

        .toko-nav-link:hover,
        .toko-nav-link.active {
            background-color: var(--toko-cream-soft);
            color: var(--toko-brown-primary);
        }

        .btn-toko {
            background: linear-gradient(135deg, var(--toko-brown-primary) 0%, #8a5e3c 100%);
            border: none;
            color: #ffffff;
            font-weight: 500;
            border-radius: 0.75rem;
            transition: all 0.22s ease;
            box-shadow: 0 4px 12px rgba(111, 78, 55, 0.2);
        }

        .btn-toko:hover,
        .btn-toko:focus {
            background: linear-gradient(135deg, var(--toko-brown-hover) 0%, var(--toko-brown-primary) 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(111, 78, 55, 0.28);
        }

        .btn-toko-outline {
            background-color: #ffffff;
            border: 1.5px solid var(--toko-border);
            color: var(--toko-brown-dark);
            font-weight: 500;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }

        .btn-toko-outline:hover {
            background-color: var(--toko-cream-soft);
            border-color: var(--toko-brown-primary);
            color: var(--toko-brown-primary);
        }

        .toko-card {
            background-color: #ffffff;
            border: 1px solid var(--toko-border);
            border-radius: 1.2rem;
            box-shadow: 0 10px 30px rgba(74, 44, 29, 0.05);
        }

        .toko-product-card {
            background-color: #ffffff;
            border-radius: 1.15rem;
            box-shadow: 0 8px 24px rgba(74, 44, 29, 0.06);
            transition: transform 0.26s ease, box-shadow 0.26s ease;
        }

        .toko-product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(74, 44, 29, 0.12);
        }

        .toko-product-img {
            transition: transform 0.35s ease;
        }

        .toko-product-card:hover .toko-product-img {
            transform: scale(1.04);
        }

        .toko-badge-cat {
            background-color: rgba(255, 252, 247, 0.92);
            color: var(--toko-brown-dark);
            border: 1px solid var(--toko-border);
            backdrop-filter: blur(6px);
            font-weight: 600;
            font-size: 0.72rem;
            border-radius: 999px;
            padding: 0.4rem 0.8rem;
        }

        .toko-title-link {
            color: var(--toko-brown-dark);
            transition: color 0.2s ease;
        }

        .toko-title-link:hover {
            color: var(--toko-brown-primary);
        }

        .toko-hero {
            background: radial-gradient(circle at top right, #eddcc6 0%, #f7efe3 45%, #ffffff 100%);
            border: 1px solid var(--toko-border);
            border-radius: 1.6rem;
            box-shadow: 0 18px 40px rgba(74, 44, 29, 0.08);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--toko-caramel);
            box-shadow: 0 0 0 0.25rem rgba(111, 78, 55, 0.14);
        }

        .pagination .page-link {
            color: var(--toko-brown-dark);
            border-color: var(--toko-border);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--toko-brown-primary);
            border-color: var(--toko-brown-primary);
            color: #ffffff;
        }

        footer.toko-footer {
            margin-top: auto;
            background: #3d2416;
            color: #efe4d6;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $cartCount = array_sum(session('cart', []));
    @endphp

    <nav class="navbar navbar-expand-lg toko-navbar sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" style="color: var(--toko-brown-dark);" href="{{ route('home') }}">
                <span class="toko-brand-icon">
                    <i class="bi bi-shop-window fs-5"></i>
                </span>
                <div>
                    <div class="lh-1" style="font-size: 1.1rem;">TokoLokal</div>
                    <small class="text-muted fw-normal" style="font-size: 0.68rem;">Karya UMKM Nusantara</small>
                </div>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto gap-1 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link toko-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-house-heart me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link toko-nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">
                            <i class="bi bi-grid me-1"></i>Katalog Produk
                        </a>
                    </li>
                    @auth
                        @if (auth()->user()->isPelanggan())
                            <li class="nav-item">
                                <a class="nav-link toko-nav-link {{ request()->routeIs('pelanggan.pesanan.*') ? 'active' : '' }}" href="{{ route('pelanggan.pesanan.index') }}">
                                    <i class="bi bi-receipt me-1"></i>Pesanan Saya
                                </a>
                            </li>
                        @elseif (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link toko-nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i>Dashboard Admin
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @if (!auth()->check() || auth()->user()->isPelanggan())
                        <a href="{{ route('cart.index') }}" class="btn btn-toko-outline position-relative px-3 py-2">
                            <i class="bi bi-bag me-1"></i>Keranjang
                            @if ($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    @endif

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-toko-outline px-3 py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-toko px-3 py-2">Daftar</a>
                    @else
                        <div class="dropdown">
                            <button class="btn btn-toko dropdown-toggle px-3 py-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 16) }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 p-2 mt-2">
                                <li class="px-3 py-2 small text-muted border-bottom mb-1">
                                    <div class="fw-semibold text-dark">{{ auth()->user()->name }}</div>
                                    <span class="badge bg-light text-dark border mt-1 text-capitalize">{{ auth()->user()->role }}</span>
                                </li>
                                @if (auth()->user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item rounded-3 py-2" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="dropdown-item rounded-3 py-2" href="{{ route('pelanggan.profil') }}">
                                            <i class="bi bi-person-gear me-2"></i>Profil Saya
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded-3 py-2" href="{{ route('pelanggan.pesanan.index') }}">
                                            <i class="bi bi-bag-check me-2"></i>Riwayat Pesanan
                                        </a>
                                    </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-3 py-2 text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4 py-md-5 flex-grow-1">
        <div class="container">
            @include('partials.alerts')
            @yield('content')
        </div>
    </main>

    <footer class="toko-footer py-4">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-shop-window fs-5 text-warning"></i>
                        <span class="fw-bold fs-5">TokoLokal</span>
                    </div>
                    <p class="small mb-0" style="color: #d8c6b2;">
                        Mendukung UMKM lokal Indonesia bertumbuh melalui etalase produk asli Nusantara yang terpercaya.
                    </p>
                </div>
                <div class="col-md-6 text-md-end small" style="color: #d8c6b2;">
                    <div>&copy; {{ date('Y') }} TokoLokal UMKM &bull; Laravel 12 &amp; Bootstrap 5</div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>
</html>
