<?php

namespace App\Enums;

enum UserRole: string
{
    case Pasien = 'pasien';
    case Dokter = 'dokter';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Pasien => 'Pasien',
            self::Dokter => 'Dokter',
            self::Admin => 'Admin',
        };
    }
}
