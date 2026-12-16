# Perancangan Project TokoLokal

## Toko Online UMKM Berbasis Laravel 12

## 1. Identitas Project

  Keterangan                Detail
  ------------------------- -------------------------------------------
  Nama aplikasi             TokoLokal
  Jenis aplikasi            Toko online UMKM
  Framework                 Laravel 12
  Bahasa pemrograman        PHP
  Database                  MySQL / MariaDB
  Frontend                  Blade, HTML, CSS, JavaScript, Bootstrap 5
  Lingkungan pengembangan   Laragon
  Code editor               Visual Studio Code / Antigravity

## 2. Deskripsi Aplikasi

TokoLokal merupakan aplikasi toko online berbasis web untuk membantu
pelaku UMKM mengelola produk dan pesanan secara digital. Aplikasi
menyediakan dua jenis pengguna, yaitu Admin dan Pelanggan.

Admin dapat mengelola kategori, produk, data pelanggan, dan pesanan.
Pelanggan dapat melihat produk, mencari produk, memasukkan barang ke
keranjang, melakukan checkout, serta melihat riwayat pesanannya.

Aplikasi harus memiliki tampilan modern, sederhana, responsif, dan mudah
digunakan.

## 3. Tujuan Aplikasi

1.  Memudahkan UMKM mengelola kategori dan produk.
2.  Memudahkan pelanggan melihat dan membeli produk secara online.
3.  Membantu admin memantau pelanggan dan pesanan.
4.  Menjaga ketepatan transaksi melalui validasi stok dan perhitungan
    harga di server.
5.  Menerapkan konsep Laravel, keamanan aplikasi, RESTful API,
    pengujian, dan deployment sesuai kebutuhan UAS.

## 4. Role dan Hak Akses

### 4.1 Admin

Admin dapat: - Login dan logout. - Melihat dashboard admin. - Mengelola
kategori produk. - Mengelola produk, termasuk mengunggah foto. - Melihat
data pelanggan. - Melihat seluruh pesanan dan detail pesanan. -
Memperbarui status pesanan. - Melihat ringkasan transaksi.

### 4.2 Pelanggan

Pelanggan dapat: - Registrasi, login, dan logout. - Melihat dan mencari
produk. - Memfilter produk berdasarkan kategori. - Melihat detail produk
dan stok. - Menambahkan produk ke keranjang. - Melakukan checkout. -
Melihat riwayat dan detail pesanannya sendiri. - Melihat dan memperbarui
profil sendiri.

Pelanggan tidak boleh mengakses halaman pengelolaan Admin. Pelanggan
hanya boleh melihat data pesanan miliknya sendiri. Akses yang tidak
diizinkan harus menghasilkan respons HTTP 403.

## 5. Rancangan Database

Database menggunakan nama `db_tokolokal`. Tabel utama yang dirancang
adalah:

### 5.1 Tabel `users`

Menyimpan akun Admin dan Pelanggan.

  Kolom                    Tipe / Ketentuan
  ------------------------ ----------------------------------------
  id                       BIGINT, primary key
  name                     VARCHAR
  email                    VARCHAR, unique
  password                 VARCHAR, disimpan dalam bentuk hash
  role                     VARCHAR/ENUM: `admin` atau `pelanggan`
  email_verified_at        TIMESTAMP, nullable
  remember_token           VARCHAR, nullable
  created_at, updated_at   Timestamps

### 5.2 Tabel `kategori`

  Kolom                    Tipe / Ketentuan
  ------------------------ ---------------------
  id                       BIGINT, primary key
  nama_kategori            VARCHAR
  slug                     VARCHAR, unique
  deskripsi                TEXT, nullable
  created_at, updated_at   Timestamps

### 5.3 Tabel `produk`

  Kolom                    Tipe / Ketentuan
  ------------------------ --------------------------------------
  id                       BIGINT, primary key
  kategori_id              BIGINT, foreign key ke `kategori.id`
  nama_produk              VARCHAR
  slug                     VARCHAR, unique
  deskripsi                TEXT, nullable
  harga                    DECIMAL(12,2)
  stok                     INTEGER
  foto                     VARCHAR, nullable
  created_at, updated_at   Timestamps

