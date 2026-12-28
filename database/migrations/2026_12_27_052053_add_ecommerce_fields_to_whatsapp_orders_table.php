<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('whatsapp_orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('whatsapp_orders', 'voucher_code')) {
                $table->string('voucher_code', 40)->nullable()->after('total_amount');
            }
            if (! Schema::hasColumn('whatsapp_orders', 'discount_amount')) {
                $table->unsignedBigInteger('discount_amount')->default(0)->after('voucher_code');
            }
            if (! Schema::hasColumn('whatsapp_orders', 'shipping_cost')) {
                $table->unsignedBigInteger('shipping_cost')->default(0)->after('discount_amount');
            }
            if (! Schema::hasColumn('whatsapp_orders', 'shipping_courier')) {
                $table->string('shipping_courier', 80)->nullable()->after('shipping_cost');
            }
            if (! Schema::hasColumn('whatsapp_orders', 'shipping_service')) {
                $table->string('shipping_service', 80)->nullable()->after('shipping_courier');
            }
            if (! Schema::hasColumn('whatsapp_orders', 'tracking_number')) {
                $table->string('tracking_number', 100)->nullable()->after('shipping_service');
            }
            if (! Schema::hasColumn('whatsapp_orders', 'stock_deducted')) {
                $table->boolean('stock_deducted')->default(false)->after('tracking_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('whatsapp_orders', function (Blueprint $table): void {
            $columns = array_values(array_filter([
                'voucher_code',
                'discount_amount',
                'shipping_cost',
                'shipping_courier',
                'shipping_service',
                'tracking_number',
                'stock_deducted',
            ], fn (string $column): bool => Schema::hasColumn('whatsapp_orders', $column)));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
