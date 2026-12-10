<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ProductReviewStore
{
    private const FILE_PATH = 'product_reviews.json';

    /**
     * Retrieve all recorded product reviews, newest first.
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
     * Retrieve only approved product reviews for the public storefront.
     *
     * @return list<array<string, mixed>>
     */
    public function approved(): array
    {
        return array_values(array_filter(
            $this->all(),
            fn (array $review): bool => ! empty($review['approved'])
        ));
    }

    /**
     * Record a newly submitted product comment / review.
     *
     * @param  array{
     *     product_id?: ?int,
     *     product: string,
     *     customer: string,
     *     rating: int,
     *     comment: string
     * }  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        $reviews = $this->all();
        $now = now('Asia/Makassar');

        $review = [
            'id' => (int) ($now->getTimestampMs() % 1000000000) + random_int(100, 999),
            'product_id' => isset($payload['product_id']) ? (int) $payload['product_id'] : null,
            'product' => trim($payload['product']),
            'customer' => trim($payload['customer']),
            'rating' => max(1, min(5, (int) $payload['rating'])),
            'comment' => trim($payload['comment']),
            'approved' => true,
            'date' => $now->format('d M Y, H:i').' WITA',
            'created_at' => $now->toIso8601String(),
            'is_server_review' => true,
        ];

        array_unshift($reviews, $review);
        $this->save(array_slice($reviews, 0, 200));

        return $review;
    }

    /**
     * Toggle the approval visibility of a product review.
     *
     * @return array<string, mixed>|null
     */
    public function toggleApproval(int $reviewId): ?array
    {
        $reviews = $this->all();
        $updated = null;

        foreach ($reviews as $index => $review) {
            if ((int) ($review['id'] ?? 0) === $reviewId) {
                $reviews[$index]['approved'] = empty($review['approved']);
                $updated = $reviews[$index];
                break;
            }
        }

        if ($updated === null) {
            return null;
        }

        $this->save($reviews);

        return $updated;
    }

    /**
     * Delete a product review by ID.
     */
    public function delete(int $reviewId): bool
    {
        $reviews = $this->all();
        $filtered = array_values(array_filter(
            $reviews,
            fn (array $review): bool => (int) ($review['id'] ?? 0) !== $reviewId
        ));

        if (count($filtered) === count($reviews)) {
            return false;
        }

        $this->save($filtered);

        return true;
    }

    /**
     * Persist the review list to local storage.
     *
     * @param  list<array<string, mixed>>  $reviews
     */
    private function save(array $reviews): void
    {
        Storage::disk('local')->put(
            self::FILE_PATH,
            json_encode($reviews, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
