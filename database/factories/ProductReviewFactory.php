<?php

namespace Database\Factories;

use App\Models\ProductReview;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductReview>
 */
class ProductReviewFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_name' => 'Kipas Angin Krisbow',
            'customer_name' => fake()->name(),
            'rating' => fake()->numberBetween(4, 5),
            'comment' => fake()->sentence(10),
            'approved' => true,
        ];
    }
}
