<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - TokoLokal')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --toko-cream: #faf6f0;
            --toko-cream-soft: #f3ece1;
            --toko-border: #e6d7c4;
            --toko-brown-dark: #3d2416;
            --toko-brown-primary: #6f4e37;
            --toko-brown-hover: #583c29;
            --toko-caramel: #c89b6e;
        }

        body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            background-color: var(--toko-cream);
            color: #3a2b22;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 265px;
            min-height: 100vh;
            background: linear-gradient(180deg, #3d2416 0%, #523221 100%);
            color: #f6ede2;
            position: sticky;
            top: 0;
            flex-shrink: 0;
        }

        .admin-nav-link {
            color: #e7d8c6;
            border-radius: 0.75rem;
            padding: 0.72rem 1rem;
            font-size: 0.92rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .admin-nav-link:hover {
            background-color: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .admin-nav-link.active {
            background: linear-gradient(135deg, #c89b6e 0%, #a9784a 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .admin-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--toko-border);
        }

        .admin-card {
            background-color: #ffffff;
            border: 1px solid var(--toko-border);
            border-radius: 1.15rem;
            box-shadow: 0 8px 24px rgba(74, 44, 29, 0.05);
        }

        .btn-toko {
            background: linear-gradient(135deg, var(--toko-brown-primary) 0%, #8a5e3c 100%);
            border: none;
            color: #ffffff;
            font-weight: 500;
            border-radius: 0.7rem;
        }

        .btn-toko:hover,
        .btn-toko:focus {
            background: linear-gradient(135deg, var(--toko-brown-hover) 0%, var(--toko-brown-primary) 100%);
            color: #ffffff;
        }

        .btn-toko-outline {
            background-color: #ffffff;
            border: 1.5px solid var(--toko-border);
            color: var(--toko-brown-dark);
            border-radius: 0.7rem;
        }

        .btn-toko-outline:hover {
            background-color: var(--toko-cream-soft);
            color: var(--toko-brown-primary);
        }

        .table-toko thead th {
            background-color: var(--toko-cream-soft);
            color: var(--toko-brown-dark);
            font-weight: 600;
            border-bottom: 2px solid var(--toko-border);
            white-space: nowrap;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--toko-caramel);
            box-shadow: 0 0 0 0.25rem rgba(111, 78, 55, 0.14);
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                width: 100%;
                min-height: auto;
                position: static;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex flex-column flex-lg-row min-vh-100">
        <!-- Sidebar Admin -->
        <aside class="admin-sidebar p-3 p-lg-4 d-flex flex-column">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-white d-flex align-items-center gap-2">
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(255,255,255,0.16);">
                        <i class="bi bi-shop-window fs-5"></i>
                    </span>
                    <div>
                        <div class="fw-bold lh-1">TokoLokal</div>
                        <small style="color: #d8c2a8; font-size: 0.72rem;">Panel Admin UMKM</small>
                    </div>
                </a>
                <button class="btn btn-sm btn-outline-light d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenu">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="collapse d-lg-block flex-grow-1" id="adminMenu">
                <nav class="d-flex flex-column gap-1">
                    <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.kategori.index') }}" class="admin-nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i><span>Kategori</span>
                    </a>
                    <a href="{{ route('admin.produk.index') }}" class="admin-nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i><span>Produk</span>
                    </a>
                    <a href="{{ route('admin.pelanggan.index') }}" class="admin-nav-link {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i><span>Pelanggan</span>
                    </a>
                    <a href="{{ route('admin.pesanan.index') }}" class="admin-nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                        <i class="bi bi-receipt-cutoff"></i><span>Pesanan</span>
                    </a>
                </nav>

                <hr class="my-4" style="border-color: rgba(255,255,255,0.15);">

                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('home') }}" class="admin-nav-link">
                        <i class="bi bi-storefront bi-globe"></i><span>Lihat Toko Publik</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="admin-nav-link w-100 border-0 bg-transparent text-start text-warning">
                            <i class="bi bi-box-arrow-right"></i><span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-grow-1 d-flex flex-column">
            <header class="admin-topbar px-4 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h5 fw-bold mb-0" style="color: var(--toko-brown-dark);">@yield('page-title', 'Dashboard Admin')</h1>
                    <small class="text-muted">@yield('page-subtitle', 'Kelola toko online UMKM TokoLokal')</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill px-3 py-2" style="background-color: var(--toko-cream-soft); color: var(--toko-brown-dark); border: 1px solid var(--toko-border);">
                        <i class="bi bi-person-badge me-1"></i>{{ auth()->user()->name }}
                    </span>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(formId, itemName) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                html: 'Apakah Anda yakin ingin menghapus <strong>' + itemName + '</strong>?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b02a37',
                cancelButtonColor: '#6f4e37',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#fffdf9',
                color: '#3d2416'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
