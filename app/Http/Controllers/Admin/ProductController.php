<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\WebpImageStorage;
use App\Support\Admin\AdminProductBadges;
use App\Support\Admin\UniqueSlug;
use App\Support\Storefront\StorefrontProductMapper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('kategori');
        $status = $request->query('status');

        $query = Product::query()->with('category')->orderBy('name');

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        if (is_numeric($categoryId)) {
            $query->where('category_id', (int) $categoryId);
        }

        if ($status === 'tampil') {
            $query->where('is_available', true);
        } elseif ($status === 'sembunyi') {
            $query->where('is_available', false);
        }

        $products = $query->get();

        $total = Product::query()->count();
        $visible = Product::query()->where('is_available', true)->count();
        $hidden = $total - $visible;
        $featuredCount = Product::query()->where('is_featured', true)->count();
        $promoCount = Product::query()
            ->whereNotNull('discount_price')
            ->where('discount_price', '>', 0)
            ->count();
        $categoryCount = Category::query()->count();
        $withoutShopeeCount = Product::query()
            ->where(function ($q): void {
                $q->whereNull('shopee_url')->orWhere('shopee_url', '');
            })
            ->count();

        $categoryDistribution = Category::query()
            ->withCount('products')
            ->orderByDesc('products_count')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $categoryTotal = max(1, (int) $categoryDistribution->sum('products_count'));

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'kategori' => is_numeric($categoryId) ? (int) $categoryId : null,
                'status' => in_array($status, ['tampil', 'sembunyi'], true) ? $status : null,
            ],
            'stats' => [
                'total' => $total,
                'visible' => $visible,
                'hidden' => $hidden,
                'featured' => $featuredCount,
                'promo' => $promoCount,
                'categories' => $categoryCount,
                'without_shopee' => $withoutShopeeCount,
            ],
            'categoryDistribution' => $categoryDistribution,
            'categoryTotal' => $categoryTotal,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'is_available' => true,
                'is_featured' => false,
            ]),
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get(),
            'badges' => AdminProductBadges::options(),
        ]);
    }

    public function store(Request $request, WebpImageStorage $webpImageStorage): RedirectResponse
    {
        $data = $this->validatedProduct($request);

        $data['slug'] = UniqueSlug::for(Product::class, $data['name']);
        $data['images'] = $this->storeUploadedImages($request, $webpImageStorage, []);

        Product::query()->create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $product->load('category');

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get(),
            'badges' => AdminProductBadges::options(),
        ]);
    }

    public function update(Request $request, Product $product, WebpImageStorage $webpImageStorage): RedirectResponse
    {
        $data = $this->validatedProduct($request);

        $data['slug'] = UniqueSlug::for(Product::class, $data['name'], $product->id);

        $keepImages = collect($request->input('keep_images', []))
            ->filter(fn ($path): bool => is_string($path) && $path !== '')
            ->values()
            ->all();

        $removed = array_values(array_diff($product->images ?? [], $keepImages));
        $this->deleteStoredImages($removed);

        $newImages = $this->storeUploadedImages($request, $webpImageStorage, []);
        $data['images'] = array_values(array_merge($keepImages, $newImages));

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil disimpan.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteStoredImages($product->images ?? []);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil dihapus.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_available' => ! $product->is_available]);

        $label = $product->is_available ? 'Tampil di Toko' : 'Disembunyikan';

        return redirect()
            ->back()
            ->with('status', 'Status produk diubah: '.$label.'.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedProduct(Request $request): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'discount_price' => ['nullable', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', Rule::in(array_keys(array_filter(AdminProductBadges::options(), fn (string $k): bool => $k !== '', ARRAY_FILTER_USE_KEY)))],
            'shopee_url' => ['nullable', 'url', 'max:2048'],
            'tiktok_url' => ['nullable', 'url', 'max:2048'],
            'is_available' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'photos' => ['nullable', 'array', 'max:8'],
            'photos.*' => ['image', 'max:5120'],
            'keep_images' => ['nullable', 'array'],
            'keep_images.*' => ['string', 'max:2048'],
        ], [
            'category_id.required' => 'Pilih kategori.',
            'name.required' => 'Nama produk wajib diisi.',
            'price.required' => 'Harga normal wajib diisi.',
        ]);

        return [
            'category_id' => (int) $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => (int) $validated['price'],
            'discount_price' => isset($validated['discount_price']) && $validated['discount_price'] !== ''
                ? (int) $validated['discount_price']
                : null,
            'badge' => AdminProductBadges::normalize($validated['badge'] ?? null),
            'shopee_url' => $validated['shopee_url'] ?? null,
            'tiktok_url' => $validated['tiktok_url'] ?? null,
            'is_available' => $request->boolean('is_available'),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    /**
     * @param  list<string>  $existing
     * @return list<string>
     */
    private function storeUploadedImages(Request $request, WebpImageStorage $webpImageStorage, array $existing): array
    {
        /** @var list<UploadedFile> $files */
        $files = $request->file('photos', []);
        $paths = $existing;

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }

            if (count($paths) >= 8) {
                break;
            }

            $paths[] = $webpImageStorage->store($file, 'products');
        }

        return $paths;
    }

    /**
     * @param  list<string>  $paths
     */
    private function deleteStoredImages(array $paths): void
    {
        $disk = Storage::disk(config('filesystems.default'));

        foreach ($paths as $path) {
            if (is_string($path) && $path !== '' && $disk->exists($path)) {
                $disk->delete($path);
            }
        }
    }

    public static function thumbnailUrl(Product $product): ?string
    {
        $images = $product->images ?? [];
        $first = is_array($images) ? ($images[0] ?? null) : null;

        if (! is_string($first) || $first === '') {
            return null;
        }

        return StorefrontProductMapper::imageUrls([$first])[0] ?? null;
    }
}