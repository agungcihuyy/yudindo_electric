<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $price = fake()->numberBetween(25, 950) * 1000;

        return [
            'sku' => 'YUD-'.strtoupper(Str::random(6)),
            'name' => ucwords($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 999),
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'placement' => 'shop',
            'wattage' => '100 WATT',
            'price' => $price,
            'original_price' => (int) round($price * 1.15),
            'discount_label' => 'HEMAT 15%',
            'service_badge' => 'Garansi Resmi',
            'badge' => 'READY STOK',
            'highlight' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'specs' => ['Daya' => '100 Watt', 'Garansi' => '1 Tahun'],
            'warranty' => 'Garansi Resmi 1 Tahun',
            'stock' => fake()->numberBetween(3, 25),
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia di gerai.',
            'ready_pedungan' => true,
            'negotiable' => false,
            'popularity' => fake()->numberBetween(80, 100),
            'is_new' => true,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }
}
