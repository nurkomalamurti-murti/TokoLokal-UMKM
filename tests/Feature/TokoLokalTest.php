<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TokoLokalTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $admin = new User([
            'name' => 'Admin Test',
            'email' => 'admin@test.id',
            'password' => Hash::make('password123'),
        ]);
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        return $admin;
    }

    private function createPelanggan(string $email = 'pelanggan@test.id'): array
    {
        $user = new User([
            'name' => 'Pelanggan Test',
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);
        $user->role = User::ROLE_PELANGGAN;
        $user->save();

        $pelanggan = Pelanggan::create([
            'user_id' => $user->id,
            'nama_pelanggan' => 'Pelanggan Test',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1',
        ]);

        return [$user, $pelanggan];
    }

    private function createKategoriDanProduk(float $harga = 50000, int $stok = 10): array
    {
        $kategori = Kategori::create([
            'nama_kategori' => 'Kopi Nusantara',
            'slug' => 'kopi-nusantara-' . uniqid(),
            'deskripsi' => 'Kategori kopi uji.',
        ]);

        $produk = Produk::create([
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Kopi Gayo Uji',
            'slug' => 'kopi-gayo-uji-' . uniqid(),
            'deskripsi' => 'Deskripsi kopi uji.',
            'harga' => $harga,
            'stok' => $stok,
        ]);

        return [$kategori, $produk];
    }

    public function test_login_berhasil_mengarahkan_sesuai_role(): void
    {
        $admin = $this->createAdmin();
        [$pelangganUser] = $this->createPelanggan();

        $resAdmin = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ]);
        $resAdmin->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $resPelanggan = $this->post('/login', [
            'email' => $pelangganUser->email,
            'password' => 'password123',
        ]);
        $resPelanggan->assertRedirect(route('home'));
    }

    public function test_pelanggan_tidak_dapat_mengakses_dashboard_admin(): void
    {
        [$pelangganUser] = $this->createPelanggan();

        $response = $this->actingAs($pelangganUser)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    public function test_pelanggan_tidak_dapat_melihat_pesanan_milik_pelanggan_lain(): void
    {
        [$userA, $pelangganA] = $this->createPelanggan('a@test.id');
        [$userB] = $this->createPelanggan('b@test.id');

        $pesananA = Pesanan::create([
            'pelanggan_id' => $pelangganA->id,
            'kode_pesanan' => 'TL-TEST-001',
            'tanggal_pesanan' => now(),
            'total_harga' => 50000,
            'status' => Pesanan::STATUS_MENUNGGU,
        ]);

        $this->actingAs($userB)
            ->get(route('pelanggan.pesanan.show', $pesananA))
            ->assertStatus(403);

        $this->actingAs($userA)
            ->get(route('pelanggan.pesanan.show', $pesananA))
            ->assertStatus(200);
    }

    public function test_crud_produk_oleh_admin_beserta_upload_foto(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        [$kategori] = $this->createKategoriDanProduk();

        $createRes = $this->actingAs($admin)->post(route('admin.produk.store'), [
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Batik Tulis Baru',
            'deskripsi' => 'Batik tulis katun.',
            'harga' => 175000,
            'stok' => 8,
            'foto' => UploadedFile::fake()->image('batik.png', 400, 400),
        ]);

        $createRes->assertRedirect(route('admin.produk.index'));
        $produk = Produk::where('nama_produk', 'Batik Tulis Baru')->firstOrFail();
        Storage::disk('public')->assertExists($produk->foto);

        $updateRes = $this->actingAs($admin)->put(route('admin.produk.update', $produk), [
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Batik Tulis Update',
            'deskripsi' => 'Deskripsi update.',
            'harga' => 190000,
            'stok' => 12,
        ]);
        $updateRes->assertRedirect(route('admin.produk.index'));
        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'nama_produk' => 'Batik Tulis Update',
            'stok' => 12,
        ]);

        $deleteRes = $this->actingAs($admin)->delete(route('admin.produk.destroy', $produk));
        $deleteRes->assertRedirect(route('admin.produk.index'));
        $this->assertDatabaseMissing('produk', ['id' => $produk->id]);
    }

    public function test_endpoint_api_produk_dan_otorisasi_role(): void
    {
        $admin = $this->createAdmin();
        [$pelangganUser] = $this->createPelanggan();
        [$kategori, $produk] = $this->createKategoriDanProduk();

        $this->getJson('/api/v1/produk')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->getJson("/api/v1/produk/{$produk->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $produk->id);

        // Pelanggan dilarang membuat produk via API
        Sanctum::actingAs($pelangganUser);
        $this->postJson('/api/v1/produk', [
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Produk Ilegal',
            'harga' => 10000,
            'stok' => 5,
        ])->assertStatus(403);

        // Admin diizinkan membuat produk via API
        Sanctum::actingAs($admin);
        $this->postJson('/api/v1/produk', [
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Produk Via API',
            'harga' => 65000,
            'stok' => 15,
        ])->assertStatus(201)->assertJsonPath('data.nama_produk', 'Produk Via API');
    }

    public function test_checkout_berhasil_mengurangi_stok_dan_mengabaikan_harga_palsu(): void
    {
        [$pelangganUser] = $this->createPelanggan();
        [, $produk] = $this->createKategoriDanProduk(harga: 75000, stok: 10);

        Sanctum::actingAs($pelangganUser);

        // Mengirim field harga & total_harga palsu dari client harus diabaikan server
        $response = $this->postJson('/api/v1/checkout', [
            'harga' => 1,
            'total_harga' => 1,
            'items' => [
                [
                    'produk_id' => $produk->id,
                    'jumlah' => 3,
                    'harga' => 100,
                ],
            ],
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total_harga', 225000);

        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'stok' => 7,
        ]);

        $this->assertDatabaseHas('pesanan', [
            'total_harga' => 225000.00,
            'status' => Pesanan::STATUS_MENUNGGU,
        ]);
    }

    public function test_checkout_ditolak_ketika_stok_tidak_cukup(): void
    {
        [$pelangganUser] = $this->createPelanggan();
        [, $produk] = $this->createKategoriDanProduk(harga: 50000, stok: 2);

        Sanctum::actingAs($pelangganUser);

        $response = $this->postJson('/api/v1/checkout', [
            'items' => [
                [
                    'produk_id' => $produk->id,
                    'jumlah' => 5,
                ],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false);

        // Stok tidak boleh berubah
        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'stok' => 2,
        ]);
        $this->assertDatabaseCount('pesanan', 0);
    }
}
