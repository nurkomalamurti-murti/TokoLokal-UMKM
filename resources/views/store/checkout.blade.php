@extends('layouts.app')

@section('title', 'Checkout Pesanan - TokoLokal')

@section('content')
    <div class="mb-4">
        <a href="{{ route('cart.index') }}" class="text-decoration-none small fw-semibold" style="color: var(--toko-brown-primary);">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Keranjang
        </a>
        <h1 class="h3 fw-bold mt-2 mb-1" style="color: var(--toko-brown-dark);">Checkout Pesanan</h1>
        <p class="text-muted small mb-0">Lengkapi informasi pengiriman. Harga dan ketersediaan stok diverifikasi otomatis oleh server.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="toko-card p-4">
                <h2 class="h5 fw-bold mb-3" style="color: var(--toko-brown-dark);">
                    <i class="bi bi-geo-alt me-2"></i>Data Pengiriman
                </h2>

                <form action="{{ route('checkout.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="nama_pelanggan" class="form-label fw-semibold small">Nama Penerima <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="nama_pelanggan"
                            name="nama_pelanggan"
                            value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}"
                            class="form-control @error('nama_pelanggan') is-invalid @enderror"
                            required
                        >
                        @error('nama_pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="no_hp" class="form-label fw-semibold small">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                        <input
                            type="tel"
                            id="no_hp"
                            name="no_hp"
                            value="{{ old('no_hp', $pelanggan->no_hp === '-' ? '' : $pelanggan->no_hp) }}"
                            class="form-control @error('no_hp') is-invalid @enderror"
                            placeholder="081234567890"
                            required
                        >
                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="alamat" class="form-label fw-semibold small">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="3"
                            class="form-control @error('alamat') is-invalid @enderror"
                            placeholder="Masukkan alamat pengiriman lengkap..."
                            required
                        >{{ old('alamat', $pelanggan->alamat === '-' ? '' : $pelanggan->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-toko w-100 py-2 fs-6">
                        <i class="bi bi-shield-check me-2"></i>Konfirmasi &amp; Buat Pesanan
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="toko-card p-4">
                <h2 class="h5 fw-bold mb-3" style="color: var(--toko-brown-dark);">
                    <i class="bi bi-receipt me-2"></i>Ringkasan Pesanan
                </h2>

                <div class="d-flex flex-column gap-3 mb-3">
                    @foreach ($items as $item)
                        <div class="d-flex justify-content-between align-items-start border-bottom pb-2">
                            <div class="pe-2">
                                <div class="fw-semibold small">{{ $item['produk']->nama_produk }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">
                                    {{ $item['jumlah'] }} &times; Rp {{ number_format((float) $item['produk']->harga, 0, ',', '.') }}
                                </div>
                            </div>
                            <div class="fw-semibold small text-nowrap">
                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2">
                    <span class="fw-bold">Total Pembayaran</span>
                    <span class="fs-4 fw-bold" style="color: var(--toko-brown-primary);">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

                <div class="mt-3 p-3 rounded-3 small" style="background: var(--toko-cream); border: 1px solid var(--toko-border);">
                    <i class="bi bi-lock-fill me-1 text-success"></i>
                    Harga dan stok dikunci secara atomik di database saat transaksi diproses.
                </div>
            </div>
        </div>
    </div>
@endsection
