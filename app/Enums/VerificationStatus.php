<?php

namespace App\Enums;

enum VerificationStatus: string
{
    case BelumDiverifikasi = 'Belum Diverifikasi';
    case Terverifikasi = 'Terverifikasi';

    public function label(): string
    {
        return $this->value;
    }

    public function badge(): string
    {
        return match ($this) {
            self::BelumDiverifikasi => 'warning',
            self::Terverifikasi => 'primary',
        };
    }
}
