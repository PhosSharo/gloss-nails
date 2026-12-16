<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Cache;

trait ClearsChatbotCatalogCache
{
    protected static function bootClearsChatbotCatalogCache(): void
    {
        $forget = fn () => Cache::forget('chatbot_catalog');

        static::saved($forget);
        static::deleted($forget);
    }
}
