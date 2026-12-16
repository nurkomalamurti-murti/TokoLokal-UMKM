@extends('layouts.app')

@section('title', 'Katalog Produk - TokoLokal')

@section('content')
    <div class="toko-card p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-5">
                <h1 class="h3 fw-bold mb-1" style="color: var(--toko-brown-dark);">Katalog Produk UMKM</h1>
                <p class="text-muted small mb-0">Temukan {{ $produks->total() }} produk lokal berkualitas pilihan kami.</p>
            </div>

            <div class="col-lg-7">
                <form action="{{ route('produk.index') }}" method="GET" class="row g-2">
                    @if ($kategoriSlug !== '')
                        <input type="hidden" name="kategori" value="{{ $kategoriSlug }}">
                    @endif
                    <div class="col-sm">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau deskripsi produk...">
                        </div>
                    </div>
                    <div class="col-sm-auto">
                        <select name="sort" class="form-select" onchange="this.form.submit()">
                            <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="termurah" {{ $sort === 'termurah' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="termahal" {{ $sort === 'termahal' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </div>
                    <div class="col-sm-auto">
                        <button type="submit" class="btn btn-toko px-4 w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Category Filter Pills -->
        <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
            <a
                href="{{ route('produk.index', array_filter(['search' => $search, 'sort' => $sort])) }}"
                class="btn btn-sm rounded-pill px-3 {{ $kategoriSlug === '' ? 'btn-toko' : 'btn-toko-outline' }}"
            >
                Semua Kategori
            </a>
            @foreach ($kategoris as $kat)
                <a
                    href="{{ route('produk.index', array_filter(['kategori' => $kat->slug, 'search' => $search, 'sort' => $sort])) }}"
                    class="btn btn-sm rounded-pill px-3 {{ $kategoriSlug === $kat->slug ? 'btn-toko' : 'btn-toko-outline' }}"
                >
                    {{ $kat->nama_kategori }} ({{ $kat->produk_count }})
                </a>
            @endforeach
        </div>
    </div>

    <div class="row g-4">
        @forelse ($produks as $produk)
            <div class="col-sm-6 col-lg-4">
                @include('partials.product-card', ['produk' => $produk])
            </div>
        @empty
            <div class="col-12">
                <div class="toko-card p-5 text-center">
                    <i class="bi bi-search fs-1 text-muted d-block mb-2"></i>
                    <h2 class="h5 fw-bold">Produk tidak ditemukan</h2>
                    <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                    <a href="{{ route('produk.index') }}" class="btn btn-toko-outline">Reset Filter</a>
                </div>
            </div>
        @endforelse
    </div>

    @if ($produks->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $produks->links() }}
        </div>
    @endif
@endsection
