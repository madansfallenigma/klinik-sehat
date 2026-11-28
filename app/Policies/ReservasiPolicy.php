<?php

namespace App\Policies;

use App\Models\Reservasi;
use App\Models\User;

class ReservasiPolicy
{
    public function view(User $user, Reservasi $reservasi): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isPasien()) {
            return $user->pasien?->id_pasien === $reservasi->id_pasien;
        }

        if ($user->isDokter()) {
            return $user->dokter?->id_dokter === $reservasi->id_dokter;
        }

        return false;
    }
}
