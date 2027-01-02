<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateMidtransCheckoutRequest;
use App\Mail\OrderConfirmationMail;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\Voucher;
use App\Services\MidtransService;
use App\Services\ShippingCalculator;
use App\Services\WhatsappOrderStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Throwable;

class MidtransPaymentController extends Controller
{
    public function __construct(
        public MidtransService $midtrans,
        public WhatsappOrderStore $orderStore,
        public ShippingCalculator $shippingCalculator,
    ) {}

    /**
     * Return real-time regional or RajaOngkir shipping quotes based on province, city, and package weight.
     */
    public function shippingEstimate(Request $request): JsonResponse
    {
        $province = (string) $request->query('province', 'Bali');
        $city = (string) $request->query('city', 'Kota Denpasar');
        $weightGrams = max(500, (int) $request->query('weight', 1000));
        $postalCode = $request->query('postal_code') ? (string) $request->query('postal_code') : null;

        return response()->json($this->shippingCalculator->quote($province, $city, $weightGrams, $postalCode));
    }

    /**
     * Display the dedicated AERA-style secure checkout page (requires customer login).
     */
    public function checkout(Request $request): View
    {
        $sessionCustomer = (array) $request->session()->get('yudindo.customer', []);
        $authUser = $request->user();
        $rawAvatar = $sessionCustomer['avatar'] ?? $authUser?->avatar_path ?? null;
        $avatarUrl = null;

        if (is_string($rawAvatar) && trim($rawAvatar) !== '') {
            $trimmedAvatar = trim($rawAvatar);
            $avatarUrl = preg_match('#^https?://#i', $trimmedAvatar) === 1 || str_starts_with($trimmedAvatar, '/')
                ? $trimmedAvatar
                : asset(ltrim($trimmedAvatar, '/'));
        }

        $rawAddress = $sessionCustomer['shipping_address'] ?? $authUser?->shipping_address ?? null;

        $customer = [
            'name' => (string) ($sessionCustomer['name'] ?? $authUser?->name ?? ''),
            'email' => (string) ($sessionCustomer['email'] ?? $authUser?->email ?? ''),
            'phone' => (string) ($sessionCustomer['phone'] ?? $authUser?->phone ?? ''),
            'avatar' => $avatarUrl,
            'shipping_address' => is_array($rawAddress) ? $rawAddress : null,
        ];

        return view('pages.checkout', [
            'customer' => $customer,
            'midtransClientKey' => $this->midtrans->clientKey(),
            'midtrans3dsUrl' => $this->midtrans->coreApi3dsScriptUrl(),
            'midtransConfigured' => $this->midtrans->isConfigured(),
            'midtransIsProduction' => $this->midtrans->isProduction(),
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
            'supportEmail' => config('yudindo.brand.email', 'hello@yudindoelektrik.co.id'),
            'whatsappDisplay' => config('yudindo.brand.whatsapp_display', '082115668611'),
        ]);
    }

