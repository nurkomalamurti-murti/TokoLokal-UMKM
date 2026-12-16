<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'slug',
        'deskripsi',
        'harga',
        'stok',
        'foto',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'produk_id');
    }

    public function fotoUrl(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/' . $this->foto);
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 420">'
            . '<defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">'
            . '<stop offset="0%" stop-color="#f7efe5"/><stop offset="100%" stop-color="#ead8c0"/>'
            . '</linearGradient></defs>'
            . '<rect width="600" height="420" fill="url(#g)"/>'
            . '<circle cx="300" cy="175" r="56" fill="#d9c3a9"/>'
            . '<path d="M275 170h50v42a10 10 0 0 1-10 10h-30a10 10 0 0 1-10-10z" fill="#6f4e37"/>'
            . '<path d="M286 170v-10a14 14 0 0 1 28 0v10" fill="none" stroke="#6f4e37" stroke-width="5"/>'
            . '<text x="300" y="275" font-family="Segoe UI, Arial, sans-serif" font-size="24" font-weight="700" text-anchor="middle" fill="#5c3d28">TokoLokal UMKM</text>'
            . '</svg>';

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }
}
