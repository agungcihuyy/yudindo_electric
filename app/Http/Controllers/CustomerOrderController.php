<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use App\Services\WhatsappOrderStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    public function __construct(
        public WhatsappOrderStore $orderStore,
        public MidtransService $midtrans,
    ) {}

    /**
     * Display the authenticated customer's order history grouped by payment/fulfillment status.
     */
    public function index(Request $request): View
    {
        $customer = $this->resolveCustomer($request);
        $orders = $this->orderStore->forCustomer($customer['id'], $customer['email']);

        return view('pages.customer-orders', [
            'customer' => $customer,
            'orders' => $orders,
            'midtransClientKey' => $this->midtrans->clientKey(),
            'midtransSnapUrl' => $this->midtrans->snapScriptUrl(),
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
        ]);
    }

    /**
     * Cancel an unpaid order owned by the authenticated customer.
     */
    public function cancel(Request $request, string $orderId): JsonResponse|RedirectResponse
    {
        $customer = $this->resolveCustomer($request);
        $order = $this->orderStore->findByMidtransOrderId($orderId);

        if ($order === null) {
            return $this->respondError($request, 'Pesanan tidak ditemukan.', 404);
        }

        if (! $this->orderStore->orderBelongsToCustomer($order, $customer['id'], $customer['email'])) {
            return $this->respondError($request, 'Anda tidak memiliki akses untuk membatalkan pesanan ini.', 403);
        }

        $paymentStatus = (string) ($order['payment_status'] ?? 'unpaid');
        $orderStatus = (string) ($order['status'] ?? '');

        $isCancellable = in_array($paymentStatus, ['pending', 'unpaid'], true)
            && ! in_array($orderStatus, ['Lunas (Midtrans)', 'Diterima', 'Proses Instalasi', 'Terkirim', 'Dibatalkan', 'Ditolak'], true);

        if (! $isCancellable) {
            return $this->respondError(
                $request,
                'Pesanan yang sudah dibayar, diproses, atau sudah dibatalkan tidak dapat dibatalkan lagi.',
                422,
            );
        }

        $midtransOrderId = (string) ($order['midtrans_order_id'] ?? '');
        if ($midtransOrderId !== '' && $this->midtrans->isConfigured()) {
            $this->midtrans->cancelTransaction($midtransOrderId);
        }

        $lookupId = $midtransOrderId !== '' ? $midtransOrderId : (string) ($order['id'] ?? $orderId);
        $updated = $this->orderStore->updateMidtransPayment($lookupId, [
            'payment_status' => 'cancelled',
            'status' => 'Dibatalkan',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesanan berhasil dibatalkan.',
                'order' => $updated,
            ]);
        }

        return redirect()
            ->route('customer.orders.index')
            ->with('status', 'Pesanan berhasil dibatalkan.');
    }

    /**
     * @return array{id: ?int, name: string, email: string, phone: ?string}
     */
    private function resolveCustomer(Request $request): array
    {
        $session = (array) $request->session()->get('yudindo.customer', []);
        $user = $request->user();

        $rawId = $session['id'] ?? $user?->id;

        return [
            'id' => is_numeric($rawId) ? (int) $rawId : null,
            'name' => (string) ($session['name'] ?? $user?->name ?? 'Pelanggan'),
            'email' => (string) ($session['email'] ?? $user?->email ?? ''),
            'phone' => isset($session['phone']) ? (string) $session['phone'] : ($user?->phone ? (string) $user->phone : null),
        ];
    }

    private function respondError(Request $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return redirect()
            ->route('customer.orders.index')
            ->withErrors(['order' => $message]);
    }
}
