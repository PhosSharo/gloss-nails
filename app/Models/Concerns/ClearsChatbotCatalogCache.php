<?php

namespace App\Models\Concerns;

use App\Support\Storefront\StorefrontCache;
use Illuminate\Support\Facades\Cache;

trait ClearsChatbotCatalogCache
{
    protected static function bootClearsChatbotCatalogCache(): void
    {
        $forget = function (): void {
            Cache::forget('chatbot_catalog');
            StorefrontCache::forgetAll();
        };

        static::saved($forget);
        static::deleted($forget);
    }
}
