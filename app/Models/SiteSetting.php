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
        'store_location_enabled',
        'store_location_name',
        'store_location_address',
        'store_location_hours',
        'store_location_map_query',
        'store_location_map_url',
        'spin_wheel_enabled',
        'match_game_enabled',
        'voucher_duration_hours',
        'voucher_promo_ends_at',
    ];

    protected $hidden = [
        'ai_api_key',
    ];

    protected function casts(): array
    {
        return [
            'chatbot_enabled' => 'boolean',
            'store_location_enabled' => 'boolean',
            'spin_wheel_enabled' => 'boolean',
            'match_game_enabled' => 'boolean',
            'voucher_duration_hours' => 'integer',
            'voucher_promo_ends_at' => 'datetime',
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
                self::defaultAttributes(),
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
            self::defaultAttributes(),
        );

        Cache::forever(self::CACHE_KEY, (int) $record->getKey());

        return $record;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        return [
            'brand_name' => 'Gloss Nails',
            'chatbot_enabled' => true,
            'ai_provider' => config('services.ai.default_provider', 'groq'),
            'ai_model' => null,
            'store_location_enabled' => true,
            'store_location_name' => 'Glossnails Studio',
            'store_location_address' => 'Jl. Kemang Raya No. 48, Kemang, Jakarta Selatan 12730',
            'store_location_hours' => 'Senin – Sabtu, 10.00 – 19.00 WIB',
            'store_location_map_query' => '-6.2607, 106.8133',
            'store_location_map_url' => 'https://maps.google.com/?q=-6.2607,106.8133',
            'spin_wheel_enabled' => true,
            'match_game_enabled' => true,
            'voucher_duration_hours' => 24,
            'voucher_promo_ends_at' => null,
        ];
    }

    public function hasVoucherMiniGamesEnabled(): bool
    {
        return (bool) $this->spin_wheel_enabled || (bool) $this->match_game_enabled;
    }

    public function storeLocationEmbedUrl(): ?string
    {
        $customUrl = trim((string) ($this->store_location_map_url ?? ''));
        if ($customUrl !== '' && (str_contains($customUrl, '/maps/embed') || str_contains($customUrl, 'output=embed'))) {
            return $customUrl;
        }

        $query = trim((string) ($this->store_location_map_query ?? ''));
        if ($query === '') {
            $query = trim((string) ($this->store_location_address ?? ''));
        }

        if ($query === '') {
            return null;
        }

        return 'https://maps.google.com/maps?q='.urlencode($query).'&z=15&output=embed';
    }

    public function storeLocationExternalUrl(): ?string
    {
        $url = trim((string) ($this->store_location_map_url ?? ''));
        if ($url !== '') {
            return $url;
        }

        $query = trim((string) ($this->store_location_map_query ?? ''));
        if ($query === '') {
            $query = trim((string) ($this->store_location_address ?? ''));
        }

        if ($query === '') {
            return null;
        }

        return 'https://maps.google.com/?q='.urlencode($query);
    }
}
