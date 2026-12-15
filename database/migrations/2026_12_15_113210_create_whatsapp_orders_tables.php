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
        Schema::create('whatsapp_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_code', 32)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name', 120);
            $table->string('customer_phone', 32)->nullable();
            $table->string('product_summary');
            $table->unsignedInteger('total_qty')->default(1);
            $table->unsignedBigInteger('total_amount');
            $table->string('priority', 32)->default('Sedang');
            $table->string('pic', 120)->default('Admin WhatsApp');
            $table->string('status', 64)->default('Menunggu ACC')->index();
            $table->string('source', 64)->default('whatsapp_checkout');
            $table->boolean('with_installation')->default(false);
            $table->string('deadline_label', 64)->default('Hari Ini');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('whatsapp_order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('whatsapp_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->string('sku', 64)->nullable();
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('qty')->default(1);
            $table->boolean('with_installation')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_order_items');
        Schema::dropIfExists('whatsapp_orders');
    }
};
