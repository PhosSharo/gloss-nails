<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\Storefront\StorefrontCache;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $this->seed(DatabaseSeeder::class);

        return User::query()->where('email', 'admin@gmail.com')->firstOrFail();
    }

    public function test_guest_is_redirected_from_admin_products(): void
    {
        $this->get('/admin/produk')->assertRedirect('/admin/login');
    }

    public function test_admin_login_form_posts_over_https_behind_a_proxy(): void
    {
        $this->get('/admin/login', ['X-Forwarded-Proto' => 'https'])
            ->assertSee('action="https://', false);
    }

    public function test_admin_login_and_logout(): void
    {
        $user = $this->adminUser();

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'pct-admin123',
        ])->assertRedirect('/admin/produk');

        $this->assertAuthenticatedAs($user);

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_admin_login_rejects_invalid_credentials(): void
    {
        $user = $this->adminUser();

        $this->from('/admin/login')
            ->post('/admin/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_product_crud_toggle_and_cache_invalidation(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $user = $this->adminUser();
        $this->actingAs($user);

        $category = Category::query()->firstOrFail();

        $this->get('/')->assertOk();
        foreach (StorefrontCache::keys() as $key) {
            Cache::forget($key);
        }
        $this->get('/')->assertOk();
        $this->assertTrue(Cache::has(StorefrontCache::KEY_FEATURED_PRODUCTS));

        $create = $this->post('/admin/produk', [
            'category_id' => $category->id,
            'name' => 'Admin Test Product',
            'description' => 'Dibuat lewat panel admin.',
            'price' => 120000,
            'discount_price' => '',
            'badge' => '',
            'is_available' => '1',
            'is_featured' => '0',
            'photos' => [UploadedFile::fake()->image('produk.jpg', 600, 600)],
        ]);

        $create->assertRedirect('/admin/produk');

        $product = Product::query()->where('slug', 'admin-test-product')->first();
        $this->assertNotNull($product);
        $this->assertSame('Admin Test Product', $product->name);

        foreach (StorefrontCache::keys() as $key) {
            $this->assertFalse(Cache::has($key), "Expected cache cleared after create [{$key}]");
        }

        $this->patch('/admin/produk/'.$product->id.'/toggle')
            ->assertRedirect();

        $product->refresh();
        $this->assertFalse($product->is_available);

        $this->put('/admin/produk/'.$product->id, [
            'category_id' => $category->id,
            'name' => 'Admin Test Product Updated',
            'price' => 130000,
            'is_available' => '1',
            'is_featured' => '1',
            'keep_images' => $product->images ?? [],
        ])->assertRedirect('/admin/produk');

        $product->refresh();
        $this->assertSame('admin-test-product-updated', $product->slug);
        $this->assertTrue($product->is_featured);

        $this->delete('/admin/produk/'.$product->id)
            ->assertRedirect('/admin/produk');

        $this->assertNull(Product::query()->find($product->id));
    }

    public function test_category_crud_and_delete_guard(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $this->post('/admin/kategori', [
            'name' => 'Kategori Uji',
            'sort_order' => 99,
        ])->assertRedirect('/admin/kategori');

        $category = Category::query()->where('slug', 'kategori-uji')->first();
        $this->assertNotNull($category);

        $this->put('/admin/kategori/'.$category->id, [
            'name' => 'Kategori Uji Diubah',
            'sort_order' => 50,
        ])->assertRedirect('/admin/kategori');

        $category->refresh();
        $this->assertSame('kategori-uji-diubah', $category->slug);

        $productCategory = Category::query()->has('products')->firstOrFail();

        $this->from('/admin/kategori')
            ->delete('/admin/kategori/'.$productCategory->id)
            ->assertRedirect('/admin/kategori')
            ->assertSessionHas('error');

        $this->delete('/admin/kategori/'.$category->id)
            ->assertRedirect('/admin/kategori');

        $this->assertNull(Category::query()->find($category->id));
    }

    public function test_admin_products_page_has_no_livewire_markers(): void
    {
        $user = $this->adminUser();

        $response = $this->actingAs($user)->get('/admin/produk');

        $response->assertOk();
        $response->assertDontSee('wire:', false);
        $response->assertDontSee('livewire', false);
    }

    public function test_guest_is_redirected_from_admin_settings(): void
    {
        $this->get('/admin/pengaturan')->assertRedirect('/admin/login');
        $this->put('/admin/pengaturan', [])->assertRedirect('/admin/login');
    }

    public function test_admin_can_update_store_and_ai_settings_and_storefront_reflects_changes(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        $settings = SiteSetting::current();
        $settings->forceFill([
            'ai_api_key' => 'sk-existing-secret-9988',
        ])->save();

        // Warm storefront and settings cache first
        $this->get('/')->assertOk();
        $this->get('/katalog')->assertOk();

        $editPage = $this->get('/admin/pengaturan');
        $editPage->assertOk();
        $editPage->assertSee('Kontak &amp; Kanal Toko', false);
        $editPage->assertSee('Asisten Tanya AI', false);
        $editPage->assertSee('Status Koneksi', false);
        $editPage->assertSee('Catatan Pengaturan', false);
        $editPage->assertSee('••••••••9988', false);
        $editPage->assertDontSee('sk-existing-secret-9988', false);

        // Update store + AI settings while leaving ai_api_key blank (preserves existing key)
        $this->put('/admin/pengaturan', [
            'brand_name' => 'Gloss Studio Baru',
            'whatsapp_number' => '+62 812-9999-1122',
            'shopee_store_url' => 'https://shopee.co.id/gloss-baru',
            'instagram_url' => 'https://www.instagram.com/glossbaru',
            'tiktok_url' => 'https://www.tiktok.com/@glossbaru',
            'hero_title' => 'Kuku Elegan Harian',
            'hero_subtitle' => 'Handmade premium siap pakai dalam hitungan menit.',
            'chatbot_enabled' => '0',
            'ai_provider' => 'anthropic',
            'ai_model' => 'claude-sonnet-4-20250514',
            'ai_api_key' => '',
            'ai_system_prompt' => 'Jawab ramah dan singkat.',
        ])
            ->assertRedirect('/admin/pengaturan')
            ->assertSessionHas('status');

        $fresh = SiteSetting::current()->fresh();
        $this->assertNotNull($fresh);
        $this->assertSame('Gloss Studio Baru', $fresh->brand_name);
        $this->assertSame('6281299991122', $fresh->whatsapp_number);
        $this->assertSame('https://shopee.co.id/gloss-baru', $fresh->shopee_store_url);
        $this->assertSame('https://www.instagram.com/glossbaru', $fresh->instagram_url);
        $this->assertSame('https://www.tiktok.com/@glossbaru', $fresh->tiktok_url);
        $this->assertFalse($fresh->chatbot_enabled);
        $this->assertSame('anthropic', $fresh->ai_provider);
        $this->assertSame('claude-sonnet-4-20250514', $fresh->ai_model);
        $this->assertSame('sk-existing-secret-9988', $fresh->ai_api_key);
        $this->assertSame('Jawab ramah dan singkat.', $fresh->ai_system_prompt);

        // Storefront immediately reflects updated brand, WhatsApp, social URLs, and disabled Tanya AI
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('Gloss Studio Baru', false);
        $home->assertSee('https://wa.me/6281299991122', false);
        $home->assertSee('https://shopee.co.id/gloss-baru', false);
        $home->assertSee('https://www.instagram.com/glossbaru', false);
        $home->assertSee('https://www.tiktok.com/@glossbaru', false);
        $home->assertDontSee('gloss-open-chatbot', false);

        $katalog = $this->get('/katalog');
        $katalog->assertOk();
        $katalog->assertSee('https://wa.me/6281299991122', false);
        $katalog->assertDontSee('gloss-open-chatbot', false);

        // Re-enable Tanya AI and rotate API key
        $this->put('/admin/pengaturan', [
            'brand_name' => 'Gloss Studio Baru',
            'whatsapp_number' => '6281299991122',
            'chatbot_enabled' => '1',
            'ai_provider' => 'openai',
            'ai_model' => 'gpt-4o-mini',
            'ai_api_key' => 'sk-new-secret-4321',
        ])->assertRedirect('/admin/pengaturan');

        $fresh->refresh();
        $this->assertTrue($fresh->chatbot_enabled);
        $this->assertSame('sk-new-secret-4321', $fresh->ai_api_key);

        $this->get('/')->assertOk()->assertSee('gloss-open-chatbot', false);
    }

    public function test_admin_settings_validates_inputs_in_bahasa_indonesia(): void
    {
        $user = $this->adminUser();

        $this->actingAs($user)
            ->from('/admin/pengaturan')
            ->put('/admin/pengaturan', [
                'brand_name' => '',
                'whatsapp_number' => 'bukan-nomor',
                'shopee_store_url' => 'not-a-url',
                'ai_provider' => 'unknown-provider',
                'store_location_map_url' => 'not-a-maps-url',
                'voucher_duration_hours' => 0,
                'voucher_promo_ends_at' => 'bukan-tanggal-valid',
            ])
            ->assertRedirect('/admin/pengaturan')
            ->assertSessionHasErrors([
                'brand_name',
                'whatsapp_number',
                'shopee_store_url',
                'ai_provider',
                'store_location_map_url',
                'voucher_duration_hours',
                'voucher_promo_ends_at',
            ]);
    }

    public function test_admin_can_update_and_toggle_store_location_settings(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        // Warm storefront and settings cache
        $this->get('/')->assertOk()->assertSee('id="lokasi-studio"', false);

        $editPage = $this->get('/admin/pengaturan');
        $editPage->assertOk();
        $editPage->assertSee('Lokasi Studio', false);
        $editPage->assertSee('Glossnails Studio', false);

        $this->put('/admin/pengaturan', [
            'brand_name' => 'Gloss Nails',
            'ai_provider' => 'openai',
            'store_location_enabled' => '1',
            'store_location_name' => 'Glossnails Atelier Senopati',
            'store_location_address' => 'Jl. Senopati No. 12, Kebayoran Baru, Jakarta Selatan',
            'store_location_hours' => 'Selasa – Minggu, 11.00 – 20.00 WIB',
            'store_location_map_query' => 'Jl. Senopati No. 12, Jakarta Selatan',
            'store_location_map_url' => 'https://maps.google.com/?q=Jl.+Senopati+No.+12,+Jakarta+Selatan',
        ])->assertRedirect('/admin/pengaturan');

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('id="lokasi-studio"', false);
        $home->assertSee('Glossnails Atelier Senopati', false);
        $home->assertSee('Jl. Senopati No. 12, Kebayoran Baru, Jakarta Selatan', false);
        $home->assertSee('Selasa – Minggu, 11.00 – 20.00 WIB', false);
        $home->assertSee('https://maps.google.com/maps?q=Jl.+Senopati+No.+12%2C+Jakarta+Selatan&amp;z=15&amp;output=embed', false);
        $home->assertSee('https://maps.google.com/?q=Jl.+Senopati+No.+12,+Jakarta+Selatan', false);

        // Disable studio location visibility
        $this->put('/admin/pengaturan', [
            'brand_name' => 'Gloss Nails',
            'ai_provider' => 'openai',
            'store_location_enabled' => '0',
        ])->assertRedirect('/admin/pengaturan');

        $fresh = SiteSetting::current()->fresh();
        $this->assertNotNull($fresh);
        $this->assertFalse($fresh->store_location_enabled);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="lokasi-studio"', false)
            ->assertDontSee('Glossnails Atelier Senopati', false);
    }

    public function test_admin_can_update_and_toggle_voucher_mini_game_settings(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);

        // Warm storefront and settings cache
        $this->get('/')->assertOk()->assertSee('id="voucher-spesial"', false);

        $editPage = $this->get('/admin/pengaturan');
        $editPage->assertOk();
        $editPage->assertSee('Voucher &amp; Mini-Game', false);
        $editPage->assertSee('name="spin_wheel_enabled"', false);
        $editPage->assertSee('name="match_game_enabled"', false);
        $editPage->assertSee('name="voucher_duration_hours"', false);
        $editPage->assertSee('name="voucher_promo_ends_at"', false);

        $this->put('/admin/pengaturan', [
            'brand_name' => 'Gloss Nails',
            'ai_provider' => 'openai',
            'spin_wheel_enabled' => '1',
            'match_game_enabled' => '1',
            'voucher_duration_hours' => '48',
            'voucher_promo_ends_at' => '2026-12-31T23:59',
        ])->assertRedirect('/admin/pengaturan');

        $fresh = SiteSetting::current()->fresh();
        $this->assertNotNull($fresh);
        $this->assertTrue($fresh->spin_wheel_enabled);
        $this->assertTrue($fresh->match_game_enabled);
        $this->assertSame(48, $fresh->voucher_duration_hours);
        $this->assertSame('2026-12-31 23:59', $fresh->voucher_promo_ends_at?->format('Y-m-d H:i'));

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('id="voucher-spesial"', false);
        $home->assertSee('48:00:00', false);
        $home->assertSee('2026-12-31T23:59:00+00:00', false);
        $home->assertSee('role="tablist" aria-label="Pilih permainan voucher"', false);
        $home->assertSee('<span class="voucher-game__chapter" aria-hidden="true">/ 04</span>', false);
        $home->assertSee('<span class="faq-section__chapter" aria-hidden="true">/ 05</span>', false);
        $home->assertSee('<span class="studio-location__chapter" aria-hidden="true">/ 06</span>', false);

        // Toggle only Cocokkan Koleksi on
        $this->put('/admin/pengaturan', [
            'brand_name' => 'Gloss Nails',
            'ai_provider' => 'openai',
            'spin_wheel_enabled' => '0',
            'match_game_enabled' => '1',
            'voucher_duration_hours' => '12',
            'voucher_promo_ends_at' => '',
        ])->assertRedirect('/admin/pengaturan');

        $fresh->refresh();
        $this->assertFalse($fresh->spin_wheel_enabled);
        $this->assertTrue($fresh->match_game_enabled);
        $this->assertSame(12, $fresh->voucher_duration_hours);
        $this->assertNull($fresh->voucher_promo_ends_at);

        $matchOnlyHome = $this->get('/');
        $matchOnlyHome->assertOk();
        $matchOnlyHome->assertSee('id="voucher-spesial"', false);
        $matchOnlyHome->assertDontSee('role="tablist" aria-label="Pilih permainan voucher"', false);
        $matchOnlyHome->assertSee('id="voucher-panel-match"', false);
        $matchOnlyHome->assertDontSee('id="voucher-panel-wheel"', false);
        $matchOnlyHome->assertSee('12:00:00', false);

        // Disable both mini-games and ensure section hides & chapters shift sequentially
        $this->put('/admin/pengaturan', [
            'brand_name' => 'Gloss Nails',
            'ai_provider' => 'openai',
            'spin_wheel_enabled' => '0',
            'match_game_enabled' => '0',
            'voucher_duration_hours' => '24',
            'voucher_promo_ends_at' => '',
        ])->assertRedirect('/admin/pengaturan');

        $fresh->refresh();
        $this->assertFalse($fresh->spin_wheel_enabled);
        $this->assertFalse($fresh->match_game_enabled);
        $this->assertSame(24, $fresh->voucher_duration_hours);

        $homeDisabled = $this->get('/');
        $homeDisabled->assertOk();
        $homeDisabled->assertDontSee('id="voucher-spesial"', false);
        $homeDisabled->assertDontSee('Putar roda, klaim potongan khusus.', false);
        $homeDisabled->assertSee('<span class="faq-section__chapter" aria-hidden="true">/ 04</span>', false);
        $homeDisabled->assertSee('<span class="studio-location__chapter" aria-hidden="true">/ 05</span>', false);
    }

    public function test_admin_can_save_groq_gemini_and_xai_providers_and_sees_server_default_key_badge(): void
    {
        config()->set('services.ai.default_provider', 'groq');
        config()->set('services.ai.groq.api_key', 'gsk-server-default-secret');
        config()->set('services.ai.gemini.api_key', 'AQ.server-default-secret');

        $user = $this->adminUser();
        $this->actingAs($user);

        // Fresh install seeder defaults to configured default provider (groq) and chatbot enabled
        $seeded = SiteSetting::current();
        $this->assertTrue($seeded->chatbot_enabled);
        $this->assertSame('groq', $seeded->ai_provider);
        $this->assertNull($seeded->ai_model);
        $this->assertNull($seeded->ai_api_key);

        $editPage = $this->get('/admin/pengaturan');
        $editPage->assertOk();
        $editPage->assertSee('Groq Default', false);
        $editPage->assertSee('Gemini Default', false);
        $editPage->assertSee('Custom Provider', false);
        $editPage->assertSee('value="preset_groq"', false);
        $editPage->assertSee('value="preset_gemini"', false);
        $editPage->assertSee('value="custom"', false);
        $editPage->assertSee("mode: 'preset_groq'", false);
        $editPage->assertSee("provider: 'openai'", false);
        $editPage->assertSee('placeholder="gpt-4o-mini…"', false);
        $editPage->assertSee('OpenAI', false);
        $editPage->assertSee('Anthropic', false);
        $editPage->assertSee('Groq', false);
        $editPage->assertSee('Google Gemini', false);
        $editPage->assertSee('xAI Grok', false);
        $editPage->assertSee('Menggunakan default key server', false);
        $editPage->assertSee('Default key server', false);
        $editPage->assertSee('Groq · openai/gpt-oss-20b', false);
        $editPage->assertDontSee('gsk-server-default-secret', false);
        $editPage->assertDontSee('AQ.server-default-secret', false);

        // Seed a stale custom config (like old openai + grok-4.3 + saved key), then click Groq Default preset
        $seeded->forceFill([
            'ai_provider' => 'openai',
            'ai_model' => 'grok-4.3',
            'ai_api_key' => 'gsk-stale-custom-key',
        ])->save();

        $this->put('/admin/pengaturan', [
            'brand_name' => 'Gloss Nails',
            'chatbot_enabled' => '1',
            'ai_mode' => 'preset_groq',
        ])
            ->assertRedirect('/admin/pengaturan')
            ->assertSessionHas('status');

        $fresh = SiteSetting::current()->fresh();
        $this->assertNotNull($fresh);
        $this->assertSame('groq', $fresh->ai_provider);
        $this->assertNull($fresh->ai_model);
        $this->assertNull($fresh->ai_api_key);

        // Click Gemini Default preset without re-pasting keys
        $this->put('/admin/pengaturan', [
            'brand_name' => 'Gloss Nails',
            'chatbot_enabled' => '1',
            'ai_mode' => 'preset_gemini',
        ])
            ->assertRedirect('/admin/pengaturan')
            ->assertSessionHas('status');

        $fresh->refresh();
        $this->assertSame('gemini', $fresh->ai_provider);
        $this->assertNull($fresh->ai_model);
        $this->assertNull($fresh->ai_api_key);

        $geminiPage = $this->get('/admin/pengaturan');
        $geminiPage->assertOk();
        $geminiPage->assertSee('Google Gemini · gemini-flash-latest', false);
        $geminiPage->assertSee('Menggunakan default key server', false);
        $geminiPage->assertSee('Default key server', false);

        // Switch to Custom Provider with xAI Grok (no env default key configured)
        $this->put('/admin/pengaturan', [
            'brand_name' => 'Gloss Nails',
            'chatbot_enabled' => '1',
            'ai_mode' => 'custom',
            'ai_provider' => 'xai',
            'ai_model' => '',
            'ai_api_key' => '',
        ])
            ->assertRedirect('/admin/pengaturan')
            ->assertSessionHas('status');

        $fresh->refresh();
        $this->assertSame('xai', $fresh->ai_provider);
        $this->assertNull($fresh->ai_model);

        $xaiPage = $this->get('/admin/pengaturan');
        $xaiPage->assertOk();
        $xaiPage->assertSee('xAI Grok · grok-4.7', false);
        $xaiPage->assertSee('Belum diisi', false);
    }
}