### 5.4 Tabel `pelanggan`

  Kolom                    Tipe / Ketentuan
  ------------------------ -------------------------------------------
  id                       BIGINT, primary key
  user_id                  BIGINT, foreign key ke `users.id`, unique
  nama_pelanggan           VARCHAR
  no_hp                    VARCHAR
  alamat                   TEXT
  created_at, updated_at   Timestamps

### 5.5 Tabel `pesanan`

  Kolom                    Tipe / Ketentuan
  ------------------------ ---------------------------------------
  id                       BIGINT, primary key
  pelanggan_id             BIGINT, foreign key ke `pelanggan.id`
  kode_pesanan             VARCHAR, unique
  tanggal_pesanan          DATETIME
  total_harga              DECIMAL(12,2)
  status                   VARCHAR
  created_at, updated_at   Timestamps

### 5.6 Tabel `detail_pesanan`

  Kolom                    Tipe / Ketentuan
  ------------------------ --------------------------------------------
  id                       BIGINT, primary key
  pesanan_id               BIGINT, foreign key ke `pesanan.id`
  produk_id                BIGINT, foreign key ke `produk.id`
  jumlah                   INTEGER
  harga                    DECIMAL(12,2), harga produk saat transaksi
  subtotal                 DECIMAL(12,2)
  created_at, updated_at   Timestamps

Tabel bawaan Laravel seperti `migrations`, `cache`, dan `sessions` tidak
termasuk dalam hitungan enam tabel utama di atas.

### 5.7 Relasi Antar Tabel

-   Satu kategori memiliki banyak produk.
-   Satu pengguna pelanggan memiliki satu data pelanggan.
-   Satu pelanggan dapat memiliki banyak pesanan.
-   Satu pesanan memiliki banyak detail pesanan.
-   Satu produk dapat tercatat pada banyak detail pesanan.

Buat ERD yang menampilkan seluruh entitas, atribut penting, primary key,
foreign key, dan kardinalitas relasi. Simpan gambar ERD di
`docs/erd-tokolokal.png`.

### 5.8 Ketentuan Foreign Key dan Index

Tentukan aksi `onDelete` sesuai integritas data: - Produk tidak boleh
kehilangan kategori secara tidak sengaja. Gunakan
`restrict`/`no action`, atau mekanisme lain yang menjaga relasi. - Data
pelanggan yang sudah memiliki pesanan tidak boleh dihapus secara
langsung jika akan merusak riwayat transaksi. - Detail pesanan dapat
dihapus ketika pesanan induknya dihapus sesuai kebijakan aplikasi. -
Produk yang sudah tercatat pada detail pesanan sebaiknya dipertahankan
agar riwayat transaksi tetap valid; gunakan `restrict` atau soft delete.

Tambahkan index pada foreign key dan kolom yang sering digunakan untuk
pencarian atau filter, seperti slug, kode pesanan, status, dan tanggal
pesanan. Kolom yang sudah unique tidak perlu diberi unique index
duplikat.

## 6. Model dan Relasi Eloquent

Buat model: - `User` - `Kategori` - `Produk` - `Pelanggan` - `Pesanan` -
`DetailPesanan`

Relasi yang diterapkan: - `User` hasOne `Pelanggan`. - `Kategori`
hasMany `Produk`. - `Produk` belongsTo `Kategori` dan hasMany
`DetailPesanan`. - `Pelanggan` belongsTo `User` dan hasMany `Pesanan`. -
`Pesanan` belongsTo `Pelanggan` dan hasMany `DetailPesanan`. -
`DetailPesanan` belongsTo `Pesanan` dan belongsTo `Produk`.

Atur `$fillable` atau `$guarded` secara tepat untuk melindungi aplikasi
dari mass assignment. Jangan menerima nilai role, harga, total, atau
kepemilikan data secara sembarangan dari input pengguna.

## 7. Seeder dan Data Awal

Buat seeder yang mengisi: - 1 akun Admin. - Minimal 2 akun Pelanggan. -
Minimal 5 kategori. - Minimal 10 produk. - Beberapa pesanan dan detail
pesanan untuk kebutuhan pengujian, jika diperlukan.

Gunakan `Hash::make()` atau mekanisme hashing Laravel untuk seluruh
password. Dokumentasikan akun uji setiap role di README untuk lingkungan
pengembangan saja.

## 8. Autentikasi, Otorisasi, dan Keamanan

