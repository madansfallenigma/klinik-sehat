<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_registration_pages_load(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_registration_creates_patient_account(): void
    {
        $this->post(route('register.store'), [
            'nama' => 'Pasien Baru',
            'nik' => '1234567890123456',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1990-01-01',
            'no_telepon' => '081234567890',
            'email' => 'pasien.baru@example.com',
            'alamat' => 'Jl. Sehat No. 1',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('pasien.dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('pasien', ['nik' => '1234567890123456']);
    }

    public function test_login_redirects_admin_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_invalid_login_shows_validation_error(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'salah-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
