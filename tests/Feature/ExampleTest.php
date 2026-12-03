<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_storefront_with_seeded_products_and_reviews(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('by.kaylaaa');
        $response->assertSee('Pilihan Terbaik Untukmu');
        $response->assertSee('Disukai Ribuan Pelanggan');
        $response->assertSee('Buket Cokelat SilverQueen');
    }
}
