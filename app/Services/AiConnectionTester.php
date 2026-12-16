<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;

class AiConnectionTester
{
    public function test(string $provider, string $apiKey, ?string $model = null): void
    {
        if (blank($apiKey)) {
            throw new InvalidArgumentException('API key belum diisi.');
        }

        match ($provider) {
            'openai' => $this->testOpenAi($apiKey),
            'anthropic' => $this->testAnthropic($apiKey, $model),
            default => throw new InvalidArgumentException("Provider tidak dikenal: {$provider}"),
        };
    }

    protected function testOpenAi(string $apiKey): void
    {
        $response = Http::withToken($apiKey)
            ->timeout(20)
            ->get('https://api.openai.com/v1/models');

        if ($response->failed()) {
            throw new RuntimeException($response->json('error.message') ?? $response->body());
        }
    }

    protected function testAnthropic(string $apiKey, ?string $model): void
    {
        $model ??= 'claude-sonnet-4-20250514';

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])
            ->timeout(20)
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => $model,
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
