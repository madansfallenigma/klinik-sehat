<?php

namespace Database\Factories;

use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_reservasi' => Reservasi::factory(),
            'id_pasien' => Pasien::factory(),
            'metode_pembayaran' => fake()->randomElement([
                Pembayaran::METODE_QRIS,
                Pembayaran::METODE_TRANSFER,
            ]),
            'nominal' => fake()->numberBetween(100000, 300000),
            'bukti_pembayaran' => null,
            'status_pembayaran' => Pembayaran::STATUS_PENDING,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Pembayaran $pembayaran): void {
            if ($pembayaran->id_pasien !== $pembayaran->reservasi?->id_pasien) {
                $pembayaran->update(['id_pasien' => $pembayaran->reservasi->id_pasien]);
            }
        });
    }

    public function forReservasi(Reservasi $reservasi): static
    {
        return $this->state(fn (array $attributes): array => [
            'id_reservasi' => $reservasi->id_reservasi,
            'id_pasien' => $reservasi->id_pasien,
            'nominal' => (float) ($reservasi->dokter?->biaya_konsultasi ?? 0),
        ]);
    }

    public function menungguVerifikasi(): static
    {
        return $this->state(fn (array $attributes): array => [
            'bukti_pembayaran' => 'bukti-pembayaran/contoh.jpg',
            'status_pembayaran' => Pembayaran::STATUS_MENUNGGU,
            'waktu_pembayaran' => now()->subHours(2),
        ]);
    }

    public function terverifikasi(?User $admin = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'bukti_pembayaran' => 'bukti-pembayaran/contoh.jpg',
            'status_pembayaran' => Pembayaran::STATUS_TERVERIFIKASI,
            'waktu_pembayaran' => now()->subHours(3),
            'waktu_verifikasi' => now()->subHour(),
            'verified_by' => $admin?->id,
        ]);
    }

    public function ditolak(string $alasan = 'Bukti transfer kurang jelas.'): static
    {
        return $this->state(fn (array $attributes): array => [
            'bukti_pembayaran' => 'bukti-pembayaran/contoh.jpg',
            'status_pembayaran' => Pembayaran::STATUS_DITOLAK,
            'alasan_penolakan' => $alasan,
            'waktu_pembayaran' => now()->subHours(3),
            'waktu_verifikasi' => now()->subHour(),
        ]);
    }
}
