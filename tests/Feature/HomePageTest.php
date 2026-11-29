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
        $response->assertSee('High-Fidelity Audio');
        $response->assertSee('Workspace & Computing');
        $response->assertSee('AETHER Aura ANC Headphones');
        $response->assertSee('id="product-search"', false);
    }

    public function test_home_renders_product_drawer_and_advisor_widget(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('product-drawer-title', false);
        $response->assertSee('Tanyakan via WhatsApp');
        $response->assertSee('Konsultasi produk');
    }

    public function test_home_renders_stores_and_b2b_inquiry_form(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('AETHER Flagship Jakarta');
        $response->assertSee('Buka di Google Maps');
        $response->assertSee('Kemitraan & B2B', false);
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
        $response->assertSee('Empat pilar pengalaman AETHER.');
    }
}
