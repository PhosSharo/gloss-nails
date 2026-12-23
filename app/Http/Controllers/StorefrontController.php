<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Support\Storefront\StorefrontCache;
use App\Support\Storefront\StorefrontProductMapper;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::current();

        $products = StorefrontCache::catalogProducts();
        $curatedProducts = StorefrontCache::featuredProducts();
        $categories = StorefrontCache::categories();

        $productsJson = StorefrontProductMapper::collectionToJsonArray($products);
        $curatedJson = StorefrontProductMapper::collectionToJsonArray($curatedProducts);
        $heroImageUrl = StorefrontProductMapper::heroUrl($settings->hero_image);
        $totalProducts = $products->count();

        $matchProducts = collect($curatedJson)
            ->concat($productsJson)
            ->unique('id')
            ->filter(fn (array $item): bool => ! empty($item['images'][0]))
            ->take(4)
            ->map(fn (array $item): array => [
                'id' => (int) $item['id'],
                'name' => (string) $item['name'],
                'image_url' => (string) $item['images'][0],
            ])
            ->values()
            ->all();

        return view('storefront.index', compact(
            'settings',
            'products',
            'productsJson',
            'curatedJson',
            'matchProducts',
            'heroImageUrl',
            'totalProducts',
            'categories',
        ));
    }

    public function catalog(): View
    {
        $settings = SiteSetting::current();

        $categories = StorefrontCache::categories();
        $products = StorefrontCache::catalogProducts();

        $productsJson = StorefrontProductMapper::collectionToJsonArray($products);
        $heroImageUrl = StorefrontProductMapper::heroUrl($settings->hero_image);
        $initialCategory = request()->query('kategori', 'all');
        $categorySlugs = $categories->pluck('slug')->all();

        if ($initialCategory !== 'all' && ! in_array($initialCategory, $categorySlugs, true)) {
            $initialCategory = 'all';
        }

        $totalProducts = $products->count();

        return view('storefront.katalog', compact(
            'settings',
            'categories',
            'products',
            'productsJson',
            'heroImageUrl',
            'initialCategory',
            'totalProducts',
        ));
    }
}
