@extends('layouts.app')

@section('title', 'Daftar Pelanggan - TokoLokal')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-7">
        <div class="toko-card p-4 p-lg-5">
            <div class="text-center mb-4">
                <span class="badge rounded-pill px-3 py-2 mb-2" style="background: var(--toko-cream-soft); color: var(--toko-brown-dark); border: 1px solid var(--toko-border);">
                    <i class="bi bi-person-plus me-1"></i>Registrasi Akun Pelanggan
                </span>
                <h1 class="h3 fw-bold mb-1" style="color: var(--toko-brown-dark);">Buat Akun TokoLokal</h1>
                <p class="text-muted small mb-0">Nikmati kemudahan berbelanja produk UMKM lokal pilihan.</p>
            </div>

            <form action="{{ route('register.store') }}" method="POST" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap Anda" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="no_hp" class="form-label fw-semibold small">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                        <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="form-control @error('no_hp') is-invalid @enderror" placeholder="081234567890" required>
                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label fw-semibold small">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="alamat" class="form-label fw-semibold small">Alamat Pengiriman Lengkap <span class="text-danger">*</span></label>
                        <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" placeholder="Nama jalan, nomor rumah, kecamatan, kota..." required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold small">Kata Sandi <span class="text-danger">*</span></label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-toko w-100 py-2 mt-4 mb-3">
                    <i class="bi bi-check2-circle me-1"></i>Daftar Sekarang
                </button>

                <p class="text-center small text-muted mb-0">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--toko-brown-primary);">Masuk di sini</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
