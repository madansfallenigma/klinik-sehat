<?php

namespace App\Models;

use App\Enums\ActiveStatus;
use Carbon\Carbon;
use Database\Factories\JadwalPraktikFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['id_dokter', 'tanggal_praktik', 'jam_mulai', 'jam_selesai', 'kuota_antrean', 'status'])]
class JadwalPraktik extends Model
{
    /** @use HasFactory<JadwalPraktikFactory> */
    use HasFactory;

    public const STATUS_AKTIF = ActiveStatus::Aktif;

    public const STATUS_TIDAK_AKTIF = ActiveStatus::TidakAktif;

    protected $table = 'jadwal_praktik';

    protected $primaryKey = 'id_jadwal';

    protected function casts(): array
    {
        return [
            'tanggal_praktik' => 'date',
            'status' => ActiveStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Dokter, $this>
     */
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'id_dokter', 'id_dokter');
    }

    /**
     * @return HasMany<Reservasi, $this>
     */
    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'id_jadwal', 'id_jadwal');
    }

    /**
     * @return HasMany<Reservasi, $this>
     */
    public function reservasiBerhasil(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'id_jadwal', 'id_jadwal')
            ->where('status_reservasi', Reservasi::STATUS_BERHASIL);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    public function scopeAkanDatang(Builder $query): Builder
    {
        return $query->whereDate('tanggal_praktik', '>=', today());
    }

    public function getTanggalFormatAttribute(): string
    {
        return $this->tanggal_praktik
            ? $this->tanggal_praktik->copy()->locale('id')->translatedFormat('l, d F Y')
            : '-';
    }

    public function getTanggalSingkatFormatAttribute(): string
    {
        return $this->tanggal_praktik
            ? $this->tanggal_praktik->copy()->locale('id')->translatedFormat('d M Y')
            : '-';
    }

    public function getJamFormatAttribute(): string
    {
        return substr((string) $this->jam_mulai, 0, 5).' - '.substr((string) $this->jam_selesai, 0, 5);
    }

    public function getJumlahTerisiAttribute(): int
    {
        if (array_key_exists('reservasi_berhasil_count', $this->attributes)) {
            return (int) $this->attributes['reservasi_berhasil_count'];
        }

        return $this->reservasiBerhasil()->count();
    }

    public function getSisaKuotaAttribute(): int
    {
        return max(0, (int) $this->kuota_antrean - $this->jumlah_terisi);
    }

    public function getIsPenuhAttribute(): bool
    {
        return $this->sisa_kuota <= 0;
    }

    public function getIsLewatAttribute(): bool
    {
        if (! $this->tanggal_praktik) {
            return true;
        }

        $selesai = Carbon::parse($this->tanggal_praktik->toDateString().' '.$this->jam_selesai);

        return $selesai->isPast();
    }

    public function getIsBisaDipesanAttribute(): bool
    {
        return $this->status === self::STATUS_AKTIF
            && $this->dokter?->status_dokter === Dokter::STATUS_AKTIF
            && ! $this->is_lewat
            && ! $this->is_penuh;
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status->badge();
    }
}