    /**
     * Create an order and generate a Midtrans Snap token for online checkout.
     */
    public function store(CreateMidtransCheckoutRequest $request): JsonResponse
    {
        if (! $this->midtrans->isConfigured()) {
            return response()->json([
                'configured' => false,
                'message' => 'Midtrans belum dikonfigurasi. Tambahkan MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY pada file .env terlebih dahulu.',
            ], 503);
        }

        $validated = $request->validated();
        $items = array_values($validated['items']);
        $deliveryMethod = (string) ($validated['delivery_method'] ?? 'standard');
        $weightGrams = $this->shippingCalculator->estimateWeightGrams($items);
        $shippingOption = $this->shippingCalculator->resolveOption(
            $validated['province'] ?? null,
            $validated['city'] ?? null,
            $deliveryMethod,
            $weightGrams,
            $validated['postal_code'] ?? null,
        );

        $shippingCost = isset($validated['province']) && trim((string) $validated['province']) !== ''
            ? $shippingOption['cost']
            : ($deliveryMethod === 'express' ? max(0, (int) ($validated['shipping_cost'] ?? 50000)) : 0);

        $itemsSubtotal = array_reduce(
            $items,
            fn (int $carry, array $item): int => $carry + (max(1, (int) ($item['price'] ?? 0)) * max(1, (int) ($item['qty'] ?? 1))),
            0,
        );

        $voucherCode = isset($validated['voucher_code']) && trim((string) $validated['voucher_code']) !== ''
            ? strtoupper(trim((string) $validated['voucher_code']))
            : null;
        $discountAmount = 0;
        $appliedVoucher = null;

        if ($voucherCode !== null && Schema::hasTable('vouchers')) {
            $appliedVoucher = Voucher::query()->where('code', $voucherCode)->first();
            if ($appliedVoucher === null) {
                return response()->json([
                    'message' => 'Kode voucher "'.$voucherCode.'" tidak ditemukan.',
                ], 422);
            }

            $evaluation = $appliedVoucher->evaluateForSubtotal($itemsSubtotal);
            if (! $evaluation['valid']) {
                return response()->json([
                    'message' => $evaluation['message'],
                ], 422);
            }

            $discountAmount = $evaluation['discount'];
        }

        if ($shippingCost > 0) {
            $items[] = [
                'name' => $shippingOption['service'],
                'sku' => $deliveryMethod === 'express' ? 'SHIP-EXPRESS' : 'SHIP-STD',
                'price' => $shippingCost,
                'qty' => 1,
                'withInstallation' => $deliveryMethod === 'express',
            ];
        }

        $grossTotal = max(1, $itemsSubtotal + $shippingCost - $discountAmount);

        $validated['items'] = $items;
        $validated['total'] = $grossTotal;
        $validated['voucher_code'] = $appliedVoucher?->code;
        $validated['discount_amount'] = $discountAmount;
        $validated['shipping_cost'] = $shippingCost;
        $validated['shipping_courier'] = $shippingOption['courier'];
        $validated['shipping_service'] = $shippingOption['service'];

        $sessionCustomerId = $request->session()->get('yudindo.customer.id');
        if (is_numeric($sessionCustomerId)) {
            $validated['user_id'] = (int) $sessionCustomerId;
        }

        $order = $this->orderStore->createMidtransOrder($validated);
        if ($appliedVoucher !== null && $discountAmount > 0) {
            $appliedVoucher->increment('used_count');
        }

        $midtransOrderId = (string) ($order['midtrans_order_id'] ?? $order['id']);
        $statusUrl = route('payment.show', ['orderId' => $midtransOrderId]);
        $qrisPageUrl = route('payment.qris', ['orderId' => $midtransOrderId]);
        $payPageUrl = route('payment.pay', ['orderId' => $midtransOrderId]);
        $paymentChannel = (string) ($validated['payment_channel'] ?? 'qris');

        $midtransItems = $items;
        if ($discountAmount > 0) {
            $midtransItems[] = [
                'name' => 'Diskon Voucher '.($appliedVoucher?->code ?? 'PROMO'),
                'sku' => 'VOUCHER-DISC',
                'price' => -$discountAmount,
                'qty' => 1,
            ];
        }

        $orderPayload = [
            'midtrans_order_id' => $midtransOrderId,
            'total' => (int) $order['total'],
            'customer_name' => (string) $validated['customer_name'],
            'customer_email' => (string) $validated['customer_email'],
            'customer_phone' => (string) $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'] ?? null,
            'payment_channel' => $paymentChannel,
            'card_token_id' => $validated['card_token_id'] ?? null,
            'items' => $midtransItems,
        ];

        try {
            $charge = $this->midtrans->chargeCoreApi($orderPayload);
        } catch (Throwable $exception) {
            report($exception);

            $this->orderStore->updateMidtransPayment($midtransOrderId, [
                'payment_status' => 'failed',
                'status' => 'Dibatalkan',
            ]);

            return response()->json([
                'configured' => true,
                'message' => $exception->getMessage() ?: 'Gagal menghubungi Midtrans Core API. Pastikan izin Core API aktif pada Server Key Midtrans.',
            ], 502);
        }

        $mapped = $this->midtrans->resolveStatus($charge['transaction_status'], $charge['fraud_status']);
        $paymentPayload = [
            'core_mode' => $charge['mode'],
            'payment_channel' => $charge['channel'],
            'qris_channel' => $charge['mode'] === 'qris' ? $charge['channel'] : null,
            'qr_code_url' => $charge['qr_code_url'],
            'qr_string' => $charge['qr_string'],
            'bank' => $charge['bank'],
            'va_number' => $charge['va_number'],
            'biller_code' => $charge['biller_code'],
            'bill_key' => $charge['bill_key'],
            'redirect_url' => $charge['redirect_url'],
            'expiry_time' => $charge['expiry_time'],
            'core_response' => $charge['raw'],
        ];

        $updates = [
            'midtrans_transaction_id' => $charge['transaction_id'],
            'midtrans_payment_type' => $charge['payment_type'],
            'payment_status' => $mapped['payment_status'],
            'status' => $mapped['order_status'],
            'payment_payload' => $paymentPayload,
        ];

        if ($mapped['is_paid']) {
            $updates['paid_at'] = now();
        }

        $updatedOrder = $this->orderStore->updateMidtransPayment($midtransOrderId, $updates) ?? $order;

        if (! empty($validated['customer_email'])) {
            try {
                Mail::to((string) $validated['customer_email'])->send(new OrderConfirmationMail($updatedOrder));
            } catch (Throwable $mailException) {
                report($mailException);
            }
        }

        if ($mapped['is_paid']) {
            $paymentMode = 'paid';
            $paymentPageUrl = $statusUrl;
        } elseif ($charge['mode'] === 'credit_card' && ! empty($charge['redirect_url'])) {
            $paymentMode = 'credit_card_3ds';
            $paymentPageUrl = (string) $charge['redirect_url'];
        } elseif ($charge['mode'] === 'qris') {
            $paymentMode = 'qris_page';
            $paymentPageUrl = $qrisPageUrl;
        } else {
            $paymentMode = 'va_page';
            $paymentPageUrl = $payPageUrl;
        }

        return response()->json([
            'configured' => true,
            'api_mode' => 'core_api',
            'payment_mode' => $paymentMode,
            'order' => $updatedOrder,
            'midtrans_order_id' => $midtransOrderId,
            'payment_page_url' => $paymentPageUrl,
            'qris_page_url' => $charge['mode'] === 'qris' ? $qrisPageUrl : null,
            'qr_code_url' => $charge['qr_code_url'],
            'bank' => $charge['bank'],
            'va_number' => $charge['va_number'],
            'biller_code' => $charge['biller_code'],
            'bill_key' => $charge['bill_key'],
            'redirect_url' => $charge['redirect_url'] ?? $paymentPageUrl,
            'expiry_time' => $charge['expiry_time'],
            'status_url' => $statusUrl,
            'message' => 'Transaksi Midtrans Core API berhasil dibuat.',
        ], 201);
    }

