<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Notifications\ConsultationCompleted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ConsultationCompletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_can_complete_own_verified_consultation(): void
    {
        [$dokter, $reservasi] = $this->buatReservasiTerverifikasi();

        $this->actingAs($dokter->user)
            ->patch(route('dokter.konsultasi.complete', $reservasi))
            ->assertSessionHasNoErrors();

        $this->assertSame(Reservasi::KONSULTASI_SELESAI, $reservasi->fresh()->status_konsultasi);
    }

    public function test_doctor_cannot_complete_another_doctors_consultation(): void
    {
        [, $reservasi] = $this->buatReservasiTerverifikasi();
        $dokterLain = Dokter::factory()->create();

        $this->actingAs($dokterLain->user)
            ->patch(route('dokter.konsultasi.complete', $reservasi))
            ->assertForbidden();

        $this->assertSame(Reservasi::KONSULTASI_MENUNGGU, $reservasi->fresh()->status_konsultasi);
    }

    public function test_doctor_cannot_complete_unverified_consultation(): void
    {
        $dokter = Dokter::factory()->create();
        $jadwal = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => now()->subDay()->toDateString(),
        ]);
        $reservasi = Reservasi::factory()->forSchedule($jadwal)->create();

        $this->actingAs($dokter->user)
            ->patch(route('dokter.konsultasi.complete', $reservasi))
            ->assertForbidden();

        $this->assertSame(Reservasi::KONSULTASI_MENUNGGU, $reservasi->fresh()->status_konsultasi);
    }

    public function test_doctor_cannot_complete_future_consultation(): void
    {
        [$dokter, $reservasi] = $this->buatReservasiTerverifikasi(now()->addDay()->toDateString());

        $this->actingAs($dokter->user)
            ->patch(route('dokter.konsultasi.complete', $reservasi))
            ->assertSessionHas('error');

        $this->assertSame(Reservasi::KONSULTASI_MENUNGGU, $reservasi->fresh()->status_konsultasi);
    }

    public function test_completing_consultation_sends_notification_to_patient(): void
    {
        Notification::fake();

        [$dokter, $reservasi, $pasien] = $this->buatReservasiTerverifikasi();

        $this->actingAs($dokter->user)
            ->patch(route('dokter.konsultasi.complete', $reservasi))
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($pasien->user, ConsultationCompleted::class);
    }

    public function test_patient_sees_completed_consultation_status(): void
    {
        [, $reservasi, $pasien] = $this->buatReservasiTerverifikasi();

        $reservasi->update(['status_konsultasi' => Reservasi::KONSULTASI_SELESAI->value]);

        $this->actingAs($pasien->user)
            ->get(route('pasien.reservasi.show', $reservasi))
            ->assertOk()
            ->assertSee('Selesai');
    }

    /**
     * @return array{Dokter, Reservasi, Pasien}
     */
    private function buatReservasiTerverifikasi(?string $tanggalKonsultasi = null): array
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwal = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => $tanggalKonsultasi ?? now()->subDay()->toDateString(),
        ]);
        $reservasi = Reservasi::factory()
            ->forSchedule($jadwal)
            ->terverifikasi()
            ->create(['id_pasien' => $pasien->id_pasien]);

        Pembayaran::factory()->forReservasi($reservasi)->terverifikasi()->create();

        return [$dokter, $reservasi, $pasien];
    }
}
