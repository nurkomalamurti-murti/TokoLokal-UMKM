@extends('layouts.app')

@section('title', 'Masuk - TokoLokal')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-lg-9">
        <div class="toko-card overflow-hidden">
            <div class="row g-0">
                <div class="col-md-5 p-4 p-lg-5 d-flex flex-column justify-content-between text-white" style="background: linear-gradient(155deg, #4a2c1d 0%, #8a5e3c 100%);">
                    <div>
                        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.18);">
                            <i class="bi bi-stars me-1"></i>UMKM Nusantara
                        </span>
                        <h1 class="h3 fw-bold mb-3">Selamat Datang Kembali di TokoLokal</h1>
                        <p class="small mb-0" style="color: #efe1d1; line-height: 1.7;">
                            Masuk untuk melanjutkan belanja produk artisan lokal atau mengelola etalase toko UMKM Anda.
                        </p>
                    </div>

                    <div class="mt-4 p-3 rounded-4 small" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.18);">
                        <div class="fw-semibold mb-1"><i class="bi bi-key me-1"></i>Akun Uji (Pengembangan):</div>
                        <div>Admin: <code>admin@tokolokal.id</code></div>
                        <div>Pelanggan: <code>siti@tokolokal.id</code></div>
                        <div class="mt-1 text-warning">Kata sandi: <code>password123</code></div>
                    </div>
                </div>

                <div class="col-md-7 p-4 p-lg-5 bg-white">
                    <h2 class="h4 fw-bold mb-1" style="color: var(--toko-brown-dark);">Masuk ke Akun</h2>
                    <p class="text-muted small mb-4">Masukkan email dan kata sandi yang terdaftar.</p>

                    <form action="{{ route('login.attempt') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="contoh@email.com"
                                    required
                                    autofocus
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan kata sandi"
                                    required
                                >
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small" for="remember">Ingat saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-toko w-100 py-2 mb-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Sekarang
                        </button>

                        <p class="text-center small text-muted mb-0">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--toko-brown-primary);">
                                Daftar Pelanggan
                            </a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
