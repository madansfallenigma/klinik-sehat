<?php

namespace App\Policies;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;

class PembayaranPolicy
{
    public function view(User $user, Pembayaran $pembayaran): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isPasien() && $user->pasien?->id_pasien === $pembayaran->id_pasien;
    }

    public function update(User $user, Pembayaran $pembayaran): bool
    {
        if (! $user->isPasien() || $user->pasien?->id_pasien !== $pembayaran->id_pasien) {
            return false;
        }

        if ($pembayaran->reservasi?->status_reservasi === Reservasi::STATUS_DIBATALKAN) {
            return false;
        }

        return in_array($pembayaran->status_pembayaran, [
            Pembayaran::STATUS_PENDING,
            Pembayaran::STATUS_DITOLAK,
        ], true);
    }

    public function review(User $user, Pembayaran $pembayaran): bool
    {
        return $user->isAdmin();
    }
}
