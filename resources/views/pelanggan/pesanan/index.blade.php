@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya - TokoLokal')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: var(--toko-brown-dark);">Riwayat Pesanan Saya</h1>
            <p class="text-muted small mb-0">Pantau status pesanan Anda di TokoLokal.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="btn btn-toko px-4">
            <i class="bi bi-bag-plus me-1"></i>Belanja Lagi
        </a>
    </div>

    <div class="toko-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead style="background-color: var(--toko-cream-soft);">
                    <tr>
                        <th class="ps-4">Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th>Item</th>
                        <th class="text-end">Total Harga</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanans as $pesanan)
                        <tr>
                            <td class="ps-4 fw-bold" style="color: var(--toko-brown-dark);">{{ $pesanan->kode_pesanan }}</td>
                            <td class="small text-muted">{{ $pesanan->tanggal_pesanan->format('d M Y, H:i') }}</td>
                            <td class="small">{{ $pesanan->detailPesanan->sum('jumlah') }} produk</td>
                            <td class="text-end fw-bold text-nowrap" style="color: var(--toko-brown-primary);">
                                Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 {{ $pesanan->statusBadgeClass() }}">
                                    {{ $pesanan->status }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('pelanggan.pesanan.show', $pesanan) }}" class="btn btn-sm btn-toko-outline px-3">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Anda belum memiliki riwayat pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pesanans->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $pesanans->links() }}
            </div>
        @endif
    </div>
@endsection
