<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Yudindo Elektrik');
        $response->assertSee('id="locations"', false);
    }

    public function test_the_company_profile_route_returns_a_successful_response(): void
    {
        $response = $this->get('/company-profile');

        $response->assertOk();
        $response->assertSeeInOrder(['Koleksi', 'Terbaik']);
        $response->assertSee('Yudindo Electric.');
    }

    public function test_the_about_page_redirects_to_the_homepage_anchor(): void
    {
        $response = $this->get('/about');

        $response->assertRedirect('/#tentang');
    }

    public function test_the_catalog_page_redirects_to_the_product_anchor(): void
    {
        $response = $this->get('/katalog');

        $response->assertRedirect('/#produk');
        $this->get('/')->assertSee('id="produk"', false);
    }

    public function test_the_products_alias_route_redirects_to_the_product_anchor(): void
    {
        $response = $this->get('/produk');

        $response->assertRedirect('/#produk');
    }

    public function test_the_services_page_redirects_to_the_service_anchor(): void
    {
        $response = $this->get('/layanan');

        $response->assertRedirect('/#nilai');
    }

    public function test_the_contact_page_redirects_to_the_contact_anchor(): void
    {
        $response = $this->get('/kontak');

        $response->assertRedirect('/#kontak');
    }
}
