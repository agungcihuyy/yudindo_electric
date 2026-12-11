<?php

namespace App\Services;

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
        $orders = $this->all();
        $items = array_values($payload['items']);
        $totalQty = array_reduce($items, fn (int $carry, array $item): int => $carry + (int) ($item['qty'] ?? 1), 0);

        $firstItem = $items[0]['name'] ?? 'Pesanan Elektronik';
        $productSummary = count($items) > 1
            ? sprintf('%s (+%d item lainnya)', $firstItem, count($items) - 1)
            : sprintf('%s x%d', $firstItem, (int) ($items[0]['qty'] ?? 1));

        $hasInstallation = count(array_filter($items, fn (array $item): bool => ! empty($item['withInstallation']))) > 0;
        $total = (int) $payload['total'];
        $now = now('Asia/Makassar');

        $order = [
            'id' => '#WA-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)),
            'product' => $productSummary,
            'items' => $items,
            'total_qty' => $totalQty,
            'customer' => trim((string) ($payload['customer'] ?? '')) !== '' ? trim((string) $payload['customer']) : 'Pelanggan WhatsApp',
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
        $this->save(array_slice($orders, 0, 100));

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
        $orders = $this->all();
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

        $this->save($orders);

        return $updated;
    }

    /**
     * Delete a recorded WhatsApp order by its ID.
     */
    public function delete(string $orderId): bool
    {
        $normalizedId = str_starts_with($orderId, '#') ? $orderId : '#'.$orderId;
        $orders = $this->all();
        $filtered = array_values(array_filter(
            $orders,
            fn (array $order): bool => ($order['id'] ?? null) !== $normalizedId
        ));

        if (count($filtered) === count($orders)) {
            return false;
        }

        $this->save($filtered);

        return true;
    }

    /**
     * Persist the order list to local storage.
     *
     * @param  list<array<string, mixed>>  $orders
     */
    private function save(array $orders): void
    {
        Storage::disk('local')->put(
            self::FILE_PATH,
            json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
