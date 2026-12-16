<?php

namespace Database\Seeders;

use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TokoLokalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Pelanggan
        $admin = new User([
            'name' => 'Admin TokoLokal',
            'email' => 'admin@tokolokal.id',
            'password' => Hash::make('password123'),
        ]);
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at = now();
        $admin->save();

        $userSiti = new User([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@tokolokal.id',
            'password' => Hash::make('password123'),
        ]);
        $userSiti->role = User::ROLE_PELANGGAN;
        $userSiti->email_verified_at = now();
        $userSiti->save();

        $pelangganSiti = Pelanggan::create([
            'user_id' => $userSiti->id,
            'nama_pelanggan' => 'Siti Rahmawati',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Diponegoro No. 24, Bandung, Jawa Barat',
        ]);

        $userBudi = new User([
            'name' => 'Budi Pratama',
            'email' => 'budi@tokolokal.id',
            'password' => Hash::make('password123'),
        ]);
        $userBudi->role = User::ROLE_PELANGGAN;
        $userBudi->email_verified_at = now();
        $userBudi->save();

        $pelangganBudi = Pelanggan::create([
            'user_id' => $userBudi->id,
            'nama_pelanggan' => 'Budi Pratama',
            'no_hp' => '085698765432',
            'alamat' => 'Jl. Malioboro No. 88, Yogyakarta',
        ]);

        // 2. Kategori UMKM
        $kategoriData = [
            [
                'nama_kategori' => 'Kopi & Minuman Nusantara',
                'deskripsi' => 'Biji kopi sangrai pilihan dan racikan minuman rempah khas daerah Indonesia.',
            ],
            [
                'nama_kategori' => 'Kue & Camilan Tradisional',
                'deskripsi' => 'Aneka camilan renyah dan kue kering olahan dapur UMKM tanpa pengawet.',
            ],
            [
                'nama_kategori' => 'Batik & Tenun Lokal',
                'deskripsi' => 'Kain batik tulis, cap, serta tenun ikat karya perajin tekstil Nusantara.',
            ],
            [
                'nama_kategori' => 'Kerajinan Tangan',
                'deskripsi' => 'Produk dekorasi rumah, tas anyaman, dan aksesori ramah lingkungan buatan tangan.',
            ],
            [
                'nama_kategori' => 'Perawatan Herbal Alami',
                'deskripsi' => 'Sabun artisan, minyak aromaterapi, dan lulur rempah berbahan alami.',
            ],
        ];

        $kategoris = [];
        foreach ($kategoriData as $item) {
            $slug = Str::slug($item['nama_kategori']);
            $kategoris[$slug] = Kategori::create([
                'nama_kategori' => $item['nama_kategori'],
                'slug' => $slug,
                'deskripsi' => $item['deskripsi'],
            ]);
        }

        // 3. Produk UMKM (12 Produk dengan ilustrasi SVG lokal)
        $produkData = [
            [
                'kategori' => 'kopi-minuman-nusantara',
                'nama_produk' => 'Kopi Arabika Gayo Sangrai Medium 250g',
                'deskripsi' => 'Biji kopi arabika dataran tinggi Aceh Gayo dengan aroma karamel, cokelat hitam, dan keasaman seimbang.',
                'harga' => 78000,
                'stok' => 25,
                'tema' => ['#6f4e37', '#f5e9dc', 'KOPI GAYO'],
            ],
            [
                'kategori' => 'kopi-minuman-nusantara',
                'nama_produk' => 'Wedang Jahe Merah Gula Aren Premium',
                'deskripsi' => 'Minuman hangat serbuk jahe merah organik berpadu gula aren murni dan serai wangi.',
                'harga' => 42000,
                'stok' => 32,
                'tema' => ['#8d5524', '#fbf1e4', 'JAHE AREN'],
            ],
            [
                'kategori' => 'kopi-minuman-nusantara',
                'nama_produk' => 'Teh Hijau Sangrai Pegunungan Ciwidey',
                'deskripsi' => 'Daun teh hijau pilihan dari perkebunan rakyat Ciwidey dengan rasa lembut dan menyegarkan.',
                'harga' => 38000,
                'stok' => 18,
                'tema' => ['#5c7650', '#f3f7ef', 'TEH HIJAU'],
            ],
            [
                'kategori' => 'kue-camilan-tradisional',
                'nama_produk' => 'Keripik Tempe Renyah Daun Jeruk',
                'deskripsi' => 'Keripik tempe tipis renyah berbumbu ketumbar, bawang putih, dan irisan daun jeruk segar.',
                'harga' => 28000,
                'stok' => 40,
                'tema' => ['#a46b35', '#fcf4e8', 'KERIPIK TEMPE'],
            ],
            [
                'kategori' => 'kue-camilan-tradisional',
                'nama_produk' => 'Nastar Wisman Nanas Madu Toples 400g',
                'deskripsi' => 'Kue nastar lumer dengan mentega premium dan isian selai nanas madu Subang buatan rumahan.',
                'harga' => 95000,
                'stok' => 14,
                'tema' => ['#b5732b', '#fff5e4', 'NASTAR MADU'],
            ],
            [
                'kategori' => 'kue-camilan-tradisional',
                'nama_produk' => 'Rendang Telur Crispy Payakumbuh',
                'deskripsi' => 'Camilan gurih khas Minangkabau yang dimasak perlahan dengan santan dan rempah autentik.',
                'harga' => 35000,
                'stok' => 4,
                'tema' => ['#7c3f26', '#f9ece4', 'RENDANG CRISPY'],
            ],
            [
                'kategori' => 'batik-tenun-lokal',
                'nama_produk' => 'Kain Batik Cap Motif Parang Kencana',
                'deskripsi' => 'Kain katun primisima halus ukuran 2x1.15 meter dengan pewarnaan alam sogan klasik.',
                'harga' => 185000,
                'stok' => 12,
                'tema' => ['#5a3825', '#f3e7dc', 'BATIK PARANG'],
            ],
            [
                'kategori' => 'batik-tenun-lokal',
                'nama_produk' => 'Syal Tenun Ikat Endek Bali',
                'deskripsi' => 'Syal tenun ikat tradisional hasil alat tenun bukan mesin (ATBM) oleh perajin Klungkung.',
                'harga' => 145000,
                'stok' => 9,
                'tema' => ['#7e4a35', '#f6ebe4', 'TENUN ENDEK'],
            ],
            [
                'kategori' => 'kerajinan-tangan',
                'nama_produk' => 'Tas Anyaman Rotan Bulat Kalimantan',
                'deskripsi' => 'Tas selempang rotan anyaman rapat dengan tali kulit sintetis dan lapisan kain batik.',
                'harga' => 165000,
                'stok' => 10,
                'tema' => ['#9b6b43', '#faf0e6', 'TAS ROTAN'],
            ],
            [
                'kategori' => 'kerajinan-tangan',
                'nama_produk' => 'Set Cangkir Keramik Handmade Kasongan',
                'deskripsi' => 'Sepasang cangkir kopi dan lepek keramik glasir warna bumi, aman untuk minuman panas.',
                'harga' => 120000,
                'stok' => 16,
                'tema' => ['#6d5446', '#f5eee9', 'KERAMIK LOKAL'],
            ],
            [
                'kategori' => 'perawatan-herbal-alami',
                'nama_produk' => 'Sabun Artisan Madu Hutan & Kunyit',
                'deskripsi' => 'Sabun mandi alami cold-process dengan madu hutan, ekstrak kunyit, dan minyak kelapa murni.',
                'harga' => 45000,
                'stok' => 28,
                'tema' => ['#b07a3b', '#fbf3e4', 'SABUN HERBAL'],
            ],
            [
                'kategori' => 'perawatan-herbal-alami',
                'nama_produk' => 'Minyak Aromaterapi Sereh & Kayu Putih',
                'deskripsi' => 'Minyak esensial murni hasil penyulingan petani lokal untuk relaksasi dan kesegaran ruangan.',
                'harga' => 58000,
                'stok' => 3,
                'tema' => ['#5f6f52', '#f1f4ec', 'AROMATERAPI'],
            ],
        ];

        $produks = [];
        foreach ($produkData as $item) {
            $slug = Str::slug($item['nama_produk']);
            $sourceJpg = database_path("seeders/images/{$slug}.jpg");

            if (file_exists($sourceJpg)) {
                $fotoPath = "produk/{$slug}.jpg";
                Storage::disk('public')->put($fotoPath, file_get_contents($sourceJpg));
            } else {
                $fotoPath = "produk/{$slug}.svg";
                Storage::disk('public')->put($fotoPath, $this->generateProductSvg(
                    $item['tema'][0],
                    $item['tema'][1],
                    $item['tema'][2],
                    $item['nama_produk']
                ));
            }

            $produks[$slug] = Produk::create([
                'kategori_id' => $kategoris[$item['kategori']]->id,
                'nama_produk' => $item['nama_produk'],
                'slug' => $slug,
                'deskripsi' => $item['deskripsi'],
                'harga' => $item['harga'],
                'stok' => $item['stok'],
                'foto' => $fotoPath,
            ]);
        }

        // 4. Contoh Pesanan & Detail Pesanan
        $kopi = $produks['kopi-arabika-gayo-sangrai-medium-250g'];
        $nastar = $produks['nastar-wisman-nanas-madu-toples-400g'];
        $batik = $produks['kain-batik-cap-motif-parang-kencana'];
        $sabun = $produks['sabun-artisan-madu-hutan-kunyit'];

        $pesanan1 = Pesanan::create([
            'pelanggan_id' => $pelangganSiti->id,
            'kode_pesanan' => 'TL-20261214-0001',
            'tanggal_pesanan' => now()->subDays(2),
            'total_harga' => ($kopi->harga * 2) + $nastar->harga,
            'status' => Pesanan::STATUS_SELESAI,
        ]);

        DetailPesanan::create([
            'pesanan_id' => $pesanan1->id,
            'produk_id' => $kopi->id,
            'jumlah' => 2,
            'harga' => $kopi->harga,
            'subtotal' => $kopi->harga * 2,
        ]);

        DetailPesanan::create([
            'pesanan_id' => $pesanan1->id,
            'produk_id' => $nastar->id,
            'jumlah' => 1,
            'harga' => $nastar->harga,
            'subtotal' => $nastar->harga,
        ]);

        $pesanan2 = Pesanan::create([
            'pelanggan_id' => $pelangganBudi->id,
            'kode_pesanan' => 'TL-20261215-0002',
            'tanggal_pesanan' => now()->subDay(),
            'total_harga' => $batik->harga,
            'status' => Pesanan::STATUS_DIPROSES,
        ]);

        DetailPesanan::create([
            'pesanan_id' => $pesanan2->id,
            'produk_id' => $batik->id,
            'jumlah' => 1,
            'harga' => $batik->harga,
            'subtotal' => $batik->harga,
        ]);

        $pesanan3 = Pesanan::create([
            'pelanggan_id' => $pelangganSiti->id,
            'kode_pesanan' => 'TL-20261216-0003',
            'tanggal_pesanan' => now()->subHours(3),
            'total_harga' => $sabun->harga * 2,
            'status' => Pesanan::STATUS_MENUNGGU,
        ]);

        DetailPesanan::create([
            'pesanan_id' => $pesanan3->id,
            'produk_id' => $sabun->id,
            'jumlah' => 2,
            'harga' => $sabun->harga,
            'subtotal' => $sabun->harga * 2,
        ]);
    }

    private function generateProductSvg(string $accent, string $bg, string $label, string $subtitle): string
    {
        $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
        $safeSub = htmlspecialchars(Str::limit($subtitle, 32), ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 440">
  <defs>
    <linearGradient id="bgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$bg}"/>
      <stop offset="100%" stop-color="#ffffff"/>
    </linearGradient>
    <linearGradient id="cardGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$accent}"/>
      <stop offset="100%" stop-color="#3f2718"/>
    </linearGradient>
  </defs>
  <rect width="640" height="440" fill="url(#bgGrad)"/>
  <circle cx="95" cy="85" r="70" fill="{$accent}" opacity="0.08"/>
  <circle cx="555" cy="365" r="95" fill="{$accent}" opacity="0.09"/>
  <rect x="170" y="74" width="300" height="236" rx="28" fill="url(#cardGrad)"/>
  <rect x="190" y="94" width="260" height="196" rx="18" fill="none" stroke="#ffffff" stroke-opacity="0.28" stroke-width="2" stroke-dasharray="8 6"/>
  <circle cx="320" cy="166" r="36" fill="#ffffff" fill-opacity="0.18"/>
  <path d="M303 166h34v26a8 8 0 0 1-8 8h-18a8 8 0 0 1-8-8z" fill="#fffaf3"/>
  <path d="M311 166v-8a9 9 0 0 1 18 0v8" fill="none" stroke="#fffaf3" stroke-width="3.5"/>
  <text x="320" y="236" font-family="Poppins, Segoe UI, Arial, sans-serif" font-size="22" font-weight="700" letter-spacing="2" text-anchor="middle" fill="#ffffff">{$safeLabel}</text>
  <text x="320" y="264" font-family="Poppins, Segoe UI, Arial, sans-serif" font-size="13" text-anchor="middle" fill="#f7e8d8">PRODUK ASLI UMKM INDONESIA</text>
  <text x="320" y="366" font-family="Poppins, Segoe UI, Arial, sans-serif" font-size="18" font-weight="600" text-anchor="middle" fill="#4a3121">{$safeSub}</text>
</svg>
SVG;
    }
}
