<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function serverKey(): string
    {
        return trim((string) config('services.midtrans.server_key', ''));
    }

    public function clientKey(): string
    {
        return trim((string) config('services.midtrans.client_key', ''));
    }

    public function isConfigured(): bool
    {
        return $this->serverKey() !== '' && $this->clientKey() !== '';
    }

    public function snapScriptUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function snapApiUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function coreApiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Request a Snap transaction token and redirect URL from Midtrans.
     *
     * @param  array{
     *     midtrans_order_id: string,
     *     total: int,
     *     customer_name: string,
     *     customer_email: string,
     *     customer_phone: string,
     *     shipping_address?: ?string,
     *     items: list<array{name: string, sku?: ?string, price: int, qty: int, withInstallation?: bool}>,
     *     finish_url?: ?string
     * }  $orderData
     * @return array{token: string, redirect_url: string}
     *
     * @throws RequestException
     */
    public function createSnapTransaction(array $orderData): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Kredensial Midtrans belum dikonfigurasi pada file .env.');
        }

        $itemDetails = [];
        $grossAmount = 0;

        foreach (array_values($orderData['items']) as $index => $item) {
            $price = max(1, (int) $item['price']);
            $quantity = max(1, (int) $item['qty']);
            $grossAmount += $price * $quantity;

            $itemId = trim((string) ($item['sku'] ?? ''));
            if ($itemId === '') {
                $itemId = 'ITEM-'.($index + 1);
            }

            $itemDetails[] = [
                'id' => Str::limit($itemId, 50, ''),
                'price' => $price,
                'quantity' => $quantity,
                'name' => Str::limit((string) $item['name'], 50, ''),
            ];
        }

        $customerDetails = [
            'first_name' => Str::limit(trim($orderData['customer_name']), 100, ''),
            'email' => trim($orderData['customer_email']),
            'phone' => trim($orderData['customer_phone']),
        ];

        $shippingAddress = trim((string) ($orderData['shipping_address'] ?? ''));
        if ($shippingAddress !== '') {
            $customerDetails['shipping_address'] = [
                'first_name' => Str::limit(trim($orderData['customer_name']), 100, ''),
                'phone' => trim($orderData['customer_phone']),
                'address' => Str::limit($shippingAddress, 200, ''),
                'country_code' => 'IDN',
            ];
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $orderData['midtrans_order_id'],
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails,
            'credit_card' => [
                'secure' => (bool) config('services.midtrans.is_3ds', true),
            ],
        ];

        $enabledPayments = $this->resolveEnabledPayments($orderData['payment_channel'] ?? null);
        if ($enabledPayments !== null) {
            $payload['enabled_payments'] = $enabledPayments;
        }

        if (! empty($orderData['finish_url'])) {
            $payload['callbacks'] = [
                'finish' => (string) $orderData['finish_url'],
            ];
        }

        $response = Http::connectTimeout(5)
            ->timeout(15)
            ->acceptJson()
            ->withBasicAuth($this->serverKey(), '')
            ->post($this->snapApiUrl(), $payload)
            ->throw();

        $token = (string) $response->json('token', '');
        $redirectUrl = (string) $response->json('redirect_url', '');

        if ($token === '') {
            throw new RuntimeException('Midtrans tidak mengembalikan Snap token yang valid.');
        }

        return [
            'token' => $token,
            'redirect_url' => $redirectUrl,
        ];
    }

    /**
     * Fetch the authoritative transaction status from Midtrans Core API.
     *
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function fetchTransactionStatus(string $midtransOrderId): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Kredensial Midtrans belum dikonfigurasi.');
        }

        $response = Http::connectTimeout(5)
            ->timeout(10)
            ->acceptJson()
            ->withBasicAuth($this->serverKey(), '')
            ->get($this->coreApiBaseUrl().'/'.rawurlencode($midtransOrderId).'/status')
            ->throw();

        $data = $response->json();

        return is_array($data) ? $data : [];
    }

    /**
     * Request Midtrans Core API to cancel a pending transaction.
     */
    public function cancelTransaction(string $midtransOrderId): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        try {
            $response = Http::connectTimeout(5)
                ->timeout(10)
                ->acceptJson()
                ->withBasicAuth($this->serverKey(), '')
                ->post($this->coreApiBaseUrl().'/'.rawurlencode($midtransOrderId).'/cancel');

            return $response->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Verify a Midtrans webhook notification SHA-512 signature.
     */
    public function verifySignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $signatureKey,
    ): bool {
        $serverKey = $this->serverKey();

        if ($serverKey === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Map the storefront payment channel choice to Midtrans Snap enabled_payments.
     *
     * @return list<string>|null
     */
    public function resolveEnabledPayments(?string $channel): ?array
    {
        return match ($channel) {
            'qris' => ['other_qris', 'gopay', 'shopeepay'],
            'gopay' => ['gopay', 'other_qris'],
            'bca_va' => ['bca_va'],
            'bri_va' => ['bri_va'],
            'bni_va' => ['bni_va'],
            'echannel' => ['echannel'],
            'bank_transfer' => ['bca_va', 'bri_va', 'bni_va', 'echannel', 'permata_va', 'other_va'],
            'credit_card' => ['credit_card'],
            default => null,
        };
    }

    /**
     * Map Midtrans transaction_status and fraud_status to internal order and payment statuses.
     *
     * @return array{payment_status: string, order_status: string, is_paid: bool}
     */
    public function resolveStatus(string $transactionStatus, ?string $fraudStatus = null): array
    {
        $normalized = strtolower(trim($transactionStatus));
        $fraud = strtolower(trim((string) $fraudStatus));

        return match ($normalized) {
            'capture' => $fraud === 'challenge'
                ? ['payment_status' => 'pending', 'order_status' => 'Menunggu Pembayaran', 'is_paid' => false]
                : ['payment_status' => 'paid', 'order_status' => 'Lunas (Midtrans)', 'is_paid' => true],
            'settlement' => [
                'payment_status' => 'paid',
                'order_status' => 'Lunas (Midtrans)',
                'is_paid' => true,
            ],
            'pending' => [
                'payment_status' => 'pending',
                'order_status' => 'Menunggu Pembayaran',
                'is_paid' => false,
            ],
            'expire' => [
                'payment_status' => 'expired',
                'order_status' => 'Dibatalkan',
                'is_paid' => false,
            ],
            'cancel' => [
                'payment_status' => 'cancelled',
                'order_status' => 'Dibatalkan',
                'is_paid' => false,
            ],
            'deny', 'failure' => [
                'payment_status' => 'failed',
                'order_status' => 'Dibatalkan',
                'is_paid' => false,
            ],
            'refund', 'partial_refund' => [
                'payment_status' => 'refunded',
                'order_status' => 'Dibatalkan',
                'is_paid' => false,
            ],
            default => [
                'payment_status' => 'pending',
                'order_status' => 'Menunggu Pembayaran',
                'is_paid' => false,
            ],
        };
    }
}
