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
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHas('yudindo.customer.email', 'made.customer@example.com');

        $this->assertDatabaseHas('users', [
            'email' => 'made.customer@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Secure Checkout')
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

    public function test_midtrans_checkout_creates_order_with_selected_payment_channel_and_shipping(): void
    {
        Http::preventStrayRequests();

        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.client_key' => 'SB-Mid-client-test-key',
            'services.midtrans.is_production' => false,
        ]);

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-123456',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123456',
            ], 201),
        ]);

        $response = $this->withSession($this->customerSession())
            ->postJson(route('checkout.midtrans.store'), [
                'customer_name' => 'Ni Putu Ayu',
                'customer_email' => 'ayu@example.com',
                'customer_phone' => '081234567891',
                'shipping_address' => 'Jl. Tukad Yeh Aya No. 10, Denpasar',
                'delivery_method' => 'express',
                'shipping_cost' => 50000,
                'payment_channel' => 'qris',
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
        $response->assertJsonPath('snap_token', 'snap-token-123456');
        $response->assertJsonPath('client_key', 'SB-Mid-client-test-key');
        $response->assertJsonPath('order.total', 640000);
        $response->assertJsonPath('order.payment_method', 'midtrans');
        $response->assertJsonPath('order.payment_status', 'pending');
        $response->assertJsonPath('order.status', 'Menunggu Pembayaran');

        $midtransOrderId = (string) $response->json('midtrans_order_id');

        $this->assertDatabaseHas('whatsapp_orders', [
            'midtrans_order_id' => $midtransOrderId,
            'customer_name' => 'Ni Putu Ayu',
            'customer_email' => 'ayu@example.com',
            'total_amount' => 640000,
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'snap_token' => 'snap-token-123456',
        ]);

        Http::assertSent(function (Request $request) use ($midtransOrderId): bool {
            return $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
                && $request['transaction_details']['order_id'] === $midtransOrderId
                && $request['transaction_details']['gross_amount'] === 640000
                && $request['enabled_payments'] === ['other_qris', 'gopay', 'shopeepay']
                && $request['customer_details']['email'] === 'ayu@example.com';
        });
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

        // Receipt page renders the paid transaction cleanly.
        $this->get(route('payment.show', ['orderId' => $order->midtrans_order_id]))
            ->assertOk()
            ->assertSee('Pembayaran Berhasil (Lunas)')
            ->assertSee('YUD-20261221-A1B2C')
            ->assertSee('Ketut Bagus')
            ->assertSee('QRIS');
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
}
