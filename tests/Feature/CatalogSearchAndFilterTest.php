<?php

namespace Tests\Feature;

use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogSearchAndFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_katalog_supports_search_category_promo_and_sorting(): void
    {
        $this->get(route('katalog', ['q' => 'SilverQueen']))
            ->assertStatus(200)
            ->assertSee('Buket Cokelat SilverQueen');

        $this->get(route('katalog', ['kategori' => 'buket-wisuda']))
            ->assertStatus(200)
            ->assertSee('Buket Wisuda');

        $this->get(route('katalog', ['promo' => 1, 'sort' => 'termurah']))
            ->assertStatus(200)
            ->assertSee('Semua Koleksi Buket');
    }

    public function test_product_detail_and_order_tracking_pages_work(): void
    {
        $produk = Produk::query()->firstOrFail();

        $this->get(route('produk.show', $produk->slug))
            ->assertStatus(200)
            ->assertSee($produk->nama_produk);

        $this->get(route('lacak-pesanan', ['kode' => 'ORD-20261202-003']))
            ->assertStatus(200)
            ->assertSee('ORD-20261202-003');
    }
}
