<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case MenungguVerifikasi = 'waiting_verification';
    case Terverifikasi = 'verified';
    case Ditolak = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Pembayaran',
            self::MenungguVerifikasi => 'Menunggu Verifikasi',
            self::Terverifikasi => 'Terverifikasi',
            self::Ditolak => 'Ditolak',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'secondary',
            self::MenungguVerifikasi => 'warning',
            self::Terverifikasi => 'success',
            self::Ditolak => 'danger',
        };
    }
}
