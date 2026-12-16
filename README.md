# TokoLokal — Toko Online UMKM Berbasis Laravel 12

TokoLokal adalah aplikasi e-commerce berbasis web untuk membantu pelaku UMKM mengelola kategori, produk, pelanggan, dan pesanan secara digital, sekaligus memudahkan pelanggan menelusuri produk lokal, menggunakan keranjang belanja, dan melakukan checkout yang aman.

## Fitur Utama

### Pelanggan & Pengunjung
- **Beranda & Katalog Produk:** Pencarian produk, filter kategori, pengurutan harga, dan informasi stok real-time.
- **Detail Produk:** Tampilan foto produk, deskripsi, stok tersedia, dan rekomendasi produk serupa.
- **Keranjang Belanja:** Tambah, perbarui jumlah, hapus item, dan kosongkan keranjang berbasis session.
- **Checkout Aman:** Verifikasi stok dengan `DB::transaction()` + `lockForUpdate()`, perhitungan subtotal dan total harga sepenuhnya di server.
- **Akun & Riwayat Pesanan:** Registrasi, login (dengan rate limiting), pembaruan profil, dan pemantauan status pesanan milik sendiri.

### Admin
- **Dashboard Admin:** Statistik produk, kategori, pelanggan, pesanan, ringkasan omzet, peringatan stok menipis, serta katalog live via RESTful API (`fetch()`).
- **CRUD Kategori:** Pencarian, pagination, slug unik, serta proteksi penghapusan jika kategori masih digunakan produk.
- **CRUD Produk & Upload Foto:** Upload foto JPG/JPEG/PNG (maks. 2 MB) dengan nama unik di Laravel Storage (`public`), pembersihan foto lama saat edit/hapus.
- **Manajemen Pelanggan & Pesanan:** Pencarian pelanggan, riwayat pesanan, dan pembaruan status pesanan (`Menunggu`, `Diproses`, `Dikirim`, `Selesai`, `Dibatalkan`) beserta pengembalian stok otomatis saat dibatalkan.

### RESTful API (`/api/v1`)
- Autentikasi token menggunakan **Laravel Sanctum** (`POST /api/v1/login`, `POST /api/v1/logout`).
- Endpoint produk (`GET`, `POST`, `PUT`, `DELETE` pada `/api/v1/produk`).
- Endpoint checkout pelanggan (`POST /api/v1/checkout`).
- Koleksi Postman tersedia di [`docs/TokoLokal-Postman-Collection.json`](docs/TokoLokal-Postman-Collection.json).

## Teknologi yang Digunakan
- **Backend:** PHP 8.3, Laravel 12, Laravel Sanctum
- **Database:** MySQL / MariaDB (`db_tokolokal`)
- **Frontend:** Blade, Bootstrap 5.3, Bootstrap Icons, SweetAlert2, Google Font Poppins
- **Testing:** PHPUnit

## Langkah Instalasi

```bash
git clone <repository-url>
cd UAS_TokoLokal_UMKM
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

## Konfigurasi Database

Buat database MySQL bernama `db_tokolokal`, lalu sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_tokolokal
DB_USERNAME=root
DB_PASSWORD=
```

## Menjalankan Migration dan Seeder

```bash
php artisan migrate --seed
php artisan serve
```

## Akun Uji (Lingkungan Pengembangan)

| Role      | Email                | Kata Sandi    |
|-----------|----------------------|---------------|
| Admin     | `admin@tokolokal.id` | `password123` |
| Pelanggan | `siti@tokolokal.id`  | `password123` |
| Pelanggan | `budi@tokolokal.id`  | `password123` |

## Menjalankan Automated Test

Pastikan database pengujian `db_tokolokal_test` tersedia (terkonfigurasi di `phpunit.xml`), lalu jalankan:

```bash
php artisan test
```

