@extends('layouts.app')

@section('title', 'Profil Saya - TokoLokal')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="toko-card p-4 p-lg-5">
            <h1 class="h4 fw-bold mb-1" style="color: var(--toko-brown-dark);">Profil Pelanggan</h1>
            <p class="text-muted small mb-4">Perbarui informasi kontak dan alamat pengiriman default Anda.</p>

            <form action="{{ route('pelanggan.profil.update') }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email Akun</label>
                    <input type="text" class="form-control bg-light" value="{{ $user->email }}" disabled>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label fw-semibold small">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                    <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}" class="form-control @error('no_hp') is-invalid @enderror" required>
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="alamat" class="form-label fw-semibold small">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea id="alamat" name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-toko px-4 py-2">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
