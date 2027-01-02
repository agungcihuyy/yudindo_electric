<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmationMail;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use App\Models\WhatsappOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EcommerceCoreFeaturesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array<string, mixed>>
     */
    private function adminSession(string $role = 'admin'): array
    {
        return [
            'yudindo.admin' => [
                'id' => 1,
                'name' => 'Admin Yudindo',
                'email' => 'admin@yudindoelektrik.co.id',
                'role' => $role,
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function customerSession(string $email = 'pembeli@example.com', string $name = 'Made Pembeli', ?int $id = null): array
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

    public function test_guest_cannot_access_admin_product_or_voucher_endpoints(): void
    {
        $this->postJson(route('admin.products.store'), [
            'name' => 'Unauthorized Item',
            'category' => 'Peralatan Dapur',
            'brand' => 'Miyako',
            'price' => 150000,
            'stock' => 5,
        ])->assertRedirect(route('login'));

        $this->postJson(route('admin.vouchers.store'), [
            'code' => 'HACK99',
            'name' => 'Fake Voucher',
            'type' => 'fixed',
            'value' => 50000,
        ])->assertRedirect(route('login'));
    }

    public function test_admin_can_crud_product_adjust_stock_and_upload_image(): void
    {
        Storage::fake('public');

        $createResponse = $this->withSession($this->adminSession())
            ->post(route('admin.products.store'), [
                'sku' => 'YUD-TEST-001',
                'name' => 'Kipas Angin Tornado 18 Inch',
                'category' => 'Kipas & Pendingin',
                'brand' => 'Krisbow',
                'placement' => 'shop',
                'price' => 450000,
                'stock' => 8,
                'negotiable' => true,
                'highlight' => 'Angin kencang hemat daya 65W.',
                'image' => UploadedFile::fake()->image('kipas.jpg', 400, 400),
            ]);

        $createResponse->assertCreated()
            ->assertJsonPath('product.sku', 'YUD-TEST-001')
            ->assertJsonPath('product.stock', 8)
            ->assertJsonPath('product.stock_status', 'in_stock');

        $productId = (int) $createResponse->json('product.id');

        $this->assertDatabaseHas('products', [
            'id' => $productId,
            'sku' => 'YUD-TEST-001',
            'price' => 450000,
            'stock' => 8,
        ]);

        // Product appears on storefront /belanja immediately.
        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee('Kipas Angin Tornado 18 Inch');

        // Adjust stock down to low_stock (<= 5).
        $this->withSession($this->adminSession())
            ->patchJson(route('admin.products.stock', ['product' => $productId]), [
                'delta' => -5,
            ])
            ->assertOk()
            ->assertJsonPath('product.stock', 3)
            ->assertJsonPath('product.stock_status', 'low_stock');

        // Adjust stock to 0 -> out_of_stock.
        $this->withSession($this->adminSession())
            ->patchJson(route('admin.products.stock', ['product' => $productId]), [
                'stock' => 0,
            ])
            ->assertOk()
            ->assertJsonPath('product.stock', 0)
            ->assertJsonPath('product.stock_status', 'out_of_stock');

        // Update product name and price.
        $this->withSession($this->adminSession())
            ->patchJson(route('admin.products.update', ['product' => $productId]), [
                'sku' => 'YUD-TEST-001',
                'name' => 'Kipas Angin Tornado Pro 18 Inch',
                'category' => 'Kipas & Pendingin',
                'brand' => 'Krisbow',
                'price' => 495000,
                'stock' => 12,
                'negotiable' => false,
            ])
            ->assertOk()
            ->assertJsonPath('product.name', 'Kipas Angin Tornado Pro 18 Inch')
            ->assertJsonPath('product.price', 495000);

        // Delete product.
        $this->withSession($this->adminSession())
            ->deleteJson(route('admin.products.destroy', ['product' => $productId]))
            ->assertOk();

        $this->assertDatabaseMissing('products', ['id' => $productId]);
    }

    public function test_admin_can_crud_vouchers_and_storefront_validates_rules(): void
    {
        $createRes = $this->withSession($this->adminSession())
            ->postJson(route('admin.vouchers.store'), [
                'code' => 'promo10',
                'name' => 'Diskon 10%',
                'type' => 'percent',
                'value' => 10,
                'min_purchase' => 200000,
                'max_discount' => 100000,
                'usage_limit' => 2,
                'is_active' => true,
            ]);

        $createRes->assertCreated()
            ->assertJsonPath('voucher.code', 'PROMO10');

        $voucherId = (int) $createRes->json('voucher.id');

        // Below minimum purchase -> 422.
        $this->postJson(route('vouchers.validate'), [
            'code' => 'PROMO10',
            'subtotal' => 100000,
        ])->assertStatus(422)->assertJsonPath('valid', false);

        // Valid subtotal -> 10% capped at 100,000.
        $this->postJson(route('vouchers.validate'), [
            'code' => 'promo10',
            'subtotal' => 1500000,
        ])->assertOk()
            ->assertJsonPath('valid', true)
            ->assertJsonPath('discount', 100000);

        // Disable voucher -> 422.
        $this->withSession($this->adminSession())
            ->patchJson(route('admin.vouchers.update', ['voucher' => $voucherId]), [
                'is_active' => false,
            ])->assertOk()->assertJsonPath('voucher.is_active', false);

        $this->postJson(route('vouchers.validate'), [
            'code' => 'PROMO10',
            'subtotal' => 500000,
        ])->assertStatus(422)->assertJsonPath('valid', false);

        // Unknown voucher -> 404.
        $this->postJson(route('vouchers.validate'), [
            'code' => 'TIDAKADA',
            'subtotal' => 500000,
        ])->assertStatus(404);

        // Delete voucher.
        $this->withSession($this->adminSession())
            ->deleteJson(route('admin.vouchers.destroy', ['voucher' => $voucherId]))
            ->assertOk();

        $this->assertDatabaseMissing('vouchers', ['id' => $voucherId]);
    }

    public function test_regional_shipping_estimate_endpoint_calculates_tiered_rates(): void
    {
        $this->getJson(route('shipping.estimate', ['province' => 'Bali', 'city' => 'Kota Denpasar']))
            ->assertOk()
            ->assertJsonPath('zone', 'bali_metro')
            ->assertJsonPath('options.standard.cost', 0)
            ->assertJsonPath('options.express.cost', 50000);

        $this->getJson(route('shipping.estimate', ['province' => 'Bali', 'city' => 'Kabupaten Gianyar']))
            ->assertOk()
            ->assertJsonPath('zone', 'bali_regional')
            ->assertJsonPath('options.standard.cost', 25000)
            ->assertJsonPath('options.express.cost', 75000);

        $this->getJson(route('shipping.estimate', ['province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan']))
            ->assertOk()
            ->assertJsonPath('zone', 'jawa_nusra')
            ->assertJsonPath('options.standard.cost', 45000)
            ->assertJsonPath('options.express.cost', 85000);

        $this->getJson(route('shipping.estimate', ['province' => 'Papua', 'city' => 'Kota Jayapura']))
            ->assertOk()
            ->assertJsonPath('zone', 'indonesia_timur')
            ->assertJsonPath('options.standard.cost', 95000)
            ->assertJsonPath('options.express.cost', 150000);
    }

    public function test_midtrans_checkout_applies_voucher_shipping_deducts_stock_once_and_sends_emails(): void
    {
        Mail::fake();

        config([
            'services.midtrans.server_key' => 'SB-Mid-server-TESTKEY',
            'services.midtrans.client_key' => 'SB-Mid-client-TESTKEY',
            'services.midtrans.is_production' => false,
        ]);

        $product = Product::query()->create([
            'sku' => 'YUD-FAN-900',
            'name' => 'Kipas Krisbow Industrial 16 Inch',
            'slug' => 'kipas-krisbow-industrial-16-inch',
            'placement' => 'shop',
            'price' => 450000,
            'stock' => 10,
            'stock_status' => 'in_stock',
            'is_active' => true,
        ]);

        $voucher = Voucher::factory()->create([
            'code' => 'HEMAT50K',
            'type' => 'fixed',
            'value' => 50000,
            'min_purchase' => 300000,
            'used_count' => 0,
            'is_active' => true,
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_id' => 'trx-voucher-123',
                'transaction_status' => 'pending',
                'payment_type' => 'qris',
                'actions' => [
                    ['name' => 'generate-qr-code', 'url' => 'https://api.sandbox.midtrans.com/v2/qris/qr.png'],
                ],
                'qr_string' => '000201010212YUDINDO',
            ], 200),
        ]);

        // Subtotal = 2 * 450,000 = 900,000; 2 fans (~8.4kg -> 9kg) Jakarta JNE Reg = 45,000 + 8*18,000 = 189,000; Voucher = -50,000 => Gross = 1,039,000
        $checkoutRes = $this->withSession($this->customerSession('pembeli@example.com', 'Made Pembeli'))
            ->postJson(route('checkout.midtrans.store'), [
                'customer_name' => 'Made Pembeli',
                'customer_email' => 'pembeli@example.com',
                'customer_phone' => '081234567890',
                'shipping_address' => 'Jl. Sudirman No. 10, Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'delivery_method' => 'standard',
                'voucher_code' => 'HEMAT50K',
                'payment_channel' => 'qris',
                'items' => [
                    [
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'price' => 450000,
                        'qty' => 2,
                    ],
                ],
            ]);

        $checkoutRes->assertCreated()
            ->assertJsonPath('order.total', 1039000)
            ->assertJsonPath('order.voucher_code', 'HEMAT50K')
            ->assertJsonPath('order.discount_amount', 50000)
            ->assertJsonPath('order.shipping_cost', 189000)
            ->assertJsonPath('order.shipping_courier', 'JNE Reguler');

        // Voucher usage incremented; stock not deducted yet while payment is still pending.
        $this->assertSame(1, $voucher->fresh()->used_count);
        $this->assertSame(10, $product->fresh()->stock);

        // Confirmation email sent.
        Mail::assertSent(OrderConfirmationMail::class, fn (OrderConfirmationMail $mail): bool => $mail->hasTo('pembeli@example.com'));

        // Simulate Midtrans settlement webhook.
        $orderId = (string) $checkoutRes->json('midtrans_order_id');
        $grossAmount = '895000.00';
        $signature = hash('sha512', $orderId.'200'.$grossAmount.'SB-Mid-server-TESTKEY');

        $webhookPayload = [
            'order_id' => $orderId,
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'transaction_id' => 'trx-voucher-123',
            'payment_type' => 'qris',
        ];

        $this->postJson(route('midtrans.notification'), $webhookPayload)->assertOk();

        // Stock deducted by 2 (10 -> 8) and status update email sent!
        $this->assertSame(8, $product->fresh()->stock);
        Mail::assertSent(OrderStatusUpdatedMail::class, fn (OrderStatusUpdatedMail $mail): bool => $mail->hasTo('pembeli@example.com'));

        // Sending the exact same settlement webhook again must NOT deduct stock a second time!
        $this->postJson(route('midtrans.notification'), $webhookPayload)->assertOk();
        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_admin_can_update_order_tracking_number_and_customer_sees_it_on_receipt(): void
    {
        Mail::fake();

        $product = Product::query()->create([
            'sku' => 'YUD-STB-003',
            'name' => 'Matrix Burger STB',
            'slug' => 'matrix-burger-stb',
            'placement' => 'shop',
            'price' => 175000,
            'stock' => 6,
            'stock_status' => 'in_stock',
            'is_active' => true,
        ]);

        // WhatsApp order checkout with Bali regional shipping.
        $waRes = $this->withSession($this->customerSession('budi@example.com', 'Budi Santoso'))
            ->postJson(route('checkout.whatsapp.store'), [
                'items' => [
                    ['name' => $product->name, 'sku' => $product->sku, 'price' => 175000, 'qty' => 2],
                ],
                'total' => 375000,
                'customer' => 'Budi Santoso',
                'customer_email' => 'budi@example.com',
                'customer_phone' => '081299990000',
                'shipping_address' => 'Jl. Raya Ubud No. 5, Gianyar',
                'province' => 'Bali',
                'city' => 'Kabupaten Gianyar',
                'delivery_method' => 'standard',
            ]);

        $waRes->assertCreated()
            ->assertJsonPath('order.shipping_cost', 25000)
            ->assertJsonPath('order.shipping_courier', 'Kurir Yudindo Bali');

        $orderCode = (string) $waRes->json('order.id');

        // Admin approves order and enters tracking number.
        $this->withSession($this->adminSession())
            ->patchJson(route('admin.orders.status', ['orderId' => $orderCode]), [
                'status' => 'Terkirim',
                'shipping_courier' => 'JNE Reguler',
                'tracking_number' => 'JNE8829104421',
            ])
            ->assertOk()
            ->assertJsonPath('order.status', 'Terkirim')
            ->assertJsonPath('order.shipping_courier', 'JNE Reguler')
            ->assertJsonPath('order.tracking_number', 'JNE8829104421');

        // Stock decremented (6 -> 4 -> low_stock) and status email dispatched.
        $product->refresh();
        $this->assertSame(4, $product->stock);
        $this->assertSame('low_stock', $product->stock_status);

        Mail::assertSent(OrderStatusUpdatedMail::class, fn (OrderStatusUpdatedMail $mail): bool => $mail->hasTo('budi@example.com'));

        // Customer receipt shows courier and tracking number.
        $order = WhatsappOrder::query()->where('order_code', $orderCode)->firstOrFail();
        $this->get(route('payment.show', ['orderId' => ltrim($order->order_code, '#')]))
            ->assertOk()
            ->assertSee('JNE Reguler')
            ->assertSee('JNE8829104421');
    }

    public function test_dashboard_charts_and_kpis_reflect_real_database_orders_and_exclude_cancelled(): void
    {
        $now = now('Asia/Makassar');

        $coolingCategory = Category::query()->create([
            'name' => 'Kipas & Pendingin',
            'slug' => 'kipas-pendingin',
            'sort_order' => 1,
        ]);
        $kitchenCategory = Category::query()->create([
            'name' => 'Peralatan Dapur',
            'slug' => 'peralatan-dapur',
            'sort_order' => 2,
        ]);

        $fan = Product::query()->create([
            'sku' => 'FAN-REAL-01',
            'name' => 'Kipas Angin Krisbow 16 Inch',
            'slug' => 'kipas-angin-krisbow-16-inch',
            'category_id' => $coolingCategory->id,
            'placement' => 'shop',
            'price' => 450000,
            'stock' => 12,
            'stock_status' => 'in_stock',
            'is_active' => true,
        ]);

        $cooker = Product::query()->create([
            'sku' => 'KIT-REAL-02',
            'name' => 'Miyako Magic Com 1.8L',
            'slug' => 'miyako-magic-com-1-8l',
            'category_id' => $kitchenCategory->id,
            'placement' => 'shop',
            'price' => 300000,
            'stock' => 10,
            'stock_status' => 'in_stock',
            'is_active' => true,
        ]);

        $customerSatu = User::factory()->create([
            'role' => 'customer',
            'email' => 'customer-satu@example.com',
        ]);
        $customerSatu->forceFill(['created_at' => $now->copy()->subDays(2)])->save();

        // Valid order today: 2 units, Rp 900.000
        $todayOrder = WhatsappOrder::query()->create([
            'order_code' => '#MT-TODAY1',
            'customer_name' => 'Customer Satu',
            'customer_email' => 'customer-satu@example.com',
            'product_summary' => $fan->name.' x2',
            'total_qty' => 2,
            'total_amount' => 900000,
            'priority' => 'Sedang',
            'pic' => 'Midtrans Gateway',
            'status' => 'Lunas (Midtrans)',
            'payment_status' => 'paid',
            'source' => 'midtrans_checkout',
        ]);
        $todayOrder->forceFill(['created_at' => $now->copy()])->save();
        $todayOrder->items()->create([
            'product_id' => $fan->id,
            'product_name' => $fan->name,
            'sku' => $fan->sku,
            'price' => 450000,
            'qty' => 2,
            'with_installation' => false,
        ]);

        // Valid order 3 days ago (same week & month): 3 units, Rp 900.000
        $weekOrder = WhatsappOrder::query()->create([
            'order_code' => '#WA-WEEK02',
            'customer_name' => 'Customer Dua',
            'customer_email' => 'customer-dua@example.com',
            'product_summary' => $cooker->name.' x3',
            'total_qty' => 3,
            'total_amount' => 900000,
            'priority' => 'Sedang',
            'pic' => 'Admin WhatsApp',
            'status' => 'Diterima',
            'payment_status' => 'unpaid',
            'source' => 'whatsapp_checkout',
        ]);
        $weekOrder->forceFill(['created_at' => $now->copy()->subDays(3)])->save();
        $weekOrder->items()->create([
            'product_id' => $cooker->id,
            'product_name' => $cooker->name,
            'sku' => $cooker->sku,
            'price' => 300000,
            'qty' => 3,
            'with_installation' => false,
        ]);

        // Cancelled order today: MUST be excluded from revenue, units, and category totals!
        $cancelledOrder = WhatsappOrder::query()->create([
            'order_code' => '#MT-CANCEL',
            'customer_name' => 'Customer Batal',
            'customer_email' => 'batal@example.com',
            'product_summary' => $fan->name.' x5',
            'total_qty' => 5,
            'total_amount' => 2250000,
            'priority' => 'Sedang',
            'pic' => 'Midtrans Gateway',
            'status' => 'Dibatalkan',
            'payment_status' => 'cancelled',
            'source' => 'midtrans_checkout',
        ]);
        $cancelledOrder->forceFill(['created_at' => $now->copy()])->save();
        $cancelledOrder->items()->create([
            'product_id' => $fan->id,
            'product_name' => $fan->name,
            'sku' => $fan->sku,
            'price' => 450000,
            'qty' => 5,
            'with_installation' => false,
        ]);

        $analyticsRes = $this->withSession($this->adminSession())
            ->getJson(route('admin.analytics'))
            ->assertOk();

        // Today: 1 valid order, 2 units, Rp 900.000
        $analyticsRes->assertJsonPath('periods.Hari ini.activeOrders', 1);
        $analyticsRes->assertJsonPath('periods.Hari ini.totalUnits', 2);
        $analyticsRes->assertJsonPath('periods.Hari ini.revenueRaw', 900000);
        $analyticsRes->assertJsonPath('periods.Hari ini.revenue', 'Rp 900.000');

        // Week: 2 valid orders, 5 units, Rp 1,8 Jt
        $analyticsRes->assertJsonPath('periods.Minggu ini.activeOrders', 2);
        $analyticsRes->assertJsonPath('periods.Minggu ini.totalUnits', 5);
        $analyticsRes->assertJsonPath('periods.Minggu ini.revenueRaw', 1800000);
        $analyticsRes->assertJsonPath('periods.Minggu ini.revenue', 'Rp 1,8 Jt');

        // Sum of chart bar units matches totalUnits in every period.
        $payload = $analyticsRes->json();
        foreach (['Hari ini', 'Minggu ini', 'Bulan ini'] as $period) {
            $barSum = array_sum(array_column($payload['periods'][$period]['chart'], 'units'));
            $this->assertSame($payload['periods'][$period]['totalUnits'], $barSum, "Bar sum mismatch for {$period}");
        }

        // Customers: 2 unique customers (customer-satu deduplicated between User & Order, plus customer-dua).
        $analyticsRes->assertJsonPath('customers.monthlyCount', 2);

        // Category revenue for Minggu ini: 900,000 each (50% / 50%) — cancelled order excluded.
        $weekCategories = collect($payload['categoryRevenue']['Minggu ini'])->keyBy('category');
        $this->assertSame(900000, $weekCategories['Kipas & Pendingin']['revenue']);
        $this->assertSame(2, $weekCategories['Kipas & Pendingin']['units']);
        $this->assertSame(900000, $weekCategories['Peralatan Dapur']['revenue']);
        $this->assertSame(3, $weekCategories['Peralatan Dapur']['units']);

        // Dashboard page embeds real analytics payload (not legacy dummy numbers).
        $this->withSession($this->adminSession())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Rp 1,8 Jt')
            ->assertDontSee('Rp 48,7 Jt');
    }
}
