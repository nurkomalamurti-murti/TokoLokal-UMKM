@extends('layouts.admin')

@section('title', 'Data Pelanggan - TokoLokal')
@section('page-title', 'Data Pelanggan')
@section('page-subtitle', 'Pantau daftar pelanggan dan riwayat pesanannya')

@section('content')
    <div class="admin-card p-4 mb-4">
        <form action="{{ route('admin.pelanggan.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama, email, nomor HP, atau alamat pelanggan...">
            <button type="submit" class="btn btn-toko px-4">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-toko-outline">Reset</a>
            @endif
        </form>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-toko align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Nama Pelanggan</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Jumlah Pesanan</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggans as $pelanggan)
                        <tr>
                            <td class="ps-4 text-muted">{{ $pelanggans->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $pelanggan->nama_pelanggan }}</td>
                            <td class="small text-muted">{{ $pelanggan->user->email ?? '-' }}</td>
                            <td>{{ $pelanggan->no_hp }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $pelanggan->pesanan_count }} Pesanan</span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.pelanggan.show', $pelanggan) }}" class="btn btn-sm btn-toko-outline">Lihat Riwayat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pelanggans->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $pelanggans->links() }}
            </div>
        @endif
    </div>
@endsection
