<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    /**
     * @return array<string, string>
     */
    private function adminSession(): array
    {
        return [
            'yudindo.admin' => [
                'name' => 'Rama Yudindo',
                'email' => 'admin@yudindo.id',
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];
    }

    public function test_guest_is_redirected_to_login_before_reaching_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_login_page_renders_for_guests(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Halo Admin')
            ->assertSee('Selamat datang di Portal Yudindo Elektrik')
            ->assertSee('Masuk ke Dashboard')
            ->assertSee('Masuk Cepat (Akun Demo)')
            ->assertSee('YUDINDO')
            ->assertSee('Gerai Pedungan')
            ->assertSee('Yudindo AI Advisor')
            ->assertSee('Instalasi Profesional')
            ->assertSee('Lihat Katalog');
    }

    public function test_admin_can_login_with_configured_credentials(): void
    {
        $this->post('/login', [
            'email' => 'admin@yudindo.id',
            'password' => 'yudindo2026',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('yudindo.admin');
    }

    public function test_demo_login_signs_in_the_configured_admin_in_one_click(): void
    {
        $this->post('/login/demo')
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('yudindo.admin');
    }

    public function test_admin_login_rejects_invalid_credentials(): void
    {
        $this->from('/login')
            ->post('/login', [
                'email' => 'admin@yudindo.id',
                'password' => 'password-salah',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('yudindo.admin');

        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_authenticated_admin_sees_dashboard_content(): void
    {
        $response = $this->withSession($this->adminSession())->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Selamat datang');
        $response->assertSee('Pesanan Aktif');
        $response->assertSee('Tren Volume Penjualan');
        $response->assertSee('Ringkasan Pendapatan per Kategori');
        $response->assertSee('Manajemen Produk');
        $response->assertSee('Kategori Produk');
        $response->assertSee('Manajemen Stok');
        $response->assertSee('Pengaturan Toko');
        $response->assertSee('YUDINDO25');
        $response->assertSee('Reset Data Demo');
        $response->assertSee('Logout');
        $response->assertSee('yudindo-logo.png');
        $response->assertSee('toggleTheme');
        $response->assertSee('dash-rise');
        $response->assertDontSee('Navigasi utama');
    }

    public function test_logout_clears_admin_session_and_protects_dashboard(): void
    {
        $this->withSession($this->adminSession())
            ->post('/logout')
            ->assertRedirect(route('login'))
            ->assertSessionMissing('yudindo.admin');

        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_public_shop_page_does_not_link_to_admin_dashboard(): void
    {
        $response = $this->get('/shop');

        $response->assertOk();
        $response->assertDontSee('/dashboard');
    }
}
