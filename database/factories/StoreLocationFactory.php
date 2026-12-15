<?php

namespace Database\Factories;

use App\Models\StoreLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StoreLocation>
 */
class StoreLocationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Yudindo Elektrik '.fake()->city(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'phone' => fake()->phoneNumber(),
            'maps_url' => 'https://maps.google.com',
            'opening_hours' => 'Senin–Sabtu, 09.00–19.00',
            'is_active' => true,
            'sort_order' => 1,
        ];
    }
}
