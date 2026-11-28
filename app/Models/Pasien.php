<?php

namespace App\Models;

use Database\Factories\PasienFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['id_pengguna', 'nik', 'jenis_kelamin', 'tanggal_lahir', 'alamat'])]
class Pasien extends Model
{
    /** @use HasFactory<PasienFactory> */
    use HasFactory;

    protected $table = 'pasien';

    protected $primaryKey = 'id_pasien';

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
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
     * @return HasMany<Reservasi, $this>
     */
    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'id_pasien', 'id_pasien');
    }

    /**
     * @return HasMany<Pembayaran, $this>
     */
    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pasien', 'id_pasien');
    }

    public function getNamaAttribute(): string
    {
        return $this->user?->nama ?? '';
    }

    public function getNoTeleponAttribute(): string
    {
        return $this->user?->no_telepon ?? '';
    }
}
