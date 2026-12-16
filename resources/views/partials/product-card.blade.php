<div class="card h-100 toko-product-card border-0">
    <div class="position-relative overflow-hidden" style="border-radius: 1.15rem 1.15rem 0 0; background: #f8f2e9;">
        <a href="{{ route('produk.show', $produk->slug) }}" class="d-block">
            <img
                src="{{ $produk->fotoUrl() }}"
                alt="{{ $produk->nama_produk }}"
                class="w-100 toko-product-img"
                style="height: 215px; object-fit: cover;"
            >
        </a>
        <span class="badge toko-badge-cat position-absolute top-0 start-0 m-3">
            {{ $produk->kategori->nama_kategori ?? 'UMKM' }}
        </span>
        @if ($produk->stok <= 0)
            <span class="badge bg-danger position-absolute top-0 end-0 m-3 rounded-pill px-3 py-2">
                Stok Habis
            </span>
        @elseif ($produk->stok <= 5)
            <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-3 rounded-pill px-3 py-2">
                Sisa {{ $produk->stok }}
            </span>
        @endif
    </div>

    <div class="card-body d-flex flex-column p-4">
        <a href="{{ route('produk.show', $produk->slug) }}" class="text-decoration-none">
            <h3 class="h6 fw-bold mb-2 toko-title-link" style="min-height: 2.6rem;">
                {{ \Illuminate\Support\Str::limit($produk->nama_produk, 54) }}
            </h3>
        </a>

        <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.55;">
            {{ \Illuminate\Support\Str::limit($produk->deskripsi, 76) }}
        </p>

        <div class="d-flex justify-content-between align-items-end mb-3">
            <div>
                <div class="text-muted" style="font-size: 0.72rem;">Harga</div>
                <div class="fs-5 fw-bold" style="color: var(--toko-brown-primary);">
                    Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                </div>
            </div>
            <span class="small text-muted">
                <i class="bi bi-box-seam me-1"></i>Stok: <strong class="text-dark">{{ $produk->stok }}</strong>
            </span>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('produk.show', $produk->slug) }}" class="btn btn-toko-outline btn-sm flex-grow-1 py-2">
                <i class="bi bi-eye me-1"></i>Detail
            </a>
            @if ($produk->stok > 0 && (!auth()->check() || auth()->user()->isPelanggan()))
                <form action="{{ route('cart.add') }}" method="POST" class="flex-grow-1">
                    @csrf
                    <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                    <input type="hidden" name="jumlah" value="1">
                    <button type="submit" class="btn btn-toko btn-sm w-100 py-2">
                        <i class="bi bi-bag-plus me-1"></i>Keranjang
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
