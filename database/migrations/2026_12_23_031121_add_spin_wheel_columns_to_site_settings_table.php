<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->boolean('spin_wheel_enabled')->default(true)->after('store_location_map_url');
            $table->unsignedSmallInteger('spin_wheel_duration_hours')->default(24)->after('spin_wheel_enabled');
            $table->dateTime('spin_wheel_promo_ends_at')->nullable()->after('spin_wheel_duration_hours');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'spin_wheel_enabled',
                'spin_wheel_duration_hours',
                'spin_wheel_promo_ends_at',
            ]);
        });
    }
};
