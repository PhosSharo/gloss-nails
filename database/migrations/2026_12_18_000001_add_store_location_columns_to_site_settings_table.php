<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->boolean('store_location_enabled')->default(true)->after('ai_system_prompt');
            $table->string('store_location_name')->nullable()->default('Glossnails Studio')->after('store_location_enabled');
            $table->string('store_location_address', 500)->nullable()->default('Jl. Kemang Raya No. 48, Kemang, Jakarta Selatan 12730')->after('store_location_name');
            $table->string('store_location_hours')->nullable()->default('Senin – Sabtu, 10.00 – 19.00 WIB')->after('store_location_address');
            $table->string('store_location_map_query', 500)->nullable()->default('-6.2607, 106.8133')->after('store_location_hours');
            $table->string('store_location_map_url', 2048)->nullable()->default('https://maps.google.com/?q=-6.2607,106.8133')->after('store_location_map_query');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'store_location_enabled',
                'store_location_name',
                'store_location_address',
                'store_location_hours',
                'store_location_map_query',
                'store_location_map_url',
            ]);
        });
    }
};
