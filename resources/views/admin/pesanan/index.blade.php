@extends('layouts.admin')

@section('title', 'Kelola Pesanan - TokoLokal')
@section('page-title', 'Manajemen Pesanan')
@section('page-subtitle', 'Pantau seluruh transaksi dan perbarui status pesanan')

@section('content')
    <div class="admin-card p-4 mb-4">
        <form action="{{ route('admin.pesanan.index') }}" method="GET" class="row g-2">
            <div class="col-md">
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari kode pesanan atau nama pelanggan...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach ($statusList as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-toko px-4">Filter</button>
                @if ($search !== '' || $status !== '')
                    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-toko-outline">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-toko align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanans as $pesanan)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $pesanan->kode_pesanan }}</td>
                            <td>{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</td>
                            <td class="small text-muted">{{ $pesanan->tanggal_pesanan->format('d M Y, H:i') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 {{ $pesanan->statusBadgeClass() }}">
                                    {{ $pesanan->status }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.pesanan.show', $pesanan) }}" class="btn btn-sm btn-toko px-3">Detail &amp; Status</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data pesanan.</td>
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
