<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    public function test_welcome_view_renders_without_vite_or_tailwind_build(): void
    {
        Route::view('/welcome-preview', 'welcome')->middleware('web')->name('welcome.preview');

        $this->get('/welcome-preview')
            ->assertOk()
            ->assertSee('Selamat Datang di Klinik Sehat')
            ->assertDontSee('build/assets')
            ->assertDontSee('@vite');
    }
}
