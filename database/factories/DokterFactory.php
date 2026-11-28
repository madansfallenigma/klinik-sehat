<?php

namespace Database\Factories;

use App\Models\Dokter;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dokter>
 */
class DokterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $spesialisasi = fake()->randomElement(['Dokter Umum', 'Spesialis Anak', 'Penyakit Dalam', 'Dokter Gigi']);

        return [
            'id_pengguna' => null,
            'nama_dokter' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['Laki-laki', 'Perempuan']),
            'no_telepon' => fake()->numerify('08##########'),
            'email' => fake()->unique()->safeEmail(),
            'spesialisasi' => $spesialisasi,
            'pengalaman' => fake()->paragraph(3),
            'biaya_konsultasi' => fake()->randomElement([75000, 100000, 125000, 150000, 200000]),
            'status_dokter' => Dokter::STATUS_AKTIF,
            'foto' => null,
            'rating' => fake()->randomFloat(1, 4.2, 5.0),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Dokter $dokter): void {
            if ($dokter->id_pengguna !== null) {
                return;
            }

            $user = User::factory()->dokter()->create([
                'nama' => $dokter->nama_dokter,
                'email' => $dokter->email,
                'no_telepon' => $dokter->no_telepon,
            ]);

            $dokter->update(['id_pengguna' => $user->id]);
        });
    }

    public function tidakAktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_dokter' => Dokter::STATUS_TIDAK_AKTIF,
        ]);
    }
}
