<?php

namespace Database\Factories;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JadwalPraktik>
 */
class JadwalPraktikFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_dokter' => Dokter::factory(),
            'tanggal_praktik' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '12:00:00',
            'kuota_antrean' => 10,
            'status' => JadwalPraktik::STATUS_AKTIF,
        ];
    }

    public function tidakAktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JadwalPraktik::STATUS_TIDAK_AKTIF,
        ]);
    }

    public function penuh(): static
    {
        return $this->state(fn (array $attributes) => [
            'kuota_antrean' => 0,
        ]);
    }
}
