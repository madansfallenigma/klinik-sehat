<?php

namespace Tests\Feature;

use App\Models\Dokter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_doctor_catalog_and_detail_pages_load(): void
    {
        $dokter = Dokter::factory()->create();

        $this->get(route('dokter.index'))->assertOk();
        $this->get(route('dokter.show', $dokter))->assertOk();
    }
}
