<?php

namespace Tests\Feature;

use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Notifications\ReservationCancelled;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ExpireUnpaidReservationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_cancels_unpaid_reservation_past_expiry(): void
    {
        $this->travelTo('2026-01-10 12:00:00');

        $reservasi = Reservasi::factory()->create([
            'tanggal_reservasi' => now()->subHours(30),
        ]);

        $this->artisan('reservations:expire-unpaid')->assertSuccessful();

        $this->assertSame(Reservasi::STATUS_DIBATALKAN, $reservasi->fresh()->status_reservasi);
    }

    public function test_command_keeps_unpaid_reservation_within_expiry(): void
    {
        $this->travelTo('2026-01-10 12:00:00');

        $reservasi = Reservasi::factory()->create([
            'tanggal_reservasi' => now()->subHours(2),
        ]);

        $this->artisan('reservations:expire-unpaid')->assertSuccessful();

        $this->assertSame(Reservasi::STATUS_BERHASIL, $reservasi->fresh()->status_reservasi);
    }

    public function test_command_keeps_reservation_with_uploaded_proof(): void
    {
        $this->travelTo('2026-01-10 12:00:00');

        $reservasi = Reservasi::factory()->create([
            'tanggal_reservasi' => now()->subHours(48),
        ]);

        Pembayaran::factory()->forReservasi($reservasi)->menungguVerifikasi()->create();

        $this->artisan('reservations:expire-unpaid')->assertSuccessful();

        $this->assertSame(Reservasi::STATUS_BERHASIL, $reservasi->fresh()->status_reservasi);
    }

    public function test_command_cancels_rejected_payment_after_expiry(): void
    {
        $this->travelTo('2026-01-10 12:00:00');

        $reservasi = Reservasi::factory()->create([
            'tanggal_reservasi' => now()->subHours(2),
        ]);

        Pembayaran::factory()->forReservasi($reservasi)->ditolak()->create([
            'waktu_verifikasi' => now()->subHours(30),
        ]);

        $this->artisan('reservations:expire-unpaid')->assertSuccessful();

        $this->assertSame(Reservasi::STATUS_DIBATALKAN, $reservasi->fresh()->status_reservasi);
    }

    public function test_cancelled_reservation_frees_schedule_quota(): void
    {
        $this->travelTo('2026-01-10 12:00:00');

        $jadwal = JadwalPraktik::factory()->create([
            'kuota_antrean' => 1,
        ]);

        Reservasi::factory()->forSchedule($jadwal)->create([
            'tanggal_reservasi' => now()->subHours(30),
        ]);

        $this->artisan('reservations:expire-unpaid')->assertSuccessful();

        $pasien = Pasien::factory()->create();

        $this->actingAs($pasien->user)
            ->post(route('pasien.reservasi.store'), [
                'id_jadwal' => $jadwal->id_jadwal,
                'keluhan' => 'Konsultasi setelah slot lama kedaluwarsa.',
            ])
            ->assertSessionHasNoErrors();
    }

    public function test_command_notifies_patient_when_reservation_is_cancelled(): void
    {
        $this->travelTo('2026-01-10 12:00:00');
        Notification::fake();

        $reservasi = Reservasi::factory()->create([
            'tanggal_reservasi' => now()->subHours(30),
        ]);

        $this->artisan('reservations:expire-unpaid')->assertSuccessful();

        Notification::assertSentTo($reservasi->pasien->user, ReservationCancelled::class);
    }
}
