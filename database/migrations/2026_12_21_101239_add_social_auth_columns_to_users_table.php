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
        Schema::table('users', function (Blueprint $table): void {
            $table->string('oauth_provider', 32)->nullable()->index()->after('avatar_path');
            $table->string('oauth_provider_id', 191)->nullable()->index()->after('oauth_provider');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['oauth_provider']);
            $table->dropIndex(['oauth_provider_id']);
            $table->dropColumn(['oauth_provider', 'oauth_provider_id']);
        });
    }
};
