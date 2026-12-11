<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWhatsappOrderRequest;
use App\Http\Requests\UpdateWhatsappOrderStatusRequest;
use App\Services\WhatsappOrderStore;
use Illuminate\Http\JsonResponse;

class WhatsappOrderController extends Controller
{
    public function __construct(public WhatsappOrderStore $orderStore) {}

    /**
     * Record a newly initiated WhatsApp checkout order from the storefront.
     */
    public function store(StoreWhatsappOrderRequest $request): JsonResponse
    {
        $order = $this->orderStore->create($request->validated());

        return response()->json([
            'order' => $order,
            'message' => 'Pesanan berhasil dicatat dan menunggu ACC admin.',
        ], 201);
    }

    /**
     * Update the approval or fulfillment status of a WhatsApp order.
     */
    public function updateStatus(UpdateWhatsappOrderStatusRequest $request, string $orderId): JsonResponse
    {
        $updated = $this->orderStore->updateStatus(
            $orderId,
            (string) $request->validated('status')
        );

        if ($updated === null) {
            return response()->json([
                'message' => 'Pesanan WhatsApp tidak ditemukan.',
            ], 404);
        }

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

        return response()->json([
            'message' => 'Pesanan WhatsApp berhasil dihapus.',
        ]);
    }
}
