<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_slug' => 'nude-natural',
                'slug' => 'rose-milk-nude',
                'name' => 'Rose Milk Nude',
                'description' => 'Press-on nude lembut dengan finish glossy. Cocok untuk daily look dan meeting.
                Sudah termasuk perekat, file mini, dan stik pengering.',
                'price' => 89000,
                'discount_price' => 69000,
                'images' => ['images/storefront/products/rose-milk-nude-1.webp', 'images/storefront/products/rose-milk-nude-2.webp'],
                'badge' => 'Best Seller',
                'shopee_url' => 'https://shopee.co.id/gloss-nails/rose-milk-nude',
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_slug' => 'nude-natural',
                'slug' => 'latte-cream',
                'name' => 'Latte Cream',
                'description' => 'Warna latte krem hangat, bentuk almond medium. Tahan hingga 14 hari dengan perawatan tepat.',
                'price' => 85000,
                'discount_price' => null,
                'images' => ['images/storefront/products/latte-cream-1.webp'],
                'badge' => null,
                'shopee_url' => 'https://shopee.co.id/gloss-nails/latte-cream',
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'category_slug' => 'glitter-glam',
                'slug' => 'champagne-sparkle',
                'name' => 'Champagne Sparkle',
                'description' => 'Glitter champagne halus di atas base rose gold. Perfect untuk dinner date dan weekend.',
                'price' => 99000,
                'discount_price' => 79000,
                'images' => ['images/storefront/products/champagne-sparkle-1.webp', 'images/storefront/products/champagne-sparkle-2.webp'],
                'badge' => 'New',
                'shopee_url' => 'https://shopee.co.id/gloss-nails/champagne-sparkle',
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_slug' => 'french-tips',
                'slug' => 'classic-french-almond',
                'name' => 'Classic French Almond',
                'description' => 'French tip klasik dengan smile line rapi. Tips almond yang memanjangkan jari.',
                'price' => 85000,
                'discount_price' => null,
                'images' => ['images/storefront/products/classic-french-almond-1.webp', 'images/storefront/products/classic-french-almond-2.webp'],
                'badge' => null,
                'shopee_url' => 'https://shopee.co.id/gloss-nails/classic-french-almond',
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_slug' => 'bold-art',
                'slug' => 'cherry-gloss-red',
                'name' => 'Cherry Gloss Red',
                'description' => 'Merah ceri glossy bold. Satu set lengkap ukuran XS–L untuk semua bentuk kuku.',
                'price' => 79000,
                'discount_price' => 59000,
                'images' => ['images/storefront/products/cherry-gloss-red-1.webp'],
                'badge' => 'Promo',
                'shopee_url' => 'https://shopee.co.id/gloss-nails/cherry-gloss-red',
                'tiktok_url' => 'https://www.tiktok.com/@glossnails',
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'category_slug' => 'bridal-special',
                'slug' => 'pearl-bridal',
                'name' => 'Pearl Bridal',
                'description' => 'Set bridal dengan aksen mutiara mini dan base ivory satin. Elegan untuk hari H.',
                'price' => 129000,
                'discount_price' => 99000,
                'images' => ['images/storefront/products/pearl-bridal-1.webp', 'images/storefront/products/pearl-bridal-2.webp'],
                'badge' => 'Limited',
                'shopee_url' => 'https://shopee.co.id/gloss-nails/pearl-bridal',
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_slug' => 'bold-art',
                'slug' => 'midnight-chrome',
                'name' => 'Midnight Chrome',
                'description' => 'Finish chrome biru gelap dengan efek mirror. Statement look untuk malam.',
                'price' => 109000,
                'discount_price' => null,
                'images' => ['images/storefront/products/midnight-chrome-1.webp'],
                'badge' => null,
                'shopee_url' => 'https://shopee.co.id/gloss-nails/midnight-chrome',
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'category_slug' => 'glitter-glam',
                'slug' => 'lavender-haze',
                'name' => 'Lavender Haze',
                'description' => 'Soft lavender dengan shimmer halus. Feminine dan cocok kulit medium-warm.',
                'price' => 89000,
                'discount_price' => 69000,
                'images' => ['images/storefront/products/lavender-haze-1.webp'],
                'badge' => null,
                'shopee_url' => 'https://shopee.co.id/gloss-nails/lavender-haze',
                'is_featured' => false,
                'is_available' => true,
            ],
        ];

        foreach ($products as $row) {
            $category = Category::query()->where('slug', $row['category_slug'])->first();

            if ($category === null) {
                continue;
            }

            $payload = [
                'category_id' => $category->id,
                'name' => $row['name'],
                'description' => $row['description'],
                'price' => $row['price'],
                'discount_price' => $row['discount_price'],
                'images' => $row['images'],
                'badge' => $row['badge'],
                'shopee_url' => $row['shopee_url'],
                'tiktok_url' => $row['tiktok_url'] ?? null,
                'is_featured' => $row['is_featured'],
                'is_available' => $row['is_available'],
            ];

            Product::query()->updateOrCreate(['slug' => $row['slug']], $payload);
        }
    }
}
