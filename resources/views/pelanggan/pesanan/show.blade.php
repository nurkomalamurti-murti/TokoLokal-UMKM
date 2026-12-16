@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' - TokoLokal')

@section('content')
    <div class="mb-4">
        <a href="{{ route('pelanggan.pesanan.index') }}" class="text-decoration-none small fw-semibold" style="color: var(--toko-brown-primary);">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat Pesanan
        </a>
    </div>

    <div class="toko-card p-4 p-lg-5">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-4 border-bottom mb-4">
            <div>
                <div class="text-muted small">Kode Pesanan</div>
                <h1 class="h3 fw-bold mb-1" style="color: var(--toko-brown-dark);">{{ $pesanan->kode_pesanan }}</h1>
                <div class="small text-muted">Tanggal: {{ $pesanan->tanggal_pesanan->format('d F Y, H:i') }}</div>
            </div>
            <span class="badge rounded-pill px-4 py-2 fs-6 {{ $pesanan->statusBadgeClass() }}">
                {{ $pesanan->status }}
            </span>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="p-3 rounded-4 h-100" style="background: var(--toko-cream); border: 1px solid var(--toko-border);">
                    <div class="fw-bold small mb-2" style="color: var(--toko-brown-dark);">Informasi Penerima</div>
                    <div class="small"><strong>Nama:</strong> {{ $pesanan->pelanggan->nama_pelanggan }}</div>
                    <div class="small"><strong>No. HP:</strong> {{ $pesanan->pelanggan->no_hp }}</div>
                    <div class="small"><strong>Alamat:</strong> {{ $pesanan->pelanggan->alamat }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-4 h-100 d-flex flex-column justify-content-center" style="background: var(--toko-cream); border: 1px solid var(--toko-border);">
                    <div class="text-muted small">Total Pembayaran</div>
                    <div class="fs-2 fw-bold" style="color: var(--toko-brown-primary);">
                        Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <h2 class="h6 fw-bold mb-3" style="color: var(--toko-brown-dark);">Rincian Produk</h2>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead style="background-color: var(--toko-cream-soft);">
                    <tr>
                        <th>Produk</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanan->detailPesanan as $detail)
                        <tr>
                            <td class="fw-semibold">{{ $detail->produk->nama_produk ?? 'Produk' }}</td>
                            <td class="text-end text-nowrap">Rp {{ number_format((float) $detail->harga, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $detail->jumlah }}</td>
                            <td class="text-end fw-bold text-nowrap">Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
