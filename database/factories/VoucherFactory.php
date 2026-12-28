<?php

namespace Database\Factories;

use App\Models\Voucher;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Voucher>
 */
class VoucherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper('YUD'.Str::random(5)),
            'name' => 'Promo Yudindo Elektrik',
            'description' => 'Diskon khusus belanja perangkat elektronik.',
            'type' => 'fixed',
            'value' => 50000,
            'min_purchase' => 200000,
            'max_discount' => null,
            'usage_limit' => 100,
            'used_count' => 0,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonths(3),
            'is_active' => true,
        ];
    }
}
