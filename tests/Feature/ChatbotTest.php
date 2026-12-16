<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_openai_success_returns_assistant_reply(): void
    {
        $this->seed(DatabaseSeeder::class);

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => true,
            'ai_provider' => 'openai',
            'ai_model' => 'gpt-4o-mini',
            'ai_api_key' => 'sk-test-openai',
        ])->save();

        Http::fake([
            'api.openai.com/v1/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Halo! Ukuran M cocok untuk kebanyakan bentuk kuku.']],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/chat', [
            'message' => 'Ukuran apa yang paling aman?',
            'history' => [],
        ]);

        $response->assertOk();
        $response->assertJson([
            'fallback' => false,
            'reply' => 'Halo! Ukuran M cocok untuk kebanyakan bentuk kuku.',
        ]);
    }

    public function test_chat_anthropic_success_returns_assistant_reply(): void
    {
        $this->seed(DatabaseSeeder::class);

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => true,
            'ai_provider' => 'anthropic',
            'ai_model' => 'claude-sonnet-4-20250514',
            'ai_api_key' => 'sk-ant-test',
        ])->save();

        Http::fake([
            'api.anthropic.com/v1/messages' => Http::response([
                'content' => [
                    ['type' => 'text', 'text' => 'Best seller kami Rose Milk Nude, bisa checkout lewat Shopee.'],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/chat', [
            'message' => 'Rekomendasi best seller?',
        ]);

        $response->assertOk();
        $response->assertJsonPath('fallback', false);
        $response->assertJsonPath('reply', 'Best seller kami Rose Milk Nude, bisa checkout lewat Shopee.');
    }

    public function test_chat_missing_api_key_returns_whatsapp_fallback(): void
    {
        $this->seed(DatabaseSeeder::class);

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => true,
            'ai_api_key' => null,
        ])->save();

        $response = $this->postJson('/chat', [
            'message' => 'Halo',
        ]);

        $response->assertOk();
        $response->assertJsonPath('fallback', true);
        $response->assertJsonPath('whatsapp_url', 'https://wa.me/6281234567890');
        Http::assertNothingSent();
    }

    public function test_chat_upstream_error_returns_fallback(): void
    {
        $this->seed(DatabaseSeeder::class);

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => true,
            'ai_provider' => 'openai',
            'ai_api_key' => 'sk-test-openai',
        ])->save();

        Http::fake([
            'api.openai.com/*' => Http::response(['error' => ['message' => 'boom']], 500),
        ]);

        $response = $this->postJson('/chat', [
            'message' => 'Halo',
        ]);

        $response->assertOk();
        $response->assertJsonPath('fallback', true);
        $response->assertJsonPath('whatsapp_url', 'https://wa.me/6281234567890');
    }

    public function test_chat_rate_limited_returns_429_fallback(): void
    {
        $this->seed(DatabaseSeeder::class);

        RateLimiter::clear('chat:127.0.0.1');
        for ($i = 0; $i < 20; $i++) {
            RateLimiter::hit('chat:127.0.0.1', 3600);
        }

        $response = $this->postJson('/chat', [
            'message' => 'Halo',
        ]);

        $response->assertStatus(429);
        $response->assertJsonPath('fallback', true);
        $response->assertJsonPath('whatsapp_url', 'https://wa.me/6281234567890');
    }

    public function test_chat_disabled_chatbot_returns_fallback_without_upstream_call(): void
    {
        $this->seed(DatabaseSeeder::class);

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => false,
            'ai_api_key' => 'sk-test-openai',
        ])->save();

        $response = $this->postJson('/chat', [
            'message' => 'Halo',
        ]);

        $response->assertOk();
        $response->assertJsonPath('fallback', true);
        Http::assertNothingSent();
    }
}
