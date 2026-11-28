<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Reservasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_book_and_open_receipt(): void
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwal = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);

        $this->actingAs($pasien->user)
            ->get(route('pasien.reservasi.create', $dokter))
            ->assertOk();

        $this->actingAs($pasien->user)
            ->post(route('pasien.reservasi.preview'), [
                'id_jadwal' => $jadwal->id_jadwal,
                'keluhan' => 'Sakit kepala sejak dua hari lalu.',
            ])
            ->assertOk();

        $this->actingAs($pasien->user)
            ->post(route('pasien.reservasi.store'), [
                'id_jadwal' => $jadwal->id_jadwal,
                'keluhan' => 'Sakit kepala sejak dua hari lalu.',
            ])
            ->assertSessionHasNoErrors();

        $reservasi = Reservasi::query()->firstOrFail();

        $this->assertSame(1, $reservasi->no_antrean);
        $this->assertMatchesRegularExpression('/^RSV-\d{8}-0001$/', $reservasi->no_reservasi);

        $this->actingAs($pasien->user)
            ->get(route('pasien.reservasi.berhasil', $reservasi))
            ->assertOk();
    }

    public function test_full_schedule_rejects_booking(): void
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwal = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'kuota_antrean' => 1,
        ]);

        Reservasi::factory()->forSchedule($jadwal)->create();

        $this->actingAs($pasien->user)
            ->post(route('pasien.reservasi.store'), [
                'id_jadwal' => $jadwal->id_jadwal,
                'keluhan' => 'Sakit kepala sejak dua hari lalu.',
            ])
            ->assertRedirect(route('pasien.reservasi.create', $dokter))
            ->assertSessionHasErrors('id_jadwal');
    }

    public function test_duplicate_active_reservation_is_rejected(): void
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwal = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);

        $data = [
            'id_jadwal' => $jadwal->id_jadwal,
            'keluhan' => 'Sakit kepala sejak dua hari lalu.',
        ];

        $this->actingAs($pasien->user)
            ->post(route('pasien.reservasi.store'), $data)
            ->assertSessionHasNoErrors();

        $this->actingAs($pasien->user)
            ->post(route('pasien.reservasi.store'), $data)
            ->assertRedirect(route('pasien.reservasi.create', $dokter))
            ->assertSessionHasErrors('id_jadwal');

        $this->assertSame(1, Reservasi::query()->count());
    }
}
