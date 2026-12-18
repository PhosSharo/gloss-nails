<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Glamor & Pesta', 'slug' => 'glamor-pesta', 'sort_order' => 1],
            ['name' => 'Earth Tone & Hangat', 'slug' => 'earth-tone-hangat', 'sort_order' => 2],
            ['name' => 'Manis & Feminin', 'slug' => 'manis-feminin', 'sort_order' => 3],
            ['name' => 'Pastel & Kilau', 'slug' => 'pastel-kilau', 'sort_order' => 4],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category,
            );
        }
    }
}
