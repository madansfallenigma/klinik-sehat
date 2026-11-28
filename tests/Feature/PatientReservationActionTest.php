<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Notifications\ReservationCancelled;
use App\Notifications\ReservationRescheduled;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PatientReservationActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_cancel_own_active_reservation(): void
    {
        $pasien = Pasien::factory()->create();
        $reservasi = Reservasi::factory()->create(['id_pasien' => $pasien->id_pasien]);

        $this->actingAs($pasien->user)
            ->patch(route('pasien.reservasi.cancel', $reservasi))
            ->assertRedirect(route('pasien.reservasi.show', $reservasi))
            ->assertSessionHasNoErrors();

        $this->assertSame(Reservasi::STATUS_DIBATALKAN, $reservasi->fresh()->status_reservasi);
    }

    public function test_patient_cannot_cancel_another_patients_reservation(): void
    {
        $pemilik = Pasien::factory()->create();
        $pasienLain = Pasien::factory()->create();
        $reservasi = Reservasi::factory()->create(['id_pasien' => $pemilik->id_pasien]);

        $this->actingAs($pasienLain->user)
            ->patch(route('pasien.reservasi.cancel', $reservasi))
            ->assertForbidden();

        $this->assertSame(Reservasi::STATUS_BERHASIL, $reservasi->fresh()->status_reservasi);
    }

    public function test_patient_cannot_cancel_reservation_with_verified_payment(): void
    {
        $pasien = Pasien::factory()->create();
        $reservasi = Reservasi::factory()->terverifikasi()->create(['id_pasien' => $pasien->id_pasien]);

        Pembayaran::factory()->forReservasi($reservasi)->terverifikasi()->create();

        $this->actingAs($pasien->user)
            ->patch(route('pasien.reservasi.cancel', $reservasi))
            ->assertSessionHasErrors('reservasi');

        $this->assertSame(Reservasi::STATUS_BERHASIL, $reservasi->fresh()->status_reservasi);
    }

    public function test_patient_can_reschedule_to_another_schedule_of_same_doctor(): void
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwalLama = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => now()->addDays(2)->toDateString(),
        ]);
        $jadwalBaru = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => now()->addDays(4)->toDateString(),
        ]);
        $reservasi = Reservasi::factory()
            ->forSchedule($jadwalLama)
            ->create(['id_pasien' => $pasien->id_pasien]);

        $this->actingAs($pasien->user)
            ->patch(route('pasien.reservasi.reschedule.update', $reservasi), [
                'id_jadwal' => $jadwalBaru->id_jadwal,
            ])
            ->assertRedirect(route('pasien.reservasi.show', $reservasi))
            ->assertSessionHasNoErrors();

        $reservasi->refresh();

        $this->assertSame($jadwalBaru->id_jadwal, $reservasi->id_jadwal);
        $this->assertSame($jadwalBaru->tanggal_praktik->toDateString(), $reservasi->tanggal_konsultasi->toDateString());
        $this->assertSame(1, $reservasi->no_antrean);
    }

    public function test_patient_cannot_reschedule_to_another_doctor_schedule(): void
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwalLama = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);
        $jadwalBaru = JadwalPraktik::factory()->create([
            'tanggal_praktik' => now()->addDays(4)->toDateString(),
        ]);
        $reservasi = Reservasi::factory()
            ->forSchedule($jadwalLama)
            ->create(['id_pasien' => $pasien->id_pasien]);

        $this->actingAs($pasien->user)
            ->patch(route('pasien.reservasi.reschedule.update', $reservasi), [
                'id_jadwal' => $jadwalBaru->id_jadwal,
            ])
            ->assertSessionHasErrors('id_jadwal');

        $this->assertSame($jadwalLama->id_jadwal, $reservasi->fresh()->id_jadwal);
    }

    public function test_patient_cannot_reschedule_to_full_schedule(): void
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwalLama = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);
        $jadwalBaru = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => now()->addDays(4)->toDateString(),
            'kuota_antrean' => 1,
        ]);
        Reservasi::factory()->forSchedule($jadwalBaru)->create();
        $reservasi = Reservasi::factory()
            ->forSchedule($jadwalLama)
            ->create(['id_pasien' => $pasien->id_pasien]);

        $this->actingAs($pasien->user)
            ->patch(route('pasien.reservasi.reschedule.update', $reservasi), [
                'id_jadwal' => $jadwalBaru->id_jadwal,
            ])
            ->assertSessionHasErrors('id_jadwal');

        $this->assertSame($jadwalLama->id_jadwal, $reservasi->fresh()->id_jadwal);
    }

    public function test_patient_cannot_reschedule_after_uploading_payment_proof(): void
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwalLama = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);
        $jadwalBaru = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => now()->addDays(4)->toDateString(),
        ]);
        $reservasi = Reservasi::factory()
            ->forSchedule($jadwalLama)
            ->create(['id_pasien' => $pasien->id_pasien]);

        Pembayaran::factory()->forReservasi($reservasi)->menungguVerifikasi()->create();

        $this->actingAs($pasien->user)
            ->patch(route('pasien.reservasi.reschedule.update', $reservasi), [
                'id_jadwal' => $jadwalBaru->id_jadwal,
            ])
            ->assertSessionHasErrors('id_jadwal');

        $this->assertSame($jadwalLama->id_jadwal, $reservasi->fresh()->id_jadwal);
    }

    public function test_reschedule_page_lists_other_schedules_of_same_doctor(): void
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwalLama = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => now()->addDays(2)->toDateString(),
        ]);
        $jadwalBaru = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => now()->addDays(4)->toDateString(),
        ]);
        $jadwalDokterLain = JadwalPraktik::factory()->create(['tanggal_praktik' => now()->addDays(5)->toDateString()]);
        $reservasi = Reservasi::factory()
            ->forSchedule($jadwalLama)
            ->create(['id_pasien' => $pasien->id_pasien]);

        $response = $this->actingAs($pasien->user)
            ->get(route('pasien.reservasi.reschedule', $reservasi));

        $response->assertOk()
            ->assertSee($jadwalBaru->tanggal_format)
            ->assertDontSee($jadwalDokterLain->tanggal_format);
    }

    public function test_patient_cancellation_sends_notification(): void
    {
        Notification::fake();

        $pasien = Pasien::factory()->create();
        $reservasi = Reservasi::factory()->create(['id_pasien' => $pasien->id_pasien]);

        $this->actingAs($pasien->user)
            ->patch(route('pasien.reservasi.cancel', $reservasi))
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($pasien->user, ReservationCancelled::class);
    }

    public function test_patient_reschedule_sends_notification(): void
    {
        Notification::fake();

        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwalLama = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);
        $jadwalBaru = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => now()->addDays(4)->toDateString(),
        ]);
        $reservasi = Reservasi::factory()
            ->forSchedule($jadwalLama)
            ->create(['id_pasien' => $pasien->id_pasien]);

        $this->actingAs($pasien->user)
            ->patch(route('pasien.reservasi.reschedule.update', $reservasi), [
                'id_jadwal' => $jadwalBaru->id_jadwal,
            ])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($pasien->user, ReservationRescheduled::class);
    }
}
