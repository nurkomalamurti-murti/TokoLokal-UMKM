<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    public const STATUS_MENUNGGU = 'Menunggu';
    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_DIKIRIM = 'Dikirim';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    public const STATUS_LIST = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIPROSES,
        self::STATUS_DIKIRIM,
        self::STATUS_SELESAI,
        self::STATUS_DIBATALKAN,
    ];

    /**
     * Aturan transisi status yang diperbolehkan agar alur pesanan tetap konsisten.
     *
     * @var array<string, list<string>>
     */
    public const ALLOWED_TRANSITIONS = [
        self::STATUS_MENUNGGU => [self::STATUS_MENUNGGU, self::STATUS_DIPROSES, self::STATUS_DIBATALKAN],
        self::STATUS_DIPROSES => [self::STATUS_DIPROSES, self::STATUS_DIKIRIM, self::STATUS_DIBATALKAN],
        self::STATUS_DIKIRIM => [self::STATUS_DIKIRIM, self::STATUS_SELESAI],
        self::STATUS_SELESAI => [self::STATUS_SELESAI],
        self::STATUS_DIBATALKAN => [self::STATUS_DIBATALKAN],
    ];

    protected $fillable = [
        'pelanggan_id',
        'kode_pesanan',
        'tanggal_pesanan',
        'total_harga',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pesanan' => 'datetime',
            'total_harga' => 'decimal:2',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    public function canTransitionTo(string $nextStatus): bool
    {
        $allowed = self::ALLOWED_TRANSITIONS[$this->status] ?? [];

        return in_array($nextStatus, $allowed, true);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            self::STATUS_DIPROSES => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            self::STATUS_DIKIRIM => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
            self::STATUS_SELESAI => 'bg-success-subtle text-success-emphasis border border-success-subtle',
            self::STATUS_DIBATALKAN => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary-emphasis',
        };
    }
}
