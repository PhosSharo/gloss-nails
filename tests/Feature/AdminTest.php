<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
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

        return User::query()->where('email', 'test@example.com')->firstOrFail();
    }

    public function test_guest_is_redirected_from_admin_products(): void
    {
        $this->get('/admin/produk')->assertRedirect('/admin/login');
    }

    public function test_admin_login_and_logout(): void
    {
        $user = $this->adminUser();

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password',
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
}
