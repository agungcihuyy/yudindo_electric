<?php

namespace Tests\Feature;

use Tests\TestCase;

class ShopPageTest extends TestCase
{
    public function test_belanja_page_renders_catalog_filters_and_advisor_widget(): void
    {
        $response = $this->get('/belanja');

        $response->assertOk();
        $response->assertSee('Shop');
        $response->assertSee('Semua Kebutuhan');
        $response->assertSee('Semua Produk');
        $response->assertSee('AC Inverter');
        $response->assertSee('Smart TV 4K');
        $response->assertSee('Daikin Inverter 1 PK FTKQ25UVM4');
        $response->assertSee('Jelajahi');
        $response->assertSee('Penawaran Spesial');
        $response->assertSee('Krisbow Fan 16');
        $response->assertSee('Yudindo AI Tech Advisor');
        $response->assertSee('Ringkasan Daftar Pesanan');
    }

    public function test_shop_route_also_renders_shop_catalog(): void
    {
        $response = $this->get('/shop');

        $response->assertOk();
        $response->assertSee('Semua Kebutuhan');
    }
}
