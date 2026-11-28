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

    public function cancel(User $user, Reservasi $reservasi): bool
    {
        return $this->isOwnedByPatient($user, $reservasi)
            && $reservasi->status_reservasi === Reservasi::STATUS_BERHASIL;
    }

    public function reschedule(User $user, Reservasi $reservasi): bool
    {
        return $this->isOwnedByPatient($user, $reservasi)
            && $reservasi->status_reservasi === Reservasi::STATUS_BERHASIL;
    }

    public function complete(User $user, Reservasi $reservasi): bool
    {
        return $user->isDokter()
            && $user->dokter?->id_dokter === $reservasi->id_dokter
            && $reservasi->status_reservasi === Reservasi::STATUS_BERHASIL
            && $reservasi->status_verifikasi === Reservasi::VERIFIKASI_SUDAH;
    }

    private function isOwnedByPatient(User $user, Reservasi $reservasi): bool
    {
        return $user->isPasien()
            && $user->pasien?->id_pasien === $reservasi->id_pasien;
    }
}
