<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_past_schedule_without_changing_date(): void
    {
        $dokter = Dokter::factory()->create();
        $jadwal = JadwalPraktik::factory()->create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => now()->subDays(2)->toDateString(),
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.jadwal.update', $jadwal), $this->payload($dokter, $jadwal->tanggal_praktik->toDateString()))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.jadwal.index'));

        $this->assertSame(5, $jadwal->fresh()->kuota_antrean);
    }

    public function test_admin_can_edit_schedule_of_inactive_doctor(): void
    {
        $dokter = Dokter::factory()->create([
            'status_dokter' => Dokter::STATUS_TIDAK_AKTIF->value,
        ]);
        $jadwal = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.jadwal.update', $jadwal), $this->payload($dokter, $jadwal->tanggal_praktik->toDateString()))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.jadwal.index'));
    }

    public function test_admin_cannot_move_schedule_to_past_date(): void
    {
        $dokter = Dokter::factory()->create();
        $jadwal = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.jadwal.update', $jadwal), $this->payload($dokter, now()->subDay()->toDateString()))
            ->assertSessionHasErrors('tanggal_praktik');
    }

    /**
     * @return array<string, string|int>
     */
    private function payload(Dokter $dokter, string $tanggalPraktik): array
    {
        return [
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => $tanggalPraktik,
            'jam_mulai' => '09:00',
            'jam_selesai' => '12:00',
            'kuota_antrean' => 5,
            'status' => JadwalPraktik::STATUS_AKTIF->value,
        ];
    }
}
