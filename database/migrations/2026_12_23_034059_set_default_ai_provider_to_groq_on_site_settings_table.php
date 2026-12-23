<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('ai_provider')->default('groq')->change();
        });

        DB::table('site_settings')
            ->where('ai_provider', 'openai')
            ->where(function ($query): void {
                $query->whereNull('ai_api_key')->orWhere('ai_api_key', '');
            })
            ->update([
                'ai_provider' => 'groq',
                'ai_model' => null,
            ]);
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('ai_provider')->default('openai')->change();
        });
    }
};
