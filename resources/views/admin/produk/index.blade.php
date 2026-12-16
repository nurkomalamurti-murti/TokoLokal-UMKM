@extends('layouts.admin')

@section('title', 'Kelola Produk - TokoLokal')
@section('page-title', 'Manajemen Produk')
@section('page-subtitle', 'Kelola produk, stok, harga, dan foto produk UMKM')

@section('content')
    <div class="admin-card p-4 mb-4">
        <div class="row g-2 align-items-center justify-content-between">
            <div class="col-lg-8">
                <form action="{{ route('admin.produk.index') }}" method="GET" class="row g-2">
                    <div class="col-sm">
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau slug produk...">
                    </div>
                    <div class="col-sm-4">
                        <select name="kategori_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoris as $kat)
                                <option value="{{ $kat->id }}" {{ (string) $kategoriId === (string) $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-auto d-flex gap-2">
                        <button type="submit" class="btn btn-toko px-3">Filter</button>
                        @if ($search !== '' || $kategoriId)
                            <a href="{{ route('admin.produk.index') }}" class="btn btn-toko-outline">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
            <div class="col-lg-auto text-lg-end">
                <a href="{{ route('admin.produk.create') }}" class="btn btn-toko px-4">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Produk
                </a>
            </div>
        </div>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-toko align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produks as $produk)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $produk->fotoUrl() }}" alt="{{ $produk->nama_produk }}" class="rounded-3 border" style="width: 56px; height: 56px; object-fit: cover;">
                                    <div>
                                        <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                                        <small class="text-muted"><code>{{ $produk->slug }}</code></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $produk->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td class="text-end fw-semibold text-nowrap">Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if ($produk->stok <= 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif ($produk->stok <= 5)
                                    <span class="badge bg-warning text-dark">{{ $produk->stok }}</span>
                                @else
                                    <span class="badge bg-success-subtle text-success-emphasis border">{{ $produk->stok }}</span>
                                @endif
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.produk.show', $produk) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form id="del-prod-{{ $produk->id }}" action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-prod-{{ $produk->id }}', '{{ addslashes($produk->nama_produk) }}')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($produks->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $produks->links() }}
            </div>
        @endif
    </div>
@endsection
