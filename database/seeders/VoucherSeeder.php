<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    /**
     * Seed default promotional vouchers for Yudindo Elektrik.
     */
    public function run(): void
    {
        $defaults = [
            [
                'code' => 'YUDINDO10',
                'name' => 'Diskon Pelanggan 10%',
                'description' => 'Potongan 10% hingga Rp 150.000 untuk minimal belanja Rp 150.000.',
                'type' => 'percent',
                'value' => 10,
                'min_purchase' => 150000,
                'max_discount' => 150000,
                'usage_limit' => 500,
                'is_active' => true,
            ],
            [
                'code' => 'HEMAT50K',
                'name' => 'Potongan Langsung Rp 50.000',
                'description' => 'Hemat Rp 50.000 untuk transaksi minimal Rp 300.000.',
                'type' => 'fixed',
                'value' => 50000,
                'min_purchase' => 300000,
                'max_discount' => null,
                'usage_limit' => 300,
                'is_active' => true,
            ],
            [
                'code' => 'KRISBOW360',
                'name' => 'Promo Paket Unggulan',
                'description' => 'Potongan spesial Rp 360.000 untuk belanja minimal Rp 1.500.000.',
                'type' => 'fixed',
                'value' => 360000,
                'min_purchase' => 1500000,
                'max_discount' => null,
                'usage_limit' => 100,
                'is_active' => true,
            ],
            [
                'code' => 'YUDINDOVIP',
                'name' => 'Member Baru 5%',
                'description' => 'Diskon 5% hingga Rp 75.000 tanpa minimal belanja tinggi.',
                'type' => 'percent',
                'value' => 5,
                'min_purchase' => 50000,
                'max_discount' => 75000,
                'usage_limit' => 1000,
                'is_active' => true,
            ],
        ];

        foreach ($defaults as $item) {
            Voucher::query()->updateOrCreate(
                ['code' => $item['code']],
                $item,
            );
        }
    }
}
