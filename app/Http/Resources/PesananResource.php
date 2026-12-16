<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PesananResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_pesanan' => $this->kode_pesanan,
            'pelanggan_id' => $this->pelanggan_id,
            'nama_pelanggan' => $this->whenLoaded('pelanggan', fn () => $this->pelanggan?->nama_pelanggan),
            'tanggal_pesanan' => $this->tanggal_pesanan?->toISOString(),
            'total_harga' => (float) $this->total_harga,
            'status' => $this->status,
            'detail_pesanan' => DetailPesananResource::collection($this->whenLoaded('detailPesanan')),
        ];
    }
}
