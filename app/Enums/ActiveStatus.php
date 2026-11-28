<?php

namespace App\Enums;

enum ActiveStatus: string
{
    case Aktif = 'Aktif';
    case TidakAktif = 'Tidak Aktif';

    public function label(): string
    {
        return $this->value;
    }

    public function badge(): string
    {
        return match ($this) {
            self::Aktif => 'success',
            self::TidakAktif => 'secondary',
        };
    }
}
