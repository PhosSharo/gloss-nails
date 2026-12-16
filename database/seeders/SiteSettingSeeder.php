<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'brand_name' => 'Gloss Nails',
                'whatsapp_number' => '6281234567890',
                'shopee_store_url' => 'https://shopee.co.id/gloss-nails',
                'instagram_url' => 'https://www.instagram.com/glossnails.id',
                'tiktok_url' => 'https://www.tiktok.com/@glossnails',
                'hero_title' => 'Press-On Cantik, Pasang Cepat',
                'hero_subtitle' => 'Koleksi kuku press-on premium handmade. Pilih desain, checkout di Shopee atau chat WhatsApp — tanpa antre salon.',
                'hero_image' => 'images/storefront/hero/hero-main.webp',
                'chatbot_enabled' => true,
                'ai_provider' => 'openai',
                'ai_model' => 'gpt-4o-mini',
                'ai_system_prompt' => "Kamu adalah konsultan cantik Gloss Nails. Jawab singkat dalam Bahasa Indonesia yang ramah. "
                    ."Bantu pilih ukuran (XS–L), perawatan press-on, dan arahkan ke Shopee atau WhatsApp untuk order. "
                    ."Jangan mengarang harga atau stok; gunakan katalog yang diberikan.",
            ],
        );
    }
}
