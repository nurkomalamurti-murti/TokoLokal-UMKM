@extends('layouts.app')

@section('title', 'Keranjang Belanja - TokoLokal')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: var(--toko-brown-dark);">Keranjang Belanja</h1>
            <p class="text-muted small mb-0">Periksa kembali jumlah produk sebelum melanjutkan ke checkout.</p>
        </div>
        @if (!empty($items))
            <form id="clearCartForm" action="{{ route('cart.clear') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-outline-danger btn-sm rounded-3" onclick="confirmClearCart()">
                    <i class="bi bi-trash me-1"></i>Kosongkan Keranjang
                </button>
            </form>
        @endif
    </div>

    @if (empty($items))
        <div class="toko-card p-5 text-center">
            <i class="bi bi-bag-x fs-1 d-block mb-3" style="color: var(--toko-caramel);"></i>
            <h2 class="h5 fw-bold mb-2">Keranjang Anda Masih Kosong</h2>
            <p class="text-muted small mb-4">Yuk, dukung pelaku UMKM dengan memilih produk unggulan di katalog kami!</p>
            <a href="{{ route('produk.index') }}" class="btn btn-toko px-4 py-2">
                <i class="bi bi-grid me-1"></i>Belanja Sekarang
            </a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="toko-card p-3 p-md-4">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="small text-muted">
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center" style="width: 145px;">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    @php $p = $item['produk']; @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $p->fotoUrl() }}" alt="{{ $p->nama_produk }}" class="rounded-3 border" style="width: 64px; height: 64px; object-fit: cover;">
                                                <div>
                                                    <a href="{{ route('produk.show', $p->slug) }}" class="fw-semibold text-decoration-none toko-title-link">
                                                        {{ $p->nama_produk }}
                                                    </a>
                                                    <div class="small text-muted">Stok tersedia: {{ $p->stok }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            Rp {{ number_format((float) $p->harga, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <form action="{{ route('cart.update', $p) }}" method="POST" class="d-flex gap-1 justify-content-center">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1" max="{{ $p->stok }}" class="form-control form-control-sm text-center" style="width: 66px;">
                                                <button type="submit" class="btn btn-sm btn-toko-outline" title="Perbarui jumlah">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end fw-bold text-nowrap" style="color: var(--toko-brown-primary);">
                                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-end">
                                            <form action="{{ route('cart.remove', $p) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus item">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="toko-card p-4">
                    <h2 class="h5 fw-bold mb-3" style="color: var(--toko-brown-dark);">Ringkasan Belanja</h2>
                    <div class="d-flex justify-content-between small text-muted mb-2">
                        <span>Total Item</span>
                        <span>{{ array_sum(array_column($items, 'jumlah')) }} unit</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3 border-top border-bottom my-3">
                        <span class="fw-semibold">Estimasi Total</span>
                        <span class="fs-5 fw-bold" style="color: var(--toko-brown-primary);">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    @auth
                        @if (auth()->user()->isPelanggan())
                            <a href="{{ route('checkout.index') }}" class="btn btn-toko w-100 py-2">
                                <i class="bi bi-bag-check me-1"></i>Lanjut ke Checkout
                            </a>
                        @else
                            <div class="alert alert-warning small mb-0">
                                Anda login sebagai Admin. Gunakan akun Pelanggan untuk melakukan checkout.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-toko w-100 py-2 mb-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk untuk Checkout
                        </a>
                        <p class="small text-muted text-center mb-0">
                            Belum punya akun? <a href="{{ route('register') }}" style="color: var(--toko-brown-primary);">Daftar sekarang</a>
                        </p>
                    @endauth
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function confirmClearCart() {
        Swal.fire({
            title: 'Kosongkan Keranjang?',
            text: 'Semua produk di keranjang belanja akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b02a37',
            cancelButtonColor: '#6f4e37',
            confirmButtonText: 'Ya, Kosongkan',
            cancelButtonText: 'Batal',
            background: '#fffdf9',
            color: '#3d2416'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('clearCartForm').submit();
            }
        });
    }
</script>
@endpush
