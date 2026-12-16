<div class="mb-3">
    <label for="nama_kategori" class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
    <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}" class="form-control @error('nama_kategori') is-invalid @enderror" required>
    @error('nama_kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="slug" class="form-label fw-semibold small">Slug (Opsional, otomatis dari nama jika kosong)</label>
    <input type="text" id="slug" name="slug" value="{{ old('slug', $kategori->slug ?? '') }}" class="form-control @error('slug') is-invalid @enderror" placeholder="contoh: kopi-nusantara">
    @error('slug')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="deskripsi" class="form-label fw-semibold small">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-toko-outline px-4">Kembali</a>
    <button type="submit" class="btn btn-toko px-4">{{ $submitLabel }}</button>
</div>
