<?php

namespace App\Enums;

enum ConsultationStatus: string
{
    case Menunggu = 'Menunggu';
    case Selesai = 'Selesai';

    public function label(): string
    {
        return $this->value;
    }

    public function badge(): string
    {
        return match ($this) {
            self::Menunggu => 'secondary',
            self::Selesai => 'success',
        };
    }
}
