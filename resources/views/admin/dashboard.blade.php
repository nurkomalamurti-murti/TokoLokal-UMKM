@extends('layouts.admin')

@section('title', 'Dashboard Admin - TokoLokal')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Ringkasan operasional, transaksi, dan integrasi API TokoLokal')

@section('content')
    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Produk</div>
                    <div class="fs-2 fw-bold" style="color: var(--toko-brown-dark);">{{ $totalProduk }}</div>
                </div>
                <span class="rounded-4 p-3" style="background: var(--toko-cream-soft); color: var(--toko-brown-primary);">
                    <i class="bi bi-box-seam fs-3"></i>
                </span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Kategori</div>
                    <div class="fs-2 fw-bold" style="color: var(--toko-brown-dark);">{{ $totalKategori }}</div>
                </div>
                <span class="rounded-4 p-3" style="background: var(--toko-cream-soft); color: var(--toko-brown-primary);">
                    <i class="bi bi-tags fs-3"></i>
                </span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Pelanggan</div>
                    <div class="fs-2 fw-bold" style="color: var(--toko-brown-dark);">{{ $totalPelanggan }}</div>
                </div>
                <span class="rounded-4 p-3" style="background: var(--toko-cream-soft); color: var(--toko-brown-primary);">
                    <i class="bi bi-people fs-3"></i>
                </span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Pesanan</div>
                    <div class="fs-2 fw-bold" style="color: var(--toko-brown-dark);">{{ $totalPesanan }}</div>
                </div>
                <span class="rounded-4 p-3" style="background: var(--toko-cream-soft); color: var(--toko-brown-primary);">
                    <i class="bi bi-receipt-cutoff fs-3"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Ringkasan Transaksi -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="p-4 rounded-4 text-white h-100" style="background: linear-gradient(135deg, #4a2c1d 0%, #8a5e3c 100%);">
                <div class="small text-uppercase" style="color: #eedbc5;">Total Omzet Transaksi Aktif</div>
                <div class="fs-2 fw-bold mt-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
                <div class="small mt-2" style="color: #eedbc5;">
                    Pesanan Selesai: <strong>{{ $pesananSelesai }}</strong> &bull; Menunggu Konfirmasi: <strong>{{ $pesananMenunggu }}</strong>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 fw-bold mb-0" style="color: var(--toko-brown-dark);">
                        <i class="bi bi-exclamation-triangle text-warning me-1"></i>Stok Produk Menipis (&le; 5)
                    </h2>
                    <a href="{{ route('admin.produk.index') }}" class="small text-decoration-none" style="color: var(--toko-brown-primary);">Kelola</a>
                </div>
                @forelse ($produkStokMenipis as $item)
                    <div class="d-flex justify-content-between align-items-center py-1 border-bottom small">
                        <span>{{ $item->nama_produk }}</span>
                        <span class="badge bg-warning-subtle text-warning-emphasis border">Sisa {{ $item->stok }}</span>
                    </div>
                @empty
                    <div class="text-muted small py-2">Seluruh stok produk dalam kondisi aman.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Pesanan Terbaru -->
    <div class="admin-card overflow-hidden mb-4">
        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0" style="color: var(--toko-brown-dark);">Daftar Pesanan Terbaru</h2>
            <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm btn-toko-outline">Semua Pesanan</a>
        </div>
        <div class="table-responsive">
            <table class="table table-toko align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesananTerbaru as $pesanan)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $pesanan->kode_pesanan }}</td>
                            <td>{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</td>
                            <td class="small text-muted">{{ $pesanan->tanggal_pesanan->format('d M Y, H:i') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 {{ $pesanan->statusBadgeClass() }}">
                                    {{ $pesanan->status }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.pesanan.show', $pesanan) }}" class="btn btn-sm btn-toko-outline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Integrasi API dengan Dashboard (fetch /api/v1/produk) -->
    <div class="admin-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-1" style="color: var(--toko-brown-dark);">
                    <i class="bi bi-cloud-arrow-down me-2"></i>Katalog Produk Live via RESTful API (<code>/api/v1/produk</code>)
                </h2>
                <p class="text-muted small mb-0">Data di bawah ini diambil secara asinkron menggunakan <code>fetch()</code> dari endpoint API.</p>
            </div>
            <button type="button" id="reloadApiBtn" class="btn btn-sm btn-toko">
                <i class="bi bi-arrow-clockwise me-1"></i>Muat Ulang API
            </button>
        </div>

        <div id="apiLoading" class="text-center py-4">
            <div class="spinner-border" style="color: var(--toko-brown-primary);" role="status">
                <span class="visually-hidden">Memuat data API...</span>
            </div>
            <div class="small text-muted mt-2">Mengambil data produk dari <code>/api/v1/produk</code>...</div>
        </div>

        <div id="apiError" class="alert alert-danger d-none mb-0"></div>
        <div id="apiEmpty" class="alert alert-warning d-none mb-0">Belum ada data produk yang dikembalikan oleh API.</div>
        <div id="apiContent" class="row g-3 d-none"></div>
    </div>
@endsection

@push('scripts')
<script>
    async function loadApiProduk() {
        const loading = document.getElementById('apiLoading');
        const errorBox = document.getElementById('apiError');
        const emptyBox = document.getElementById('apiEmpty');
        const content = document.getElementById('apiContent');

        loading.classList.remove('d-none');
        errorBox.classList.add('d-none');
        emptyBox.classList.add('d-none');
        content.classList.add('d-none');
        content.innerHTML = '';

        try {
            const response = await fetch('{{ url('/api/v1/produk?per_page=6') }}', {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const json = await response.json();
            const items = json?.data?.items ?? [];

            if (items.length === 0) {
                emptyBox.classList.remove('d-none');
                return;
            }

            items.forEach((item) => {
                const col = document.createElement('div');
                col.className = 'col-md-6 col-xl-4';
                const card = document.createElement('div');
                card.className = 'p-3 rounded-4 border bg-light h-100 d-flex align-items-center gap-3';

                const img = document.createElement('img');
                img.src = item.foto_url;
                img.alt = item.nama_produk;
                img.className = 'rounded-3 border';
                img.style.width = '64px';
                img.style.height = '64px';
                img.style.objectFit = 'cover';

                const info = document.createElement('div');
                info.className = 'flex-grow-1 min-w-0';

                const title = document.createElement('div');
                title.className = 'fw-semibold small text-truncate';
                title.textContent = item.nama_produk;

                const cat = document.createElement('div');
                cat.className = 'text-muted';
                cat.style.fontSize = '0.75rem';
                cat.textContent = (item.kategori?.nama_kategori ?? 'UMKM') + ' • Stok: ' + item.stok;

                const price = document.createElement('div');
                price.className = 'fw-bold small mt-1';
                price.style.color = '#6f4e37';
                price.textContent = item.harga_formatted;

                info.append(title, cat, price);
                card.append(img, info);
                col.append(card);
                content.append(col);
            });

            content.classList.remove('d-none');
        } catch (err) {
            errorBox.textContent = 'Gagal memuat data dari API (' + err.message + ').';
            errorBox.classList.remove('d-none');
        } finally {
            loading.classList.add('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadApiProduk();
        document.getElementById('reloadApiBtn')?.addEventListener('click', loadApiProduk);
    });
</script>
@endpush