    /**
     * Handle asynchronous payment notification webhooks from Midtrans.
     */
    public function notification(Request $request): JsonResponse
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        if (! $this->midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json([
                'message' => 'Invalid Midtrans signature.',
            ], 403);
        }

        $existingOrder = $this->orderStore->findByMidtransOrderId($orderId);
        if ($existingOrder === null) {
            return response()->json([
                'message' => 'Order tidak ditemukan.',
            ], 404);
        }

        $transactionStatus = (string) $request->input('transaction_status', 'pending');
        $fraudStatus = $request->filled('fraud_status') ? (string) $request->input('fraud_status') : null;
        $mapped = $this->midtrans->resolveStatus($transactionStatus, $fraudStatus);

        $updates = [
            'payment_status' => $mapped['payment_status'],
            'status' => $mapped['order_status'],
            'midtrans_transaction_id' => (string) $request->input('transaction_id', ''),
            'midtrans_payment_type' => (string) $request->input('payment_type', ''),
            'payment_payload' => $this->mergeQrisPayload($existingOrder, $request->all()),
        ];

        if ($mapped['is_paid'] && empty($existingOrder['paid_at'])) {
            $updates['paid_at'] = now();
        }

        $updatedOrder = $this->orderStore->updateMidtransPayment($orderId, $updates);

