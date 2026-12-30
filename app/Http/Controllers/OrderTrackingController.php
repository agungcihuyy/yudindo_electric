<?php

namespace App\Http\Controllers;

use App\Services\WhatsappOrderStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderTrackingController extends Controller
{
    public function __construct(
        public WhatsappOrderStore $orderStore,
    ) {}

    /**
     * Display the public order tracking page (no login required).
     */
    public function index(Request $request): View
    {
        $orderIdInput = trim((string) $request->query('order_id', ''));
        $contactInput = trim((string) $request->query('contact', ''));

        if ($orderIdInput !== '' && $contactInput !== '') {
            return $this->resolveTrackingView($request, $orderIdInput, $contactInput);
        }

        return view('pages.order-track', [
            'order' => null,
            'errorMessage' => null,
            'orderIdInput' => $orderIdInput,
            'contactInput' => $contactInput,
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
        ]);
    }

    /**
     * Look up an order by Order ID and email or phone number without requiring login.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'order_id' => ['required', 'string', 'min:3', 'max:80'],
            'contact' => ['required', 'string', 'min:4', 'max:150'],
        ], [
            'order_id.required' => 'Masukkan Order ID atau kode pesanan Anda.',
            'contact.required' => 'Masukkan email atau nomor HP yang digunakan saat memesan.',
            'contact.min' => 'Masukkan email atau minimal 4 digit terakhir nomor HP Anda.',
        ]);

        return $this->resolveTrackingView(
            $request,
            trim((string) $validated['order_id']),
            trim((string) $validated['contact']),
        );
    }

    /**
     * Render a clean print-ready invoice / receipt for a verified order.
     */
    public function invoice(Request $request, string $orderId): View
    {
        $order = $this->findOrderFlexible($orderId);

        if ($order === null) {
            abort(404);
        }

        if (! $this->canAccessInvoice($request, $order, $orderId)) {
            abort(403);
        }

        if (! $this->isOrderPaid($order)) {
            abort(403, 'Invoice hanya tersedia untuk pesanan dengan pembayaran yang berhasil.');
        }

        $order = CustomerOrderController::enrichSingleOrder($order);

        return view('pages.order-invoice', [
            'order' => $order,
            'brand' => config('yudindo.brand', []),
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
            'whatsappDisplay' => config('yudindo.brand.whatsapp_display', '082115668611'),
        ]);
    }

    private function resolveTrackingView(Request $request, string $orderIdInput, string $contactInput): View
    {
        $order = $this->findOrderFlexible($orderIdInput);

        if ($order === null || ! $this->contactMatchesOrder($order, $contactInput)) {
            return view('pages.order-track', [
                'order' => null,
                'errorMessage' => 'Pesanan tidak ditemukan atau email/nomor HP tidak cocok dengan data pesanan tersebut.',
                'orderIdInput' => $orderIdInput,
                'contactInput' => $contactInput,
                'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
            ]);
        }

        $order = CustomerOrderController::enrichSingleOrder($order);
        $this->rememberTrackedOrder($request, $order);

        return view('pages.order-track', [
            'order' => $order,
            'invoiceEligible' => $this->isOrderPaid($order),
            'errorMessage' => null,
            'orderIdInput' => $orderIdInput,
            'contactInput' => $contactInput,
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
        ]);
    }

    /**
     * Determine whether an order has a confirmed/successful payment eligible for an official invoice.
     *
     * @param  array<string, mixed>  $order
     */
    private function isOrderPaid(array $order): bool
    {
        $pay = strtolower(trim((string) ($order['payment_status'] ?? '')));
        $status = trim((string) ($order['status'] ?? ''));

        if (in_array($pay, ['cancelled', 'expired', 'failed', 'refunded', 'pending'], true)) {
            return false;
        }

        if (in_array($status, ['Dibatalkan', 'Ditolak', 'Menunggu ACC', 'Menunggu Pembayaran'], true)) {
            return false;
        }

        if ($pay === 'paid') {
            return true;
        }

        return in_array($status, ['Lunas (Midtrans)', 'Diterima', 'Proses Instalasi', 'Diproses', 'Dikirim', 'Terkirim', 'Selesai'], true);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findOrderFlexible(string $rawOrderId): ?array
    {
        $cleaned = trim($rawOrderId);
        if ($cleaned === '') {
            return null;
        }

        $candidates = array_values(array_unique([
            $cleaned,
            strtoupper($cleaned),
            ltrim($cleaned, '#'),
            strtoupper(ltrim($cleaned, '#')),
        ]));

        foreach ($candidates as $candidate) {
            $found = $this->orderStore->findByMidtransOrderId($candidate);
            if ($found !== null) {
                return $found;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $order
     */
    private function contactMatchesOrder(array $order, string $contactInput): bool
    {
        $input = trim($contactInput);
        if ($input === '') {
            return false;
        }

        $orderEmail = Str::lower(trim((string) ($order['customer_email'] ?? '')));
        if ($orderEmail !== '' && Str::lower($input) === $orderEmail) {
            return true;
        }

        $inputDigits = $this->normalizePhoneDigits($input);
        $orderDigits = $this->normalizePhoneDigits((string) ($order['customer_phone'] ?? ''));

        if ($inputDigits !== '' && $orderDigits !== '') {
            if ($inputDigits === $orderDigits) {
                return true;
            }

            if (strlen($inputDigits) >= 4 && str_ends_with($orderDigits, $inputDigits)) {
                return true;
            }
        }

        return false;
    }

    private function normalizePhoneDigits(string $value): string
    {
        $digits = preg_replace('/\D+/', '', $value) ?? '';
        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }

    /**
     * @param  array<string, mixed>  $order
     */
    private function rememberTrackedOrder(Request $request, array $order): void
    {
        $tracked = (array) $request->session()->get('yudindo.tracked_orders', []);

        foreach ([$order['midtrans_order_id'] ?? null, $order['id'] ?? null] as $key) {
            if (is_string($key) && trim($key) !== '') {
                $normalized = strtoupper(ltrim(trim($key), '#'));
                if (! in_array($normalized, $tracked, true)) {
                    $tracked[] = $normalized;
                }
            }
        }

        $request->session()->put('yudindo.tracked_orders', array_slice($tracked, -20));
    }

    /**
     * @param  array<string, mixed>  $order
     */
    private function canAccessInvoice(Request $request, array $order, string $requestedOrderId): bool
    {
        if ($request->session()->has('yudindo.admin')) {
            return true;
        }

        $customerSession = $request->session()->get('yudindo.customer');
        $authUser = $request->user();
        $userId = is_array($customerSession) && isset($customerSession['id'])
            ? (int) $customerSession['id']
            : ($authUser?->id !== null ? (int) $authUser->id : null);
        $email = is_array($customerSession) && ! empty($customerSession['email'])
            ? (string) $customerSession['email']
            : ($authUser?->email !== null ? (string) $authUser->email : null);

        if (($userId !== null || $email !== null) && $this->orderStore->orderBelongsToCustomer($order, $userId, $email)) {
            return true;
        }

        $tracked = (array) $request->session()->get('yudindo.tracked_orders', []);
        $orderKeys = array_filter([
            is_string($order['midtrans_order_id'] ?? null) ? strtoupper(ltrim($order['midtrans_order_id'], '#')) : null,
            is_string($order['id'] ?? null) ? strtoupper(ltrim($order['id'], '#')) : null,
        ]);

        foreach ($orderKeys as $key) {
            if (in_array($key, $tracked, true)) {
                return true;
            }
        }

        $midtransId = (string) ($order['midtrans_order_id'] ?? '');
        if ($midtransId !== '' && hash_equals($midtransId, trim($requestedOrderId))) {
            return true;
        }

        return false;
    }
}
