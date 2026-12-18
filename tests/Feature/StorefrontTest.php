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
use Illuminate\Support\Facades\DB;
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
        $response->assertSee('Merah Delima Elegan', false);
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
        $response->assertSee('Merah Delima Elegan', false);
        $response->assertSee('Glamor &amp; Pesta', false);
    }

    public function test_katalog_category_query_returns_ok_and_filters_products_in_markup(): void
    {
        $this->seed(DatabaseSeeder::class);

        $category = Category::query()->where('slug', 'manis-feminin')->firstOrFail();

        $response = $this->get('/katalog?kategori='.$category->slug);

        $response->assertOk();
        $response->assertSee('Manis &amp; Feminin', false);
        $response->assertSee(e($category->slug), false);
    }

    public function test_storefront_cache_invalidates_when_product_changes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Merah Delima Elegan', false);

        foreach (StorefrontCache::keys() as $key) {
            $this->assertTrue(Cache::has($key), "Expected warm cache key [{$key}]");
        }

        $product = Product::query()->where('slug', 'merah-delima-elegan')->firstOrFail();
        $product->update(['name' => 'Merah Delima Elegan Diubah']);

        foreach (StorefrontCache::keys() as $key) {
            $this->assertFalse(Cache::has($key), "Expected cache key [{$key}] cleared after product update");
        }

        $this->get('/')->assertOk()->assertSee('Merah Delima Elegan Diubah', false);
    }

    public function test_home_and_katalog_render_style_quiz_triggers_with_warm_storefront_cache(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk();
        $this->get('/katalog')->assertOk();

        foreach (StorefrontCache::keys() as $key) {
            $this->assertTrue(Cache::has($key), "Expected warm cache key [{$key}]");
        }

        DB::enableQueryLog();

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('Temukan Gaya Kukumu', false);
        $home->assertSee('style-quiz-strip', false);
        $home->assertSee('Bingung pilih desain?', false);
        $home->assertSee('@click="openQuiz()"', false);
        $home->assertSee('style-quiz-primary-cta', false);
        $home->assertSee('Merah Delima Elegan', false);
        $home->assertSee('glamor-pesta', false);
        $home->assertSee('Hal yang sering ditanyakan.', false);
        $home->assertSee('Tahan berapa lama setelah dipasang?', false);
        $home->assertSee('Apakah bisa dilepas-pasang untuk wudhu?', false);
        $home->assertSee('Apakah kuku bisa dipakai ulang?', false);
        $home->assertSee('Berapa lama estimasi pengiriman?', false);
        $home->assertSee('Glossnails Studio', false);
        $home->assertSee('Jl. Kemang Raya No. 48, Kemang, Jakarta Selatan 12730', false);
        $home->assertSee('title="Lokasi Glossnails Studio"', false);
        $home->assertSee('https://maps.google.com/maps?q=-6.2607%2C+106.8133&amp;z=15&amp;output=embed', false);

        $homeQueries = count(DB::getQueryLog());
        DB::flushQueryLog();

        $this->assertLessThanOrEqual(2, $homeQueries, 'Warm home request should not reload storefront catalog from SQL');

        $catalog = $this->get('/katalog');
        $catalog->assertOk();
        $catalog->assertSee('style-quiz-primary-cta', false);
        $catalog->assertSee('Bantu Pilihkan', false);
        $catalog->assertSee('style-quiz-modal', false);

        $catalogQueries = count(DB::getQueryLog());
        $this->assertLessThanOrEqual(2, $catalogQueries, 'Warm katalog request should not reload storefront catalog from SQL');
    }
}
