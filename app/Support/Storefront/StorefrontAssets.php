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

    public static function logoLight(): string
    {
        return self::publicAssetUrl('images/logo/logo-light.webp');
    }

    public static function logoDark(): string
    {
        return self::publicAssetUrl('images/logo/logo-dark.webp');
    }

    public static function publicAssetUrl(string $path): string
    {
        $normalized = str_replace('\\', '/', trim($path));
        $segments = explode('/', $normalized);
        $encoded = implode('/', array_map(rawurlencode(...), $segments));

        return asset($encoded);
    }

    /**
     * @return list<string>
     */
    public static function productGallery(string $slug): array
    {
        $safe = preg_replace('/[^a-z0-9-]/', '', $slug) ?: 'merah-delima-elegan';
        $urls = [];

        foreach (['-1.webp', '-2.webp'] as $suffix) {
            $path = self::BASE."/products/{$safe}{$suffix}";
            if (is_file(public_path($path))) {
                $urls[] = self::publicAssetUrl($path);
            }
        }

        return $urls;
    }

    public static function isPublicPath(string $path): bool
    {
        return str_starts_with($path, 'images/');
    }
}
