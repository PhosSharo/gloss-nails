<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Support\Storefront\StorefrontCache;
use App\Support\Storefront\StorefrontProductMapper;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_index_lists_available_products_and_open_graph_meta(): void
    {
        $this->seed(DatabaseSeeder::class);

        $settings = SiteSetting::current();
        $heroImageUrl = StorefrontProductMapper::heroUrl($settings->hero_image);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Rose Milk Nude', false);
        $response->assertSee('Pilihan favorit harian.', false);
        $response->assertDontSee('HANDMADE PREMIUM', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('property="og:description"', false);
        $response->assertSee('property="og:image"', false);
        $response->assertSee(e($settings->brand_name), false);
        $response->assertSee(e($settings->hero_subtitle), false);

        if ($heroImageUrl !== null) {
            $response->assertSee(e($heroImageUrl), false);
        }

        $category = Category::query()->firstOrFail();

        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Unavailable Secret Product XYZ',
            'slug' => 'unavailable-secret-product-xyz',
            'description' => 'Should not appear on storefront.',
            'price' => 50000,
            'discount_price' => null,
            'images' => ['products/hidden.webp'],
            'badge' => null,
            'shopee_url' => null,
            'tiktok_url' => null,
            'is_featured' => false,
            'is_available' => false,
        ]);

        $this->get('/')->assertDontSee('Unavailable Secret Product XYZ', false);
    }

    public function test_katalog_page_lists_active_products(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/katalog');

        $response->assertOk();
        $response->assertSee('Semua koleksi press-on', false);
        $response->assertSee('Rose Milk Nude', false);
        $response->assertSee('French Tips', false);
    }

    public function test_katalog_category_query_returns_ok_and_filters_products_in_markup(): void
    {
        $this->seed(DatabaseSeeder::class);

        $category = Category::query()->where('slug', 'french-tips')->firstOrFail();

        $response = $this->get('/katalog?kategori='.$category->slug);

        $response->assertOk();
        $response->assertSee('French Tips', false);
        $response->assertSee(e($category->slug), false);
    }

    public function test_storefront_cache_invalidates_when_product_changes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Rose Milk Nude', false);

        foreach (StorefrontCache::keys() as $key) {
            $this->assertTrue(Cache::has($key), "Expected warm cache key [{$key}]");
        }

        $product = Product::query()->where('slug', 'rose-milk-nude')->firstOrFail();
        $product->update(['name' => 'Rose Milk Nude Renamed']);

        foreach (StorefrontCache::keys() as $key) {
            $this->assertFalse(Cache::has($key), "Expected cache key [{$key}] cleared after product update");
        }

        $this->get('/')->assertOk()->assertSee('Rose Milk Nude Renamed', false);
    }
}
