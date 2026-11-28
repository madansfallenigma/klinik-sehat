<?php

namespace Database\Factories;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Reservasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservasi>
 */
class ReservasiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'no_reservasi' => 'RSV-'.now()->format('Ymd').'-'.str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'id_pasien' => Pasien::factory(),
            'id_dokter' => Dokter::factory(),
            'id_jadwal' => JadwalPraktik::factory(),
            'tanggal_reservasi' => now(),
            'tanggal_konsultasi' => now()->addDays(2)->toDateString(),
            'keluhan' => fake()->sentence(10),
            'no_antrean' => fake()->numberBetween(100, 999),
            'status_reservasi' => Reservasi::STATUS_BERHASIL,
            'status_verifikasi' => Reservasi::VERIFIKASI_BELUM,
            'status_konsultasi' => Reservasi::KONSULTASI_MENUNGGU,
        ];
    }

    public function forSchedule(JadwalPraktik $jadwal): static
    {
        return $this->state(function (array $attributes) use ($jadwal): array {
            $urutan = (int) Reservasi::query()
                ->where('id_dokter', $jadwal->id_dokter)
                ->whereDate('tanggal_konsultasi', $jadwal->tanggal_praktik)
                ->max('no_antrean') + 1;

            return [
                'id_jadwal' => $jadwal->id_jadwal,
                'id_dokter' => $jadwal->id_dokter,
                'tanggal_konsultasi' => $jadwal->tanggal_praktik->toDateString(),
                'no_antrean' => $urutan,
            ];
        });
    }

    public function dibatalkan(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_reservasi' => Reservasi::STATUS_DIBATALKAN,
        ]);
    }

    public function terverifikasi(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_verifikasi' => Reservasi::VERIFIKASI_SUDAH,
        ]);
    }
}
