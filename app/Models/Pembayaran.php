<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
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
    'payment_gateway',
    'gateway_order_id',
    'snap_token',
    'gateway_transaction_id',
    'gateway_payment_type',
    'gateway_payload',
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

    public const STATUS_PENDING = PaymentStatus::Pending;

    public const STATUS_MENUNGGU = PaymentStatus::MenungguVerifikasi;

    public const STATUS_TERVERIFIKASI = PaymentStatus::Terverifikasi;

    public const STATUS_DITOLAK = PaymentStatus::Ditolak;

    public const METODE_QRIS = PaymentMethod::Qris;

    public const METODE_TRANSFER = PaymentMethod::TransferBank;

    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'waktu_pembayaran' => 'datetime',
            'waktu_verifikasi' => 'datetime',
            'status_pembayaran' => PaymentStatus::class,
            'metode_pembayaran' => PaymentMethod::class,
            'gateway_payload' => 'array',
        ];
    }

    public function isGatewayPayment(): bool
    {
        return $this->payment_gateway !== null && $this->payment_gateway !== 'manual';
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
        return $this->status_pembayaran->label();
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status_pembayaran->badge();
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
