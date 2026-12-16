<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    private const CACHE_KEY = 'site_settings.id';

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
        $forget = function (): void {
            Cache::forget(self::CACHE_KEY);
            // Legacy: full model was cached under this key (can unserialize as __PHP_Incomplete_Class).
            Cache::forget('site_settings');
        };

        static::saved($forget);
        static::deleted($forget);
    }

    public static function current(): self
    {
        $id = Cache::rememberForever(self::CACHE_KEY, function (): int {
            return (int) static::query()->firstOrCreate(
                ['id' => 1],
                ['brand_name' => 'Gloss Nails'],
            )->getKey();
        });

        $record = static::query()->find($id);

        if ($record instanceof self) {
            return $record;
        }

        Cache::forget(self::CACHE_KEY);
        Cache::forget('site_settings');

        $record = static::query()->firstOrCreate(
            ['id' => 1],
            ['brand_name' => 'Gloss Nails'],
        );

        Cache::forever(self::CACHE_KEY, (int) $record->getKey());

        return $record;
    }
}
