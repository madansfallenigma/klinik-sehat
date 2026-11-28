<?php

namespace Tests\Feature;

use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_verify_and_cancel_reservation(): void
    {
        $admin = User::factory()->admin()->create();
        $reservasi = Reservasi::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.reservasi.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.reservasi.show', $reservasi))
            ->assertOk();

        $this->actingAs($admin)
            ->patch(route('admin.reservasi.verify', $reservasi))
            ->assertSessionHasNoErrors();

        $this->assertSame(Reservasi::VERIFIKASI_SUDAH, $reservasi->fresh()->status_verifikasi);

        $this->actingAs($admin)
            ->patch(route('admin.reservasi.cancel', $reservasi))
            ->assertSessionHasNoErrors();

        $this->assertSame(Reservasi::STATUS_DIBATALKAN, $reservasi->fresh()->status_reservasi);
    }
}
