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
        $response->assertSee('Special');
        $response->assertSee('Offers');
        $response->assertSee('Klaim Promo Ini');
        $response->assertSee('images/kipas-stand-3d.png', false);
        $response->assertSee('Rp 890.000');
        $response->assertSee('Rp 1.250.000');
        $response->assertSee('YUDINDO25');
        $response->assertSee('id="navbar-product-search"', false);
        $response->assertDontSee('id="shop-search"', false);
        $response->assertDontSee('data-nav-link="beranda"', false);
        $response->assertDontSee('data-nav-link="shop-grid"', false);
        $response->assertDontSee('data-nav-link="rekomendasi"', false);
        $response->assertDontSee('data-nav-link="locations"', false);
        $response->assertSee('Buka Keranjang Belanja');
        $response->assertSee('Hapus Semua');
        $response->assertSee('Yudindo AI Tech Advisor');
        $response->assertSee('Ringkasan Daftar Pesanan');
        $response->assertSee('Rentang Harga');
        $response->assertSee('Rating Pelanggan');
        $response->assertSee('Merek / Brand');
        $response->assertSee('Filter Produk');
        $response->assertSee('Reset Semua Filter');
        $response->assertDontSee('bg-[#EDF4F3]', false);
        $response->assertSee('images/faq-wireframe-ribbon.png', false);
        $response->assertSee('from-[#567C71] via-[#3E6A60] to-[#2B534B]', false);
        $response->assertSee('Kipas Angin Krisbow');
        $response->assertSee('Teknox Baterai AA');
        $response->assertSee('Lampu Philips LED');
    }

    public function test_shop_route_also_renders_shop_catalog(): void
    {
        $response = $this->get('/shop');

        $response->assertOk();
        $response->assertSee('Semua Kebutuhan');
    }
}
