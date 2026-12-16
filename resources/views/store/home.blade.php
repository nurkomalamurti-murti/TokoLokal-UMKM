@extends('layouts.app')

@section('title', 'TokoLokal — Etalase Produk UMKM Pilihan')

@section('content')
    <!-- Hero Section -->
    <section class="toko-hero p-4 p-lg-5 mb-5 position-relative overflow-hidden">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background: #fff; color: var(--toko-brown-primary); border: 1px solid var(--toko-border);">
                    <i class="bi bi-award-fill me-1 text-warning"></i>100% Karya Asli UMKM Indonesia
                </span>
                <h1 class="display-5 fw-bold mb-3" style="color: var(--toko-brown-dark); line-height: 1.2;">
                    Cita Rasa &amp; Kerajinan Lokal, Langsung ke Rumah Anda
                </h1>
                <p class="text-muted mb-4" style="font-size: 1.03rem; line-height: 1.7;">
                    Temukan kopi Nusantara, camilan tradisional, batik cap, kerajinan rotan, hingga perawatan herbal alami dari pelaku UMKM terbaik tanah air.
                </p>

                <form action="{{ route('produk.index') }}" method="GET" class="mb-4">
                    <div class="input-group input-group-lg shadow-sm rounded-4 overflow-hidden bg-white p-1 border">
                        <span class="input-group-text bg-white border-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            class="form-control border-0 shadow-none"
                            placeholder="Cari kopi gayo, batik, keripik, tas rotan..."
                        >
                        <button type="submit" class="btn btn-toko px-4 rounded-3">
                            Jelajahi
                        </button>
                    </div>
                </form>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('produk.index') }}" class="btn btn-toko px-4 py-2">
                        <i class="bi bi-bag-heart me-2"></i>Lihat Semua Produk
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-toko-outline px-4 py-2">
                            <i class="bi bi-person-plus me-2"></i>Gabung Jadi Pelanggan
                        </a>
                    @endguest
                </div>
            </div>

            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="toko-card p-3 p-lg-4 text-center h-100">
                            <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: var(--toko-cream-soft); color: var(--toko-brown-primary);">
                                <i class="bi bi-box2-heart fs-4"></i>
                            </div>
                            <div class="fw-bold fs-4" style="color: var(--toko-brown-dark);">{{ $produkUnggulan->count() }}+</div>
                            <div class="small text-muted">Produk Pilihan</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="toko-card p-3 p-lg-4 text-center h-100">
                            <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: var(--toko-cream-soft); color: var(--toko-brown-primary);">
                                <i class="bi bi-tags fs-4"></i>
                            </div>
                            <div class="fw-bold fs-4" style="color: var(--toko-brown-dark);">{{ $kategoris->count() }}</div>
                            <div class="small text-muted">Kategori UMKM</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-4 rounded-4 text-white" style="background: linear-gradient(135deg, #5a3825 0%, #8a5e3c 100%);">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-shield-check fs-2 text-warning"></i>
                                <div>
                                    <div class="fw-semibold">Transaksi Aman &amp; Transparan</div>
                                    <small style="color: #efe2d3;">Stok real-time dan harga terverifikasi langsung dari server.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kategori Pilihan -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1" style="color: var(--toko-brown-dark);">Jelajahi Kategori</h2>
                <p class="text-muted small mb-0">Pilih kategori produk lokal favorit Anda</p>
            </div>
            <a href="{{ route('produk.index') }}" class="text-decoration-none fw-semibold small" style="color: var(--toko-brown-primary);">
                Semua Kategori <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-3">
            @foreach ($kategoris as $kategori)
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('produk.index', ['kategori' => $kategori->slug]) }}" class="text-decoration-none">
                        <div class="toko-card p-3 h-100 text-center toko-product-card">
                            <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: var(--toko-cream-soft); color: var(--toko-brown-primary);">
                                <i class="bi bi-sparkles bi-shop fs-5"></i>
                            </div>
                            <div class="fw-semibold small mb-1" style="color: var(--toko-brown-dark);">{{ $kategori->nama_kategori }}</div>
                            <span class="badge rounded-pill bg-light text-muted border">{{ $kategori->produk_count }} Produk</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Produk Unggulan -->
    <section>
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1" style="color: var(--toko-brown-dark);">Produk Unggulan UMKM</h2>
                <p class="text-muted small mb-0">Kurasi produk terbaik siap kirim ke seluruh Indonesia</p>
            </div>
            <a href="{{ route('produk.index') }}" class="btn btn-toko-outline btn-sm px-3 py-2">
                Lihat Katalog Lengkap
            </a>
        </div>

        <div class="row g-4">
            @forelse ($produkUnggulan as $produk)
                <div class="col-sm-6 col-lg-3">
                    @include('partials.product-card', ['produk' => $produk])
                </div>
            @empty
                <div class="col-12">
                    <div class="toko-card p-5 text-center text-muted">
                        Belum ada produk tersedia saat ini.
                    </div>
                </div>
            @endforelse
        </div>
    </section>
@endsection
