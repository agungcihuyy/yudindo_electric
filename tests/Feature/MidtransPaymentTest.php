<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WhatsappOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array<string, mixed>>
     */
    private function customerSession(): array
    {
        return [
            'yudindo.customer' => [
                'id' => null,
                'name' => 'Ni Putu Ayu',
                'email' => 'ayu@example.com',
                'phone' => '081234567891',
                'role' => User::ROLE_CUSTOMER,
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];
    }

    public function test_guest_must_login_before_accessing_checkout_page_or_midtrans_endpoint(): void
    {
        $this->get(route('checkout.index'))
            ->assertRedirect(route('customer.login'));

        $this->postJson(route('checkout.midtrans.store'), [
            'customer_name' => 'Guest User',
            'customer_email' => 'guest@example.com',
            'customer_phone' => '081234567890',
            'items' => [
                ['name' => 'Kipas Angin', 'price' => 450000, 'qty' => 1],
            ],
        ])
            ->assertUnauthorized()
            ->assertJsonPath('redirect', route('customer.login'));
    }

    public function test_customer_can_register_and_access_aera_style_secure_checkout_page(): void
    {
        $this->get(route('customer.login'))
            ->assertOk()
            ->assertSee('Masuk untuk Belanja');

        $this->get(route('customer.register'))
            ->assertOk()
            ->assertSee('Buat Akun Baru');

        $this->post(route('customer.register.store'), [
            'name' => 'Made Wirawan',
            'email' => 'made.customer@example.com',
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])
            ->assertRedirect(route('home'))
            ->assertSessionHas('yudindo.customer.email', 'made.customer@example.com');

        $this->assertDatabaseHas('users', [
            'email' => 'made.customer@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('images/yudindo-logo.png', false)
            ->assertDontSee('Secure Checkout')
            ->assertSee('Informasi Pengiriman')
            ->assertSee('Metode Pengiriman')
            ->assertSee('Metode Pembayaran')
            ->assertSee('QRIS / GoPay')
            ->assertSee('Virtual Account')
            ->assertSee('Kartu Kredit / Debit')
            ->assertSee('Ringkasan Pesanan')
            ->assertSee('Butuh Bantuan?');
    }

    public function test_midtrans_checkout_returns_503_when_credentials_are_missing(): void
    {
        config([
            'services.midtrans.server_key' => '',
            'services.midtrans.client_key' => '',
        ]);

        $response = $this->withSession($this->customerSession())
            ->postJson(route('checkout.midtrans.store'), [
                'customer_name' => 'Made Wirawan',
                'customer_email' => 'made@example.com',
                'customer_phone' => '081234567890',
                'items' => [
                    [
                        'name' => 'Kipas Angin Krisbow (16 Inch)',
                        'sku' => 'FAN-KRB-001',
                        'price' => 450000,
                        'qty' => 1,
                        'withInstallation' => false,
                    ],
                ],
            ]);

        $response->assertStatus(503);
        $response->assertJsonPath('configured', false);
    }

    public function test_midtrans_checkout_validates_customer_and_items_payload(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.client_key' => 'SB-Mid-client-test-key',
        ]);

        $this->withSession($this->customerSession())
            ->postJson(route('checkout.midtrans.store'), [
                'customer_name' => '',
                'customer_email' => 'invalid-email',
                'customer_phone' => '',
                'items' => [],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'customer_name',
                'customer_email',
                'customer_phone',
                'items',
            ]);
    }

    public function test_midtrans_checkout_creates_order_with_core_api_virtual_account_and_shipping(): void
    {
        Http::preventStrayRequests();

        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.client_key' => 'SB-Mid-client-test-key',
            'services.midtrans.is_production' => false,
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'status_message' => 'Success, Bank Transfer transaction is created',
                'transaction_id' => 'tx-va-123456',
                'payment_type' => 'bank_transfer',
                'transaction_status' => 'pending',
                'expiry_time' => now('Asia/Jakarta')->addHours(24)->format('Y-m-d H:i:s'),
                'va_numbers' => [
                    [
                        'bank' => 'bca',
                        'va_number' => '1234567890123456',
                    ],
                ],
            ], 200),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'transaction_id' => 'tx-va-123456',
                'payment_type' => 'bank_transfer',
                'transaction_status' => 'pending',
            ], 200),
        ]);

        $response = $this->withSession($this->customerSession())
            ->postJson(route('checkout.midtrans.store'), [
                'customer_name' => 'Ni Putu Ayu',
                'customer_email' => 'ayu@example.com',
                'customer_phone' => '081234567891',
                'shipping_address' => 'Jl. Tukad Yeh Aya No. 10, Denpasar',
                'delivery_method' => 'express',
                'shipping_cost' => 50000,
                'payment_channel' => 'bca_va',
                'source' => 'secure_checkout_midtrans',
                'items' => [
                    [
                        'name' => 'Miyako Magic Com Rice Cooker Batik 1.8L (1.8 Liter)',
                        'sku' => 'YUD-DPR-001',
                        'price' => 295000,
                        'qty' => 2,
                        'withInstallation' => true,
                    ],
                ],
            ]);

        $response->assertCreated();
        $response->assertJsonPath('configured', true);
        $response->assertJsonPath('api_mode', 'core_api');
        $response->assertJsonPath('payment_mode', 'va_page');
        $response->assertJsonPath('bank', 'bca');
        $response->assertJsonPath('va_number', '1234567890123456');
        $response->assertJsonPath('order.total', 640000);
        $response->assertJsonPath('order.payment_method', 'midtrans');
        $response->assertJsonPath('order.payment_status', 'pending');
        $response->assertJsonPath('order.status', 'Menunggu Pembayaran');

        $midtransOrderId = (string) $response->json('midtrans_order_id');
        $expectedPayUrl = route('payment.pay', ['orderId' => $midtransOrderId]);
        $response->assertJsonPath('payment_page_url', $expectedPayUrl);

        $this->assertDatabaseHas('whatsapp_orders', [
            'midtrans_order_id' => $midtransOrderId,
            'customer_name' => 'Ni Putu Ayu',
            'customer_email' => 'ayu@example.com',
            'total_amount' => 640000,
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'midtrans_transaction_id' => 'tx-va-123456',
            'midtrans_payment_type' => 'bank_transfer',
        ]);

        Http::assertSent(function (Request $request) use ($midtransOrderId): bool {
            return $request->url() === 'https://api.sandbox.midtrans.com/v2/charge'
                && $request['payment_type'] === 'bank_transfer'
                && $request['bank_transfer']['bank'] === 'bca'
                && $request['transaction_details']['order_id'] === $midtransOrderId
                && $request['transaction_details']['gross_amount'] === 640000
                && $request['customer_details']['email'] === 'ayu@example.com';
        });

        // Custom Virtual Account page renders the VA number cleanly without Snap.
        $this->withSession($this->customerSession())
            ->get($expectedPayUrl)
            ->assertOk()
            ->assertSee('1234567890123456')
            ->assertSee('Salin Nomor VA')
            ->assertSee('Rp 640.000');
    }

    public function test_midtrans_webhook_verifies_signature_and_marks_order_as_paid(): void
    {
        $serverKey = 'SB-Mid-server-secret-999';

        config([
            'services.midtrans.server_key' => $serverKey,
            'services.midtrans.client_key' => 'SB-Mid-client-secret-999',
        ]);

        $order = WhatsappOrder::query()->create([
            'order_code' => '#MT-A1B2C',
            'customer_name' => 'Ketut Bagus',
            'customer_phone' => '081999888777',
            'customer_email' => 'ketut@example.com',
            'product_summary' => 'Kipas Angin Krisbow x1',
            'total_qty' => 1,
            'total_amount' => 450000,
            'priority' => 'Sedang',
            'pic' => 'Midtrans Gateway',
            'status' => 'Menunggu Pembayaran',
            'source' => 'secure_checkout_midtrans',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'midtrans_order_id' => 'YUD-20261221-A1B2C',
            'snap_token' => 'snap-token-xyz',
            'with_installation' => false,
            'deadline_label' => 'Hari Ini',
        ]);

        // Invalid signature must be rejected with 403.
        $this->postJson(route('midtrans.notification'), [
            'order_id' => $order->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => '450000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid-signature',
        ])->assertForbidden();

        // Valid SHA-512 signature updates order to paid.
        $validSignature = hash('sha512', $order->midtrans_order_id.'200'.'450000.00'.$serverKey);

        $this->postJson(route('midtrans.notification'), [
            'order_id' => $order->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => '450000.00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'midtrans-tx-778899',
            'payment_type' => 'qris',
            'signature_key' => $validSignature,
        ])
            ->assertOk()
            ->assertJsonPath('order.payment_status', 'paid')
            ->assertJsonPath('order.status', 'Lunas (Midtrans)')
            ->assertJsonPath('order.midtrans_payment_type', 'qris');

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('Lunas (Midtrans)', $order->status);
        $this->assertSame('midtrans-tx-778899', $order->midtrans_transaction_id);
        $this->assertNotNull($order->paid_at);

        // Receipt page renders the paid transaction cleanly without Sandbox / Midtrans Payment badges.
        $this->get(route('payment.show', ['orderId' => $order->midtrans_order_id]))
            ->assertOk()
            ->assertSee('Pembayaran Berhasil (Lunas)')
            ->assertSee('YUD-20261221-A1B2C')
            ->assertSee('Ketut Bagus')
            ->assertSee('QRIS')
            ->assertDontSee('Sandbox Test')
            ->assertDontSee('Midtrans Payment Receipt');
    }

    public function test_midtrans_status_endpoint_synchronizes_pending_order_from_core_api(): void
    {
        Http::preventStrayRequests();

        config([
            'services.midtrans.server_key' => 'SB-Mid-server-sync',
            'services.midtrans.client_key' => 'SB-Mid-client-sync',
            'services.midtrans.is_production' => false,
        ]);

        $order = WhatsappOrder::query()->create([
            'order_code' => '#MT-SYNC1',
            'customer_name' => 'Gede Mahendra',
            'customer_phone' => '081333444555',
            'customer_email' => 'gede@example.com',
            'product_summary' => 'Lampu Philips LED x3',
            'total_qty' => 3,
            'total_amount' => 135000,
            'priority' => 'Sedang',
            'pic' => 'Midtrans Gateway',
            'status' => 'Menunggu Pembayaran',
            'source' => 'secure_checkout_midtrans',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'midtrans_order_id' => 'YUD-20261221-SYNC1',
            'snap_token' => 'snap-token-sync',
            'with_installation' => false,
            'deadline_label' => 'Hari Ini',
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/YUD-20261221-SYNC1/status' => Http::response([
                'transaction_id' => 'tx-sync-555',
                'order_id' => 'YUD-20261221-SYNC1',
                'payment_type' => 'bank_transfer',
                'transaction_status' => 'settlement',
            ], 200),
        ]);

        $this->getJson(route('midtrans.status', ['orderId' => $order->midtrans_order_id]))
            ->assertOk()
            ->assertJsonPath('order.payment_status', 'paid')
            ->assertJsonPath('order.status', 'Lunas (Midtrans)')
            ->assertJsonPath('order.midtrans_payment_type', 'bank_transfer');
    }

    public function test_qris_checkout_uses_core_api_and_renders_dedicated_qris_payment_page_and_download(): void
    {
        Http::preventStrayRequests();

        config([
            'services.midtrans.server_key' => 'SB-Mid-server-qris',
            'services.midtrans.client_key' => 'SB-Mid-client-qris',
            'services.midtrans.is_production' => false,
        ]);

        $qrImageUrl = 'https://api.sandbox.midtrans.com/v2/qris/tx-qris-001/qr-code';

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'status_message' => 'QRIS transaction is created',
                'transaction_id' => 'tx-qris-001',
                'payment_type' => 'qris',
                'transaction_status' => 'pending',
                'expiry_time' => now('Asia/Jakarta')->addMinutes(15)->format('Y-m-d H:i:s'),
                'qr_string' => '00020101021226590014ID.CO.GOPAY.WWW',
                'actions' => [
                    [
                        'name' => 'generate-qr-code',
                        'method' => 'GET',
                        'url' => $qrImageUrl,
                    ],
                ],
            ], 200),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'transaction_id' => 'tx-qris-001',
                'payment_type' => 'qris',
                'transaction_status' => 'pending',
            ], 200),
            $qrImageUrl => Http::response('fake-png-binary', 200, ['Content-Type' => 'image/png']),
        ]);

        $response = $this->withSession($this->customerSession())
            ->postJson(route('checkout.midtrans.store'), [
                'customer_name' => 'Ni Putu Ayu',
                'customer_email' => 'ayu@example.com',
                'customer_phone' => '081234567891',
                'shipping_address' => 'Jl. Tukad Yeh Aya No. 10, Denpasar',
                'delivery_method' => 'standard',
                'shipping_cost' => 0,
                'payment_channel' => 'qris',
                'source' => 'secure_checkout_midtrans',
                'items' => [
                    [
                        'name' => 'Lampu Orenchi (9W)',
                        'sku' => 'YUD-LMP-009',
                        'price' => 35000,
                        'qty' => 1,
                        'withInstallation' => false,
                    ],
                ],
            ]);

        $response->assertCreated();
        $response->assertJsonPath('payment_mode', 'qris_page');
        $response->assertJsonPath('qr_code_url', $qrImageUrl);

        $midtransOrderId = (string) $response->json('midtrans_order_id');
        $expectedQrisPageUrl = route('payment.qris', ['orderId' => $midtransOrderId]);
        $response->assertJsonPath('qris_page_url', $expectedQrisPageUrl);

        // Dedicated QRIS payment page displays large QR image + separated Download & Check Status buttons (no double navbar).
        $this->withSession($this->customerSession())
            ->get($expectedQrisPageUrl)
            ->assertOk()
            ->assertSee('Pembayaran QRIS')
            ->assertSee($qrImageUrl, false)
            ->assertSee('Unduh Kode QRIS')
            ->assertSee('Cek Status Pembayaran')
            ->assertSee('Salin Nominal')
            ->assertSee('Rp 35.000')
            ->assertSee('Cara Membayar dengan QRIS')
            ->assertSee('Orderan Selesai')
            ->assertSee('images/yudindo-logo.png', false)
            ->assertDontSee('Sandbox Test')
            ->assertDontSee('Buka Keranjang Belanja');

        // Download QRIS endpoint streams PNG as attachment.
        $download = $this->get(route('payment.qris.download', ['orderId' => $midtransOrderId]));
        $download->assertOk();
        $download->assertHeader('Content-Type', 'image/png');
        $this->assertStringContainsString(
            'attachment; filename="QRIS-'.$midtransOrderId.'.png"',
            (string) $download->headers->get('Content-Disposition'),
        );
    }

    public function test_paid_qris_order_redirects_from_qris_page_to_receipt_page(): void
    {
        $order = WhatsappOrder::query()->create([
            'order_code' => '#MT-QPAID',
            'customer_name' => 'Ni Putu Ayu',
            'customer_phone' => '081234567891',
            'customer_email' => 'ayu@example.com',
            'product_summary' => 'Lampu Orenchi (9W) x1',
            'total_qty' => 1,
            'total_amount' => 35000,
            'status' => 'Lunas (Midtrans)',
            'payment_method' => 'midtrans',
            'payment_status' => 'paid',
            'midtrans_order_id' => 'YUD-20261221-QPAID',
            'midtrans_payment_type' => 'qris',
            'paid_at' => now(),
        ]);

        $this->get(route('payment.qris', ['orderId' => $order->midtrans_order_id]))
            ->assertRedirect(route('payment.show', ['orderId' => $order->midtrans_order_id]));
    }
}