Implementasikan: - Registrasi pelanggan. - Login dan logout. - Password
hashing. - Middleware autentikasi. - Middleware role Admin dan
Pelanggan. - Pembatasan percobaan login menggunakan rate limiting atau
throttle. - Token CSRF pada seluruh form web. - Validasi seluruh
input. - Output Blade menggunakan `{{ }}` agar ter-escape. - Query
melalui Eloquent atau Query Builder dengan parameter yang aman. -
Perlindungan mass assignment. - Pemeriksaan kepemilikan data sebelum
pelanggan melihat detail pesanan.

Setelah login, Admin diarahkan ke dashboard Admin dan Pelanggan
diarahkan ke halaman toko atau dashboard Pelanggan. Pengguna yang tidak
memiliki hak akses menerima HTTP 403.

## 9. Desain Antarmuka

Gunakan Bootstrap 5 dan font Poppins. Terapkan desain toko online yang
bersih, modern, responsif, dan mudah digunakan. Palet warna yang
disarankan adalah krem, putih, dan cokelat.

Komponen antarmuka: - Navbar untuk halaman pelanggan. - Sidebar untuk
dashboard Admin. - Card produk dengan foto, nama, harga, stok, dan
tombol detail. - Form yang konsisten dan mudah dibaca. - Pesan sukses
dan kesalahan melalui partial Blade. - SweetAlert2 untuk notifikasi dan
konfirmasi tindakan.

## 10. Dashboard Admin

Navigasi dashboard Admin: - Dashboard - Kategori - Produk - Pelanggan -
Pesanan - Logout

Dashboard menampilkan: - Total produk. - Total kategori. - Total
pelanggan. - Total pesanan. - Ringkasan transaksi. - Daftar pesanan
terbaru.

## 11. Halaman Pelanggan

Sediakan halaman: - Beranda toko. - Daftar produk. - Detail produk. -
Keranjang. - Checkout. - Riwayat pesanan. - Detail pesanan. - Profil
pelanggan.

Halaman daftar produk menyediakan pencarian dan filter kategori.
Informasi stok ditampilkan dengan jelas.

## 12. CRUD Kategori

Gunakan resource controller untuk operasi index, create, store, show,
edit, update, dan destroy.

Fitur: - Daftar kategori dengan pencarian dan pagination. - Tambah
kategori. - Lihat detail kategori. - Edit kategori. - Hapus kategori.

Validasi: - Nama kategori wajib diisi. - Slug harus unik. - Deskripsi
boleh kosong.

Jangan menghapus kategori jika masih digunakan produk, kecuali produk
telah dipindahkan ke kategori lain sesuai kebijakan aplikasi.

## 13. CRUD Produk dan Upload Foto

Gunakan resource controller untuk CRUD produk, dengan fitur: - Daftar
produk, pencarian, filter kategori, dan pagination. - Tambah, lihat
detail, edit, dan hapus produk. - Pengelolaan stok dan harga. - Upload
foto produk.

Ketentuan upload: - Format JPG, JPEG, atau PNG. - Ukuran maksimal 2
MB. - Nama file harus unik. - Gunakan Laravel Storage. - Hapus foto lama
ketika foto diperbarui. - Hapus foto ketika produk dihapus. - Simpan
foto publik pada disk `public` dan siapkan symbolic link dengan
`php artisan storage:link`.

Validasi tipe dan ukuran file dilakukan di server.

## 14. Modul Pelanggan dan Pesanan

Admin dapat melihat, mencari, dan melakukan pagination data pelanggan
serta melihat riwayat pesanan mereka.

Admin dapat melihat seluruh pesanan, membuka detail pesanan, memeriksa
jumlah produk, harga, subtotal, total, dan memperbarui status pesanan.

Pelanggan hanya dapat melihat pesanan miliknya sendiri.

Status pesanan yang digunakan: - Menunggu - Diproses - Dikirim -
Selesai - Dibatalkan

Tentukan aturan perubahan status agar alur pesanan tetap konsisten.

## 15. Aturan Bisnis Checkout

Checkout merupakan aturan bisnis utama TokoLokal dan wajib menggunakan
`DB::transaction()`.

