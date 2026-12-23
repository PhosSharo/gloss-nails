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

    public function test_landing_page_renders_editorial_scroll_reveal_without_transforming_marquee_or_overlays(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee("document.documentElement.classList.add('js-reveal')", false);
        $response->assertSee('id="filosofi-judul" data-reveal="mask"', false);
        $response->assertSee('class="editorial-statement__aside" data-reveal="support" data-reveal-delay="95"', false);
        $response->assertSee('id="koleksi-judul" data-reveal="mask"', false);
        $response->assertSee('data-reveal="rail"', false);
        $response->assertSee('class="style-quiz-strip section-style-quiz-strip" data-reveal="support" data-reveal-delay="80"', false);
        $response->assertSee('id="studio-guide-judul" data-reveal="mask"', false);
        $response->assertSee('class="studio-guide__split" data-reveal="split"', false);
        $response->assertSee('id="faq-judul" data-reveal="mask"', false);
        $response->assertSee('class="faq-section__sheet" data-reveal="unclip"', false);
        $response->assertSee('class="faq-accordion" x-data="{ openIndex: null }"', false);
        $response->assertSee('class="studio-location__card" data-reveal="split"', false);
        $response->assertSee('class="studio-location__iframe"', false);
        $response->assertSee('loading="lazy"', false);
        $response->assertSee('<footer class="storefront-footer" data-reveal="footer">', false);
        $response->assertSee('<div class="editorial-tagline-strip" aria-hidden="true">', false);
    }

    public function test_desktop_navbar_renders_inline_links_and_active_indicator_on_home_and_katalog(): void
    {
        $this->seed(DatabaseSeeder::class);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('class="desktop-nav"', false);
        $home->assertSee("activeNavSection === 'beranda'", false);
        $home->assertSee("activeNavSection === 'ukuran'", false);
        $home->assertSee("activeNavSection === 'tanya-jawab'", false);
        $home->assertSee("activeNavSection === 'lokasi-studio'", false);
        $home->assertSee('Beranda', false);
        $home->assertSee('Katalog', false);
        $home->assertSee('Panduan', false);
        $home->assertSee('Tanya Jawab', false);
        $home->assertSee('Lokasi', false);
        $home->assertSee('class="btn-sage', false);

        $katalog = $this->get('/katalog');
        $katalog->assertOk();
        $katalog->assertSee('class="desktop-nav"', false);
        $katalog->assertSee('id="gloss-nav-drawer"', false);
    }

    public function test_landing_page_renders_voucher_games_tabs_real_product_photos_and_sequential_chapters(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();
        $this->assertIsString($html);

        $guidePos = strpos($html, 'id="ukuran"');
        $voucherPos = strpos($html, 'id="voucher-spesial"');
        $faqPos = strpos($html, 'id="tanya-jawab"');
        $locationPos = strpos($html, 'id="lokasi-studio"');

        $this->assertIsInt($guidePos);
        $this->assertIsInt($voucherPos);
        $this->assertIsInt($faqPos);
        $this->assertIsInt($locationPos);
        $this->assertLessThan($voucherPos, $guidePos);
        $this->assertLessThan($faqPos, $voucherPos);
        $this->assertLessThan($locationPos, $faqPos);

        // Both games enabled: tab switcher + both panels + real product image URLs
        $response->assertSee('role="tablist" aria-label="Pilih permainan voucher"', false);
        $response->assertSee('PUTAR RODA', false);
        $response->assertSee('COCOKKAN KOLEKSI', false);
        $response->assertSee('Putar roda, klaim potongan khusus.', false);
        $response->assertSee('MULAI PERMAINAN', false);
        $response->assertSee('SALIN KODE', false);
        $response->assertSee('CO VIA WHATSAPP', false);
        $response->assertSee('glossVoucherGames(', false);
        $response->assertSee('class="voucher-game__card" data-reveal="split"', false);
        $response->assertSee('id="voucher-panel-wheel"', false);
        $response->assertSee('id="voucher-panel-match"', false);
        $response->assertSee('images/logo/logo-dark.webp', false);
        $response->assertSee('matchProducts:', false);
        $response->assertSee('Merah%20Delima%20Elegan.webp', false);
        $response->assertSee('<span class="voucher-game__chapter" aria-hidden="true">/ 04</span>', false);
        $response->assertSee('<span class="faq-section__chapter" aria-hidden="true">/ 05</span>', false);
        $response->assertSee('<span class="studio-location__chapter" aria-hidden="true">/ 06</span>', false);

        // Verify matchProducts passed to view contains 4 active products with real image URLs
        $matchProducts = $response->viewData('matchProducts');
        $this->assertIsArray($matchProducts);
        $this->assertCount(4, $matchProducts);
        foreach ($matchProducts as $item) {
            $this->assertArrayHasKey('id', $item);
            $this->assertArrayHasKey('name', $item);
            $this->assertArrayHasKey('image_url', $item);
            $this->assertStringContainsString('/images/product/', $item['image_url']);
        }

        // Only Putar Roda enabled: hide tab switcher, keep wheel panel & chapter 04/05/06
        $settings = SiteSetting::current();
        $settings->update(['spin_wheel_enabled' => true, 'match_game_enabled' => false]);

        $wheelOnly = $this->get('/');
        $wheelOnly->assertOk();
        $wheelOnly->assertSee('id="voucher-spesial"', false);
        $wheelOnly->assertDontSee('role="tablist" aria-label="Pilih permainan voucher"', false);
        $wheelOnly->assertSee('id="voucher-panel-wheel"', false);
        $wheelOnly->assertDontSee('id="voucher-panel-match"', false);
        $wheelOnly->assertSee('<span class="voucher-game__chapter" aria-hidden="true">/ 04</span>', false);
        $wheelOnly->assertSee('<span class="faq-section__chapter" aria-hidden="true">/ 05</span>', false);
        $wheelOnly->assertSee('<span class="studio-location__chapter" aria-hidden="true">/ 06</span>', false);

        // Only Cocokkan Koleksi enabled: hide tab switcher, render match panel & chapter 04/05/06
        $settings->update(['spin_wheel_enabled' => false, 'match_game_enabled' => true]);

        $matchOnly = $this->get('/');
        $matchOnly->assertOk();
        $matchOnly->assertSee('id="voucher-spesial"', false);
        $matchOnly->assertDontSee('role="tablist" aria-label="Pilih permainan voucher"', false);
        $matchOnly->assertDontSee('id="voucher-panel-wheel"', false);
        $matchOnly->assertSee('id="voucher-panel-match"', false);
        $matchOnly->assertSee('Cocokkan 4 pasang koleksi dalam 45 detik.', false);
        $matchOnly->assertSee('<span class="voucher-game__chapter" aria-hidden="true">/ 04</span>', false);
        $matchOnly->assertSee('<span class="faq-section__chapter" aria-hidden="true">/ 05</span>', false);
        $matchOnly->assertSee('<span class="studio-location__chapter" aria-hidden="true">/ 06</span>', false);

        // Both games disabled: hide section completely and shift FAQ/Location chapters to 04/05
        $settings->update(['spin_wheel_enabled' => false, 'match_game_enabled' => false]);

        $disabledResponse = $this->get('/');
        $disabledResponse->assertOk();
        $disabledResponse->assertDontSee('id="voucher-spesial"', false);
        $disabledResponse->assertSee('<span class="faq-section__chapter" aria-hidden="true">/ 04</span>', false);
        $disabledResponse->assertSee('<span class="studio-location__chapter" aria-hidden="true">/ 05</span>', false);
    }
}
