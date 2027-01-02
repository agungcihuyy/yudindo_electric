<?php

namespace App\Services;

use App\Models\Product;
use App\Models\WhatsappOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class WhatsappOrderStore
{
    private const FILE_PATH = 'whatsapp_orders.json';

    /**
     * Retrieve all recorded WhatsApp checkout orders, newest first.
     *
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        if ($this->useDatabase()) {
            return WhatsappOrder::query()
                ->with('items')
                ->latest()
                ->limit(100)
                ->get()
                ->map(fn (WhatsappOrder $order): array => $order->toDashboardArray())
                ->values()
                ->all();
        }

        return $this->allFromFile();
    }

    /**
     * Record a newly initiated WhatsApp checkout order.
     *
     * @param  array{
     *     items: list<array{name: string, sku?: ?string, price: int, qty: int, withInstallation?: bool}>,
     *     total: int,
     *     customer?: ?string,
     *     source?: ?string
     * }  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        $items = array_values($payload['items']);
        $totalQty = array_reduce($items, fn (int $carry, array $item): int => $carry + (int) ($item['qty'] ?? 1), 0);

        $firstItem = $items[0]['name'] ?? 'Pesanan Elektronik';
        $productSummary = count($items) > 1
            ? sprintf('%s (+%d item lainnya)', $firstItem, count($items) - 1)
            : sprintf('%s x%d', $firstItem, (int) ($items[0]['qty'] ?? 1));

        $hasInstallation = count(array_filter($items, fn (array $item): bool => ! empty($item['withInstallation']))) > 0;
        $total = (int) $payload['total'];
        $customerName = trim((string) ($payload['customer'] ?? '')) !== ''
            ? trim((string) $payload['customer'])
            : 'Pelanggan WhatsApp';
        $orderCode = '#WA-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        if ($this->useDatabase()) {
            $order = DB::transaction(function () use (
                $orderCode,
                $customerName,
                $productSummary,
                $totalQty,
                $total,
                $hasInstallation,
                $payload,
                $items
            ): WhatsappOrder {
                $attributes = [
                    'order_code' => $orderCode,
                    'user_id' => $payload['user_id'] ?? Auth::id(),
                    'customer_name' => $customerName,
                    'product_summary' => $productSummary,
                    'total_qty' => $totalQty,
                    'total_amount' => $total,
                    'priority' => $total >= 5000000 ? 'Tinggi' : 'Sedang',
                    'pic' => $hasInstallation ? 'Tim Instalasi WA' : 'Admin WhatsApp',
                    'status' => 'Menunggu ACC',
                    'source' => $payload['source'] ?? 'whatsapp_checkout',
                    'with_installation' => $hasInstallation,
                    'deadline_label' => 'Hari Ini',
                ];

                if (! empty($payload['customer_phone'])) {
                    $attributes['customer_phone'] = trim((string) $payload['customer_phone']);
                }
                if ($this->hasMidtransColumns()) {
                    if (! empty($payload['customer_email'])) {
                        $attributes['customer_email'] = trim((string) $payload['customer_email']);
                    }
                    if (! empty($payload['shipping_address'])) {
                        $attributes['shipping_address'] = trim((string) $payload['shipping_address']);
                    }
                }
                if ($this->hasEcommerceColumns()) {
                    $attributes['voucher_code'] = isset($payload['voucher_code']) && trim((string) $payload['voucher_code']) !== ''
                        ? strtoupper(trim((string) $payload['voucher_code']))
                        : null;
                    $attributes['discount_amount'] = max(0, (int) ($payload['discount_amount'] ?? 0));
                    $attributes['shipping_cost'] = max(0, (int) ($payload['shipping_cost'] ?? 0));
                    $attributes['shipping_courier'] = $payload['shipping_courier'] ?? null;
                    $attributes['shipping_service'] = $payload['shipping_service'] ?? null;
                    $attributes['tracking_number'] = $payload['tracking_number'] ?? null;
                }

                $order = WhatsappOrder::query()->create($attributes);

                $skus = array_values(array_filter(array_map(
                    fn (array $item): ?string => isset($item['sku']) && $item['sku'] !== '' ? (string) $item['sku'] : null,
                    $items,
                )));

                $productIdsBySku = ($skus !== [] && Schema::hasTable('products'))
                    ? Product::query()->whereIn('sku', $skus)->pluck('id', 'sku')->all()
                    : [];

                foreach ($items as $item) {
                    $sku = isset($item['sku']) ? (string) $item['sku'] : null;

                    $order->items()->create([
                        'product_id' => $sku !== null ? ($productIdsBySku[$sku] ?? null) : null,
                        'product_name' => (string) $item['name'],
                        'sku' => $sku,
                        'price' => (int) $item['price'],
                        'qty' => (int) $item['qty'],
                        'with_installation' => ! empty($item['withInstallation']),
                    ]);
                }

                return $order->load('items');
            });

            return $order->toDashboardArray();
        }

        $orders = $this->allFromFile();
        $now = now('Asia/Makassar');

        $order = [
            'id' => $orderCode,
            'product' => $productSummary,
            'items' => $items,
            'total_qty' => $totalQty,
            'customer' => $customerName,
            'total' => $total,
            'priority' => $total >= 5000000 ? 'Tinggi' : 'Sedang',
            'pic' => $hasInstallation ? 'Tim Instalasi WA' : 'Admin WhatsApp',
            'status' => 'Menunggu ACC',
            'source' => $payload['source'] ?? 'whatsapp_checkout',
            'with_installation' => $hasInstallation,
            'date' => $now->format('d M Y'),
            'time' => $now->format('H:i').' WITA',
            'deadline' => 'Hari Ini',
            'created_at' => $now->toIso8601String(),
            'reviewed_at' => null,
            'is_whatsapp_order' => true,
        ];

        array_unshift($orders, $order);
        $this->saveToFile(array_slice($orders, 0, 100));

        return $order;
    }

    /**
     * Record a newly initiated Midtrans online payment order.
     *
     * @param  array{
     *     items: list<array{name: string, sku?: ?string, price: int, qty: int, withInstallation?: bool}>,
     *     customer_name: string,
     *     customer_email: string,
     *     customer_phone: string,
     *     shipping_address?: ?string,
     *     source?: ?string
     * }  $payload
     * @return array<string, mixed>
     */
    public function createMidtransOrder(array $payload): array
    {
        $items = array_values($payload['items']);
        $totalQty = array_reduce($items, fn (int $carry, array $item): int => $carry + max(1, (int) ($item['qty'] ?? 1)), 0);
        $discountAmount = max(0, (int) ($payload['discount_amount'] ?? 0));
        $shippingCost = max(0, (int) ($payload['shipping_cost'] ?? 0));
        $itemsSubtotal = array_reduce(
            $items,
            fn (int $carry, array $item): int => $carry + (max(1, (int) ($item['price'] ?? 0)) * max(1, (int) ($item['qty'] ?? 1))),
            0,
        );
        $total = isset($payload['total'])
            ? max(1, (int) $payload['total'])
            : max(1, $itemsSubtotal - $discountAmount);

        $firstItem = $items[0]['name'] ?? 'Pesanan Elektronik';
        $productSummary = count($items) > 1
            ? sprintf('%s (+%d item lainnya)', $firstItem, count($items) - 1)
            : sprintf('%s x%d', $firstItem, max(1, (int) ($items[0]['qty'] ?? 1)));

        $hasInstallation = count(array_filter($items, fn (array $item): bool => ! empty($item['withInstallation']))) > 0;
        $customerName = trim($payload['customer_name']);
        $customerEmail = trim($payload['customer_email']);
        $customerPhone = trim($payload['customer_phone']);
        $shippingAddress = isset($payload['shipping_address']) ? trim((string) $payload['shipping_address']) : null;

        $suffix = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $orderCode = '#MT-'.$suffix;
        $midtransOrderId = 'YUD-'.now()->format('YmdHis').'-'.$suffix;

        if ($this->useDatabase()) {
            $order = DB::transaction(function () use (
                $orderCode,
                $midtransOrderId,
                $customerName,
                $customerEmail,
                $customerPhone,
                $shippingAddress,
                $productSummary,
                $totalQty,
                $total,
                $hasInstallation,
                $payload,
                $items
            ): WhatsappOrder {
                $attributes = [
                    'order_code' => $orderCode,
                    'user_id' => $payload['user_id'] ?? Auth::id(),
                    'customer_name' => $customerName,
                    'customer_phone' => $customerPhone,
                    'product_summary' => $productSummary,
                    'total_qty' => $totalQty,
                    'total_amount' => $total,
                    'priority' => $total >= 5000000 ? 'Tinggi' : 'Sedang',
                    'pic' => $hasInstallation ? 'Tim Instalasi + Midtrans' : 'Midtrans Gateway',
                    'status' => 'Menunggu Pembayaran',
                    'source' => $payload['source'] ?? 'midtrans_checkout',
                    'with_installation' => $hasInstallation,
                    'deadline_label' => 'Hari Ini',
                ];

                if ($this->hasMidtransColumns()) {
                    $attributes['customer_email'] = $customerEmail;
                    $attributes['shipping_address'] = $shippingAddress !== '' ? $shippingAddress : null;
                    $attributes['payment_method'] = 'midtrans';
                    $attributes['payment_status'] = 'pending';
                    $attributes['midtrans_order_id'] = $midtransOrderId;
                }

                if ($this->hasEcommerceColumns()) {
                    $attributes['voucher_code'] = isset($payload['voucher_code']) && trim((string) $payload['voucher_code']) !== ''
                        ? strtoupper(trim((string) $payload['voucher_code']))
                        : null;
                    $attributes['discount_amount'] = max(0, (int) ($payload['discount_amount'] ?? 0));
                    $attributes['shipping_cost'] = max(0, (int) ($payload['shipping_cost'] ?? 0));
                    $attributes['shipping_courier'] = $payload['shipping_courier'] ?? null;
                    $attributes['shipping_service'] = $payload['shipping_service'] ?? null;
                }

                $order = WhatsappOrder::query()->create($attributes);

                $skus = array_values(array_filter(array_map(
                    fn (array $item): ?string => isset($item['sku']) && $item['sku'] !== '' ? (string) $item['sku'] : null,
                    $items,
                )));

                $productIdsBySku = ($skus !== [] && Schema::hasTable('products'))
                    ? Product::query()->whereIn('sku', $skus)->pluck('id', 'sku')->all()
                    : [];

                foreach ($items as $item) {
                    $sku = isset($item['sku']) ? (string) $item['sku'] : null;

                    $order->items()->create([
                        'product_id' => $sku !== null ? ($productIdsBySku[$sku] ?? null) : null,
                        'product_name' => (string) $item['name'],
                        'sku' => $sku,
                        'price' => max(1, (int) $item['price']),
                        'qty' => max(1, (int) $item['qty']),
                        'with_installation' => ! empty($item['withInstallation']),
                    ]);
                }

                return $order->load('items');
            });

            $data = $order->toDashboardArray();
            $data['midtrans_order_id'] = $data['midtrans_order_id'] ?? $midtransOrderId;

            return $data;
        }

        $orders = $this->allFromFile();
        $now = now('Asia/Makassar');

        $order = [
            'id' => $orderCode,
            'midtrans_order_id' => $midtransOrderId,
            'product' => $productSummary,
            'items' => $items,
            'total_qty' => $totalQty,
            'customer' => $customerName,
            'customer_phone' => $customerPhone,
            'customer_email' => $customerEmail,
            'shipping_address' => $shippingAddress,
            'total' => $total,
            'priority' => $total >= 5000000 ? 'Tinggi' : 'Sedang',
            'pic' => $hasInstallation ? 'Tim Instalasi + Midtrans' : 'Midtrans Gateway',
            'status' => 'Menunggu Pembayaran',
            'source' => $payload['source'] ?? 'midtrans_checkout',
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'midtrans_transaction_id' => null,
            'midtrans_payment_type' => null,
            'snap_token' => null,
            'snap_redirect_url' => null,
            'paid_at' => null,
            'with_installation' => $hasInstallation,
            'date' => $now->format('d M Y'),
            'time' => $now->format('H:i').' WITA',
            'deadline' => 'Hari Ini',
            'created_at' => $now->toIso8601String(),
            'reviewed_at' => null,
            'is_whatsapp_order' => true,
            'is_midtrans_order' => true,
        ];

        array_unshift($orders, $order);
        $this->saveToFile(array_slice($orders, 0, 100));

        return $order;
    }

    /**
     * Retrieve all orders belonging to a specific customer (by user ID or email), newest first.
     *
     * @return list<array<string, mixed>>
     */
    public function forCustomer(?int $userId, ?string $email): array
    {
        $normalizedEmail = $email !== null ? strtolower(trim($email)) : '';

        if ($userId === null && $normalizedEmail === '') {
            return [];
        }

        if ($this->useDatabase()) {
            $query = WhatsappOrder::query()
                ->with('items')
                ->latest()
                ->limit(100);

            $query->where(function ($builder) use ($userId, $normalizedEmail): void {
                if ($userId !== null) {
                    $builder->where('user_id', $userId);
                }

                if ($normalizedEmail !== '' && $this->hasMidtransColumns()) {
                    if ($userId !== null) {
                        $builder->orWhereRaw('LOWER(customer_email) = ?', [$normalizedEmail]);
                    } else {
                        $builder->whereRaw('LOWER(customer_email) = ?', [$normalizedEmail]);
                    }
                }
            });

            return $query->get()
                ->map(fn (WhatsappOrder $order): array => $order->toDashboardArray())
                ->values()
                ->all();
        }

        return array_values(array_filter(
            $this->allFromFile(),
            function (array $order) use ($normalizedEmail): bool {
                $orderEmail = strtolower(trim((string) ($order['customer_email'] ?? '')));

                return $normalizedEmail !== '' && $orderEmail === $normalizedEmail;
            },
        ));
    }

    /**
     * Check whether an order belongs to the given authenticated customer.
     *
     * @param  array<string, mixed>  $order
     */
    public function orderBelongsToCustomer(array $order, ?int $userId, ?string $email): bool
    {
        $normalizedEmail = $email !== null ? strtolower(trim($email)) : '';
        $orderEmail = strtolower(trim((string) ($order['customer_email'] ?? '')));

        if ($normalizedEmail !== '' && $orderEmail !== '' && $orderEmail === $normalizedEmail) {
            return true;
        }

        if ($userId !== null && $this->useDatabase()) {
            $orderCode = (string) ($order['id'] ?? '');
            $midtransId = (string) ($order['midtrans_order_id'] ?? '');

            $query = WhatsappOrder::query()->where('user_id', $userId);

            if ($midtransId !== '' && $this->hasMidtransColumns()) {
                $query->where(function ($builder) use ($midtransId, $orderCode): void {
                    $builder->where('midtrans_order_id', $midtransId)
                        ->orWhere('order_code', $orderCode);
                });
            } else {
                $query->where('order_code', $orderCode);
            }

            return $query->exists();
        }

        return false;
    }

    /**
     * Find a Midtrans order by its Midtrans order ID or internal order code.
     *
     * @return array<string, mixed>|null
     */
    public function findByMidtransOrderId(string $midtransOrderId): ?array
    {
        $normalizedCode = str_starts_with($midtransOrderId, '#') ? $midtransOrderId : '#'.$midtransOrderId;

        if ($this->useDatabase()) {
            $query = WhatsappOrder::query()->with('items');

            if ($this->hasMidtransColumns()) {
                $query->where('midtrans_order_id', $midtransOrderId)
                    ->orWhere('order_code', $normalizedCode);
            } else {
                $query->where('order_code', $normalizedCode);
            }

            $order = $query->first();

            return $order?->toDashboardArray();
        }

        foreach ($this->allFromFile() as $order) {
            if (
                ($order['midtrans_order_id'] ?? null) === $midtransOrderId
                || ($order['id'] ?? null) === $normalizedCode
            ) {
                return $order;
            }
        }

        return null;
    }

    /**
     * Update Midtrans payment details and status for an existing order.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>|null
     */
    public function updateMidtransPayment(string $midtransOrderId, array $attributes): ?array
    {
        $normalizedCode = str_starts_with($midtransOrderId, '#') ? $midtransOrderId : '#'.$midtransOrderId;

        if ($this->useDatabase()) {
            $query = WhatsappOrder::query()->with('items');

            if ($this->hasMidtransColumns()) {
                $query->where('midtrans_order_id', $midtransOrderId)
                    ->orWhere('order_code', $normalizedCode);
            } else {
                $query->where('order_code', $normalizedCode);
            }

            $order = $query->first();

            if ($order === null) {
                return null;
            }

            $updates = [];

            if (array_key_exists('status', $attributes)) {
                $updates['status'] = $attributes['status'];
            }

            if ($this->hasMidtransColumns()) {
                foreach ([
                    'payment_status',
                    'midtrans_transaction_id',
                    'midtrans_payment_type',
                    'snap_token',
                    'snap_redirect_url',
                    'paid_at',
                    'payment_payload',
                ] as $field) {
                    if (array_key_exists($field, $attributes)) {
                        $updates[$field] = $attributes[$field];
                    }
                }
            }

            if ($updates !== []) {
                $order->forceFill($updates)->save();
            }

            if (($updates['payment_status'] ?? null) === 'paid') {
                $this->deductStockForOrderModel($order);
            }

            return $order->fresh(['items'])->toDashboardArray();
        }

        $orders = $this->allFromFile();
        $updated = null;

        foreach ($orders as $index => $order) {
            if (
                ($order['midtrans_order_id'] ?? null) === $midtransOrderId
                || ($order['id'] ?? null) === $normalizedCode
            ) {
                foreach ([
                    'status',
                    'payment_status',
                    'midtrans_transaction_id',
                    'midtrans_payment_type',
                    'snap_token',
                    'snap_redirect_url',
                    'paid_at',
                    'payment_payload',
                ] as $field) {
                    if (array_key_exists($field, $attributes)) {
                        $value = $attributes[$field];
                        $orders[$index][$field] = $value instanceof \DateTimeInterface
                            ? $value->format(\DateTimeInterface::ATOM)
                            : $value;
                    }
                }

                $payload = is_array($orders[$index]['payment_payload'] ?? null)
                    ? $orders[$index]['payment_payload']
                    : [];

                if (
                    ! empty($payload['core_mode'])
                    || ! empty($payload['qr_code_url'])
                    || ! empty($payload['va_number'])
                    || ! empty($payload['bill_key'])
                ) {
                    $orders[$index]['core_payment'] = [
                        'mode' => (string) ($payload['core_mode'] ?? (! empty($payload['qr_code_url']) ? 'qris' : (! empty($payload['bill_key']) ? 'echannel' : 'va'))),
                        'channel' => (string) ($payload['qris_channel'] ?? $payload['payment_channel'] ?? 'qris'),
                        'qr_code_url' => isset($payload['qr_code_url']) ? (string) $payload['qr_code_url'] : null,
                        'qr_string' => isset($payload['qr_string']) ? (string) $payload['qr_string'] : null,
                        'bank' => isset($payload['bank']) ? (string) $payload['bank'] : null,
                        'va_number' => isset($payload['va_number']) ? (string) $payload['va_number'] : null,
                        'biller_code' => isset($payload['biller_code']) ? (string) $payload['biller_code'] : null,
                        'bill_key' => isset($payload['bill_key']) ? (string) $payload['bill_key'] : null,
                        'redirect_url' => isset($payload['redirect_url']) ? (string) $payload['redirect_url'] : null,
                        'expiry_time' => isset($payload['expiry_time']) ? (string) $payload['expiry_time'] : null,
                    ];
                }

                if (! empty($payload['qr_code_url']) || ! empty($payload['qr_string']) || ! empty($payload['qris_channel'])) {
                    $orders[$index]['qris'] = [
                        'qr_code_url' => isset($payload['qr_code_url']) ? (string) $payload['qr_code_url'] : null,
                        'qr_string' => isset($payload['qr_string']) ? (string) $payload['qr_string'] : null,
                        'expiry_time' => isset($payload['expiry_time']) ? (string) $payload['expiry_time'] : null,
                        'channel' => isset($payload['qris_channel']) ? (string) $payload['qris_channel'] : 'qris',
                    ];
                }

                $updated = $orders[$index];
                break;
            }
        }

        if ($updated === null) {
            return null;
        }

        $this->saveToFile($orders);

        return $updated;
    }

    /**
     * Update the ACC / delivery status and optional courier/tracking number of an order.
     *
     * @return array<string, mixed>|null
     */
    public function updateStatus(
        string $orderId,
        string $status,
        ?string $shippingCourier = null,
        ?string $trackingNumber = null,
    ): ?array {
        $normalizedId = str_starts_with($orderId, '#') ? $orderId : '#'.$orderId;

        if ($this->useDatabase()) {
            $order = WhatsappOrder::query()
                ->with('items')
                ->where('order_code', $normalizedId)
                ->when($this->hasMidtransColumns(), fn ($query) => $query->orWhere('midtrans_order_id', $orderId))
                ->first();

            if ($order === null) {
                return null;
            }

            $updates = [
                'status' => $status,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now('Asia/Makassar'),
            ];

            if ($this->hasEcommerceColumns()) {
                if ($shippingCourier !== null) {
                    $updates['shipping_courier'] = trim($shippingCourier) !== '' ? trim($shippingCourier) : null;
                }
                if ($trackingNumber !== null) {
                    $updates['tracking_number'] = trim($trackingNumber) !== '' ? trim($trackingNumber) : null;
                }
            }

            $order->forceFill($updates)->save();

            if (in_array($status, ['Diterima', 'Lunas (Midtrans)', 'Proses Instalasi', 'Terkirim'], true)) {
                $this->deductStockForOrderModel($order);
            } elseif (in_array($status, ['Dibatalkan', 'Ditolak'], true)) {
                $this->restoreStockForOrderModel($order);
            }

            return $order->fresh(['items'])->toDashboardArray();
        }

        $orders = $this->allFromFile();
        $updated = null;

        foreach ($orders as $index => $order) {
            if (($order['id'] ?? null) === $normalizedId) {
                $orders[$index]['status'] = $status;
                $orders[$index]['reviewed_at'] = now('Asia/Makassar')->toIso8601String();
                if ($shippingCourier !== null) {
                    $orders[$index]['shipping_courier'] = trim($shippingCourier) !== '' ? trim($shippingCourier) : null;
                }
                if ($trackingNumber !== null) {
                    $orders[$index]['tracking_number'] = trim($trackingNumber) !== '' ? trim($trackingNumber) : null;
                }
                $updated = $orders[$index];
                break;
            }
        }

        if ($updated === null) {
            return null;
        }

        $this->saveToFile($orders);

        return $updated;
    }

    /**
     * Atomically decrement product stock once for a paid or approved order.
     */
    private function deductStockForOrderModel(WhatsappOrder $order): void
    {
        if (! $this->hasEcommerceColumns() || ! Schema::hasTable('products')) {
            return;
        }

        DB::transaction(function () use ($order): void {
            /** @var WhatsappOrder|null $lockedOrder */
            $lockedOrder = WhatsappOrder::query()
                ->with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->first();

            if ($lockedOrder === null || $lockedOrder->stock_deducted) {
                return;
            }

            foreach ($lockedOrder->items as $item) {
                $qty = max(1, (int) $item->qty);
                $product = null;

                if ($item->product_id !== null) {
                    $product = Product::query()->whereKey($item->product_id)->lockForUpdate()->first();
                } elseif (! empty($item->sku)) {
                    $product = Product::query()->where('sku', $item->sku)->lockForUpdate()->first();
                }

                if ($product === null) {
                    continue;
                }

                $newStock = max(0, (int) $product->stock - $qty);
                $product->forceFill([
                    'stock' => $newStock,
                    'stock_status' => $newStock <= 0 ? 'out_of_stock' : ($newStock <= 5 ? 'low_stock' : 'in_stock'),
                    'ready_pedungan' => $newStock > 0,
                ])->save();
            }

            $lockedOrder->forceFill(['stock_deducted' => true])->save();
        });
    }

    /**
     * Atomically restore product stock once when an order is cancelled, rejected, or expired.
     */
    public function restoreStockForOrderModel(WhatsappOrder $order): bool
    {
        if (! $this->hasEcommerceColumns() || ! Schema::hasTable('products')) {
            return false;
        }

        return (bool) DB::transaction(function () use ($order): bool {
            /** @var WhatsappOrder|null $lockedOrder */
            $lockedOrder = WhatsappOrder::query()
                ->with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->first();

            if ($lockedOrder === null || ! $lockedOrder->stock_deducted) {
                return false;
            }

            foreach ($lockedOrder->items as $item) {
                $qty = max(1, (int) $item->qty);
                $product = null;

                if ($item->product_id !== null) {
                    $product = Product::query()->whereKey($item->product_id)->lockForUpdate()->first();
                } elseif (! empty($item->sku)) {
                    $product = Product::query()->where('sku', $item->sku)->lockForUpdate()->first();
                }

                if ($product === null) {
                    continue;
                }

                $newStock = max(0, (int) $product->stock) + $qty;
                $product->forceFill([
                    'stock' => $newStock,
                    'stock_status' => $newStock <= 0 ? 'out_of_stock' : ($newStock <= 5 ? 'low_stock' : 'in_stock'),
                    'ready_pedungan' => $newStock > 0,
                ])->save();
            }

            $lockedOrder->forceFill(['stock_deducted' => false])->save();

            return true;
        });
    }

    /**
     * Delete a recorded WhatsApp order by its ID.
     */
    public function delete(string $orderId): bool
    {
        $normalizedId = str_starts_with($orderId, '#') ? $orderId : '#'.$orderId;

        if ($this->useDatabase()) {
            return WhatsappOrder::query()->where('order_code', $normalizedId)->delete() > 0;
        }

        $orders = $this->allFromFile();
        $filtered = array_values(array_filter(
            $orders,
            fn (array $order): bool => ($order['id'] ?? null) !== $normalizedId
        ));

        if (count($filtered) === count($orders)) {
            return false;
        }

        $this->saveToFile($filtered);

        return true;
    }

    private function useDatabase(): bool
    {
        return Schema::hasTable('whatsapp_orders') && Schema::hasTable('whatsapp_order_items');
    }

    private function hasMidtransColumns(): bool
    {
        return Schema::hasTable('whatsapp_orders') && Schema::hasColumn('whatsapp_orders', 'midtrans_order_id');
    }

    private function hasEcommerceColumns(): bool
    {
        return Schema::hasTable('whatsapp_orders') && Schema::hasColumn('whatsapp_orders', 'stock_deducted');
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function allFromFile(): array
    {
        if (! Storage::disk('local')->exists(self::FILE_PATH)) {
            return [];
        }

        $decoded = json_decode((string) Storage::disk('local')->get(self::FILE_PATH), true);

        if (! is_array($decoded)) {
            return [];
        }

        return array_values($decoded);
    }

    /**
     * @param  list<array<string, mixed>>  $orders
     */
    private function saveToFile(array $orders): void
    {
        Storage::disk('local')->put(
            self::FILE_PATH,
            json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
