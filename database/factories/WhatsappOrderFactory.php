<?php

namespace Database\Factories;

use App\Models\WhatsappOrder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<WhatsappOrder>
 */
class WhatsappOrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_code' => '#WA-'.strtoupper(Str::random(5)),
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->phoneNumber(),
            'product_summary' => 'Kipas Angin Krisbow x1',
            'total_qty' => 1,
            'total_amount' => 450000,
            'priority' => 'Sedang',
            'pic' => 'Admin WhatsApp',
            'status' => 'Menunggu ACC',
            'source' => 'shop_cart',
            'with_installation' => false,
            'deadline_label' => 'Hari Ini',
        ];
    }
}
