<?php

namespace App\Models;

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
])]
class Reservasi extends Model
{
    /** @use HasFactory<ReservasiFactory> */
    use HasFactory;

    public const STATUS_BERHASIL = 'Berhasil';

    public const STATUS_DIBATALKAN = 'Dibatalkan';

    public const VERIFIKASI_BELUM = 'Belum Diverifikasi';

    public const VERIFIKASI_SUDAH = 'Terverifikasi';

    protected $table = 'reservasi';

    protected $primaryKey = 'id_reservasi';

    protected function casts(): array
    {
        return [
            'tanggal_reservasi' => 'datetime',
            'tanggal_konsultasi' => 'date',
        ];
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'id_pasien', 'id_pasien');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'id_dokter', 'id_dokter');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalPraktik::class, 'id_jadwal', 'id_jadwal');
    }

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
        return $this->status_reservasi === self::STATUS_BERHASIL ? 'success' : 'danger';
    }

    public function getVerifikasiBadgeAttribute(): string
    {
        return $this->status_verifikasi === self::VERIFIKASI_SUDAH ? 'primary' : 'warning';
    }

    public function getIsAkanDatangAttribute(): bool
    {
        return $this->tanggal_konsultasi
            && $this->tanggal_konsultasi->greaterThanOrEqualTo(today())
            && $this->status_reservasi === self::STATUS_BERHASIL;
    }
}
