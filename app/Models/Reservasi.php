<?php

namespace App\Models;

use App\Enums\ConsultationStatus;
use App\Enums\ReservasiStatus;
use App\Enums\VerificationStatus;
use Database\Factories\ReservasiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'no_reservasi',
    'id_pasien',
    'id_dokter',
    'id_jadwal',
    'tanggal_reservasi',
    'tanggal_konsultasi',
    'keluhan',
    'no_antrean',
    'status_reservasi',
    'status_verifikasi',
    'status_konsultasi',
])]
class Reservasi extends Model
{
    /** @use HasFactory<ReservasiFactory> */
    use HasFactory;

    public const STATUS_BERHASIL = ReservasiStatus::Berhasil;

    public const STATUS_DIBATALKAN = ReservasiStatus::Dibatalkan;

    public const VERIFIKASI_BELUM = VerificationStatus::BelumDiverifikasi;

    public const VERIFIKASI_SUDAH = VerificationStatus::Terverifikasi;

    public const KONSULTASI_MENUNGGU = ConsultationStatus::Menunggu;

    public const KONSULTASI_SELESAI = ConsultationStatus::Selesai;

    protected $table = 'reservasi';

    protected $primaryKey = 'id_reservasi';

    protected function casts(): array
    {
        return [
            'tanggal_reservasi' => 'datetime',
            'tanggal_konsultasi' => 'date',
            'status_reservasi' => ReservasiStatus::class,
            'status_verifikasi' => VerificationStatus::class,
            'status_konsultasi' => ConsultationStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Pasien, $this>
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'id_pasien', 'id_pasien');
    }

    /**
     * @return BelongsTo<Dokter, $this>
     */
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'id_dokter', 'id_dokter');
    }

    /**
     * @return BelongsTo<JadwalPraktik, $this>
     */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalPraktik::class, 'id_jadwal', 'id_jadwal');
    }

    /**
     * @return HasOne<Pembayaran, $this>
     */
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_reservasi', 'id_reservasi');
    }

    public function scopeBerhasil(Builder $query): Builder
    {
        return $query->where('status_reservasi', self::STATUS_BERHASIL);
    }

    public function scopeAkanDatang(Builder $query): Builder
    {
        return $query->whereDate('tanggal_konsultasi', '>=', today());
    }

    public function getNoAntreanFormatAttribute(): string
    {
        return str_pad((string) $this->no_antrean, 3, '0', STR_PAD_LEFT);
    }

    public function getTanggalKonsultasiFormatAttribute(): string
    {
        return $this->tanggal_konsultasi
            ? $this->tanggal_konsultasi->copy()->locale('id')->translatedFormat('l, d F Y')
            : '-';
    }

    public function getTanggalKonsultasiSingkatAttribute(): string
    {
        return $this->tanggal_konsultasi
            ? $this->tanggal_konsultasi->copy()->locale('id')->translatedFormat('d M Y')
            : '-';
    }

    public function getJamKonsultasiAttribute(): string
    {
        return $this->jadwal?->jam_format ?? '-';
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status_reservasi->badge();
    }

    public function getVerifikasiBadgeAttribute(): string
    {
        return $this->status_verifikasi->badge();
    }

    public function getIsAkanDatangAttribute(): bool
    {
        return $this->tanggal_konsultasi
            && $this->tanggal_konsultasi->greaterThanOrEqualTo(today())
            && $this->status_reservasi === self::STATUS_BERHASIL;
    }

    public function getStatusKonsultasiBadgeAttribute(): string
    {
        return $this->status_konsultasi->badge();
    }

    public function getIsKonsultasiSelesaiAttribute(): bool
    {
        return $this->status_konsultasi === self::KONSULTASI_SELESAI;
    }

    public function getBisaDiubahPasienAttribute(): bool
    {
        if ($this->status_reservasi !== self::STATUS_BERHASIL || $this->jadwal?->is_lewat) {
            return false;
        }

        return $this->pembayaran?->status_pembayaran !== Pembayaran::STATUS_TERVERIFIKASI;
    }

    public function getBisaDireschedulePasienAttribute(): bool
    {
        return $this->bisa_diubah_pasien
            && in_array($this->pembayaran?->status_pembayaran, [null, Pembayaran::STATUS_PENDING], true);
    }
}
