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
            $table->string('customer_email', 150)->nullable()->after('customer_phone');
            $table->text('shipping_address')->nullable()->after('customer_email');
            $table->string('payment_method', 40)->default('whatsapp')->index()->after('source');
            $table->string('payment_status', 32)->default('unpaid')->index()->after('payment_method');
            $table->string('midtrans_order_id', 64)->nullable()->unique()->after('payment_status');
            $table->string('midtrans_transaction_id', 100)->nullable()->after('midtrans_order_id');
            $table->string('midtrans_payment_type', 64)->nullable()->after('midtrans_transaction_id');
            $table->string('snap_token', 255)->nullable()->after('midtrans_payment_type');
            $table->text('snap_redirect_url')->nullable()->after('snap_token');
            $table->timestamp('paid_at')->nullable()->after('snap_redirect_url');
            $table->json('payment_payload')->nullable()->after('paid_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('whatsapp_orders', function (Blueprint $table): void {
            $table->dropUnique(['midtrans_order_id']);
            $table->dropIndex(['payment_method']);
            $table->dropIndex(['payment_status']);
            $table->dropColumn([
                'customer_email',
                'shipping_address',
                'payment_method',
                'payment_status',
                'midtrans_order_id',
                'midtrans_transaction_id',
                'midtrans_payment_type',
                'snap_token',
                'snap_redirect_url',
                'paid_at',
                'payment_payload',
            ]);
        });
    }
};
