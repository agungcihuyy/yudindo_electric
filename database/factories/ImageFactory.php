<?php

namespace Database\Factories;

use App\Models\Image;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'alt_text' => fake()->sentence(4),
            'disk' => 'public_assets',
            'path' => 'images/catalog/kipas1.jpeg',
            'mime_type' => 'image/jpeg',
            'size_bytes' => fake()->numberBetween(15000, 350000),
            'width' => 800,
            'height' => 800,
            'collection' => 'product',
            'is_primary' => true,
            'sort_order' => 1,
        ];
    }
}
