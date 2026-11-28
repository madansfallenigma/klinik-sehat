<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Reservasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorConsultationTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_can_view_dashboard_and_own_consultations(): void
    {
        $dokter = Dokter::factory()->create();
        $pasien = Pasien::factory()->create();
        $jadwal = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);
        $reservasi = Reservasi::factory()
            ->forSchedule($jadwal)
            ->create(['id_pasien' => $pasien->id_pasien]);

        $this->actingAs($dokter->user)
            ->get(route('dokter.dashboard'))
            ->assertOk();

        $this->actingAs($dokter->user)
            ->get(route('dokter.konsultasi.index'))
            ->assertOk();

        $this->actingAs($dokter->user)
            ->get(route('dokter.konsultasi.show', $reservasi))
            ->assertOk();
    }
}