Alur checkout: 1. Pelanggan memilih produk dan jumlah pembelian. 2.
Server mengambil data produk dan harga terbaru langsung dari database.
3. Server memvalidasi jumlah pembelian. 4. Server memeriksa stok produk.
5. Jika stok tidak cukup, checkout ditolak dan transaksi tidak disimpan.
6. Jika stok cukup, server menghitung subtotal dari harga database
dikalikan jumlah. 7. Server menghitung total seluruh pesanan. 8. Server
menyimpan data pesanan dan detail pesanan. 9. Server mengurangi stok
produk secara otomatis. 10. Jika terjadi kesalahan, seluruh perubahan
database dibatalkan melalui rollback.

Gunakan `lockForUpdate()` di dalam transaksi ketika membaca dan
mengurangi stok untuk mencegah dua checkout bersamaan mengambil stok
yang sama. Pastikan stok tidak pernah menjadi negatif.

Jangan mempercayai harga, subtotal, atau total harga yang dikirim dari
browser. Nilai tersebut harus dihitung ulang di server berdasarkan
database.

## 16. RESTful API

Buat endpoint dengan prefix `/api/v1` untuk minimal satu entitas utama,
yaitu produk.

Endpoint produk: - `GET /api/v1/produk` --- daftar produk dengan
pencarian, filter kategori, dan pagination. - `GET /api/v1/produk/{id}`
--- detail produk. - `POST /api/v1/produk` --- tambah produk. -
`PUT /api/v1/produk/{id}` --- ubah produk. -
`DELETE /api/v1/produk/{id}` --- hapus produk.

Endpoint aturan bisnis: - `POST /api/v1/checkout` --- checkout pelanggan
yang sedang terautentikasi.

Lindungi endpoint sesuai role dan gunakan autentikasi API yang sesuai,
misalnya Laravel Sanctum. Gunakan API Resource atau Resource Collection
dengan format respons JSON konsisten:

``` json
{
  "success": true,
  "message": "Data berhasil ditampilkan",
  "data": {}
}
```

Gunakan HTTP status yang sesuai: - 200: Berhasil. - 201: Berhasil
membuat data. - 401: Belum terautentikasi. - 403: Tidak memiliki hak
akses. - 404: Data tidak ditemukan. - 422: Validasi gagal.

Respons validasi harus berbentuk JSON. Sertakan penanganan error yang
konsisten.

## 17. Integrasi API dengan Dashboard

Sediakan halaman dashboard Blade yang memanggil endpoint API menggunakan
`fetch()` atau Axios.

Tampilkan ringkasan atau daftar produk terbaru. Sertakan: - Indikator
loading. - Tampilan data setelah berhasil dimuat. - Penanganan respons
kosong. - Penanganan galat jaringan atau API.

Pastikan dashboard benar-benar mengambil data dari endpoint API, bukan
hanya menampilkan data statis.

## 18. Dokumentasi Postman

Buat koleksi Postman minimal delapan request, mencakup: 1. Login. 2.
Daftar produk. 3. Detail produk. 4. Tambah produk. 5. Ubah produk. 6.
Hapus produk. 7. Checkout berhasil. 8. Checkout gagal karena stok tidak
cukup.

Sertakan contoh respons dan variabel yang diperlukan, seperti base URL
dan token autentikasi. Ekspor koleksi ke:

`docs/TokoLokal-Postman-Collection.json`

## 19. Automated Testing

Buat minimal lima automated test menggunakan PHPUnit atau Pest dan
gunakan `RefreshDatabase`.

Pengujian minimal mencakup: 1. Login berhasil. 2. Pelanggan tidak dapat
mengakses dashboard Admin. 3. CRUD produk. 4. Endpoint API produk. 5.
Checkout berhasil dan stok berkurang. 6. Checkout ditolak ketika stok
tidak cukup. 7. Total harga dihitung dari harga di database, bukan input
pengguna.

Jalankan:

``` bash
php artisan test
```

Pastikan seluruh test lulus dan dokumentasikan hasilnya.

## 20. Debugging

Temukan, perbaiki, dan dokumentasikan minimal tiga masalah aplikasi.
Contoh: - Validasi upload foto tidak berjalan. - Pelanggan dapat
mengakses halaman Admin. - Stok tidak berkurang setelah checkout. -
Total harga tidak sesuai. - Terjadi error saat menyimpan pesanan. -
Query menimbulkan masalah N+1.

Untuk setiap masalah, dokumentasikan gejala, penyebab, langkah
perbaikan, dan hasil setelah diperbaiki. Gunakan log Laravel,
`dd()`/`dump()`, atau Debugbar bila diperlukan. Simpan dokumentasi di
README.

