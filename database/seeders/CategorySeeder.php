<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Nude & Natural', 'slug' => 'nude-natural', 'sort_order' => 1],
            ['name' => 'Glitter & Glam', 'slug' => 'glitter-glam', 'sort_order' => 2],
            ['name' => 'French Tips', 'slug' => 'french-tips', 'sort_order' => 3],
            ['name' => 'Bold Art', 'slug' => 'bold-art', 'sort_order' => 4],
            ['name' => 'Bridal & Special', 'slug' => 'bridal-special', 'sort_order' => 5],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category,
            );
        }
    }
}
