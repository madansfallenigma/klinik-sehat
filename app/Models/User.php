<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama', 'email', 'password', 'no_telepon', 'hak_akses'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_PASIEN = UserRole::Pasien;

    public const ROLE_DOKTER = UserRole::Dokter;

    public const ROLE_ADMIN = UserRole::Admin;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'hak_akses' => UserRole::class,
        ];
    }

    /**
     * @return HasOne<Pasien, $this>
     */
    public function pasien(): HasOne
    {
        return $this->hasOne(Pasien::class, 'id_pengguna');
    }

    /**
     * @return HasOne<Dokter, $this>
     */
    public function dokter(): HasOne
    {
        return $this->hasOne(Dokter::class, 'id_pengguna');
    }

    public function isPasien(): bool
    {
        return $this->hak_akses === self::ROLE_PASIEN;
    }

    public function isDokter(): bool
    {
        return $this->hak_akses === self::ROLE_DOKTER;
    }

    public function isAdmin(): bool
    {
        return $this->hak_akses === self::ROLE_ADMIN;
    }

    public function dashboardRouteName(): string
    {
        return match ($this->hak_akses) {
            self::ROLE_ADMIN => 'admin.dashboard',
            self::ROLE_DOKTER => 'dokter.dashboard',
            default => 'pasien.dashboard',
        };
    }
}
