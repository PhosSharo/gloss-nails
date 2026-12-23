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
                'hero_title' => 'Kuku Salon, Pasang Cepat, Di Rumah',
                'hero_subtitle' => 'Koleksi kuku press-on premium handmade. Pilih desain, checkout di Shopee atau chat WhatsApp — tanpa antre salon.',
                'hero_image' => null,
                'chatbot_enabled' => true,
                'ai_provider' => config('services.ai.default_provider', 'groq'),
                'ai_model' => null,
                'ai_api_key' => null,
                'ai_system_prompt' => 'Kamu adalah konsultan cantik Gloss Nails. Jawab singkat dalam Bahasa Indonesia yang ramah. '
                    .'Bantu pilih ukuran (XS–L), perawatan press-on, dan arahkan ke Shopee atau WhatsApp untuk order. '
                    .'Jangan mengarang harga atau stok; gunakan katalog yang diberikan.',
                'store_location_enabled' => true,
                'store_location_name' => 'Glossnails Studio',
                'store_location_address' => 'Jl. Kemang Raya No. 48, Kemang, Jakarta Selatan 12730',
                'store_location_hours' => 'Senin – Sabtu, 10.00 – 19.00 WIB',
                'store_location_map_query' => '-6.2607, 106.8133',
                'store_location_map_url' => 'https://maps.google.com/?q=-6.2607,106.8133',
                'spin_wheel_enabled' => true,
                'match_game_enabled' => true,
                'voucher_duration_hours' => 24,
                'voucher_promo_ends_at' => null,
            ],
        );
    }
}
