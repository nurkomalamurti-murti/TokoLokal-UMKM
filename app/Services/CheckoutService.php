<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    /**
     * Proses checkout secara atomik dengan mengunci stok produk di database.
     *
     * @param  array<int, array{produk_id: int, jumlah: int}>  $rawItems
     *
     * @throws ValidationException
     */
    public function process(Pelanggan $pelanggan, array $rawItems): Pesanan
    {
        if (empty($rawItems)) {
            throw ValidationException::withMessages([
                'items' => 'Daftar produk checkout tidak boleh kosong.',
            ]);
        }

        // Gabungkan jumlah jika ada produk_id ganda lalu urutkan ID untuk mencegah deadlock.
        $grouped = [];
        foreach ($rawItems as $item) {
            $produkId = (int) ($item['produk_id'] ?? 0);
            $jumlah = (int) ($item['jumlah'] ?? 0);

            if ($produkId <= 0 || $jumlah <= 0) {
                throw ValidationException::withMessages([
                    'items' => 'Produk dan jumlah pembelian harus bernilai valid.',
                ]);
            }

            $grouped[$produkId] = ($grouped[$produkId] ?? 0) + $jumlah;
        }

        ksort($grouped);

        return DB::transaction(function () use ($pelanggan, $grouped) {
            $produkMap = Produk::whereIn('id', array_keys($grouped))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalHarga = 0;
            $detailPayloads = [];

            foreach ($grouped as $produkId => $jumlah) {
                $produk = $produkMap->get($produkId);

                if (! $produk) {
                    throw ValidationException::withMessages([
                        'items' => "Produk dengan ID {$produkId} tidak ditemukan.",
                    ]);
                }

                if ($produk->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok produk \"{$produk->nama_produk}\" tidak mencukupi (tersedia: {$produk->stok}, diminta: {$jumlah}).",
                    ]);
                }

                $hargaSatuan = (float) $produk->harga;
                $subtotal = round($hargaSatuan * $jumlah, 2);
                $totalHarga = round($totalHarga + $subtotal, 2);

                $detailPayloads[] = [
                    'produk' => $produk,
                    'jumlah' => $jumlah,
                    'harga' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ];
            }

            $kodePesanan = 'TL-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));

            $pesanan = Pesanan::create([
                'pelanggan_id' => $pelanggan->id,
                'kode_pesanan' => $kodePesanan,
                'tanggal_pesanan' => now(),
                'total_harga' => $totalHarga,
                'status' => Pesanan::STATUS_MENUNGGU,
            ]);

            foreach ($detailPayloads as $payload) {
                /** @var Produk $produk */
                $produk = $payload['produk'];

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $produk->id,
                    'jumlah' => $payload['jumlah'],
                    'harga' => $payload['harga'],
                    'subtotal' => $payload['subtotal'],
                ]);

                $produk->decrement('stok', $payload['jumlah']);
            }

            return $pesanan->load(['pelanggan', 'detailPesanan.produk']);
        });
    }
}
