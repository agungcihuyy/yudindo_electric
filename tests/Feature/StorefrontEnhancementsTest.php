<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\WhatsappOrder;
use Database\Seeders\YudindoSeeder;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class StorefrontEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_real_time_stocks_endpoint_returns_live_database_quantities(): void
    {
        $this->seed(YudindoSeeder::class);

        $product = Product::query()->where('is_active', true)->firstOrFail();
        $product->update(['stock' => 7]);

        $response = $this->getJson(route('products.stocks'));

        $response->assertOk()
            ->assertHeader('Cache-Control', 'must-revalidate, no-cache, no-store, private')
            ->assertJsonStructure(['stocks', 'updated_at'])
            ->assertJsonPath('stocks.'.$product->sku, 7)
            ->assertJsonPath('stocks.'.$product->slug, 7);

        $product->update(['stock' => 2]);

        $this->getJson(route('products.stocks'))
            ->assertOk()
            ->assertJsonPath('stocks.'.$product->sku, 2)
            ->assertJsonPath('stocks.'.$product->slug, 2);
    }

    public function test_storefront_cards_and_detail_page_wire_real_time_stock_indicators(): void
    {
        $this->seed(YudindoSeeder::class);

        foreach (['/', '/belanja'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('get liveStock()', false)
                ->assertSee(':disabled="liveStock <= 0"', false);
        }

        $product = Product::query()->where('slug', 'miyako-magic-com-rice-cooker-batik-18l')->firstOrFail();
        $product->update(['stock' => 4]);

        $this->get(route('products.show', ['slug' => $product->slug]))
            ->assertOk()
            ->assertSee('Stok: 4 unit')
            ->assertSee('Tersedia 4 unit')
            ->assertSee('get liveStock()', false);
    }

    public function test_custom_branded_error_pages_render_for_404_and_other_error_codes(): void
    {
        $this->get('/halaman-yang-tidak-ada-sama-sekali')
            ->assertNotFound()
            ->assertSee('Yudindo Elektrik')
            ->assertSee('404')
            ->assertSee('Kembali ke Beranda')
            ->assertSee('Jelajahi Katalog')
            ->assertDontSee('rounded-[28px]', false);

        $this->get('/produk/slug-produk-tidak-ditemukan')
            ->assertNotFound()
            ->assertSee('Yudindo Elektrik')
            ->assertSee('404');

        foreach (['403', '419', '500', '503'] as $code) {
            $html = view('errors.'.$code)->render();
            $this->assertStringContainsString('Yudindo Elektrik', $html);
            $this->assertStringContainsString($code, $html);
            $this->assertStringNotContainsString('rounded-[28px]', $html);
        }
    }

    public function test_dynamic_sitemap_lists_public_pages_and_active_products_only(): void
    {
        $this->seed(YudindoSeeder::class);

        $active = Product::query()->where('is_active', true)->firstOrFail();
        $inactive = Product::query()->where('id', '!=', $active->id)->firstOrFail();
        $inactive->update(['is_active' => false]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false);
        $response->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false);
        $response->assertSee('<loc>'.route('home').'</loc>', false);
        $response->assertSee('<loc>'.route('shop.index').'</loc>', false);
        $response->assertSee('<loc>'.route('products.show', ['slug' => $active->slug]).'</loc>', false);
        $response->assertDontSee('<loc>'.route('products.show', ['slug' => $inactive->slug]).'</loc>', false);
    }

    public function test_seo_meta_tags_and_json_ld_structured_data_render_on_storefront_pages(): void
    {
        $this->seed(YudindoSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false)
            ->assertSee('"@type":"ElectronicsStore"', false);

        $this->get('/belanja')
            ->assertOk()
            ->assertSee('"@type":"CollectionPage"', false);

        $product = Product::query()->where('slug', 'miyako-magic-com-rice-cooker-batik-18l')->firstOrFail();
        $product->update(['stock' => 5]);

        $this->get(route('products.show', ['slug' => $product->slug]))
            ->assertOk()
            ->assertSee('property="og:type" content="product"', false)
            ->assertSee('"@type":"Product"', false)
            ->assertSee('"priceCurrency":"IDR"', false)
            ->assertSee('"availability":"https://schema.org/InStock"', false);

        $product->update(['stock' => 0]);

        $this->get(route('products.show', ['slug' => $product->slug]))
            ->assertOk()
            ->assertSee('"availability":"https://schema.org/OutOfStock"', false);
    }

    public function test_public_order_tracking_and_printable_invoice_work_without_login(): void
    {
        $order = WhatsappOrder::query()->create([
            'order_code' => '#WA-TRK99',
            'midtrans_order_id' => 'YUD-20261230-TRACK99',
            'customer_name' => 'I Made Pratama',
            'customer_email' => 'made@example.com',
            'customer_phone' => '081234567890',
            'shipping_address' => 'Jl. Sesetan No. 88, Denpasar Selatan',
            'product_summary' => 'Krisbow Industrial Fan x1',
            'total_qty' => 1,
            'total_amount' => 450000,
            'priority' => 'Sedang',
            'pic' => 'Midtrans Online',
            'status' => 'Diproses',
            'payment_method' => 'midtrans',
            'payment_status' => 'paid',
            'midtrans_payment_type' => 'qris',
            'source' => 'midtrans_checkout',
            'deadline_label' => 'Hari Ini',
        ]);

        $this->get(route('orders.track'))
            ->assertOk()
            ->assertSee('Cek status pesanan');

        // Wrong contact is rejected without leaking order details.
        $this->post(route('orders.track.search'), [
            'order_id' => $order->midtrans_order_id,
            'contact' => 'wrong@example.com',
        ])
            ->assertOk()
            ->assertSee('Pesanan tidak ditemukan atau email/nomor HP tidak cocok')
            ->assertDontSee('I Made Pratama');

        // Matching last 4 phone digits succeeds and unlocks printable invoice.
        $this->post(route('orders.track.search'), [
            'order_id' => 'WA-TRK99',
            'contact' => '7890',
        ])
            ->assertOk()
            ->assertSee('I Made Pratama')
            ->assertSee('Cetak Invoice / Struk')
            ->assertSee($order->midtrans_order_id);

        $invoiceResponse = $this->get(route('orders.invoice', ['orderId' => $order->midtrans_order_id]))
            ->assertOk()
            ->assertSee('INVOICE')
            ->assertSee('LUNAS')
            ->assertSee('I Made Pratama')
            ->assertSee('Cetak / Simpan PDF');

        $invoiceHtml = $invoiceResponse->getContent();
        $this->assertGreaterThan(
            strpos((string) $invoiceHtml, '</main>'),
            strpos((string) $invoiceHtml, 'Cetak / Simpan PDF'),
            'Print / Save PDF button should appear below the invoice document.'
        );

        // Failed or cancelled order must NOT get an invoice link or access.
        $failedOrder = WhatsappOrder::query()->create([
            'order_code' => '#WA-FAIL1',
            'midtrans_order_id' => 'YUD-20261230-FAIL01',
            'customer_name' => 'Ketut Gagal',
            'customer_email' => 'gagal@example.com',
            'customer_phone' => '081999888777',
            'product_summary' => 'Lampu Philips LED x1',
            'total_qty' => 1,
            'total_amount' => 45000,
            'priority' => 'Sedang',
            'pic' => 'Midtrans Online',
            'status' => 'Dibatalkan',
            'payment_method' => 'midtrans',
            'payment_status' => 'failed',
            'source' => 'midtrans_checkout',
            'deadline_label' => 'Hari Ini',
        ]);

        $this->post(route('orders.track.search'), [
            'order_id' => $failedOrder->midtrans_order_id,
            'contact' => 'gagal@example.com',
        ])
            ->assertOk()
            ->assertSee('Ketut Gagal')
            ->assertDontSee('Cetak Invoice / Struk');

        $this->get(route('orders.invoice', ['orderId' => $failedOrder->midtrans_order_id]))
            ->assertForbidden();
    }

    public function test_product_detail_includes_restock_whatsapp_cta_lightbox_and_3d_tab_only_for_special_offer_krisbow(): void
    {
        $this->seed(YudindoSeeder::class);

        $catalogKrisbow = $this->get('/produk/kipas-angin-krisbow');
        $catalogKrisbow->assertOk()
            ->assertSee('restockWhatsappUrl()', false)
            ->assertSee('Tanya Restok via WhatsApp')
            ->assertSee('openLightbox()', false)
            ->assertDontSee('3D Interaktif')
            ->assertDontSee('kipas-krisbow.glb', false);

        $specialOfferKrisbow = $this->get('/produk/krisbow-industrial-fan');
        $specialOfferKrisbow->assertOk()
            ->assertSee('Krisbow Industrial Fan')
            ->assertSee('Foto Studio')
            ->assertSee('3D Interaktif')
            ->assertSee('kipas-krisbow.glb', false)
            ->assertSee('openLightbox()', false)
            ->assertSee('restockWhatsappUrl()', false);
    }

    public function test_legal_pages_security_headers_and_admin_csv_export_work(): void
    {
        foreach ([route('legal.privacy'), route('legal.terms'), route('legal.warranty')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
                ->assertSee('Yudindo Elektrik');
        }

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('legal.privacy'), false)
            ->assertSee(route('legal.terms'), false)
            ->assertSee(route('legal.warranty'), false);

        // Guest cannot export admin CSV.
        $this->get(route('admin.orders.export'))
            ->assertRedirect(route('login'));

        WhatsappOrder::query()->create([
            'order_code' => '#WA-CSV01',
            'midtrans_order_id' => 'YUD-20261230-CSV01',
            'customer_name' => '=SUM(1+1) Putu',
            'customer_email' => 'putu@example.com',
            'customer_phone' => '081234000111',
            'product_summary' => 'Krisbow Industrial Fan x1',
            'total_qty' => 1,
            'total_amount' => 890000,
            'priority' => 'Sedang',
            'pic' => 'Midtrans Online',
            'status' => 'Lunas (Midtrans)',
            'payment_method' => 'midtrans',
            'payment_status' => 'paid',
            'source' => 'midtrans_checkout',
            'deadline_label' => 'Hari Ini',
        ]);

        $csvResponse = $this->withSession([
            'yudindo.admin' => [
                'name' => 'Admin Yudindo',
                'email' => 'admin@yudindo.id',
                'role' => 'admin',
                'logged_in_at' => now()->toIso8601String(),
            ],
        ])->get(route('admin.orders.export'));

        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('Content-Type'));
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('Kode Pesanan', $csvContent);
        $this->assertStringContainsString('YUD-20261230-CSV01', $csvContent);
        $this->assertStringContainsString("'=SUM(1+1) Putu", $csvContent);
    }

    public function test_admin_dashboard_uses_real_database_data_with_no_dummy_records(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Real Yudindo',
            'email' => 'admin.real@yudindo.id',
            'role' => User::ROLE_ADMIN,
            'phone' => '082115668611',
            'is_active' => true,
        ]);

        $staff = User::factory()->create([
            'name' => 'Pegawai Real Denpasar',
            'email' => 'staff.real@yudindo.id',
            'role' => User::ROLE_STAFF,
            'phone' => '081355001122',
            'is_active' => true,
        ]);

        WhatsappOrder::query()->create([
            'order_code' => '#WA-REAL1',
            'midtrans_order_id' => 'YUD-20261230-REAL1',
            'customer_name' => 'Pembeli Asli Bali',
            'customer_email' => 'pembeli.asli@example.com',
            'customer_phone' => '081900112233',
            'shipping_address' => 'Jl. Bypass Ngurah Rai No. 5, Sanur',
            'product_summary' => 'Krisbow Industrial Fan x1',
            'total_qty' => 1,
            'total_amount' => 890000,
            'priority' => 'Sedang',
            'pic' => 'Midtrans Online',
            'status' => 'Lunas (Midtrans)',
            'payment_method' => 'midtrans',
            'payment_status' => 'paid',
            'source' => 'midtrans_checkout',
            'deadline_label' => 'Hari Ini',
        ]);

        $session = [
            'yudindo.admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => User::ROLE_ADMIN,
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];

        $response = $this->withSession($session)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Pembeli Asli Bali')
            ->assertSee('Pegawai Real Denpasar')
            ->assertSee('YUD-20261230-REAL1')
            ->assertDontSee('#YD-2320')
            ->assertDontSee('Ni Luh Sari')
            ->assertDontSee('Gus De')
            ->assertDontSee('Wayan Eka')
            ->assertDontSee('142 unit elektronik');

        // Updating employee status persists directly to the users table.
        $this->withSession($session)
            ->patchJson(route('admin.accounts.update', ['user' => $staff->id]), [
                'is_active' => false,
            ])
            ->assertOk()
            ->assertJsonPath('account.is_active', false);

        $this->assertFalse((bool) $staff->fresh()->is_active);
    }

    public function test_expire_pending_orders_command_cancels_expired_orders_and_restores_stock_once(): void
    {
        $this->seed(YudindoSeeder::class);

        $product = Product::query()->where('sku', 'YUD-ELK-020')->firstOrFail();
        $product->forceFill(['stock' => 10])->save();

        $expiredOrder = WhatsappOrder::query()->create([
            'order_code' => '#MT-EXP01',
            'midtrans_order_id' => 'YUD-EXP01',
            'customer_name' => 'Pelanggan Expired',
            'customer_phone' => '081111111111',
            'product_summary' => 'VPR Seal Tape x3',
            'total_qty' => 3,
            'total_amount' => 6000,
            'stock_deducted' => true,
            'priority' => 'Normal',
            'pic' => 'Midtrans Online',
            'status' => 'Menunggu Pembayaran',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'source' => 'midtrans_checkout',
            'deadline_label' => 'Hari Ini',
        ]);
        $expiredOrder->items()->create([
            'product_id' => $product->id,
            'sku' => $product->sku,
            'product_name' => $product->name,
            'price' => 2000,
            'qty' => 3,
        ]);
        WhatsappOrder::query()->whereKey($expiredOrder->id)->update(['created_at' => now()->subHours(30)]);

        $freshPending = WhatsappOrder::query()->create([
            'order_code' => '#MT-NEW01',
            'midtrans_order_id' => 'YUD-NEW01',
            'customer_name' => 'Pelanggan Baru',
            'customer_phone' => '082222222222',
            'product_summary' => 'VPR Seal Tape x1',
            'total_qty' => 1,
            'total_amount' => 2000,
            'stock_deducted' => false,
            'priority' => 'Normal',
            'pic' => 'Midtrans Online',
            'status' => 'Menunggu Pembayaran',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'source' => 'midtrans_checkout',
            'deadline_label' => 'Hari Ini',
        ]);

        $this->artisan('orders:expire-pending --hours=24')->assertSuccessful();

        $this->assertSame('Dibatalkan', $expiredOrder->fresh()->status);
        $this->assertSame('expire', $expiredOrder->fresh()->payment_status);
        $this->assertFalse((bool) $expiredOrder->fresh()->stock_deducted);
        $this->assertSame(13, (int) $product->fresh()->stock);
        $this->assertSame('Menunggu Pembayaran', $freshPending->fresh()->status);

        // Running a second time must not double-restore stock.
        $this->artisan('orders:expire-pending --hours=24')->assertSuccessful();
        $this->assertSame(13, (int) $product->fresh()->stock);
    }

    public function test_shipping_estimate_scales_by_weight_and_supports_live_rajaongkir_api(): void
    {
        config(['services.rajaongkir.key' => null]);

        $oneKg = $this->getJson('/api/shipping/estimate?province=DKI+Jakarta&city=Jakarta+Selatan&weight=1000')
            ->assertOk()
            ->assertJsonPath('source', 'regional_weight')
            ->assertJsonPath('weight_grams', 1000);

        $fourKg = $this->getJson('/api/shipping/estimate?province=DKI+Jakarta&city=Jakarta+Selatan&weight=4000')
            ->assertOk()
            ->assertJsonPath('source', 'regional_weight')
            ->assertJsonPath('weight_grams', 4000);

        $this->assertGreaterThan(
            (int) $oneKg->json('options.standard.cost'),
            (int) $fourKg->json('options.standard.cost'),
        );

        // Live RajaOngkir / Komerce API mode when key is configured
        config([
            'services.rajaongkir.key' => 'test-rajaongkir-key',
            'services.rajaongkir.base_url' => 'https://rajaongkir.komerce.id/api/v1',
        ]);

        Http::fake([
            'rajaongkir.komerce.id/api/v1/destination/domestic-destination*' => Http::response([
                'data' => [
                    ['id' => 153, 'label' => 'JAKARTA SELATAN, DKI JAKARTA'],
                ],
            ], 200),
            'rajaongkir.komerce.id/api/v1/calculate/domestic-cost*' => Http::response([
                'data' => [
                    ['code' => 'jne', 'service' => 'REG', 'description' => 'Layanan Reguler', 'cost' => 38000, 'etd' => '2-3 day'],
                    ['code' => 'jne', 'service' => 'YES', 'description' => 'Yakin Esok Sampai', 'cost' => 72000, 'etd' => '1-1 day'],
                ],
            ], 200),
        ]);

        $this->getJson('/api/shipping/estimate?province=DKI+Jakarta&city=Jakarta+Selatan&weight=2000')
            ->assertOk()
            ->assertJsonPath('source', 'rajaongkir')
            ->assertJsonPath('options.standard.cost', 38000)
            ->assertJsonPath('options.express.cost', 72000);
    }

    public function test_customer_registration_sends_verification_email_and_signed_link_verifies_account(): void
    {
        Notification::fake();

        $this->post('/daftar', [
            'name' => 'Pelanggan Verifikasi',
            'email' => 'verify.me@example.com',
            'phone' => '081234567899',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect();

        $user = User::query()->where('email', 'verify.me@example.com')->firstOrFail();
        $this->assertFalse($user->hasVerifiedEmail());
        Notification::assertSentTo($user, VerifyEmail::class);

        $this->actingAs($user)
            ->withSession(['yudindo.customer' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email]])
            ->get(route('customer.account.edit'))
            ->assertOk()
            ->assertSee('Email Anda belum diverifikasi');

        $signedUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())],
        );

        $this->get($signedUrl)->assertRedirect();
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_pwa_manifest_icons_and_service_worker_are_configured(): void
    {
        $this->assertFileExists(public_path('manifest.webmanifest'));
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('images/icons/icon-192.png'));
        $this->assertFileExists(public_path('images/icons/icon-512.png'));

        $manifest = json_decode((string) file_get_contents(public_path('manifest.webmanifest')), true);
        $this->assertSame('Yudindo Elektrik', $manifest['name'] ?? null);
        $this->assertSame('standalone', $manifest['display'] ?? null);

        $this->get('/')
            ->assertOk()
            ->assertSee('manifest.webmanifest', false)
            ->assertSee('name="theme-color"', false)
            ->assertSee("serviceWorker.register('/sw.js')", false);
    }
}
