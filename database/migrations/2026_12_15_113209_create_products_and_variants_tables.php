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
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('sku', 64)->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('primary_image_id')->nullable()->constrained('images')->nullOnDelete();
            $table->string('placement', 32)->default('shop')->index();
            $table->string('wattage', 64)->nullable();
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('original_price')->nullable();
            $table->string('discount_label', 64)->nullable();
            $table->string('service_badge', 64)->nullable();
            $table->string('badge', 64)->nullable();
            $table->text('highlight')->nullable();
            $table->text('description')->nullable();
            $table->json('specs')->nullable();
            $table->string('warranty')->nullable();
            $table->unsignedInteger('stock')->default(10);
            $table->string('stock_status', 32)->default('in_stock');
            $table->string('stock_note')->nullable();
            $table->boolean('ready_pedungan')->default(true);
            $table->boolean('negotiable')->default(false);
            $table->unsignedInteger('popularity')->default(0);
            $table->boolean('is_new')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['placement', 'is_active', 'sort_order']);
        });

        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('label', 120);
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('original_price')->nullable();
            $table->unsignedInteger('stock')->default(10);
            $table->boolean('is_default')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
    }
};
