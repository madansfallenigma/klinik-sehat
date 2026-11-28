<?php

namespace App\Models;

use App\Enums\ActiveStatus;
use Database\Factories\DokterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'id_pengguna',
    'nama_dokter',
    'jenis_kelamin',
    'no_telepon',
    'email',
    'spesialisasi',
    'pengalaman',
    'biaya_konsultasi',
    'status_dokter',
    'foto',
    'rating',
])]
class Dokter extends Model
{
    /** @use HasFactory<DokterFactory> */
    use HasFactory;

    public const STATUS_AKTIF = ActiveStatus::Aktif;

    public const STATUS_TIDAK_AKTIF = ActiveStatus::TidakAktif;

    protected $table = 'dokter';

    protected $primaryKey = 'id_dokter';

    protected function casts(): array
    {
        return [
            'biaya_konsultasi' => 'decimal:2',
            'rating' => 'decimal:1',
            'status_dokter' => ActiveStatus::class,
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    /**
     * @return HasMany<JadwalPraktik, $this>
     */
    public function jadwalPraktik(): HasMany
    {
        return $this->hasMany(JadwalPraktik::class, 'id_dokter', 'id_dokter');
    }

    /**
     * @return HasMany<Reservasi, $this>
     */
    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'id_dokter', 'id_dokter');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_dokter', self::STATUS_AKTIF);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    public function getInisialAttribute(): string
    {
        $nama = preg_replace('/^(dr\.|drg\.)\s*/i', '', (string) $this->nama_dokter);
        $nama = preg_replace('/,\s*Sp\..*$/i', '', (string) $nama);
        $bagian = preg_split('/\s+/', trim((string) $nama));
        $bagian = array_values(array_filter($bagian));

        if (count($bagian) === 0) {
            return 'DR';
        }

        $awal = mb_substr($bagian[0], 0, 1);
        $akhir = count($bagian) > 1 ? mb_substr($bagian[count($bagian) - 1], 0, 1) : '';

        return mb_strtoupper($awal.$akhir);
    }

    public function jumlahPasien(): int
    {
        return (int) $this->reservasi()
            ->where('status_reservasi', Reservasi::STATUS_BERHASIL)
            ->distinct('id_pasien')
            ->count('id_pasien');
    }
}
