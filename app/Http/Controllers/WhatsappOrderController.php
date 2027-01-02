<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWhatsappOrderRequest;
use App\Http\Requests\UpdateWhatsappOrderStatusRequest;
use App\Mail\OrderConfirmationMail;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\AuditLog;
use App\Models\Voucher;
use App\Services\ShippingCalculator;
use App\Services\WhatsappOrderStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Throwable;

class WhatsappOrderController extends Controller
{
    public function __construct(
        public WhatsappOrderStore $orderStore,
        public ShippingCalculator $shippingCalculator,
    ) {}

    /**
     * Record a newly initiated WhatsApp checkout order from the storefront.
     */
    public function store(StoreWhatsappOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $items = array_values($validated['items']);
        $itemsSubtotal = array_reduce(
            $items,
            fn (int $carry, array $item): int => $carry + (max(0, (int) ($item['price'] ?? 0)) * max(1, (int) ($item['qty'] ?? 1))),
            0,
        );

        $shippingOption = $this->shippingCalculator->resolveOption(
            $validated['province'] ?? null,
            $validated['city'] ?? null,
            $validated['delivery_method'] ?? 'standard',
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

        $shippingCost = isset($validated['province']) && trim((string) $validated['province']) !== ''
            ? $shippingOption['cost']
            : 0;

        if ($appliedVoucher !== null || $shippingCost > 0) {
            $validated['total'] = max(0, $itemsSubtotal + $shippingCost - $discountAmount);
        }

        $validated['voucher_code'] = $appliedVoucher?->code;
        $validated['discount_amount'] = $discountAmount;
        $validated['shipping_cost'] = $shippingCost;
        $validated['shipping_courier'] = $shippingOption['courier'];
        $validated['shipping_service'] = $shippingOption['service'];

        $sessionCustomer = (array) $request->session()->get('yudindo.customer', []);
        if (empty($validated['customer_email']) && ! empty($sessionCustomer['email'])) {
            $validated['customer_email'] = (string) $sessionCustomer['email'];
        }
        if (empty($validated['user_id']) && is_numeric($sessionCustomer['id'] ?? null)) {
            $validated['user_id'] = (int) $sessionCustomer['id'];
        }

        $order = $this->orderStore->create($validated);

        if ($appliedVoucher !== null && $discountAmount > 0) {
            $appliedVoucher->increment('used_count');
        }

        if (! empty($order['customer_email'])) {
            try {
                Mail::to((string) $order['customer_email'])->send(new OrderConfirmationMail($order));
            } catch (Throwable $mailException) {
                report($mailException);
            }
        }

        return response()->json([
            'order' => $order,
            'message' => 'Pesanan berhasil dicatat dan menunggu ACC admin.',
        ], 201);
    }

    /**
     * Update the approval, fulfillment status, courier, or tracking number of an order.
     */
    public function updateStatus(UpdateWhatsappOrderStatusRequest $request, string $orderId): JsonResponse
    {
        $validated = $request->validated();
        $updated = $this->orderStore->updateStatus(
            $orderId,
            (string) $validated['status'],
            array_key_exists('shipping_courier', $validated) ? (string) ($validated['shipping_courier'] ?? '') : null,
            array_key_exists('tracking_number', $validated) ? (string) ($validated['tracking_number'] ?? '') : null,
        );

        if ($updated === null) {
            return response()->json([
                'message' => 'Pesanan WhatsApp tidak ditemukan.',
            ], 404);
        }

        if (! empty($updated['customer_email'])) {
            try {
                Mail::to((string) $updated['customer_email'])->send(new OrderStatusUpdatedMail($updated));
            } catch (Throwable $mailException) {
                report($mailException);
            }
        }

        AuditLog::record(
            $request,
            'order.status_updated',
            "Mengubah status pesanan {$orderId} menjadi \"{$validated['status']}\"".(isset($validated['tracking_number']) && trim((string) $validated['tracking_number']) !== '' ? ' (Resi: '.trim((string) $validated['tracking_number']).')' : '.'),
            'Pesanan',
            $orderId,
            ['status' => $validated['status']],
        );

        return response()->json([
            'order' => $updated,
            'message' => 'Status pesanan berhasil diperbarui.',
        ]);
    }

    /**
     * Delete a recorded WhatsApp order from the admin store.
     */
    public function destroy(string $orderId): JsonResponse
    {
        $deleted = $this->orderStore->delete($orderId);

        if (! $deleted) {
            return response()->json([
                'message' => 'Pesanan WhatsApp tidak ditemukan.',
            ], 404);
        }

        AuditLog::record(
            request(),
            'order.deleted',
            "Menghapus data pesanan {$orderId} dari sistem.",
            'Pesanan',
            $orderId,
        );

        return response()->json([
            'message' => 'Pesanan WhatsApp berhasil dihapus.',
        ]);
    }
}
