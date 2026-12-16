@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' - TokoLokal')
@section('page-title', 'Detail Pesanan')
@section('page-subtitle', $pesanan->kode_pesanan)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.pesanan.index') }}" class="text-decoration-none small fw-semibold" style="color: var(--toko-brown-primary);">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pesanan
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom">
                    <div>
                        <h2 class="h5 fw-bold mb-0">{{ $pesanan->kode_pesanan }}</h2>
                        <small class="text-muted">Tanggal: {{ $pesanan->tanggal_pesanan->format('d F Y, H:i') }}</small>
                    </div>
                    <span class="badge rounded-pill px-3 py-2 fs-6 {{ $pesanan->statusBadgeClass() }}">
                        {{ $pesanan->status }}
                    </span>
                </div>

                <h3 class="h6 fw-bold mb-3">Item Pesanan</h3>
                <div class="table-responsive">
                    <table class="table table-toko align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan->detailPesanan as $detail)
                                <tr>
                                    <td class="fw-semibold">{{ $detail->produk->nama_produk ?? '-' }}</td>
                                    <td class="text-end">Rp {{ number_format((float) $detail->harga, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $detail->jumlah }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total Harga</td>
                                <td class="text-end fs-5 fw-bold" style="color: var(--toko-brown-primary);">
                                    Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-4 mb-4">
                <h3 class="h6 fw-bold mb-3">Data Pelanggan</h3>
                <div class="small mb-1"><strong>Nama:</strong> {{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</div>
                <div class="small mb-1"><strong>Email:</strong> {{ $pesanan->pelanggan->user->email ?? '-' }}</div>
                <div class="small mb-1"><strong>No. HP:</strong> {{ $pesanan->pelanggan->no_hp ?? '-' }}</div>
                <div class="small mb-0"><strong>Alamat:</strong> {{ $pesanan->pelanggan->alamat ?? '-' }}</div>
            </div>

            <div class="admin-card p-4">
                <h3 class="h6 fw-bold mb-3">Perbarui Status Pesanan</h3>
                <form action="{{ route('admin.pesanan.updateStatus', $pesanan) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="status" class="form-label small fw-semibold">Status Berikutnya</label>
                        <select name="status" id="status" class="form-select">
                            @foreach ($allowedStatuses as $st)
                                <option value="{{ $st }}" {{ $pesanan->status === $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Transisi status dibatasi agar alur pesanan tetap konsisten.</div>
                    </div>
                    <button type="submit" class="btn btn-toko w-100">Simpan Status</button>
                </form>
            </div>
        </div>
    </div>
@endsection
