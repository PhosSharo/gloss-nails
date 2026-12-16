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
        ];
    }

    public static function heroUrl(?string $storagePath): string
    {
        if ($storagePath && StorefrontAssets::isPublicPath($storagePath)) {
            return asset($storagePath);
        }

        if ($storagePath && Storage::disk(config('filesystems.default'))->exists($storagePath)) {
            return Storage::disk(config('filesystems.default'))->url($storagePath);
        }

        return StorefrontAssets::hero();
    }

    /**
     * @param  array<int, string>|null  $paths
     * @return list<string>
     */
    public static function imageUrls(?array $paths): array
    {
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
                    $urls[] = asset($path);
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
