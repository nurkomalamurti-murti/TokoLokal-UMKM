@extends('layouts.admin')

@section('title', 'Kelola Kategori - TokoLokal')
@section('page-title', 'Manajemen Kategori')
@section('page-subtitle', 'Kelola kategori produk UMKM')

@section('content')
    <div class="admin-card p-4 mb-4">
        <div class="row g-2 align-items-center justify-content-between">
            <div class="col-md-7">
                <form action="{{ route('admin.kategori.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau slug kategori...">
                    <button type="submit" class="btn btn-toko px-4">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-toko-outline">Reset</a>
                    @endif
                </form>
            </div>
            <div class="col-md-auto text-md-end">
                <a href="{{ route('admin.kategori.create') }}" class="btn btn-toko px-4">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Kategori
                </a>
            </div>
        </div>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-toko align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Produk</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $kategori)
                        <tr>
                            <td class="ps-4 text-muted">{{ $kategoris->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $kategori->nama_kategori }}</td>
                            <td><code>{{ $kategori->slug }}</code></td>
                            <td><span class="badge bg-light text-dark border">{{ $kategori->produk_count }} Produk</span></td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.kategori.show', $kategori) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form id="del-kat-{{ $kategori->id }}" action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-kat-{{ $kategori->id }}', '{{ addslashes($kategori->nama_kategori) }}')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kategoris->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $kategoris->links() }}
            </div>
        @endif
    </div>
@endsection
