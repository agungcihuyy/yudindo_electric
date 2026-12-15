<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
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
        if ($this->useDatabase()) {
            return ProductReview::query()
                ->latest()
                ->limit(200)
                ->get()
                ->map(fn (ProductReview $review): array => $review->toStorefrontArray())
                ->values()
                ->all();
        }

        return $this->allFromFile();
    }

    /**
     * Retrieve only approved product reviews for the public storefront.
     *
     * @return list<array<string, mixed>>
     */
    public function approved(): array
    {
        if ($this->useDatabase()) {
            return ProductReview::query()
                ->where('approved', true)
                ->latest()
                ->limit(200)
                ->get()
                ->map(fn (ProductReview $review): array => $review->toStorefrontArray())
                ->values()
                ->all();
        }

        return array_values(array_filter(
            $this->allFromFile(),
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
        if ($this->useDatabase()) {
            $productId = isset($payload['product_id']) ? (int) $payload['product_id'] : null;

            if ($productId !== null && (! Schema::hasTable('products') || ! Product::query()->whereKey($productId)->exists())) {
                $productId = null;
            }

            $review = ProductReview::query()->create([
                'product_id' => $productId,
                'user_id' => Auth::id(),
                'product_name' => trim($payload['product']),
                'customer_name' => trim($payload['customer']),
                'rating' => max(1, min(5, (int) $payload['rating'])),
                'comment' => trim($payload['comment']),
                'approved' => true,
            ]);

            return $review->toStorefrontArray();
        }

        $reviews = $this->allFromFile();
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
        $this->saveToFile(array_slice($reviews, 0, 200));

        return $review;
    }

    /**
     * Toggle the approval visibility of a product review.
     *
     * @return array<string, mixed>|null
     */
    public function toggleApproval(int $reviewId): ?array
    {
        if ($this->useDatabase()) {
            $review = ProductReview::query()->find($reviewId);

            if ($review === null) {
                return null;
            }

            $review->forceFill(['approved' => ! $review->approved])->save();

            return $review->toStorefrontArray();
        }

        $reviews = $this->allFromFile();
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

        $this->saveToFile($reviews);

        return $updated;
    }

    /**
     * Delete a product review by ID.
     */
    public function delete(int $reviewId): bool
    {
        if ($this->useDatabase()) {
            return ProductReview::query()->whereKey($reviewId)->delete() > 0;
        }

        $reviews = $this->allFromFile();
        $filtered = array_values(array_filter(
            $reviews,
            fn (array $review): bool => (int) ($review['id'] ?? 0) !== $reviewId
        ));

        if (count($filtered) === count($reviews)) {
            return false;
        }

        $this->saveToFile($filtered);

        return true;
    }

    private function useDatabase(): bool
    {
        return Schema::hasTable('product_reviews');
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
     * @param  list<array<string, mixed>>  $reviews
     */
    private function saveToFile(array $reviews): void
    {
        Storage::disk('local')->put(
            self::FILE_PATH,
            json_encode($reviews, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