Hasil pengujian: **9 passed (34 assertions)** mencakup autentikasi & redirect role, otorisasi `403`, kepemilikan pesanan, CRUD produk + upload foto, endpoint RESTful API produk, checkout sukses dengan pengurangan stok & pengabaian harga input client, serta penolakan checkout saat stok tidak mencukupi.

## Dokumentasi Debugging

1. **Pencegahan Manipulasi Harga & Race Condition Stok saat Checkout**
   - **Gejala:** Jika checkout mempercayai input `harga`/`total_harga` dari client atau membaca stok tanpa penguncian baris, transaksi bersamaan berisiko membuat stok minus atau nominal tagihan tidak akurat.
   - **Penyebab:** Tidak ada penguncian baris (`lockForUpdate`) dan belum terpisahnya logika perhitungan harga murni dari database.
   - **Langkah Perbaikan:** Membangun `App\Services\CheckoutService` dengan `DB::transaction()`, mengurutkan ID produk lalu memanggil `lockForUpdate()`, menghitung `subtotal` dan `total_harga` langsung dari kolom `produk.harga` di database, serta menolak transaksi dengan HTTP 422 / pesan validasi jika stok kurang.
   - **Hasil:** Teruji lewat `TokoLokalTest::test_checkout_berhasil_mengurangi_stok_dan_mengabaikan_harga_palsu` dan `test_checkout_ditolak_ketika_stok_tidak_cukup`.

2. **Kegagalan Eksekusi `RefreshDatabase` pada PHPUnit (Driver SQLite Tidak Aktif)**
   - **Gejala:** Penggunaan `:memory:` SQLite pada `phpunit.xml` gagal ketika ekstensi `pdo_sqlite` tidak aktif di PHP lokal, atau berisiko menghapus data development di `db_tokolokal`.
   - **Penyebab:** Lingkungan PHP Laragon hanya mengaktifkan `pdo_mysql`, bukan `pdo_sqlite`.
   - **Langkah Perbaikan:** Menyiapkan database pengujian terpisah `db_tokolokal_test` dan menetapkannya di `phpunit.xml` (`DB_CONNECTION=mysql`, `DB_DATABASE=db_tokolokal_test`).
   - **Hasil:** Seluruh 9 test `RefreshDatabase` berjalan lancar pada MySQL tanpa mengganggu data `db_tokolokal`.

3. **Integritas Relasi Kategori/Produk & Kebersihan File Foto**
   - **Gejala:** Menghapus kategori yang masih berelasi atau mengganti foto produk berpotensi memicu error constraint SQL atau meninggalkan file gambar yatim di `storage/app/public`.
   - **Penyebab:** Foreign key `restrictOnDelete()` menolak penghapusan paksa dan update foto tidak otomatis menghapus file lama.
   - **Langkah Perbaikan:** Menambahkan pengecekan `$kategori->produk()->exists()` dan `$produk->detailPesanan()->exists()` sebelum delete untuk menampilkan pesan ramah, serta menghapus file lama dengan `Storage::disk('public')->delete(...)` saat update/hapus.
   - **Hasil:** Operasi hapus berjalan aman tanpa error SQL 500 maupun penumpukan file tidak terpakai.

## Panduan Deployment Produksi

1. Unggah source code ke server/VPS (tanpa mengunggah `.env` lokal).
2. Atur konfigurasi `.env` produksi:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-anda.com
   ```
3. Instal dependensi tanpa dev & jalankan migrasi:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate --force
   php artisan migrate --force
   php artisan storage:link
   ```
4. Optimalkan cache konfigurasi, route, dan view:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
5. Pastikan folder `storage/` dan `bootstrap/cache/` memiliki izin tulis bagi web server, lalu uji alur login, katalog, checkout, dan API.

## Dokumentasi Tambahan
- ERD Database: [`docs/erd-tokolokal.png`](docs/erd-tokolokal.png)
- Koleksi Postman: [`docs/TokoLokal-Postman-Collection.json`](docs/TokoLokal-Postman-Collection.json)
