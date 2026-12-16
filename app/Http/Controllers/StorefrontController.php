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

        $categories = Category::query()
            ->orderBy('sort_order')
            ->with([
                'products' => function ($query): void {
                    $query->where('is_available', true)->orderBy('name');
                },
            ])
            ->get();

        $products = Product::query()
            ->where('is_available', true)
            ->with('category')
            ->orderBy('name')
            ->get();

        $productsJson = StorefrontProductMapper::collectionToJsonArray($products);
        $heroImageUrl = StorefrontProductMapper::heroUrl($settings->hero_image);
        $lookbookUrls = StorefrontAssets::lookbook();

        return view('storefront.index', compact(
            'settings',
            'categories',
            'products',
            'productsJson',
            'heroImageUrl',
            'lookbookUrls',
        ));
    }
}
