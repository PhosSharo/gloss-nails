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
                'category_slug' => 'glamor-pesta',
                'slug' => 'merah-delima-elegan',
                'name' => 'Merah Delima Elegan',
                'description' => 'Kombinasi merah marun delima glossy dan nude sheer dengan aksen pita serta mutiara halus.',
                'price' => 109000,
                'discount_price' => 89000,
                'images' => ['images/product/Merah Delima Elegan.webp'],
                'badge' => 'Best Seller',
                'shopee_url' => 'https://shopee.co.id/gloss-nails/merah-delima-elegan',
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_slug' => 'earth-tone-hangat',
                'slug' => 'moka-emas-kamboja',
                'name' => 'Moka Emas Kamboja',
                'description' => 'Cokelat espresso hangat dengan garis emas artistik dan aksen bunga 3D merah muda.',
                'price' => 99000,
                'discount_price' => null,
                'images' => ['images/product/Moka Emas Kamboja.webp'],
                'badge' => null,
                'shopee_url' => 'https://shopee.co.id/gloss-nails/moka-emas-kamboja',
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_slug' => 'earth-tone-hangat',
                'slug' => 'karamel-bintik-bunga',
                'name' => 'Karamel Bintik Bunga',
                'description' => 'Cokelat karamel dan nude hangat dengan motif polkadot cokelat tua, aksen emas, dan bunga 3D.',
                'price' => 99000,
                'discount_price' => 79000,
                'images' => ['images/product/Karamel Bintik Bunga.webp'],
                'badge' => 'New',
                'shopee_url' => 'https://shopee.co.id/gloss-nails/karamel-bintik-bunga',
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_slug' => 'manis-feminin',
                'slug' => 'mawar-pita-hitam',
                'name' => 'Mawar Pita Hitam',
                'description' => 'Pink jelly kemerahan dengan aksen pita hitam gaya coquette dan bintik halus.',
                'price' => 89000,
                'discount_price' => null,
                'images' => ['images/product/Mawar Pita Hitam.webp'],
                'badge' => null,
                'shopee_url' => 'https://shopee.co.id/gloss-nails/mawar-pita-hitam',
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_slug' => 'manis-feminin',
                'slug' => 'kelopak-persik-manis',
                'name' => 'Kelopak Persik Manis',
                'description' => 'Nude persik lembut transparan dengan detail kelopak putih dan kilau natural.',
                'price' => 89000,
                'discount_price' => 69000,
                'images' => ['images/product/Kelopak Persik Manis.webp'],
                'badge' => 'Promo',
                'shopee_url' => 'https://shopee.co.id/gloss-nails/kelopak-persik-manis',
                'tiktok_url' => 'https://www.tiktok.com/@glossnails',
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'category_slug' => 'manis-feminin',
                'slug' => 'pucuk-ceri-nude',
                'name' => 'Pucuk Ceri Nude',
                'description' => 'Dasar nude natural dengan ujung merah ceri, titik-titik kecil, dan hiasan bunga mungil.',
                'price' => 85000,
                'discount_price' => null,
                'images' => ['images/product/Pucuk Ceri Nude.webp'],
                'badge' => null,
                'shopee_url' => 'https://shopee.co.id/gloss-nails/pucuk-ceri-nude',
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'category_slug' => 'pastel-kilau',
                'slug' => 'kilau-pelangi-pastel',
                'name' => 'Kilau Pelangi Pastel',
                'description' => 'Paduan warna pastel lembut (kuning mentega, biru es, pink) dengan efek kilau mutiara glazed/cat-eye.',
                'price' => 109000,
                'discount_price' => null,
                'images' => ['images/product/Kilau Pelangi Pastel.webp'],
                'badge' => 'Limited',
                'shopee_url' => 'https://shopee.co.id/gloss-nails/kilau-pelangi-pastel',
                'is_featured' => true,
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
