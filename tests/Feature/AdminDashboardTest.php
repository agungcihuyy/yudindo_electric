<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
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
            ->assertSee('toko.jpeg', false)
            ->assertSee('logain.png', false)
            ->assertDontSee('Solusi Elektronik Modern')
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

    public function test_demo_login_is_blocked_outside_local_and_testing_environments(): void
    {
        $previousEnv = app()->environment();

        try {
            app()->detectEnvironment(static fn (): string => 'production');

            $this->withoutMiddleware()
                ->post('/login/demo')
                ->assertNotFound()
                ->assertSessionMissing('yudindo.admin');

            app()->detectEnvironment(static fn (): string => 'staging');

            $this->withoutMiddleware()
                ->post('/login/demo')
                ->assertNotFound()
                ->assertSessionMissing('yudindo.admin');
        } finally {
            app()->detectEnvironment(static fn (): string => $previousEnv);
        }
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
        $response->assertSee('Total Produk');
        $response->assertSee('Total Pelanggan Bulanan');
        $response->assertSee('Tren Volume Penjualan');
        $response->assertSee('chartLinePoints()', false);
        $response->assertSee('Ringkasan Pendapatan per Kategori');
        $response->assertSee('Manajemen Produk');
        $response->assertSee('Manajemen Pegawai');
        $response->assertSee('+ Tambah Pegawai');
        $response->assertSee('Kategori Produk');
        $response->assertSee('Manajemen Stok');
        $response->assertSee('Pengaturan Toko');
        $response->assertSee('Promo &amp; Diskon', false);
        $response->assertSee('Data Pelanggan Pembeli');
        $response->assertSee('Miyako Magic Com Rice Cooker Batik 1.8L');
        $response->assertSee('Philips Essential SmartBright Solar 200W (BRC010)');
        $response->assertSee('Blackfoot Bor Cordless 12V Lithium (2 Baterai)');
        $response->assertSee('MEGAMAN LED Bulb E27 Daylight 6500K');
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

    /**
     * @return array<string, array<string, string>>
     */
    private function staffSession(): array
    {
        return [
            'yudindo.admin' => [
                'name' => 'Pegawai Yudindo',
                'email' => 'pegawai@yudindo.id',
                'role' => 'pegawai',
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];
    }

    public function test_staff_can_login_with_configured_credentials(): void
    {
        $this->post('/login', [
            'email' => 'pegawai@yudindo.id',
            'password' => 'pegawai2026',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('yudindo.admin.role', 'pegawai');
    }

    public function test_admin_can_send_smtp_test_email_and_staff_is_forbidden(): void
    {
        Mail::fake();

        $this->withSession($this->staffSession())
            ->postJson('/dashboard/settings/test-mail', ['email' => 'cek@yudindo.id'])
            ->assertForbidden();

        $this->withSession($this->adminSession())
            ->postJson('/dashboard/settings/test-mail', ['email' => 'cek@yudindo.id'])
            ->assertOk()
            ->assertJsonPath('ok', true);
    }

    public function test_staff_sees_only_operational_dashboard_menus_and_not_admin_only_modules(): void
    {
        $response = $this->withSession($this->staffSession())->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Selamat datang, Pegawai Yudindo');
        $response->assertSee('Akses Pegawai');
        $response->assertSee('Manajemen Produk');
        $response->assertSee('Semua Produk');
        $response->assertSee('Stok Menipis');
        $response->assertSee('Manajemen Stok');
        $response->assertSee('Pesanan');
        $response->assertSee('Pelanggan');
        $response->assertSee('Ulasan Produk');
        $response->assertSee('Hanya Lihat');

        // Admin-only modules and sensitive actions must not be rendered for staff.
        $response->assertDontSee('Manajemen Pegawai');
        $response->assertDontSee('+ Tambah Pegawai');
        $response->assertDontSee('>Kategori Produk<', false);
        $response->assertDontSee('>Brand / Merek<', false);
        $response->assertDontSee('Promo &amp; Diskon', false);
        $response->assertDontSee('>Pengaturan Toko<', false);
        $response->assertDontSee('Reset Data Demo');
        $response->assertDontSee('Ringkasan Pendapatan per Kategori');
        $response->assertDontSee('+ Tambah Produk');
    }

    public function test_staff_can_update_order_status_but_is_forbidden_from_admin_only_endpoints(): void
    {
        Storage::fake('local');

        $orderResponse = $this->postJson(route('checkout.whatsapp.store'), [
            'items' => [
                [
                    'name' => 'Kipas Angin Krisbow (16 Inch)',
                    'sku' => 'FAN-KRB-001',
                    'price' => 450000,
                    'qty' => 1,
                    'withInstallation' => false,
                ],
            ],
            'total' => 450000,
            'customer' => 'Pelanggan Gerai',
            'source' => 'shop_cart',
        ]);

        $orderId = (string) $orderResponse->json('order.id');

        $reviewResponse = $this->postJson(route('reviews.store'), [
            'product_id' => 1,
            'product' => 'Kipas Angin Krisbow',
            'customer' => 'Made Adi',
            'rating' => 5,
            'comment' => 'Angin kencang dan tidak berisik.',
        ]);

        $reviewId = (int) $reviewResponse->json('review.id');

        // Staff CAN approve/update order status.
        $this->withSession($this->staffSession())
            ->patchJson(route('admin.orders.status', ['orderId' => $orderId]), [
                'status' => 'Diterima',
            ])
            ->assertOk()
            ->assertJsonPath('order.status', 'Diterima');

        // Staff CANNOT delete orders or moderate/delete reviews.
        $this->withSession($this->staffSession())
            ->deleteJson(route('admin.orders.destroy', ['orderId' => $orderId]))
            ->assertForbidden();

        $this->withSession($this->staffSession())
            ->patchJson(route('admin.reviews.toggle', ['reviewId' => $reviewId]))
            ->assertForbidden();

        $this->withSession($this->staffSession())
            ->deleteJson(route('admin.reviews.destroy', ['reviewId' => $reviewId]))
            ->assertForbidden();
    }
}
