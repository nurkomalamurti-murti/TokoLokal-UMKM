<div class="row g-3">
    <div class="col-md-6">
        <label for="nama_produk" class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
        <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk ?? '') }}" class="form-control @error('nama_produk') is-invalid @enderror" required>
        @error('nama_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori_id" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
        <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoris as $kat)
                <option value="{{ $kat->id }}" {{ (string) old('kategori_id', $produk->kategori_id ?? '') === (string) $kat->id ? 'selected' : '' }}>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="slug" class="form-label fw-semibold small">Slug (Opsional)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $produk->slug ?? '') }}" class="form-control @error('slug') is-invalid @enderror" placeholder="Otomatis dari nama">
        @error('slug')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="harga" class="form-label fw-semibold small">Harga (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="100" min="0" id="harga" name="harga" value="{{ old('harga', isset($produk) ? (int) $produk->harga : '') }}" class="form-control @error('harga') is-invalid @enderror" required>
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="stok" class="form-label fw-semibold small">Stok <span class="text-danger">*</span></label>
        <input type="number" min="0" id="stok" name="stok" value="{{ old('stok', $produk->stok ?? 0) }}" class="form-control @error('stok') is-invalid @enderror" required>
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold small">Deskripsi Produk</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="foto" class="form-label fw-semibold small">Foto Produk (JPG, JPEG, PNG, maks. 2 MB)</label>
        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" class="form-control @error('foto') is-invalid @enderror">
        @error('foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if (isset($produk) && $produk->foto)
            <div class="mt-2 d-flex align-items-center gap-3">
                <img src="{{ $produk->fotoUrl() }}" alt="{{ $produk->nama_produk }}" class="rounded-3 border" style="width: 80px; height: 80px; object-fit: cover;">
                <span class="small text-muted">Foto saat ini. Unggah foto baru jika ingin menggantinya.</span>
            </div>
        @endif
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.produk.index') }}" class="btn btn-toko-outline px-4">Kembali</a>
    <button type="submit" class="btn btn-toko px-4">{{ $submitLabel }}</button>
</div>
