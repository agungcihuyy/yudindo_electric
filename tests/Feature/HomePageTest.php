<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_renders_stacking_pillars_and_curated_catalog(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Home Appliances &amp; Pendingin Ruangan', false);
        $response->assertSee('Smart Entertainment &amp; Audio', false);
        $response->assertSee('Daikin Inverter 1 PK FTKQ25');
        $response->assertSee('Smart TV 4K');
        $response->assertSee('AC Inverter 1 PK');
        $response->assertSee('id="hero-search"', false);
        $response->assertSee('id="product-search"', false);
    }

    public function test_home_renders_product_drawer_and_advisor_widget(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('product-drawer-title', false);
        $response->assertSee('Tanyakan via WhatsApp');
        $response->assertSee('Konsultasi produk');
        $response->assertSee('Yudindo AI Tech Advisor');
    }

    public function test_home_renders_stores_and_b2b_inquiry_form(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Yudindo Elektrik Jakarta Pusat');
        $response->assertSee('Buka di Google Maps');
        $response->assertSee('Kemitraan &amp; B2B', false);
        $response->assertSee('name="message"', false);
        $response->assertSee('name="_token"', false);
    }

    public function test_home_renders_when_database_cache_disallows_serialized_classes(): void
    {
        config([
            'cache.default' => 'database',
            'cache.serializable_classes' => false,
        ]);
        Cache::setDefaultDriver('database');

        Schema::create('cache', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->text('value');
            $table->integer('expiration');
        });

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Empat pilar elektronik untuk setiap ruang.');
    }
}
