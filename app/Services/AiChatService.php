<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class AiChatService
{
    private const HISTORY_LIMIT = 8;

    private const MAX_OUTPUT_TOKENS = 350;

    private const HTTP_TIMEOUT = 25;

    /**
     * @param  list<array{role: string, content: string}>  $history
     * @return array{reply: string, fallback: bool, whatsapp_url: ?string}
     */
    public function chat(string $message, array $history = []): array
    {
        $settings = SiteSetting::current();

        if (! $settings->chatbot_enabled) {
            return $this->fallbackResponse($settings, 'disabled');
        }

        $apiKey = $settings->ai_api_key;
        if (blank($apiKey)) {
            return $this->fallbackResponse($settings, 'missing_key');
        }

        $provider = $settings->ai_provider ?: 'openai';
        $model = $settings->ai_model ?: ($provider === 'anthropic' ? 'claude-sonnet-4-20250514' : 'gpt-4o-mini');

        $systemPrompt = $this->composeSystemPrompt($settings);
        $messages = $this->normalizeHistory($history);
        $messages[] = ['role' => 'user', 'content' => Str::limit(trim($message), 2000, '')];

        try {
            $reply = match ($provider) {
                'openai' => $this->callOpenAi($apiKey, $model, $systemPrompt, $messages),
                'anthropic' => $this->callAnthropic($apiKey, $model, $systemPrompt, $messages),
                default => throw new \InvalidArgumentException("Provider tidak dikenal: {$provider}"),
            };

            $reply = $this->sanitizeReply($reply);

            if ($reply === '') {
                return $this->fallbackResponse($settings, 'empty');
            }

            return [
                'reply' => $reply,
                'fallback' => false,
                'whatsapp_url' => $this->whatsappUrl($settings),
            ];
        } catch (Throwable) {
            return $this->fallbackResponse($settings, 'error');
        }
    }

    /**
     * @return array{reply: string, fallback: bool, whatsapp_url: ?string}
     */
    public function fallbackResponse(?SiteSetting $settings = null, ?string $reason = null): array
    {
        $settings ??= SiteSetting::current();
        $wa = $this->whatsappUrl($settings);

        $reply = match ($reason) {
            'rate' => 'Percakapan sementara terbatas demi keamanan. Untuk bantuan cepat, silakan chat tim kami lewat WhatsApp.',
            'disabled' => 'Asisten virtual sedang tidak aktif. Tim Gloss Nails siap membantu lewat WhatsApp.',
            default => 'Maaf, asisten belum bisa membalas saat ini. Tim kami siap bantu pilih ukuran dan produk lewat WhatsApp.',
        };

        if ($wa) {
            $reply .= "\n\nWhatsApp: {$wa}";
        }

        return [
            'reply' => $reply,
            'fallback' => true,
            'whatsapp_url' => $wa,
        ];
    }

    protected function composeSystemPrompt(SiteSetting $settings): string
    {
        $base = trim((string) ($settings->ai_system_prompt ?: ''));
        $catalog = $this->catalogBlock();

        $guardrails = implode("\n", [
            'Aturan wajib:',
            '- Jawab selalu dalam Bahasa Indonesia yang hangat, sopan, dan ringkas seperti konsultan boutique press-on nail.',
            '- Jangan gunakan emoji, emotikon, atau simbol dekoratif apapun.',
            '- Jangan mengarang harga, stok, atau produk di luar katalog berikut.',
            '- Untuk order, arahkan ke link Shopee produk atau WhatsApp bila perlu bantuan ukuran.',
            '- Jika tidak yakin, sarankan hubungi WhatsApp.',
        ]);

        return trim($base."\n\n{$guardrails}\n\nKatalog produk aktif (harga IDR):\n{$catalog}");
    }

    protected function catalogBlock(): string
    {
        return Cache::rememberForever('chatbot_catalog', function (): string {
            $lines = Product::query()
                ->where('is_available', true)
                ->with('category')
                ->orderBy('name')
                ->get()
                ->map(function (Product $product): string {
                    $category = $product->category?->name ?? 'Tanpa kategori';
                    $price = $this->formatIdr($product->discount_price ?? $product->price);
                    $original = $product->discount_price
                        ? ' (coret '.$this->formatIdr($product->price).')'
                        : '';
                    $badge = $product->badge ? " [{$product->badge}]" : '';
                    $shopee = $product->shopee_url ?: '-';

                    return "- {$product->name}{$badge} | {$category} | {$price}{$original} | Shopee: {$shopee}";
                });

            if ($lines->isEmpty()) {
                return '(Belum ada produk aktif.)';
            }

            return $lines->implode("\n");
        });
    }

    /**
     * @param  list<array{role: string, content: string}>  $history
     * @return list<array{role: string, content: string}>
     */
    protected function normalizeHistory(array $history): array
    {
        $normalized = [];

        foreach ($history as $turn) {
            if (! is_array($turn)) {
                continue;
            }

            $role = $turn['role'] ?? null;
            $content = isset($turn['content']) ? trim((string) $turn['content']) : '';

            if (! in_array($role, ['user', 'assistant'], true) || $content === '') {
                continue;
            }

            $normalized[] = [
                'role' => $role,
                'content' => Str::limit($content, 4000, ''),
            ];
        }

        return array_slice($normalized, -self::HISTORY_LIMIT);
    }

    /**
     * @param  list<array{role: string, content: string}>  $messages
     */
    protected function callOpenAi(string $apiKey, string $model, string $systemPrompt, array $messages): string
    {
        $payload = [
            ['role' => 'system', 'content' => $systemPrompt],
            ...$messages,
        ];

        $response = Http::withToken($apiKey)
            ->timeout(self::HTTP_TIMEOUT)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'max_tokens' => self::MAX_OUTPUT_TOKENS,
                'temperature' => 0.6,
                'messages' => $payload,
            ]);

        if ($response->failed()) {
            throw new \RuntimeException($response->body());
        }

        return (string) $response->json('choices.0.message.content', '');
    }

    /**
     * @param  list<array{role: string, content: string}>  $messages
     */
    protected function callAnthropic(string $apiKey, string $model, string $systemPrompt, array $messages): string
    {
        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])
            ->timeout(self::HTTP_TIMEOUT)
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => $model,
                'max_tokens' => self::MAX_OUTPUT_TOKENS,
                'system' => $systemPrompt,
                'messages' => $messages,
            ]);

        if ($response->failed()) {
            throw new \RuntimeException($response->body());
        }

        $content = $response->json('content', []);
        if (! is_array($content)) {
            return '';
        }

        $parts = [];
        foreach ($content as $block) {
            if (is_array($block) && ($block['type'] ?? '') === 'text') {
                $parts[] = (string) ($block['text'] ?? '');
            }
        }

        return implode("\n", $parts);
    }

    protected function sanitizeReply(string $reply): string
    {
        $reply = trim($reply);
        $reply = preg_replace('/\p{Extended_Pictographic}+/u', '', $reply) ?? $reply;
        $reply = preg_replace('/[:;][)(DPp]/', '', $reply) ?? $reply;

        return trim(preg_replace("/\n{3,}/", "\n\n", $reply) ?? $reply);
    }

    protected function formatIdr(int $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }

    protected function whatsappUrl(SiteSetting $settings): ?string
    {
        $digits = preg_replace('/\D/', '', (string) ($settings->whatsapp_number ?? ''));

        return $digits !== '' ? "https://wa.me/{$digits}" : null;
    }
}
