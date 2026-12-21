<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateMidtransCheckoutRequest;
use App\Services\MidtransService;
use App\Services\WhatsappOrderStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class MidtransPaymentController extends Controller
{
    public function __construct(
        public MidtransService $midtrans,
        public WhatsappOrderStore $orderStore,
    ) {}

    /**
     * Display the dedicated AERA-style secure checkout page (requires customer login).
     */
    public function checkout(Request $request): View
    {
        $sessionCustomer = (array) $request->session()->get('yudindo.customer', []);
        $authUser = $request->user();

        $customer = [
            'name' => (string) ($sessionCustomer['name'] ?? $authUser?->name ?? ''),
            'email' => (string) ($sessionCustomer['email'] ?? $authUser?->email ?? ''),
            'phone' => (string) ($sessionCustomer['phone'] ?? $authUser?->phone ?? ''),
        ];

        return view('pages.checkout', [
            'customer' => $customer,
            'midtransClientKey' => $this->midtrans->clientKey(),
            'midtransSnapUrl' => $this->midtrans->snapScriptUrl(),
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
        $shippingCost = ($validated['delivery_method'] ?? 'standard') === 'express'
            ? max(0, (int) ($validated['shipping_cost'] ?? 50000))
            : 0;

        if ($shippingCost > 0) {
            $items[] = [
                'name' => 'Pengiriman Express & Instalasi',
                'sku' => 'SHIP-EXPRESS',
                'price' => $shippingCost,
                'qty' => 1,
                'withInstallation' => true,
            ];
        }

        $validated['items'] = $items;
        $sessionCustomerId = $request->session()->get('yudindo.customer.id');
        if (is_numeric($sessionCustomerId)) {
            $validated['user_id'] = (int) $sessionCustomerId;
        }

        $order = $this->orderStore->createMidtransOrder($validated);
        $midtransOrderId = (string) ($order['midtrans_order_id'] ?? $order['id']);
        $statusUrl = route('payment.show', ['orderId' => $midtransOrderId]);

        try {
            $snap = $this->midtrans->createSnapTransaction([
                'midtrans_order_id' => $midtransOrderId,
                'total' => (int) $order['total'],
                'customer_name' => (string) $validated['customer_name'],
                'customer_email' => (string) $validated['customer_email'],
                'customer_phone' => (string) $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'] ?? null,
                'payment_channel' => $validated['payment_channel'] ?? 'all',
                'items' => $items,
                'finish_url' => $statusUrl,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            $this->orderStore->updateMidtransPayment($midtransOrderId, [
                'payment_status' => 'failed',
                'status' => 'Dibatalkan',
            ]);

            return response()->json([
                'configured' => true,
                'message' => 'Gagal menghubungi Midtrans Payment Gateway. Pastikan kredensial Midtrans valid dan coba lagi.',
            ], 502);
        }

        $updatedOrder = $this->orderStore->updateMidtransPayment($midtransOrderId, [
            'snap_token' => $snap['token'],
            'snap_redirect_url' => $snap['redirect_url'],
            'payment_status' => 'pending',
            'status' => 'Menunggu Pembayaran',
        ]) ?? $order;

        return response()->json([
            'configured' => true,
            'order' => $updatedOrder,
            'midtrans_order_id' => $midtransOrderId,
            'snap_token' => $snap['token'],
            'redirect_url' => $snap['redirect_url'],
            'client_key' => $this->midtrans->clientKey(),
            'snap_url' => $this->midtrans->snapScriptUrl(),
            'status_url' => $statusUrl,
            'message' => 'Transaksi Midtrans berhasil dibuat.',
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
            'payment_payload' => $request->all(),
        ];

        if ($mapped['is_paid'] && empty($existingOrder['paid_at'])) {
            $updates['paid_at'] = now();
        }

        $updatedOrder = $this->orderStore->updateMidtransPayment($orderId, $updates);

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
     * Display the dedicated customer payment status & receipt page.
     */
    public function show(string $orderId): View
    {
        $order = $this->orderStore->findByMidtransOrderId($orderId);

        if ($order === null) {
            abort(404);
        }

        $order = $this->syncStatusFromMidtrans($order);

        return view('pages.payment-status', [
            'order' => $order,
            'midtransClientKey' => $this->midtrans->clientKey(),
            'midtransSnapUrl' => $this->midtrans->snapScriptUrl(),
            'midtransConfigured' => $this->midtrans->isConfigured(),
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
        ]);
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
                'payment_payload' => $remote,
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
