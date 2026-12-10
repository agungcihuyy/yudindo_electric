<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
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
                'name' => 'Admin Yudindo',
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
            ->assertDontSee('Masuk Cepat (Akun Demo)')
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
        $response->assertSee('Selamat datang, Admin Yudindo');
        $response->assertSee('Pesanan Aktif');
        $response->assertSee('Tren Volume Penjualan');
        $response->assertSee('chartLinePoints()', false);
        $response->assertSee('Ringkasan Pendapatan per Kategori');
        $response->assertSee('Manajemen Produk');
        $response->assertSee('Manajemen Pegawai');
        $response->assertSee('+ Tambah Pegawai');
        $response->assertSee('Kategori Produk');
        $response->assertSee('Manajemen Stok');
        $response->assertSee('Pengaturan Toko');
        $response->assertSee('YUDINDO25');
        $response->assertSee('Reset Data Demo');
        $response->assertSee('Logout');
        $response->assertSee('yudindo-logo.png');
        $response->assertSee('logo-footer-transparent.png');
        $response->assertSee('toggleTheme');
        $response->assertSee('dash-rise');
        $response->assertDontSee('Bisa Nego 20%');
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
        $response->assertSee('6282115668611', false);
        $response->assertDontSee('6281234567890', false);
    }

    public function test_whatsapp_checkout_is_recorded_and_can_be_approved_or_rejected_by_admin(): void
    {
        Storage::fake('local');

        $createResponse = $this->postJson(route('checkout.whatsapp.store'), [
            'items' => [
                [
                    'name' => 'Daikin Inverter 1 PK (1 PK)',
                    'sku' => 'YD-AC-101',
                    'price' => 5450000,
                    'qty' => 1,
                    'withInstallation' => true,
                ],
            ],
            'total' => 5450000,
            'customer' => 'Pelanggan WhatsApp',
            'source' => 'shop_cart',
        ]);

        $createResponse->assertCreated();
        $createResponse->assertJsonPath('order.status', 'Menunggu ACC');
        $orderId = (string) $createResponse->json('order.id');

        // Guest cannot approve or reject orders.
        $this->patchJson(route('admin.orders.status', ['orderId' => $orderId]), [
            'status' => 'Diterima',
        ])->assertRedirect(route('login'));

        $this->withSession($this->adminSession())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Persetujuan (ACC) Pesanan WhatsApp')
            ->assertSee($orderId, false)
            ->assertSee('Daikin Inverter 1 PK (1 PK)', false);

        // Admin approves (ACC) the WhatsApp order.
        $this->withSession($this->adminSession())
            ->patchJson(route('admin.orders.status', ['orderId' => $orderId]), [
                'status' => 'Diterima',
            ])
            ->assertOk()
            ->assertJsonPath('order.status', 'Diterima');

        // Admin can also reject the WhatsApp order.
        $this->withSession($this->adminSession())
            ->patchJson(route('admin.orders.status', ['orderId' => $orderId]), [
                'status' => 'Ditolak',
            ])
            ->assertOk()
            ->assertJsonPath('order.status', 'Ditolak');
    }

    public function test_product_comment_is_recorded_and_moderated_in_admin_dashboard(): void
    {
        Storage::fake('local');

        $createResponse = $this->postJson(route('reviews.store'), [
            'product_id' => 1,
            'product' => 'Daikin Inverter 1 PK FTKQ25UVM4',
            'customer' => 'Putu Mahendra',
            'rating' => 5,
            'comment' => 'AC cepat dingin, hemat listrik, dan pemasangannya sangat rapi.',
        ]);

        $createResponse->assertCreated();
        $createResponse->assertJsonPath('review.customer', 'Putu Mahendra');
        $createResponse->assertJsonPath('review.approved', true);
        $reviewId = (int) $createResponse->json('review.id');

        // Guest cannot toggle or delete reviews.
        $this->patchJson(route('admin.reviews.toggle', ['reviewId' => $reviewId]))
            ->assertRedirect(route('login'));

        // Approved comment appears on both public shop page and admin dashboard.
        $this->get('/belanja')
            ->assertOk()
            ->assertSee('Putu Mahendra', false)
            ->assertSee('AC cepat dingin, hemat listrik', false);

        $this->withSession($this->adminSession())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Putu Mahendra', false)
            ->assertSee('AC cepat dingin, hemat listrik', false);

        // Admin hides the comment.
        $this->withSession($this->adminSession())
            ->patchJson(route('admin.reviews.toggle', ['reviewId' => $reviewId]))
            ->assertOk()
            ->assertJsonPath('review.approved', false);

        // Admin deletes the comment.
        $this->withSession($this->adminSession())
            ->deleteJson(route('admin.reviews.destroy', ['reviewId' => $reviewId]))
            ->assertOk();
    }
}
