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

        return view('storefront.index', compact(
            'settings',
            'products',
            'productsJson',
            'curatedJson',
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
