@extends('layouts.admin')

@section('title', 'Edit Produk - TokoLokal')
@section('page-title', 'Edit Produk')
@section('page-subtitle', 'Perbarui informasi produk: ' . $produk->nama_produk)

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="admin-card p-4">
                <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
                    @include('admin.produk._form', ['produk' => $produk, 'submitLabel' => 'Perbarui Produk'])
                </form>
            </div>
        </div>
    </div>
@endsection
