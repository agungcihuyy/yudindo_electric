<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->numberBetween(25, 500) * 1000;

        return [
            'product_id' => Product::factory(),
            'label' => 'Standard',
            'price' => $price,
            'original_price' => (int) round($price * 1.15),
            'stock' => 10,
            'is_default' => true,
            'sort_order' => 1,
        ];
    }
}
