<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_reservation_report(): void
    {
        [$admin, $reservasiA, $reservasiB, $reservasiLuar] = $this->buatDataLaporan();

        $this->actingAs($admin)
            ->get(route('admin.laporan.index', $this->filterDefault()))
            ->assertOk()
            ->assertSee('Laporan Reservasi')
            ->assertSee($reservasiA->no_reservasi)
            ->assertSee($reservasiB->no_reservasi)
            ->assertDontSee($reservasiLuar->no_reservasi)
            ->assertSee('Rp 100.000')
            ->assertDontSee('Rp 150.000');
    }

    public function test_report_can_be_filtered_by_doctor(): void
    {
        [$admin, $reservasiA, $reservasiB] = $this->buatDataLaporan();

        $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                ...$this->filterDefault(),
                'id_dokter' => $reservasiA->id_dokter,
            ]))
            ->assertOk()
            ->assertSee($reservasiA->no_reservasi)
            ->assertDontSee($reservasiB->no_reservasi);
    }

    public function test_report_can_be_filtered_by_consultation_status(): void
    {
        [$admin, $reservasiA, $reservasiB] = $this->buatDataLaporan();

        $reservasiA->update(['status_konsultasi' => Reservasi::KONSULTASI_SELESAI->value]);

        $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                ...$this->filterDefault(),
                'konsultasi' => Reservasi::KONSULTASI_SELESAI->value,
            ]))
            ->assertOk()
            ->assertSee($reservasiA->no_reservasi)
            ->assertDontSee($reservasiB->no_reservasi);
    }

    public function test_admin_can_export_report_as_csv(): void
    {
        [$admin, $reservasiA] = $this->buatDataLaporan();

        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.export', $this->filterDefault()));

        $response->assertOk();

        $content = $response->streamedContent();

        $this->assertStringContainsString('No Reservasi', $content);
        $this->assertStringContainsString($reservasiA->no_reservasi, $content);
    }

    public function test_non_admin_cannot_access_report(): void
    {
        $pasien = Pasien::factory()->create();

        $this->actingAs($pasien->user)
            ->get(route('admin.laporan.index'))
            ->assertForbidden();
    }

    /**
     * @return array{User, Reservasi, Reservasi, Reservasi}
     */
    private function buatDataLaporan(): array
    {
        $admin = User::factory()->admin()->create();

        $dokterA = Dokter::factory()->create();
        $jadwalA = JadwalPraktik::factory()->create([
            'id_dokter' => $dokterA->id_dokter,
            'tanggal_praktik' => now()->addDays(2)->toDateString(),
        ]);
        $reservasiA = Reservasi::factory()->forSchedule($jadwalA)->create();
        Pembayaran::factory()->forReservasi($reservasiA)->terverifikasi()->create([
            'nominal' => 100000,
        ]);

        $dokterB = Dokter::factory()->create();
        $jadwalB = JadwalPraktik::factory()->create([
            'id_dokter' => $dokterB->id_dokter,
            'tanggal_praktik' => now()->addDays(3)->toDateString(),
        ]);
        $reservasiB = Reservasi::factory()->forSchedule($jadwalB)->create();
        Pembayaran::factory()->forReservasi($reservasiB)->create([
            'nominal' => 50000,
        ]);

        $jadwalLuar = JadwalPraktik::factory()->create([
            'id_dokter' => $dokterA->id_dokter,
            'tanggal_praktik' => now()->addDays(20)->toDateString(),
        ]);
        $reservasiLuar = Reservasi::factory()->forSchedule($jadwalLuar)->create();

        return [$admin, $reservasiA, $reservasiB, $reservasiLuar];
    }

    /**
     * @return array{dari: string, sampai: string}
     */
    private function filterDefault(): array
    {
        return [
            'dari' => now()->toDateString(),
            'sampai' => now()->addDays(7)->toDateString(),
        ];
    }
}
