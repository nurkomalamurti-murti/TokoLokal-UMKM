@extends('layouts.app')

@section('title', $produk->nama_produk . ' - TokoLokal')

@section('content')
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color: var(--toko-brown-primary);">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('produk.index', ['kategori' => $produk->kategori->slug ?? '']) }}" class="text-decoration-none" style="color: var(--toko-brown-primary);">{{ $produk->kategori->nama_kategori ?? 'Produk' }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $produk->nama_produk }}</li>
        </ol>
    </nav>

    <div class="toko-card p-4 p-lg-5 mb-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <div class="rounded-4 overflow-hidden border bg-light">
                    <img src="{{ $produk->fotoUrl() }}" alt="{{ $produk->nama_produk }}" class="w-100" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>

            <div class="col-lg-7">
                <span class="badge toko-badge-cat mb-3">
                    <i class="bi bi-tag me-1"></i>{{ $produk->kategori->nama_kategori ?? 'UMKM' }}
                </span>

                <h1 class="h2 fw-bold mb-2" style="color: var(--toko-brown-dark);">{{ $produk->nama_produk }}</h1>

                <div class="fs-2 fw-bold mb-3" style="color: var(--toko-brown-primary);">
                    Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                </div>

                <div class="mb-4">
                    @if ($produk->stok > 5)
                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2 rounded-pill">
                            <i class="bi bi-check-circle me-1"></i>Stok Tersedia: {{ $produk->stok }} unit
                        </span>
                    @elseif ($produk->stok > 0)
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 rounded-pill">
                            <i class="bi bi-exclamation-circle me-1"></i>Stok Terbatas: Sisa {{ $produk->stok }} unit
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle px-3 py-2 rounded-pill">
                            <i class="bi bi-x-circle me-1"></i>Stok Habis
                        </span>
                    @endif
                </div>

                <div class="p-3 rounded-4 mb-4" style="background-color: var(--toko-cream); border: 1px solid var(--toko-border);">
                    <div class="fw-semibold small mb-1" style="color: var(--toko-brown-dark);">Deskripsi Produk</div>
                    <p class="text-muted mb-0" style="line-height: 1.75;">
                        {{ $produk->deskripsi ?: 'Produk unggulan karya pelaku UMKM Indonesia.' }}
                    </p>
                </div>

                @if ($produk->stok > 0 && (!auth()->check() || auth()->user()->isPelanggan()))
                    <form action="{{ route('cart.add') }}" method="POST" class="row g-2 align-items-center">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                        <div class="col-auto">
                            <label for="jumlah" class="col-form-label fw-semibold small">Jumlah:</label>
                        </div>
                        <div class="col-4 col-sm-3">
                            <input type="number" id="jumlah" name="jumlah" value="1" min="1" max="{{ $produk->stok }}" class="form-control text-center">
                        </div>
                        <div class="col">
                            <button type="submit" class="btn btn-toko px-4 py-2 w-100">
                                <i class="bi bi-bag-plus me-2"></i>Masukkan ke Keranjang
                            </button>
                        </div>
                    </form>
                @elseif (auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-toko-outline px-4 py-2">
                        <i class="bi bi-pencil-square me-1"></i>Edit Produk di Admin
                    </a>
                @endif
            </div>
        </div>
    </div>

    @if ($produkTerkait->isNotEmpty())
        <section>
            <h2 class="h4 fw-bold mb-4" style="color: var(--toko-brown-dark);">Produk Serupa Lainnya</h2>
            <div class="row g-4">
                @foreach ($produkTerkait as $item)
                    <div class="col-sm-6 col-lg-3">
                        @include('partials.product-card', ['produk' => $item])
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
