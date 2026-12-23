<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class AiConnectionTester
{
    /** @var array<string, string> */
    private const MODELS_ENDPOINTS = [
        'openai' => 'https://api.openai.com/v1/models',
        'groq' => 'https://api.groq.com/openai/v1/models',
        'xai' => 'https://api.x.ai/v1/models',
    ];

    public function test(string $provider, string $apiKey, ?string $model = null): void
    {
        if (blank($apiKey)) {
            throw new InvalidArgumentException('API key belum diisi.');
        }

        match ($provider) {
            'openai', 'groq', 'xai' => $this->testOpenAiCompatible(self::MODELS_ENDPOINTS[$provider], $apiKey),
            'gemini' => $this->testGemini($apiKey, $model),
            'anthropic' => $this->testAnthropic($apiKey, $model),
            default => throw new InvalidArgumentException("Provider tidak dikenal: {$provider}"),
        };
    }

    protected function testOpenAiCompatible(string $endpoint, string $apiKey): void
    {
        $response = Http::withToken($apiKey)
            ->connectTimeout(5)
            ->timeout(20)
            ->get($endpoint);

        if ($response->failed()) {
            throw new RuntimeException($response->json('error.message') ?? $response->body());
        }
    }

    protected function testGemini(string $apiKey, ?string $model): void
    {
        $resolvedModel = filled($model) ? trim((string) $model) : AiChatService::defaultModel('gemini');
        $normalizedModel = str_starts_with($resolvedModel, 'models/')
            ? Str::after($resolvedModel, 'models/')
            : $resolvedModel;

        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            rawurlencode($normalizedModel),
        );

        $response = Http::withHeaders([
            'x-goog-api-key' => $apiKey,
            'content-type' => 'application/json',
        ])
            ->connectTimeout(5)
            ->timeout(20)
            ->post($endpoint, [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => 'ping'],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'maxOutputTokens' => 1,
                ],
            ]);

        if ($response->failed()) {
            throw new RuntimeException($response->json('error.message') ?? $response->body());
        }
    }

    protected function testAnthropic(string $apiKey, ?string $model): void
    {
        $resolvedModel = filled($model) ? trim((string) $model) : AiChatService::defaultModel('anthropic');

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])
            ->connectTimeout(5)
            ->timeout(20)
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => $resolvedModel,
                'max_tokens' => 1,
                'messages' => [
                    ['role' => 'user', 'content' => 'ping'],
                ],
            ]);

        if ($response->failed()) {
            throw new RuntimeException($response->json('error.message') ?? $response->body());
        }
    }
}
