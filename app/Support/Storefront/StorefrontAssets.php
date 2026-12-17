<?php

namespace App\Support\Storefront;

final class StorefrontAssets
{
    private const BASE = 'images/storefront';

    private const LEGACY_HERO = self::BASE.'/hero/hero-main.webp';

    public static function hero(): string
    {
        return asset(self::BASE.'/hero/hero-left.webp');
    }

    public static function secondaryHero(): string
    {
        return asset(self::BASE.'/hero/hero-right-bottom.webp');
    }

    /**
     * The bundled placeholder that shipped before the editorial overhaul does not
     * count as an admin override, so the storefront keeps using the portrait.
     */
    public static function isLegacyHero(?string $path): bool
    {
        return $path === self::LEGACY_HERO;
    }

    public static function category(string $slug): string
    {
        $safe = preg_replace('/[^a-z0-9-]/', '', $slug) ?: 'nude-natural';

        return asset(self::BASE."/categories/{$safe}.webp");
    }

    /**
     * @return list<string>
     */
    public static function productGallery(string $slug): array
    {
        $safe = preg_replace('/[^a-z0-9-]/', '', $slug) ?: 'rose-milk-nude';
        $urls = [];

        foreach (['-1.webp', '-2.webp'] as $suffix) {
            $path = self::BASE."/products/{$safe}{$suffix}";
            if (is_file(public_path($path))) {
                $urls[] = asset($path);
            }
        }

        return $urls;
    }

    public static function isPublicPath(string $path): bool
    {
        return str_starts_with($path, self::BASE.'/');
    }
}
