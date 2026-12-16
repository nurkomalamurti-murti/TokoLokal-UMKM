@extends('layouts.admin')

@section('title', 'Detail Kategori - TokoLokal')
@section('page-title', 'Detail Kategori')
@section('page-subtitle', $kategori->nama_kategori)

@section('content')
    <div class="admin-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-start gap-3">
            <div>
                <h2 class="h4 fw-bold mb-1">{{ $kategori->nama_kategori }}</h2>
                <div class="small text-muted mb-2">Slug: <code>{{ $kategori->slug }}</code></div>
                <p class="mb-0">{{ $kategori->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-toko btn-sm px-3">Edit</a>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-toko-outline btn-sm px-3">Kembali</a>
            </div>
        </div>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="px-4 py-3 border-bottom fw-bold">Produk dalam Kategori Ini ({{ $kategori->produk->count() }})</div>
        <div class="table-responsive">
            <table class="table table-toko align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Produk</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori->produk as $produk)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $produk->nama_produk }}</td>
                            <td class="text-end">Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $produk->stok }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Belum ada produk pada kategori ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
