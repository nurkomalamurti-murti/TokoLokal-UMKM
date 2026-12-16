@extends('layouts.admin')

@section('title', 'Detail Produk - TokoLokal')
@section('page-title', 'Detail Produk')
@section('page-subtitle', $produk->nama_produk)

@section('content')
    <div class="admin-card p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-4">
                <img src="{{ $produk->fotoUrl() }}" alt="{{ $produk->nama_produk }}" class="w-100 rounded-4 border" style="max-height: 300px; object-fit: cover;">
            </div>
            <div class="col-md-8">
                <span class="badge bg-light text-dark border mb-2">{{ $produk->kategori->nama_kategori ?? '-' }}</span>
                <h2 class="h4 fw-bold mb-1">{{ $produk->nama_produk }}</h2>
                <div class="small text-muted mb-3">Slug: <code>{{ $produk->slug }}</code></div>
                <div class="fs-4 fw-bold mb-2" style="color: var(--toko-brown-primary);">
                    Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                </div>
                <div class="mb-3">Stok tersedia: <strong>{{ $produk->stok }}</strong></div>
                <p class="text-muted">{{ $produk->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-toko px-4">Edit Produk</a>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-toko-outline px-4">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
