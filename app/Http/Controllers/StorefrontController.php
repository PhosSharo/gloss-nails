<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Support\Storefront\StorefrontAssets;
use App\Support\Storefront\StorefrontProductMapper;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::current();

        $products = Product::query()
            ->where('is_available', true)
            ->with('category')
            ->orderBy('name')
            ->get();

        $curatedProducts = Product::query()
            ->where('is_available', true)
            ->with('category')
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(6)
            ->get();

        $productsJson = StorefrontProductMapper::collectionToJsonArray($products);
        $curatedJson = StorefrontProductMapper::collectionToJsonArray($curatedProducts);
        $heroImageUrl = StorefrontProductMapper::heroUrl($settings->hero_image);
        $lookbookUrls = StorefrontAssets::lookbook();

        return view('storefront.index', compact(
            'settings',
            'products',
            'productsJson',
            'curatedJson',
            'heroImageUrl',
            'lookbookUrls',
        ));
    }

    public function catalog(): View
    {
        $settings = SiteSetting::current();

        $categories = Category::query()
            ->orderBy('sort_order')
            ->get();

        $products = Product::query()
            ->where('is_available', true)
            ->with('category')
            ->orderBy('name')
            ->get();

        $productsJson = StorefrontProductMapper::collectionToJsonArray($products);
        $heroImageUrl = StorefrontProductMapper::heroUrl($settings->hero_image);
        $initialCategory = request()->query('kategori', 'all');
        $categorySlugs = $categories->pluck('slug')->all();

        if ($initialCategory !== 'all' && ! in_array($initialCategory, $categorySlugs, true)) {
            $initialCategory = 'all';
        }

        return view('storefront.katalog', compact(
            'settings',
            'categories',
            'products',
            'productsJson',
            'heroImageUrl',
            'initialCategory',
        ));
    }
}
