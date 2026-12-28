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

    public function coreApi3dsScriptUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com/v2/assets/js/midtrans-new-3ds.min.js'
            : 'https://api.sandbox.midtrans.com/v2/assets/js/midtrans-new-3ds.min.js';
    }

    /**
     * Determine whether the selected storefront channel should open the dedicated QRIS page.
     */
    public function isQrisChannel(?string $channel): bool
    {
        return in_array($channel, ['qris', 'gopay', 'shopeepay'], true);
    }

    /**
     * Charge any supported payment channel directly via Midtrans Core API (/v2/charge)
     * so the storefront renders 100% custom payment UI without Snap popups.
     *
     * @param  array{
     *     midtrans_order_id: string,
     *     total: int,
     *     customer_name: string,
     *     customer_email: string,
     *     customer_phone: string,
     *     shipping_address?: ?string,
     *     payment_channel?: ?string,
     *     card_token_id?: ?string,
     *     items: list<array{name: string, sku?: ?string, price: int, qty: int, withInstallation?: bool}>
     * }  $orderData
     * @return array{
     *     mode: string,
     *     channel: string,
     *     transaction_id: string,
     *     payment_type: string,
     *     transaction_status: string,
     *     fraud_status: ?string,
     *     qr_code_url: ?string,
     *     qr_string: ?string,
     *     bank: ?string,
     *     va_number: ?string,
     *     biller_code: ?string,
     *     bill_key: ?string,
     *     redirect_url: ?string,
     *     expiry_time: string,
     *     raw: array<string, mixed>
     * }
     *
     * @throws RequestException
     */
    public function chargeCoreApi(array $orderData): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Kredensial Midtrans belum dikonfigurasi pada file .env.');
        }

        $base = $this->buildTransactionPayload($orderData);
        $channel = (string) ($orderData['payment_channel'] ?? 'qris');

        $payload = [
            'transaction_details' => $base['transaction_details'],
            'item_details' => $base['item_details'],
            'customer_details' => $base['customer_details'],
        ];

        $mode = 'qris';

        if ($this->isQrisChannel($channel)) {
            $mode = 'qris';
            $payload['payment_type'] = 'qris';
            $payload['qris'] = [
                'acquirer' => $channel === 'shopeepay' ? 'airpay shopee' : 'gopay',
            ];
            $payload['custom_expiry'] = [
                'expiry_duration' => 15,
                'unit' => 'minute',
            ];
        } elseif (in_array($channel, ['bca_va', 'bri_va', 'bni_va', 'bank_transfer'], true)) {
            $mode = 'va';
            $bank = match ($channel) {
                'bri_va' => 'bri',
                'bni_va' => 'bni',
                default => 'bca',
            };
            $payload['payment_type'] = 'bank_transfer';
            $payload['bank_transfer'] = [
                'bank' => $bank,
            ];
            $payload['custom_expiry'] = [
                'expiry_duration' => 24,
                'unit' => 'hour',
            ];
        } elseif ($channel === 'echannel') {
            $mode = 'echannel';
            $payload['payment_type'] = 'echannel';
            $payload['echannel'] = [
                'bill_info1' => 'Pembayaran:',
                'bill_info2' => 'Yudindo Elektrik',
            ];
            $payload['custom_expiry'] = [
                'expiry_duration' => 24,
                'unit' => 'hour',
            ];
        } elseif ($channel === 'credit_card') {
            $mode = 'credit_card';
            $cardTokenId = trim((string) ($orderData['card_token_id'] ?? ''));
            if ($cardTokenId === '') {
                throw new RuntimeException('Token kartu kredit tidak ditemukan. Silakan lengkapi data kartu terlebih dahulu.');
            }
            $payload['payment_type'] = 'credit_card';
            $payload['credit_card'] = [
                'token_id' => $cardTokenId,
                'authentication' => (bool) config('services.midtrans.is_3ds', true),
            ];
        } else {
            $mode = 'qris';
            $payload['payment_type'] = 'qris';
            $payload['qris'] = ['acquirer' => 'gopay'];
            $payload['custom_expiry'] = [
                'expiry_duration' => 15,
                'unit' => 'minute',
            ];
        }

        $response = Http::connectTimeout(5)
            ->timeout(15)
            ->acceptJson()
            ->withBasicAuth($this->serverKey(), '')
            ->post($this->coreApiBaseUrl().'/charge', $payload);

        $data = $response->json();
        if (! is_array($data)) {
            throw new RuntimeException('Respons Midtrans Core API tidak valid (HTTP '.$response->status().').');
        }

        $statusCode = (string) ($data['status_code'] ?? $response->status());
        $errorFromList = is_array($data['error_messages'] ?? null) ? ($data['error_messages'][0] ?? null) : null;
        $statusMessage = (string) ($data['status_message'] ?? $data['message'] ?? $errorFromList ?? 'Midtrans Core API menolak transaksi.');

        if (! $response->successful() || ($statusCode !== '' && ! str_starts_with($statusCode, '2'))) {
            if (in_array($statusCode, ['401', '403'], true) || in_array($response->status(), [401, 403], true)) {
                throw new RuntimeException('Midtrans Core API ditolak ('.$statusCode.'): Server Key Anda belum memiliki izin "Core API: Write". Buat Server Key baru di Midtrans Sandbox (Access Keys → Generate Server Key → set Core API ke Write) lalu perbarui MIDTRANS_SERVER_KEY di file .env.');
            }

            throw new RuntimeException('Midtrans Core API ('.$statusCode.'): '.$statusMessage);
        }

        $qrCodeUrl = null;
        $actions = $data['actions'] ?? [];
        if (is_array($actions)) {
            foreach ($actions as $action) {
                if (! is_array($action)) {
                    continue;
                }

                $name = (string) ($action['name'] ?? '');
                $url = (string) ($action['url'] ?? '');

                if ($url !== '' && in_array($name, ['generate-qr-code-v2', 'generate-qr-code'], true)) {
                    $qrCodeUrl = $url;
                    if ($name === 'generate-qr-code') {
                        break;
                    }
                }
            }
        }

        $qrString = isset($data['qr_string']) && is_string($data['qr_string']) && trim($data['qr_string']) !== ''
            ? trim($data['qr_string'])
            : null;

        $vaNumber = null;
        $bankName = null;
        if (isset($data['va_numbers'][0]) && is_array($data['va_numbers'][0])) {
            $vaNumber = isset($data['va_numbers'][0]['va_number']) ? (string) $data['va_numbers'][0]['va_number'] : null;
            $bankName = isset($data['va_numbers'][0]['bank']) ? strtolower((string) $data['va_numbers'][0]['bank']) : null;
        } elseif (! empty($data['permata_va_number'])) {
            $vaNumber = (string) $data['permata_va_number'];
            $bankName = 'permata';
        }

        $billerCode = isset($data['biller_code']) ? (string) $data['biller_code'] : null;
        $billKey = isset($data['bill_key']) ? (string) $data['bill_key'] : null;
        if ($mode === 'echannel') {
            $bankName = 'mandiri';
        }

        $redirectUrl = isset($data['redirect_url']) && is_string($data['redirect_url']) && trim($data['redirect_url']) !== ''
            ? trim($data['redirect_url'])
            : null;

        if ($mode === 'qris' && $qrCodeUrl === null) {
            throw new RuntimeException('Midtrans Core API tidak mengembalikan URL gambar QRIS.');
        }

        if ($mode === 'va' && $vaNumber === null) {
            throw new RuntimeException('Midtrans Core API tidak mengembalikan nomor Virtual Account.');
        }

        if ($mode === 'echannel' && ($billerCode === null || $billKey === null)) {
            throw new RuntimeException('Midtrans Core API tidak mengembalikan kode pembayaran Mandiri Bill.');
        }

        $defaultExpiryMinutes = $mode === 'qris' ? 15 : 1440;
        $expiryTime = isset($data['expiry_time']) && is_string($data['expiry_time']) && trim($data['expiry_time']) !== ''
            ? trim($data['expiry_time'])
            : now('Asia/Makassar')->addMinutes($defaultExpiryMinutes)->toIso8601String();

        return [
            'mode' => $mode,
            'channel' => $channel,
            'transaction_id' => (string) ($data['transaction_id'] ?? ''),
            'payment_type' => (string) ($data['payment_type'] ?? $mode),
            'transaction_status' => (string) ($data['transaction_status'] ?? 'pending'),
            'fraud_status' => isset($data['fraud_status']) ? (string) $data['fraud_status'] : null,
            'qr_code_url' => $qrCodeUrl,
            'qr_string' => $qrString,
            'bank' => $bankName,
            'va_number' => $vaNumber,
            'biller_code' => $billerCode,
            'bill_key' => $billKey,
            'redirect_url' => $redirectUrl,
            'expiry_time' => $expiryTime,
            'raw' => $data,
        ];
    }

    /**
     * Create a direct QRIS charge via Midtrans Core API so the storefront can render a dedicated QRIS page.
     *
     * @param  array<string, mixed>  $orderData
     * @return array<string, mixed>
     */
    public function createQrisCharge(array $orderData): array
    {
        $orderData['payment_channel'] = $orderData['payment_channel'] ?? 'qris';

        return $this->chargeCoreApi($orderData);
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
     *     payment_channel?: ?string,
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

        $base = $this->buildTransactionPayload($orderData);

        $payload = [
            'transaction_details' => $base['transaction_details'],
            'item_details' => $base['item_details'],
            'customer_details' => $base['customer_details'],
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
     * Build the shared Midtrans transaction_details, item_details, and customer_details payload.
     *
     * @param  array<string, mixed>  $orderData
     * @return array{
     *     transaction_details: array{order_id: string, gross_amount: int},
     *     item_details: list<array{id: string, price: int, quantity: int, name: string}>,
     *     customer_details: array<string, mixed>
     * }
     */
    private function buildTransactionPayload(array $orderData): array
    {
        $itemDetails = [];
        $grossAmount = 0;

        foreach (array_values($orderData['items']) as $index => $item) {
            $rawPrice = (int) $item['price'];
            $price = $rawPrice < 0 ? $rawPrice : max(1, $rawPrice);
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
            'first_name' => Str::limit(trim((string) $orderData['customer_name']), 100, ''),
            'email' => trim((string) $orderData['customer_email']),
            'phone' => trim((string) $orderData['customer_phone']),
        ];

        $shippingAddress = trim((string) ($orderData['shipping_address'] ?? ''));
        if ($shippingAddress !== '') {
            $customerDetails['shipping_address'] = [
                'first_name' => Str::limit(trim((string) $orderData['customer_name']), 100, ''),
                'phone' => trim((string) $orderData['customer_phone']),
                'address' => Str::limit($shippingAddress, 200, ''),
                'country_code' => 'IDN',
            ];
        }

        return [
            'transaction_details' => [
                'order_id' => (string) $orderData['midtrans_order_id'],
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails,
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
     * Map the storefront payment channel choice to a single Midtrans Snap enabled_payments entry
     * so Snap skips the method-selection screen and opens the QR / VA / Card screen directly.
     *
     * @return list<string>|null
     */
    public function resolveEnabledPayments(?string $channel): ?array
    {
        return match ($channel) {
            'qris' => ['other_qris'],
            'gopay' => ['gopay'],
            'shopeepay' => ['shopeepay'],
            'bca_va' => ['bca_va'],
            'bri_va' => ['bri_va'],
            'bni_va' => ['bni_va'],
            'echannel' => ['echannel'],
            'bank_transfer' => ['bca_va'],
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
