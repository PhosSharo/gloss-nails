<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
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

        config()->set('services.ai.groq.api_key', null);
        config()->set('services.ai.gemini.api_key', null);

        Http::preventStrayRequests();

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => true,
            'ai_provider' => 'groq',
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

    public function test_chat_groq_hits_groq_endpoint_with_bearer_auth_and_default_model(): void
    {
        $this->seed(DatabaseSeeder::class);

        Http::preventStrayRequests();

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => true,
            'ai_provider' => 'groq',
            'ai_model' => null,
            'ai_api_key' => 'gsk-db-test-key',
        ])->save();

        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Untuk harian, ukuran M paling sering pas.']],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/chat', [
            'message' => 'Ukuran aman untuk harian?',
            'history' => [
                ['role' => 'user', 'content' => 'Halo'],
                ['role' => 'assistant', 'content' => 'Halo, ada yang bisa kami bantu?'],
            ],
        ]);

        $response->assertOk();
        $response->assertJson([
            'fallback' => false,
            'reply' => 'Untuk harian, ukuran M paling sering pas.',
        ]);

        Http::assertSent(function (Request $request): bool {
            $data = $request->data();

            return $request->url() === 'https://api.groq.com/openai/v1/chat/completions'
                && $request->hasHeader('Authorization', 'Bearer gsk-db-test-key')
                && ($data['model'] ?? null) === 'openai/gpt-oss-20b'
                && ! array_key_exists('frequency_penalty', $data)
                && ! array_key_exists('presence_penalty', $data)
                && ($data['messages'][0]['role'] ?? null) === 'system'
                && ($data['messages'][1] ?? null) === ['role' => 'user', 'content' => 'Halo']
                && ($data['messages'][2] ?? null) === ['role' => 'assistant', 'content' => 'Halo, ada yang bisa kami bantu?']
                && ($data['messages'][3] ?? null) === ['role' => 'user', 'content' => 'Ukuran aman untuk harian?'];
        });
    }

    public function test_chat_gemini_hits_native_rest_endpoint_with_goog_api_key_header(): void
    {
        $this->seed(DatabaseSeeder::class);

        Http::preventStrayRequests();

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => true,
            'ai_provider' => 'gemini',
            'ai_model' => null,
            'ai_api_key' => 'AQ.db-gemini-key',
        ])->save();

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Rose Milk Nude sangat cocok untuk tampilan lembut sehari-hari.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/chat', [
            'message' => 'Ada rekomendasi warna nude?',
            'history' => [
                ['role' => 'user', 'content' => 'Halo'],
                ['role' => 'assistant', 'content' => 'Halo, silakan tanyakan kebutuhan kuku kamu.'],
            ],
        ]);

        $response->assertOk();
        $response->assertJson([
            'fallback' => false,
            'reply' => 'Rose Milk Nude sangat cocok untuk tampilan lembut sehari-hari.',
        ]);

        Http::assertSent(function (Request $request): bool {
            $data = $request->data();

            return $request->url() === 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent'
                && $request->hasHeader('x-goog-api-key', 'AQ.db-gemini-key')
                && ! $request->hasHeader('Authorization')
                && is_string($data['system_instruction']['parts'][0]['text'] ?? null)
                && ($data['system_instruction']['parts'][0]['text'] ?? '') !== ''
                && ($data['contents'] ?? null) === [
                    ['role' => 'user', 'parts' => [['text' => 'Halo']]],
                    ['role' => 'model', 'parts' => [['text' => 'Halo, silakan tanyakan kebutuhan kuku kamu.']]],
                    ['role' => 'user', 'parts' => [['text' => 'Ada rekomendasi warna nude?']]],
                ];
        });
    }

    public function test_chat_xai_hits_xai_endpoint_with_bearer_auth_and_default_model(): void
    {
        $this->seed(DatabaseSeeder::class);

        Http::preventStrayRequests();

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => true,
            'ai_provider' => 'xai',
            'ai_model' => null,
            'ai_api_key' => 'xai-db-test-key',
        ])->save();

        Http::fake([
            'https://api.x.ai/v1/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Koleksi pesta kami siap checkout lewat Shopee.']],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/chat', [
            'message' => 'Desain untuk pesta?',
        ]);

        $response->assertOk();
        $response->assertJson([
            'fallback' => false,
            'reply' => 'Koleksi pesta kami siap checkout lewat Shopee.',
        ]);

        Http::assertSent(function (Request $request): bool {
            $data = $request->data();

            return $request->url() === 'https://api.x.ai/v1/chat/completions'
                && $request->hasHeader('Authorization', 'Bearer xai-db-test-key')
                && ($data['model'] ?? null) === 'grok-4.7'
                && ! array_key_exists('frequency_penalty', $data)
                && ! array_key_exists('presence_penalty', $data);
        });
    }

    public function test_chat_falls_back_to_env_default_keys_when_db_key_is_empty(): void
    {
        $this->seed(DatabaseSeeder::class);

        config()->set('services.ai.groq.api_key', 'gsk-env-fallback-key');
        config()->set('services.ai.gemini.api_key', 'AQ.env-fallback-key');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Balasan dari Groq dengan default key server.']],
                ],
            ], 200),
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Balasan dari Gemini dengan default key server.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => true,
            'ai_provider' => 'groq',
            'ai_model' => null,
            'ai_api_key' => null,
        ])->save();

        $this->postJson('/chat', ['message' => 'Tes Groq fallback'])
            ->assertOk()
            ->assertJson([
                'fallback' => false,
                'reply' => 'Balasan dari Groq dengan default key server.',
            ]);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.groq.com/openai/v1/chat/completions'
            && $request->hasHeader('Authorization', 'Bearer gsk-env-fallback-key'));

        // Switch active provider to Gemini without saving any DB key
        $settings->forceFill([
            'ai_provider' => 'gemini',
            'ai_model' => null,
            'ai_api_key' => null,
        ])->save();

        $this->postJson('/chat', ['message' => 'Tes Gemini fallback'])
            ->assertOk()
            ->assertJson([
                'fallback' => false,
                'reply' => 'Balasan dari Gemini dengan default key server.',
            ]);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent'
            && $request->hasHeader('x-goog-api-key', 'AQ.env-fallback-key')
            && ! $request->hasHeader('Authorization'));
    }

    public function test_chat_prefers_saved_db_key_over_env_default_key(): void
    {
        $this->seed(DatabaseSeeder::class);

        config()->set('services.ai.groq.api_key', 'gsk-env-fallback-key');

        Http::preventStrayRequests();
        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Menggunakan kunci admin.']],
                ],
            ], 200),
        ]);

        $settings = SiteSetting::current();
        $settings->forceFill([
            'chatbot_enabled' => true,
            'ai_provider' => 'groq',
            'ai_model' => null,
            'ai_api_key' => 'gsk-admin-saved-key',
        ])->save();

        $this->postJson('/chat', ['message' => 'Tes prioritas kunci'])
            ->assertOk()
            ->assertJson([
                'fallback' => false,
                'reply' => 'Menggunakan kunci admin.',
            ]);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.groq.com/openai/v1/chat/completions'
            && $request->hasHeader('Authorization', 'Bearer gsk-admin-saved-key'));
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
