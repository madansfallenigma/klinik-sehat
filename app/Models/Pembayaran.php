<?php

namespace App\Models;

use Database\Factories\PembayaranFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_reservasi',
    'id_pasien',
    'metode_pembayaran',
    'nominal',
    'bukti_pembayaran',
    'status_pembayaran',
    'alasan_penolakan',
    'waktu_pembayaran',
    'waktu_verifikasi',
    'verified_by',
])]
class Pembayaran extends Model
{
    /** @use HasFactory<PembayaranFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_MENUNGGU = 'waiting_verification';

    public const STATUS_TERVERIFIKASI = 'verified';

    public const STATUS_DITOLAK = 'rejected';

    public const METODE_QRIS = 'QRIS';

    public const METODE_TRANSFER = 'Transfer Bank';

    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'waktu_pembayaran' => 'datetime',
            'waktu_verifikasi' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Reservasi, $this>
     */
    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }

    /**
     * @return BelongsTo<Pasien, $this>
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'id_pasien', 'id_pasien');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeMenungguVerifikasi(Builder $query): Builder
    {
        return $query->where('status_pembayaran', self::STATUS_MENUNGGU);
    }

    public function scopeTerverifikasi(Builder $query): Builder
    {
        return $query->where('status_pembayaran', self::STATUS_TERVERIFIKASI);
    }

    public function getNominalFormatAttribute(): string
    {
        return 'Rp '.number_format((float) $this->nominal, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_pembayaran) {
            self::STATUS_PENDING => 'Menunggu Pembayaran',
            self::STATUS_MENUNGGU => 'Menunggu Verifikasi',
            self::STATUS_TERVERIFIKASI => 'Terverifikasi',
            self::STATUS_DITOLAK => 'Ditolak',
            default => (string) $this->status_pembayaran,
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status_pembayaran) {
            self::STATUS_PENDING => 'secondary',
            self::STATUS_MENUNGGU => 'warning',
            self::STATUS_TERVERIFIKASI => 'success',
            self::STATUS_DITOLAK => 'danger',
            default => 'secondary',
        };
    }

    public function getWaktuPembayaranFormatAttribute(): string
    {
        return $this->waktu_pembayaran
            ? $this->waktu_pembayaran->locale('id')->translatedFormat('d M Y, H:i')
            : '-';
    }

    public function getWaktuVerifikasiFormatAttribute(): string
    {
        return $this->waktu_verifikasi
            ? $this->waktu_verifikasi->locale('id')->translatedFormat('d M Y, H:i')
            : '-';
    }
}
