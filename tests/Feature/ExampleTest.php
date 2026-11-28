<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('PT Yudindo Elektrik');
        $response->assertSee('company-stack-container');
    }

    public function test_the_company_profile_route_returns_a_successful_response(): void
    {
        $response = $this->get('/company-profile');

        $response->assertStatus(200);
        $response->assertSee('Our Story');
        $response->assertSee('stack-card-section');
    }

    public function test_the_about_page_redirects_to_the_homepage_anchor(): void
    {
        $response = $this->get('/about');

        $response->assertRedirect('/#about');
        $this->get('/')->assertSee('id="about"', false);
    }

    public function test_the_catalog_and_search_page_returns_a_successful_response(): void
    {
        $response = $this->get('/katalog');

        $response->assertStatus(200);
        $response->assertSee('PRODUCT');
        $response->assertSee('CATALOG');
        $response->assertSee('KABEL LISTRIK NYM & NYY');
    }

    public function test_the_products_alias_route_returns_a_successful_response(): void
    {
        $response = $this->get('/produk');

        $response->assertStatus(200);
        $response->assertSee('product-search');
    }

    public function test_the_services_page_redirects_to_the_product_anchor(): void
    {
        $response = $this->get('/layanan');

        $response->assertRedirect('/#produk');
        $this->get('/')->assertSee('id="produk"', false);
    }

    public function test_the_contact_page_redirects_to_the_homepage_anchor(): void
    {
        $response = $this->get('/kontak');

        $response->assertRedirect('/#kontak');
        $this->get('/')->assertSee('id="kontak"', false);
    }
}
