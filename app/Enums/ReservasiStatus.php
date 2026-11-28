<?php

namespace App\Enums;

enum ReservasiStatus: string
{
    case Berhasil = 'Berhasil';
    case Dibatalkan = 'Dibatalkan';

    public function label(): string
    {
        return $this->value;
    }

    public function badge(): string
    {
        return match ($this) {
            self::Berhasil => 'success',
            self::Dibatalkan => 'danger',
        };
    }
}
