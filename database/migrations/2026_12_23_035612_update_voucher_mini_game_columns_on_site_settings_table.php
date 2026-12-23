<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('site_settings', 'spin_wheel_duration_hours') && ! Schema::hasColumn('site_settings', 'voucher_duration_hours')) {
            Schema::table('site_settings', function (Blueprint $table): void {
                $table->renameColumn('spin_wheel_duration_hours', 'voucher_duration_hours');
            });
        } elseif (! Schema::hasColumn('site_settings', 'voucher_duration_hours')) {
            Schema::table('site_settings', function (Blueprint $table): void {
                $table->unsignedSmallInteger('voucher_duration_hours')->default(24);
            });
        }

        if (Schema::hasColumn('site_settings', 'spin_wheel_promo_ends_at') && ! Schema::hasColumn('site_settings', 'voucher_promo_ends_at')) {
            Schema::table('site_settings', function (Blueprint $table): void {
                $table->renameColumn('spin_wheel_promo_ends_at', 'voucher_promo_ends_at');
            });
        } elseif (! Schema::hasColumn('site_settings', 'voucher_promo_ends_at')) {
            Schema::table('site_settings', function (Blueprint $table): void {
                $table->dateTime('voucher_promo_ends_at')->nullable();
            });
        }

        if (! Schema::hasColumn('site_settings', 'match_game_enabled')) {
            Schema::table('site_settings', function (Blueprint $table): void {
                $table->boolean('match_game_enabled')->default(true)->after('spin_wheel_enabled');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('site_settings', 'match_game_enabled')) {
            Schema::table('site_settings', function (Blueprint $table): void {
                $table->dropColumn('match_game_enabled');
            });
        }

        if (Schema::hasColumn('site_settings', 'voucher_duration_hours') && ! Schema::hasColumn('site_settings', 'spin_wheel_duration_hours')) {
            Schema::table('site_settings', function (Blueprint $table): void {
                $table->renameColumn('voucher_duration_hours', 'spin_wheel_duration_hours');
            });
        }

        if (Schema::hasColumn('site_settings', 'voucher_promo_ends_at') && ! Schema::hasColumn('site_settings', 'spin_wheel_promo_ends_at')) {
            Schema::table('site_settings', function (Blueprint $table): void {
                $table->renameColumn('voucher_promo_ends_at', 'spin_wheel_promo_ends_at');
            });
        }
    }
};
