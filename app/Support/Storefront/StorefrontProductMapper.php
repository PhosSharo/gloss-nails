<?php

namespace App\Support\Storefront;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

final class StorefrontProductMapper
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function collectionToJsonArray(Collection $products): array
    {
        return $products
            ->map(fn (Product $product): array => self::toJsonArray($product))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public static function toJsonArray(Product $product): array
    {
        $category = $product->category;
        $images = self::imageUrls($product->images);

        if ($images === []) {
            $images = StorefrontAssets::productGallery($product->slug);
        }

        return [
            'id' => $product->id,
            'slug' => $product->slug,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'discount_price' => $product->discount_price,
            'badge' => $product->badge,
            'shopee_url' => $product->shopee_url,
            'tiktok_url' => $product->tiktok_url,
            'category_id' => $product->category_id,
            'category_slug' => $category?->slug,
            'category_name' => $category?->name,
            'images' => $images,
            'discount_percent' => self::discountPercent($product->price, $product->discount_price),
            'is_featured' => (bool) $product->is_featured,
            'description_teaser' => self::descriptionTeaser($product->description),
        ];
    }

    public static function descriptionTeaser(?string $description): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', (string) $description) ?? '');

        if ($text === '') {
            return 'Finish premium, pas untuk gaya harian.';
        }

        if (mb_strlen($text) <= 72) {
            return $text;
        }

        return mb_substr($text, 0, 69).'…';
    }

    public static function heroUrl(?string $storagePath): string
    {
        if (StorefrontAssets::isLegacyHero($storagePath)) {
            $storagePath = null;
        }

        if ($storagePath && StorefrontAssets::isPublicPath($storagePath)) {
            return StorefrontAssets::publicAssetUrl($storagePath);
        }

        if ($storagePath && Storage::disk(config('filesystems.default'))->exists($storagePath)) {
            return Storage::disk(config('filesystems.default'))->url($storagePath);
        }

        return StorefrontAssets::hero();
    }

    /**
     * @param  array<int, string>|string|null  $paths
     * @return list<string>
     */
    public static function imageUrls(array|string|null $paths): array
    {
        if (is_string($paths)) {
            $trimmed = trim($paths);
            if ($trimmed === '') {
                return [];
            }

            $decoded = json_decode($trimmed, true);
            $paths = is_array($decoded) ? $decoded : [$trimmed];
        }

        if ($paths === null || $paths === []) {
            return [];
        }

        $urls = [];
        foreach ($paths as $path) {
            if (! is_string($path) || $path === '') {
                continue;
            }

            if (StorefrontAssets::isPublicPath($path)) {
                if (is_file(public_path($path))) {
                    $urls[] = StorefrontAssets::publicAssetUrl($path);
                }

                continue;
            }

            if (Storage::disk(config('filesystems.default'))->exists($path)) {
                $urls[] = Storage::disk(config('filesystems.default'))->url($path);
            }
        }

        return $urls;
    }

    public static function discountPercent(int $price, ?int $discountPrice): ?int
    {
        if ($discountPrice === null || $discountPrice >= $price || $price <= 0) {
            return null;
        }

        return (int) round((1 - $discountPrice / $price) * 100);
    }
}
