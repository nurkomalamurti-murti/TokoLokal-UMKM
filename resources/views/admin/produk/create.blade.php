@extends('layouts.admin')

@section('title', 'Tambah Produk - TokoLokal')
@section('page-title', 'Tambah Produk Baru')
@section('page-subtitle', 'Tambahkan produk UMKM ke katalog TokoLokal')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="admin-card p-4">
                <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    @include('admin.produk._form', ['produk' => null, 'submitLabel' => 'Simpan Produk'])
                </form>
            </div>
        </div>
    </div>
@endsection
