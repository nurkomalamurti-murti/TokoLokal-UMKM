@extends('layouts.admin')

@section('title', 'Tambah Kategori - TokoLokal')
@section('page-title', 'Tambah Kategori')
@section('page-subtitle', 'Buat kategori produk baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="admin-card p-4">
                <form action="{{ route('admin.kategori.store') }}" method="POST" novalidate>
                    @csrf
                    @include('admin.kategori._form', ['kategori' => null, 'submitLabel' => 'Simpan Kategori'])
                </form>
            </div>
        </div>
    </div>
@endsection
