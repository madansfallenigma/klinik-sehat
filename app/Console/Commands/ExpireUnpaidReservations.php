<?php

namespace App\Console\Commands;

use App\Models\Reservasi;
use App\Notifications\ReservationCancelled;
use App\Services\NotificationService;
use App\Services\ReservationService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('reservations:expire-unpaid {--hours= : Batas waktu pembayaran dalam jam}')]
#[Description('Batalkan reservasi yang pembayarannya tidak diselesaikan melewati batas waktu.')]
class ExpireUnpaidReservations extends Command
{
    public function handle(ReservationService $reservationService, NotificationService $notificationService): int
    {
        $jam = max(1, (int) ($this->option('hours') ?: config('payment.expiry_hours', 24)));

        $dibatalkan = $reservationService->expireUnpaidReservations($jam);

        $dibatalkan->each(function (Reservasi $reservasi) use ($jam, $notificationService): void {
            $reservasi->loadMissing('pasien.user');

            $notificationService->send(
                $reservasi->pasien?->user,
                new ReservationCancelled(
                    $reservasi,
                    "Reservasi dibatalkan otomatis karena pembayaran tidak diselesaikan dalam {$jam} jam."
                )
            );
        });

        $this->info("{$dibatalkan->count()} reservasi dibatalkan karena pembayaran melewati batas waktu.");

        return self::SUCCESS;
    }
}
