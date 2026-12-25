<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'cart_items')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->json('cart_items')->nullable()->after('banner_path');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'cart_items')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropColumn('cart_items');
            });
        }
    }
};
