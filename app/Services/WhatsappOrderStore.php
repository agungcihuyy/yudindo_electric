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
                $order = WhatsappOrder::query()->create([
                    'order_code' => $orderCode,
                    'user_id' => Auth::id(),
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
                ]);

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
     * Update the ACC / delivery status of a recorded WhatsApp order.
     *
     * @return array<string, mixed>|null
     */
    public function updateStatus(string $orderId, string $status): ?array
    {
        $normalizedId = str_starts_with($orderId, '#') ? $orderId : '#'.$orderId;

        if ($this->useDatabase()) {
            $order = WhatsappOrder::query()
                ->with('items')
                ->where('order_code', $normalizedId)
                ->first();

            if ($order === null) {
                return null;
            }

            $order->forceFill([
                'status' => $status,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now('Asia/Makassar'),
            ])->save();

            return $order->toDashboardArray();
        }

        $orders = $this->allFromFile();
        $updated = null;

        foreach ($orders as $index => $order) {
            if (($order['id'] ?? null) === $normalizedId) {
                $orders[$index]['status'] = $status;
                $orders[$index]['reviewed_at'] = now('Asia/Makassar')->toIso8601String();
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
