<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_for_guests(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Lisan Arabi')
            ->assertSee('Daftar Sekarang')
            ->assertSee('Maharah Kalam')
            ->assertSee('Maharah Kitabah');
    }
}
