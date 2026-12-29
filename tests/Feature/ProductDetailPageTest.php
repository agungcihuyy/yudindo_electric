<?php

namespace Tests\Feature;

use Database\Seeders\YudindoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_clicking_any_shop_or_home_product_links_to_its_dedicated_detail_page(): void
    {
        $this->seed(YudindoSeeder::class);

        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee(':href="product.detail_url', false);
        $homeResponse->assertSee('kipas-angin-krisbow', false);
        $homeResponse->assertSee('lampu-philips-led', false);

        $shopResponse = $this->get('/belanja');
        $shopResponse->assertOk();
        $shopResponse->assertSee(':href="product.detail_url', false);
        $shopResponse->assertSee('miyako-magic-com-rice-cooker-batik-18l', false);
        $shopResponse->assertSee('philips-essential-smartbright-solar-200w-brc010', false);
    }

    public function test_shop_product_detail_page_renders_full_specs_variants_midtrans_and_related_products(): void
    {
        $this->seed(YudindoSeeder::class);

        $response = $this->get('/produk/miyako-magic-com-rice-cooker-batik-18l');

        $response->assertOk();
        $response->assertSee('Miyako Magic Com Rice Cooker Batik 1.8L');
        $response->assertSee('YUD-DPR-001');
        $response->assertSee('Bayar Sekarang via Midtrans');
        $response->assertSee('+ Keranjang');
        $response->assertSee('Pesan WhatsApp');
        $response->assertSee('Detail &amp; Kelengkapan Unit', false);
        $response->assertSee('Produk Terkait');
        $response->assertSee('Ulasan Produk');
        $response->assertSee('Filter Ulasan');
        $response->assertSee('Daftar Ulasan');
        $response->assertSee('Populer Minggu Ini');
        $response->assertSee('Stok:');
        $response->assertSee('Tersedia');
        $response->assertViewHas('popularProducts', fn (array $items): bool => count($items) === 4);
    }

    public function test_krisbow_industrial_fan_is_hidden_from_shop_but_stored_for_advisor_and_detail_page(): void
    {
        $this->seed(YudindoSeeder::class);

        $this->assertDatabaseHas('products', [
            'sku' => 'YUD-FAN-019',
            'slug' => 'krisbow-industrial-fan',
            'placement' => 'promo',
            'is_active' => true,
        ]);

        $shopResponse = $this->get('/belanja');
        $shopResponse->assertOk();
        $shopResponse->assertViewHas('products', fn (array $items): bool => ! collect($items)->contains('sku', 'YUD-FAN-019'));
        $shopResponse->assertViewHas('recommendations', fn (array $items): bool => ! collect($items)->contains('sku', 'YUD-FAN-019'));

        $detailResponse = $this->get('/produk/krisbow-industrial-fan');
        $detailResponse->assertOk();
        $detailResponse->assertSee('Krisbow Industrial Fan');
        $detailResponse->assertSee('YUD-FAN-019');
        $detailResponse->assertSee('krisbow-industrial-fan.jpg', false);
        $detailResponse->assertSee('Stok:');
        $detailResponse->assertViewHas('popularProducts', fn (array $items): bool => count($items) === 4);
    }

    public function test_home_product_detail_page_renders_correctly(): void
    {
        $this->seed(YudindoSeeder::class);

        $response = $this->get('/produk/kipas-angin-krisbow');

        $response->assertOk();
        $response->assertSee('Kipas Angin Krisbow');
        $response->assertSee('FAN-KRB-001');
        $response->assertSee('Bayar Sekarang via Midtrans');
        $response->assertSee('16 Inch');
        $response->assertSee('18 Inch');
    }

    public function test_unknown_product_slug_returns_404(): void
    {
        $this->get('/produk/produk-tidak-tersedia-sama-sekali')
            ->assertNotFound();
    }
}