        if ($updatedOrder !== null && ! empty($updatedOrder['customer_email']) && $mapped['is_paid']) {
            try {
                Mail::to((string) $updatedOrder['customer_email'])->send(new OrderStatusUpdatedMail($updatedOrder));
            } catch (Throwable $mailException) {
                report($mailException);
            }
        }

        return response()->json([
            'message' => 'Notifikasi Midtrans berhasil diproses.',
            'order' => $updatedOrder,
        ]);
    }

    /**
     * Check and optionally synchronize the payment status of a Midtrans order.
     */
    public function status(string $orderId): JsonResponse
    {
        $order = $this->orderStore->findByMidtransOrderId($orderId);

        if ($order === null) {
            return response()->json([
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        $order = $this->syncStatusFromMidtrans($order);

        return response()->json([
            'order' => $order,
        ]);
    }

    /**
     * Display the dedicated e-commerce QRIS payment page for a pending order.
     */
    public function showQris(Request $request, string $orderId): View|RedirectResponse
    {
        $order = $this->orderStore->findByMidtransOrderId($orderId);

        if ($order === null) {
            abort(404);
        }

        $order = $this->syncStatusFromMidtrans($order);

        if (($order['payment_status'] ?? 'pending') === 'paid') {
            return redirect()->route('payment.show', ['orderId' => $orderId]);
        }

        $order = CustomerOrderController::enrichSingleOrder($order);
        $qris = is_array($order['qris'] ?? null) ? $order['qris'] : [];
        $corePayment = is_array($order['core_payment'] ?? null) ? $order['core_payment'] : [];
        $sessionCustomer = (array) $request->session()->get('yudindo.customer', []);

        return view('pages.payment-qris', [
            'order' => $order,
            'qris' => $qris,
            'corePayment' => $corePayment,
            'customerLoggedIn' => ! empty($sessionCustomer['email']) || $request->user() !== null,
            'midtransIsProduction' => $this->midtrans->isProduction(),
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
            'supportEmail' => config('yudindo.brand.email', 'hello@yudindoelektrik.co.id'),
            'whatsappDisplay' => config('yudindo.brand.whatsapp_display', '082115668611'),
        ]);
    }

    /**
     * Download the Midtrans QRIS PNG image cleanly as an attachment.
     */
    public function downloadQris(string $orderId): Response
    {
        $order = $this->orderStore->findByMidtransOrderId($orderId);

        if ($order === null) {
            abort(404);
        }

        $qrCodeUrl = trim((string) ($order['qris']['qr_code_url'] ?? ''));

        if ($qrCodeUrl === '') {
            abort(404);
        }

        $imageResponse = Http::connectTimeout(5)
            ->timeout(12)
            ->get($qrCodeUrl);

        if (! $imageResponse->successful()) {
            abort(502, 'Gagal mengunduh gambar QRIS dari Midtrans.');
        }

        $safeOrderId = preg_replace('/[^A-Za-z0-9_-]/', '', $orderId) ?: 'yudindo';

        return response($imageResponse->body(), 200, [
            'Content-Type' => $imageResponse->header('Content-Type') ?: 'image/png',
            'Content-Disposition' => 'attachment; filename="QRIS-'.$safeOrderId.'.png"',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    /**
     * Display the dedicated customer payment status & receipt page.
     */
    public function show(string $orderId): View
    {
        $order = $this->orderStore->findByMidtransOrderId($orderId);

        if ($order === null) {
            abort(404);
        }

        $order = CustomerOrderController::enrichSingleOrder(
            $this->syncStatusFromMidtrans($order),
        );

        return view('pages.payment-status', [
            'order' => $order,
            'customerLoggedIn' => session()->has('yudindo.customer') || auth()->check(),
            'midtransIsProduction' => $this->midtrans->isProduction(),
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
            'whatsappDisplay' => config('yudindo.brand.whatsapp_display', '082115668611'),
        ]);
    }

    /**
     * Preserve QRIS metadata keys when merging incoming status/webhook payloads.
     *
     * @param  array<string, mixed>  $order
     * @param  array<string, mixed>  $incoming
     * @return array<string, mixed>
     */
    private function mergeQrisPayload(array $order, array $incoming): array
    {
        $core = is_array($order['core_payment'] ?? null) ? $order['core_payment'] : [];
        $qris = is_array($order['qris'] ?? null) ? $order['qris'] : [];
        $merged = $incoming;

        $preserve = [
            'core_mode' => $core['mode'] ?? null,
            'payment_channel' => $core['channel'] ?? ($qris['channel'] ?? null),
            'qris_channel' => $qris['channel'] ?? null,
            'qr_code_url' => $core['qr_code_url'] ?? ($qris['qr_code_url'] ?? null),
            'qr_string' => $core['qr_string'] ?? ($qris['qr_string'] ?? null),
            'bank' => $core['bank'] ?? null,
            'va_number' => $core['va_number'] ?? null,
            'biller_code' => $core['biller_code'] ?? null,
            'bill_key' => $core['bill_key'] ?? null,
            'redirect_url' => $core['redirect_url'] ?? null,
            'expiry_time' => $core['expiry_time'] ?? ($qris['expiry_time'] ?? null),
        ];

        foreach ($preserve as $key => $value) {
            if ($value !== null && $value !== '' && empty($merged[$key])) {
                $merged[$key] = $value;
            }
        }

        return $merged;
    }

    /**
     * Synchronize pending Midtrans orders with the Midtrans Core Status API.
     *
     * @param  array<string, mixed>  $order
     * @return array<string, mixed>
     */
    private function syncStatusFromMidtrans(array $order): array
    {
        $midtransOrderId = (string) ($order['midtrans_order_id'] ?? '');
        $currentPaymentStatus = (string) ($order['payment_status'] ?? 'pending');

        if (
            $midtransOrderId === ''
            || $currentPaymentStatus === 'paid'
            || ! $this->midtrans->isConfigured()
        ) {
            return $order;
        }

        try {
            $remote = $this->midtrans->fetchTransactionStatus($midtransOrderId);
            $transactionStatus = (string) ($remote['transaction_status'] ?? '');

            if ($transactionStatus === '') {
                return $order;
            }

            $fraudStatus = isset($remote['fraud_status']) ? (string) $remote['fraud_status'] : null;
            $mapped = $this->midtrans->resolveStatus($transactionStatus, $fraudStatus);

            $updates = [
                'payment_status' => $mapped['payment_status'],
                'status' => $mapped['order_status'],
                'midtrans_transaction_id' => isset($remote['transaction_id']) ? (string) $remote['transaction_id'] : null,
                'midtrans_payment_type' => isset($remote['payment_type']) ? (string) $remote['payment_type'] : null,
                'payment_payload' => $this->mergeQrisPayload($order, $remote),
            ];

            if ($mapped['is_paid'] && empty($order['paid_at'])) {
                $updates['paid_at'] = now();
            }

            return $this->orderStore->updateMidtransPayment($midtransOrderId, $updates) ?? $order;
        } catch (Throwable) {
            return $order;
        }
    }
}
