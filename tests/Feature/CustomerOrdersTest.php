<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WhatsappOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerOrdersTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array<string, mixed>>
     */
    private function customerSession(string $email = 'ayu@example.com', string $name = 'Ni Putu Ayu', ?int $id = null): array
    {
        return [
            'yudindo.customer' => [
                'id' => $id,
                'name' => $name,
                'email' => $email,
                'phone' => '081234567890',
                'role' => User::ROLE_CUSTOMER,
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];
    }

    public function test_guest_is_redirected_to_customer_login_when_visiting_pesanan_saya(): void
    {
        $this->get(route('customer.orders.index'))
            ->assertRedirect(route('customer.login'));

        // Navbar displays icon-only login link for guests.
        $this->get('/belanja')
            ->assertOk()
            ->assertSee('aria-label="Masuk Pelanggan"', false);
    }

    public function test_logged_in_customer_sees_own_order_history_tabs_and_not_other_customers_orders(): void
    {
        WhatsappOrder::query()->create([
            'order_code' => '#MT-OWN01',
            'customer_name' => 'Ni Putu Ayu',
            'customer_email' => 'ayu@example.com',
            'customer_phone' => '081234567890',
            'product_summary' => 'Kipas Angin Krisbow x1',
            'total_qty' => 1,
            'total_amount' => 450000,
            'status' => 'Menunggu Pembayaran',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'midtrans_order_id' => 'YUD-OWN-001',
        ]);

        WhatsappOrder::query()->create([
            'order_code' => '#MT-OWN02',
            'customer_name' => 'Ni Putu Ayu',
            'customer_email' => 'ayu@example.com',
            'customer_phone' => '081234567890',
            'product_summary' => 'Lampu Philips LED x2',
            'total_qty' => 2,
            'total_amount' => 90000,
            'status' => 'Lunas (Midtrans)',
            'payment_method' => 'midtrans',
            'payment_status' => 'paid',
            'midtrans_order_id' => 'YUD-OWN-002',
        ]);

        WhatsappOrder::query()->create([
            'order_code' => '#MT-OTHER',
            'customer_name' => 'Orang Lain',
            'customer_email' => 'other@example.com',
            'customer_phone' => '089999999999',
            'product_summary' => 'Bor Cordless Rahasia x1',
            'total_qty' => 1,
            'total_amount' => 485000,
            'status' => 'Menunggu Pembayaran',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'midtrans_order_id' => 'YUD-OTHER-999',
        ]);

        $response = $this->withSession($this->customerSession())
            ->get(route('customer.orders.index'));

        $response->assertOk();
        $response->assertSee('Pesanan Saya');
        $response->assertSee('Belum Dibayar');
        $response->assertSee('Sudah Dibayar');
        $response->assertSee('Dibatalkan');
        $response->assertSee('Batalkan Pesanan');
        $response->assertSee('YUD-OWN-001', false);
        $response->assertSee('YUD-OWN-002', false);
        $response->assertDontSee('YUD-OTHER-999', false);
        $response->assertDontSee('Bor Cordless Rahasia', false);
    }

    public function test_customer_can_cancel_own_unpaid_order_and_cannot_cancel_paid_or_foreign_orders(): void
    {
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/*/cancel' => Http::response(['status_code' => '200'], 200),
        ]);

        config([
            'services.midtrans.server_key' => 'SB-Mid-server-cancel',
            'services.midtrans.client_key' => 'SB-Mid-client-cancel',
            'services.midtrans.is_production' => false,
        ]);

        $unpaidOrder = WhatsappOrder::query()->create([
            'order_code' => '#MT-CAN01',
            'customer_name' => 'Ni Putu Ayu',
            'customer_email' => 'ayu@example.com',
            'customer_phone' => '081234567890',
            'product_summary' => 'Miyako Magic Com x1',
            'total_qty' => 1,
            'total_amount' => 295000,
            'status' => 'Menunggu Pembayaran',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'midtrans_order_id' => 'YUD-CAN-001',
        ]);

        $paidOrder = WhatsappOrder::query()->create([
            'order_code' => '#MT-PAID1',
            'customer_name' => 'Ni Putu Ayu',
            'customer_email' => 'ayu@example.com',
            'customer_phone' => '081234567890',
            'product_summary' => 'JBL Speaker x1',
            'total_qty' => 1,
            'total_amount' => 325000,
            'status' => 'Lunas (Midtrans)',
            'payment_method' => 'midtrans',
            'payment_status' => 'paid',
            'midtrans_order_id' => 'YUD-PAID-001',
        ]);

        $otherOrder = WhatsappOrder::query()->create([
            'order_code' => '#MT-OTH01',
            'customer_name' => 'Pelanggan Lain',
            'customer_email' => 'lain@example.com',
            'customer_phone' => '089888777666',
            'product_summary' => 'Philips Solar x1',
            'total_qty' => 1,
            'total_amount' => 695000,
            'status' => 'Menunggu Pembayaran',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'midtrans_order_id' => 'YUD-OTH-001',
        ]);

        // Cancel own unpaid order succeeds.
        $this->withSession($this->customerSession())
            ->postJson(route('customer.orders.cancel', ['orderId' => $unpaidOrder->midtrans_order_id]))
            ->assertOk()
            ->assertJsonPath('order.payment_status', 'cancelled')
            ->assertJsonPath('order.status', 'Dibatalkan');

        $this->assertDatabaseHas('whatsapp_orders', [
            'midtrans_order_id' => 'YUD-CAN-001',
            'payment_status' => 'cancelled',
            'status' => 'Dibatalkan',
        ]);

        // Cannot cancel already paid order.
        $this->withSession($this->customerSession())
            ->postJson(route('customer.orders.cancel', ['orderId' => $paidOrder->midtrans_order_id]))
            ->assertUnprocessable();

        // Cannot cancel another customer's order.
        $this->withSession($this->customerSession())
            ->postJson(route('customer.orders.cancel', ['orderId' => $otherOrder->midtrans_order_id]))
            ->assertForbidden();
    }

    public function test_login_returns_customer_to_last_visited_page_instead_of_checkout(): void
    {
        $targetUrl = url('/produk/kipas-angin-krisbow');

        $this->get(route('customer.login', ['redirect' => $targetUrl]))
            ->assertOk()
            ->assertSee('Google')
            ->assertDontSee('GitHub');

        $this->post(route('customer.login.store'), [
            'email' => 'pelanggan@yudindo.id',
            'password' => 'pelanggan2026',
        ])
            ->assertRedirect($targetUrl)
            ->assertSessionHas('yudindo.customer.email', 'pelanggan@yudindo.id');
    }

    public function test_google_social_login_authenticates_and_returns_to_last_page(): void
    {
        Http::preventStrayRequests();

        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token',
            ], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'sub' => 'google-sub-12345',
                'name' => 'Putu Google',
                'email' => 'putu.google@example.com',
                'picture' => 'https://example.com/avatar.png',
            ], 200),
        ]);

        // 1. Google OAuth returns to last page (/belanja).
        $this->get(route('customer.login', ['redirect' => url('/belanja')]))->assertOk();

        $googleRedirect = $this->get(route('customer.social.redirect', ['provider' => 'google']));
        $googleRedirect->assertRedirect();
        $this->assertStringContainsString('accounts.google.com', (string) $googleRedirect->headers->get('Location'));

        $googleState = (string) session('yudindo.oauth_state');

        $this->get(route('customer.social.callback', [
            'provider' => 'google',
            'state' => $googleState,
            'code' => 'fake-google-code',
        ]))
            ->assertRedirect(url('/belanja'))
            ->assertSessionHas('yudindo.customer.email', 'putu.google@example.com');

        $this->assertDatabaseHas('users', [
            'email' => 'putu.google@example.com',
            'oauth_provider' => 'google',
            'oauth_provider_id' => 'google-sub-12345',
            'role' => User::ROLE_CUSTOMER,
        ]);

        // 2. GitHub OAuth route is disabled (404).
        $this->get('/auth/github/redirect')->assertNotFound();
    }

    public function test_logout_returns_to_last_public_page_and_falls_back_to_home_from_protected_pages(): void
    {
        $productUrl = url('/produk/kipas-angin-krisbow');

        $this->withSession($this->customerSession())
            ->post(route('customer.logout'), ['redirect' => $productUrl])
            ->assertRedirect($productUrl)
            ->assertSessionMissing('yudindo.customer');

        $this->withSession($this->customerSession())
            ->post(route('customer.logout'), ['redirect' => route('customer.orders.index')])
            ->assertRedirect(route('home'));

        $this->withSession($this->customerSession())
            ->post(route('customer.logout'), ['redirect' => 'https://evil.example/phish'])
            ->assertRedirect(route('home'));
    }

    public function test_admin_sees_dashboard_link_in_navbar_while_customer_and_guest_do_not(): void
    {
        $dashboardUrl = route('admin.dashboard');

        $this->get('/belanja')
            ->assertOk()
            ->assertDontSee($dashboardUrl, false);

        $this->withSession($this->customerSession())
            ->get('/belanja')
            ->assertOk()
            ->assertDontSee($dashboardUrl, false);

        $this->withSession([
            'yudindo.admin' => [
                'name' => 'Admin Yudindo',
                'email' => 'admin@yudindo.id',
                'role' => User::ROLE_ADMIN,
            ],
        ])
            ->get('/belanja')
            ->assertOk()
            ->assertSee($dashboardUrl, false)
            ->assertSee('Dashboard');
    }

    public function test_customer_can_customize_account_profile_and_password(): void
    {
        $user = User::query()->create([
            'name' => 'Ni Putu Ayu',
            'email' => 'ayu@example.com',
            'phone' => '081234567890',
            'role' => User::ROLE_CUSTOMER,
            'password' => bcrypt('password-lama'),
        ]);

        $response = $this->withSession($this->customerSession('ayu@example.com', 'Ni Putu Ayu', $user->id))
            ->patchJson(route('customer.profile.update'), [
                'name' => 'Ni Putu Ayu Sari',
                'email' => 'ayusari@example.com',
                'phone' => '081999000111',
                'current_password' => 'password-lama',
                'password' => 'password-baru-2026',
                'password_confirmation' => 'password-baru-2026',
            ]);

        $response->assertOk()
            ->assertJsonPath('customer.name', 'Ni Putu Ayu Sari')
            ->assertJsonPath('customer.email', 'ayusari@example.com')
            ->assertJsonPath('customer.phone', '081999000111')
            ->assertSessionHas('yudindo.customer.name', 'Ni Putu Ayu Sari')
            ->assertSessionHas('yudindo.customer.email', 'ayusari@example.com');

        $user->refresh();
        $this->assertSame('Ni Putu Ayu Sari', $user->name);
        $this->assertSame('ayusari@example.com', $user->email);
        $this->assertSame('081999000111', $user->phone);
        $this->assertTrue(Hash::check('password-baru-2026', $user->password));
    }

    public function test_order_history_resolves_homepage_product_image_even_with_variant_suffix(): void
    {
        $order = WhatsappOrder::query()->create([
            'order_code' => '#MT-IMG01',
            'customer_name' => 'Ni Putu Ayu',
            'customer_email' => 'ayu@example.com',
            'customer_phone' => '081234567890',
            'product_summary' => 'Kipas Angin Krisbow (16 Inch) x1',
            'total_qty' => 1,
            'total_amount' => 450000,
            'status' => 'Menunggu Pembayaran',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'midtrans_order_id' => 'YUD-IMG-001',
        ]);

        $order->items()->create([
            'product_name' => 'Kipas Angin Krisbow (16 Inch)',
            'sku' => 'YUD-KIPAS-TEST',
            'price' => 450000,
            'qty' => 1,
            'with_installation' => false,
        ]);

        $this->withSession($this->customerSession())
            ->get(route('customer.orders.index'))
            ->assertOk()
            ->assertSee('kipas1.jpeg', false)
            ->assertDontSee('Customize Akun');

        $this->withSession($this->customerSession())
            ->get(route('customer.account.edit'))
            ->assertOk()
            ->assertSee('Alamat Lengkap Pengiriman')
            ->assertSee('Foto Profil')
            ->assertSee('Simpan Perubahan');
    }

    public function test_customer_can_upload_and_remove_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::query()->create([
            'name' => 'Ni Putu Ayu',
            'email' => 'ayu@example.com',
            'phone' => '081234567890',
            'role' => User::ROLE_CUSTOMER,
            'password' => bcrypt('password-lama'),
        ]);

        $photo = UploadedFile::fake()->create('avatar.png', 120, 'image/png');

        $upload = $this->withSession($this->customerSession('ayu@example.com', 'Ni Putu Ayu', $user->id))
            ->postJson(route('customer.profile.update'), [
                '_method' => 'PATCH',
                'name' => 'Ni Putu Ayu',
                'email' => 'ayu@example.com',
                'phone' => '081234567890',
                'avatar' => $photo,
            ]);

        $upload->assertOk();
        $avatarUrl = (string) $upload->json('customer.avatar');
        $bannerUrl = (string) $upload->json('customer.banner');
        $this->assertStringContainsString('storage/uploads/avatars/', $avatarUrl);
        $this->assertSame($avatarUrl, $bannerUrl);

        $user->refresh();
        $this->assertNotNull($user->avatar_path);
        $this->assertSame($user->avatar_path, $user->banner_path);
        $relativePath = str_replace('storage/', '', (string) $user->avatar_path);
        Storage::disk('public')->assertExists($relativePath);

        // Removing avatar automatically removes banner as well.
        $remove = $this->withSession($this->customerSession('ayu@example.com', 'Ni Putu Ayu', $user->id))
            ->postJson(route('customer.profile.update'), [
                '_method' => 'PATCH',
                'name' => 'Ni Putu Ayu',
                'email' => 'ayu@example.com',
                'phone' => '081234567890',
                'remove_avatar' => true,
            ]);

        $remove->assertOk()
            ->assertJsonPath('customer.avatar', null)
            ->assertJsonPath('customer.banner', null);

        $user->refresh();
        $this->assertNull($user->avatar_path);
        $this->assertNull($user->banner_path);
        Storage::disk('public')->assertMissing($relativePath);
    }

    public function test_cart_persists_per_account_in_database_and_includes_product_detail_url(): void
    {
        $userA = User::factory()->create([
            'name' => 'Pelanggan A',
            'email' => 'pelanggan.a@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $userB = User::factory()->create([
            'name' => 'Pelanggan B',
            'email' => 'pelanggan.b@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        // Account A saves a product to cart.
        $saveResponse = $this->withSession($this->customerSession('pelanggan.a@example.com', 'Pelanggan A', $userA->id))
            ->putJson(route('customer.cart.update'), [
                'items' => [
                    [
                        'sku' => 'KPS-KRB-16',
                        'name' => 'Kipas Angin Krisbow (16 Inch)',
                        'price' => 450000,
                        'qty' => 2,
                        'withInstallation' => false,
                    ],
                ],
            ]);

        $saveResponse->assertOk()
            ->assertJsonPath('authenticated', true)
            ->assertJsonPath('items.0.slug', 'kipas-angin-krisbow')
            ->assertJsonPath('items.0.qty', 2);

        $this->assertStringContainsString('/produk/kipas-angin-krisbow', (string) $saveResponse->json('items.0.detail_url'));

        // Account B has its own isolated empty cart.
        $this->withSession($this->customerSession('pelanggan.b@example.com', 'Pelanggan B', $userB->id))
            ->getJson(route('customer.cart.show'))
            ->assertOk()
            ->assertJsonCount(0, 'items');

        // Account A logs back in (fresh session) and still gets its saved cart from DB.
        $this->withSession($this->customerSession('pelanggan.a@example.com', 'Pelanggan A', $userA->id))
            ->getJson(route('customer.cart.show'))
            ->assertOk()
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.name', 'Kipas Angin Krisbow (16 Inch)')
            ->assertJsonPath('items.0.qty', 2);
    }

    public function test_customer_can_request_and_complete_password_reset(): void
    {
        $user = User::factory()->create([
            'name' => 'Made Reset',
            'email' => 'made.reset@example.com',
            'role' => User::ROLE_CUSTOMER,
            'password' => Hash::make('password-lama'),
            'is_active' => true,
        ]);

        // 1. Login page shows Lupa password? link and forgot password page loads.
        $this->get(route('customer.login'))
            ->assertOk()
            ->assertSee('Lupa password?');

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Lupa Password');

        // 2. Requesting reset link creates a token in password_reset_tokens.
        $this->post(route('password.email'), [
            'email' => 'made.reset@example.com',
        ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'made.reset@example.com',
        ]);

        // 3. Create a known token and complete password reset.
        $token = Password::broker()->createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Reset Password');

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'password-baru-2026',
            'password_confirmation' => 'password-baru-2026',
        ])
            ->assertRedirect(route('customer.login'))
            ->assertSessionHas('status');

        $user->refresh();
        $this->assertTrue(Hash::check('password-baru-2026', $user->password));
    }

    public function test_edit_account_saves_shipping_address_and_requires_current_password_to_change_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Ketut Alamat',
            'email' => 'ketut.alamat@example.com',
            'role' => User::ROLE_CUSTOMER,
            'password' => Hash::make('rahasia-lama'),
            'is_active' => true,
        ]);

        // 1. Save shipping address without changing password.
        $this->withSession($this->customerSession('ketut.alamat@example.com', 'Ketut Alamat', $user->id))
            ->patchJson(route('customer.profile.update'), [
                'name' => 'Ketut Alamat',
                'email' => 'ketut.alamat@example.com',
                'phone' => '081234567899',
                'province' => 'Bali',
                'city' => 'Kabupaten Badung',
                'postal_code' => '80361',
                'address' => 'Jl. Raya Canggu No. 88',
            ])
            ->assertOk()
            ->assertJsonPath('customer.shipping_address.address', 'Jl. Raya Canggu No. 88')
            ->assertJsonPath('customer.shipping_address.city', 'Kabupaten Badung');

        $user->refresh();
        $this->assertSame('Jl. Raya Canggu No. 88', $user->shipping_address['address'] ?? null);

        // 2. Attempting password change with wrong current_password fails validation.
        $this->withSession($this->customerSession('ketut.alamat@example.com', 'Ketut Alamat', $user->id))
            ->patchJson(route('customer.profile.update'), [
                'name' => 'Ketut Alamat',
                'email' => 'ketut.alamat@example.com',
                'current_password' => 'salah-banget',
                'password' => 'rahasia-baru',
                'password_confirmation' => 'rahasia-baru',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['current_password']);

        // 3. Changing password with correct current_password succeeds.
        $this->withSession($this->customerSession('ketut.alamat@example.com', 'Ketut Alamat', $user->id))
            ->patchJson(route('customer.profile.update'), [
                'name' => 'Ketut Alamat',
                'email' => 'ketut.alamat@example.com',
                'current_password' => 'rahasia-lama',
                'password' => 'rahasia-baru',
                'password_confirmation' => 'rahasia-baru',
            ])
            ->assertOk();

        $user->refresh();
        $this->assertTrue(Hash::check('rahasia-baru', $user->password));
    }
}
