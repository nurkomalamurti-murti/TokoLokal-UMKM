@extends('layouts.admin')

@section('title', 'Edit Kategori - TokoLokal')
@section('page-title', 'Edit Kategori')
@section('page-subtitle', 'Perbarui kategori: ' . $kategori->nama_kategori)

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="admin-card p-4">
                <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    @include('admin.kategori._form', ['kategori' => $kategori, 'submitLabel' => 'Perbarui Kategori'])
                </form>
            </div>
        </div>
    </div>
@endsection
