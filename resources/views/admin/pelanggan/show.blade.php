@extends('layouts.admin')

@section('title', 'Detail Pelanggan - TokoLokal')
@section('page-title', 'Detail Pelanggan')
@section('page-subtitle', $pelanggan->nama_pelanggan)

@section('content')
    <div class="admin-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-start gap-3">
            <div>
                <h2 class="h4 fw-bold mb-1">{{ $pelanggan->nama_pelanggan }}</h2>
                <div class="small text-muted mb-2">Email: {{ $pelanggan->user->email ?? '-' }} &bull; No. HP: {{ $pelanggan->no_hp }}</div>
                <p class="small mb-0"><strong>Alamat:</strong> {{ $pelanggan->alamat }}</p>
            </div>
            <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-toko-outline btn-sm px-3">Kembali</a>
        </div>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="px-4 py-3 border-bottom fw-bold">Riwayat Pesanan ({{ $pelanggan->pesanan->count() }})</div>
        <div class="table-responsive">
            <table class="table table-toko align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggan->pesanan as $pesanan)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $pesanan->kode_pesanan }}</td>
                            <td class="small text-muted">{{ $pesanan->tanggal_pesanan->format('d M Y, H:i') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 {{ $pesanan->statusBadgeClass() }}">
                                    {{ $pesanan->status }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.pesanan.show', $pesanan) }}" class="btn btn-sm btn-toko-outline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Pelanggan ini belum memiliki pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