## 21. Git dan GitHub

Gunakan Git dan buat minimal lima commit yang bermakna. Contoh: 1.
`Initial Laravel project` 2. `Add database migrations and models` 3.
`Implement authentication and roles` 4.
`Add product and order management` 5.
`Implement checkout and stock validation` 6.
`Add RESTful API and dashboard integration` 7.
`Add automated tests and documentation`

Jangan mengunggah `.env`, kredensial, token, atau informasi rahasia ke
repository.

## 22. Deployment

Siapkan aplikasi untuk lingkungan produksi: - Atur
`APP_ENV=production`. - Atur `APP_DEBUG=false`. - Konfigurasikan
database produksi. - Jalankan migration sesuai prosedur deployment. -
Pastikan storage dapat diakses sesuai konfigurasi. - Optimalkan cache
konfigurasi dan route jika sesuai. - Uji aplikasi setelah deployment.

Dokumentasikan langkah deployment ke hosting atau VPS pada README.

## 23. Struktur Dokumentasi Project

Simpan dokumentasi di folder `docs/`:

``` text
docs/
├── erd-tokolokal.png
└── TokoLokal-Postman-Collection.json
```

Lengkapi `README.md` dengan: - Deskripsi aplikasi. - Daftar fitur. -
Teknologi yang digunakan. - Langkah instalasi. - Konfigurasi database. -
Cara menjalankan migration dan seeder. - Akun uji untuk setiap role. -
Cara menjalankan automated test. - Dokumentasi debugging. - Langkah
deployment.

## 24. Instruksi Pengerjaan untuk Antigravity

Bangun aplikasi TokoLokal secara bertahap dan pastikan setiap fitur
benar-benar berfungsi.

Ketentuan: 1. Gunakan Laravel 12 dan MySQL/MariaDB. 2. Pertahankan tema
TokoLokal -- Toko Online UMKM. 3. Jangan hanya membuat tampilan
frontend; seluruh fitur harus terhubung ke backend dan database. 4.
Gunakan struktur MVC dan standar Laravel. 5. Pastikan route, controller,
model, migration, dan view saling sesuai. 6. Terapkan validasi
server-side dan otorisasi pada setiap fitur. 7. Terapkan checkout dengan
`DB::transaction()`, `lockForUpdate()`, validasi stok, dan perhitungan
harga di server. 8. Jangan membuat file atau fitur yang tidak
diperlukan. 9. Jangan menghapus fitur yang diminta dalam perancangan
ini. 10. Periksa error dan jalankan pengujian pada setiap tahap.

Kerjakan dengan urutan berikut:

**Tahap 1 --- Fondasi Data** - Setup project dan koneksi database. -
Buat ERD. - Buat migration, model, relasi, dan seeder.

**Tahap 2 --- Autentikasi dan Keamanan** - Registrasi, login, logout. -
Role Admin dan Pelanggan. - Middleware, otorisasi, dan pengamanan
aplikasi.

**Tahap 3 --- Modul Inti** - Layout dan dashboard. - CRUD kategori,
produk, dan pengelolaan pelanggan. - Upload foto produk. - Keranjang,
checkout, pesanan, dan aturan bisnis stok.

**Tahap 4 --- RESTful API** - Endpoint produk dan checkout. - API
Resource dan format JSON. - Integrasi dashboard dengan fetch/Axios. -
Koleksi Postman.

**Tahap 5 --- Pengujian dan Rilis** - Automated testing. - Debugging
minimal tiga masalah. - Git dan GitHub. - README. - Deployment.

Setelah setiap tahap: - Tampilkan daftar file yang dibuat atau diubah. -
Jelaskan fungsi file secara singkat. - Berikan perintah terminal yang
perlu dijalankan. - Jalankan pemeriksaan atau test yang relevan. -
Perbaiki error sebelum melanjutkan ke tahap berikutnya. - Jangan
menganggap fitur selesai sebelum benar-benar diuji.

## 25. Hasil Akhir yang Diharapkan

Aplikasi TokoLokal harus menjadi toko online UMKM yang dapat digunakan
dengan dua role, pengelolaan kategori dan produk, upload foto,
pengelolaan pelanggan dan pesanan, checkout yang aman, RESTful API,
dashboard terintegrasi, automated testing, dokumentasi, GitHub, serta
siap untuk deployment.
