<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'brand_name',
        'whatsapp_number',
        'shopee_store_url',
        'instagram_url',
        'tiktok_url',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'chatbot_enabled',
        'ai_provider',
        'ai_model',
        'ai_api_key',
        'ai_system_prompt',
    ];

    protected function casts(): array
    {
        return [
            'chatbot_enabled' => 'boolean',
            'ai_api_key' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        $forget = fn () => Cache::forget('site_settings');

        static::saved($forget);
        static::deleted($forget);
    }

    public static function current(): self
    {
        return Cache::rememberForever('site_settings', function () {
            return static::query()->firstOrCreate(
                ['id' => 1],
                ['brand_name' => 'Gloss Nails'],
            );
        });
    }
}
