<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;
use App\Notifications\PaymentRejected;
use App\Notifications\PaymentVerified;
use App\Notifications\ReservationCancelled;
use App\Notifications\ReservationCreated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ReservationNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_sends_reservation_created_notification(): void
    {
        Notification::fake();

        $pasien = Pasien::factory()->create();
        $jadwal = JadwalPraktik::factory()->create();

        $this->actingAs($pasien->user)
            ->post(route('pasien.reservasi.store'), [
                'id_jadwal' => $jadwal->id_jadwal,
                'keluhan' => 'Keluhan untuk pengujian notifikasi.',
            ])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($pasien->user, ReservationCreated::class);
    }

    public function test_payment_verification_sends_notification_to_patient(): void
    {
        Notification::fake();

        [$pasien, $reservasi] = $this->buatReservasiDenganBukti();

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.pembayaran.verify', $reservasi->pembayaran))
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($pasien->user, PaymentVerified::class);
    }

    public function test_payment_rejection_sends_notification_to_patient(): void
    {
        Notification::fake();

        [$pasien, $reservasi] = $this->buatReservasiDenganBukti();

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.pembayaran.reject', $reservasi->pembayaran), [
                'alasan_penolakan' => 'Nominal pada bukti tidak sesuai.',
            ])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($pasien->user, PaymentRejected::class);
    }

    public function test_admin_cancellation_sends_notification_to_patient(): void
    {
        Notification::fake();

        $pasien = Pasien::factory()->create();
        $reservasi = Reservasi::factory()->create(['id_pasien' => $pasien->id_pasien]);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.reservasi.cancel', $reservasi))
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($pasien->user, ReservationCancelled::class);
    }

    /**
     * @return array{Pasien, Reservasi}
     */
    private function buatReservasiDenganBukti(): array
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwal = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);
        $reservasi = Reservasi::factory()
            ->forSchedule($jadwal)
            ->create(['id_pasien' => $pasien->id_pasien]);

        $pembayaran = Pembayaran::factory()->forReservasi($reservasi)->create([
            'bukti_pembayaran' => 'bukti-pembayaran/contoh.jpg',
            'status_pembayaran' => Pembayaran::STATUS_MENUNGGU->value,
            'waktu_pembayaran' => now(),
        ]);

        $reservasi->setRelation('pembayaran', $pembayaran);

        return [$pasien, $reservasi];
    }
}
