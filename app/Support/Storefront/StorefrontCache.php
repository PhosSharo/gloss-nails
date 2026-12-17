<?php

namespace App\Support\Storefront;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

final class StorefrontCache
{
    public const TTL_SECONDS = 1800;

    public const KEY_CATEGORIES = 'storefront:v2:categories';

    public const KEY_CATALOG_PRODUCTS = 'storefront:v2:catalog_products';

    public const KEY_FEATURED_PRODUCTS = 'storefront:v2:featured_products';

    /** @return list<string> */
    public static function keys(): array
    {
        return [
            self::KEY_CATEGORIES,
            self::KEY_CATALOG_PRODUCTS,
            self::KEY_FEATURED_PRODUCTS,
        ];
    }

    public static function forgetAll(): void
    {
        foreach (self::keys() as $key) {
            Cache::forget($key);
        }

        foreach (['storefront:categories', 'storefront:catalog_products', 'storefront:featured_products'] as $legacyKey) {
            Cache::forget($legacyKey);
        }
    }

    /**
     * @return EloquentCollection<int, Category>
     */
    public static function categories(): EloquentCollection
    {
        return self::rememberModels(
            self::KEY_CATEGORIES,
            Category::class,
            fn (): EloquentCollection => Category::query()
                ->orderBy('sort_order')
                ->get(),
        );
    }

    /**
     * @return EloquentCollection<int, Product>
     */
    public static function catalogProducts(): EloquentCollection
    {
        return self::rememberProductsWithCategory(
            self::KEY_CATALOG_PRODUCTS,
            fn (): EloquentCollection => Product::query()
                ->where('is_available', true)
                ->with('category')
                ->orderBy('name')
                ->get(),
        );
    }

    /**
     * @return EloquentCollection<int, Product>
     */
    public static function featuredProducts(): EloquentCollection
    {
        return self::rememberProductsWithCategory(
        self::KEY_FEATURED_PRODUCTS,
            fn (): EloquentCollection => Product::query()
                ->where('is_available', true)
                ->with('category')
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->limit(6)
                ->get(),
        );
    }

    /**
     * @template TModel of Model
     *
     * @param  class-string<TModel>  $modelClass
     * @param  callable(): EloquentCollection<int, TModel>  $loader
     * @return EloquentCollection<int, TModel>
     */
    private static function rememberModels(string $key, string $modelClass, callable $loader): EloquentCollection
    {
        $cached = Cache::get($key);

        if (is_array($cached) && ($cached['model'] ?? null) === $modelClass && is_array($cached['rows'] ?? null)) {
            /** @var EloquentCollection<int, TModel> */
            return self::hydrateModels($modelClass, $cached['rows']);
        }

        /** @var EloquentCollection<int, TModel> $collection */
        $collection = $loader();

        Cache::put($key, [
            'model' => $modelClass,
            'rows' => $collection
                ->map(fn (Model $model): array => self::modelAttributesForCache($model))
                ->values()
                ->all(),
        ], self::TTL_SECONDS);

        return $collection;
    }

    /**
     * @param  class-string<TModel>  $modelClass
     * @param  list<array<string, mixed>>  $rows
     * @return EloquentCollection<int, TModel>
     *
     * @template TModel of Model
     */
    private static function hydrateModels(string $modelClass, array $rows): EloquentCollection
    {
        $models = array_map(
            fn (array $attributes): Model => self::hydrateModel($modelClass, $attributes),
            $rows,
        );

        /** @var TModel $instance */
        $instance = new $modelClass;

        /** @var EloquentCollection<int, TModel> */
        return $instance->newCollection($models);
    }

    /**
     * @param  callable(): EloquentCollection<int, Product>  $loader
     * @return EloquentCollection<int, Product>
     */
    private static function rememberProductsWithCategory(string $key, callable $loader): EloquentCollection
    {
        $cached = Cache::get($key);

        if (is_array($cached) && ($cached['type'] ?? null) === 'products_with_category' && is_array($cached['rows'] ?? null)) {
            return self::hydrateProductsWithCategory($cached['rows']);
        }

        /** @var EloquentCollection<int, Product> $collection */
        $collection = $loader();

        Cache::put($key, [
            'type' => 'products_with_category',
            'rows' => $collection
                ->map(function (Product $product): array {
                    return [
                        'product' => self::modelAttributesForCache($product),
                        'category' => $product->relationLoaded('category') && $product->category !== null
                            ? self::modelAttributesForCache($product->category)
                            : null,
                    ];
                })
                ->values()
                ->all(),
        ], self::TTL_SECONDS);

        return $collection;
    }

    /**
     * @param  list<array{product: array<string, mixed>, category: array<string, mixed>|null}>  $rows
     * @return EloquentCollection<int, Product>
     */
    private static function hydrateProductsWithCategory(array $rows): EloquentCollection
    {
        $products = [];

        foreach ($rows as $row) {
            $product = self::hydrateModel(Product::class, $row['product']);

            if ($row['category'] !== null) {
                $category = self::hydrateModel(Category::class, $row['category']);
                $product->setRelation('category', $category);
            }

            $products[] = $product;
        }

        return Product::query()->newModelInstance()->newCollection($products);
    }

    /**
     * @param  class-string<TModel>  $modelClass
     * @param  array<string, mixed>  $attributes
     *
     * @template TModel of Model
     */
    private static function hydrateModel(string $modelClass, array $attributes): Model
    {
        /** @var TModel $prototype */
        $prototype = new $modelClass;
        $model = $prototype->newFromBuilder((object) self::attributesForBuilder($prototype, $attributes));
        $model->exists = true;

        return $model;
    }

    /**
     * @return array<string, mixed>
     */
    private static function modelAttributesForCache(Model $model): array
    {
        $attributes = [];

        foreach (array_keys($model->getAttributes()) as $key) {
            $attributes[$key] = $model->getRawOriginal($key);
        }

        return $attributes;
    }

    /**
     * Builder hydration expects DB/raw shapes; tolerate legacy cache rows that stored cast values.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private static function attributesForBuilder(Model $prototype, array $attributes): array
    {
        foreach (array_keys($prototype->getCasts()) as $key) {
            if (! array_key_exists($key, $attributes) || ! is_array($attributes[$key])) {
                continue;
            }

            $attributes[$key] = json_encode($attributes[$key]);
        }

        return $attributes;
    }
}
