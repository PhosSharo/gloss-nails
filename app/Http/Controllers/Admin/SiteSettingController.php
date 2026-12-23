<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\AiChatService;
use App\Support\Storefront\StorefrontCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::current();
        $providers = AiChatService::providers();
        $defaultProvider = AiChatService::defaultProvider();
        $provider = array_key_exists((string) $settings->ai_provider, $providers)
            ? (string) $settings->ai_provider
            : $defaultProvider;
        $defaultModel = AiChatService::defaultModel($provider);
        $effectiveModel = filled($settings->ai_model) ? trim((string) $settings->ai_model) : $defaultModel;

        $rawKey = trim((string) ($settings->ai_api_key ?? ''));
        $hasApiKey = $rawKey !== '';
        $hasEnvDefaultKey = AiChatService::envApiKey($provider) !== null;
        $usesEnvDefaultKey = ! $hasApiKey && $hasEnvDefaultKey;
        $maskedApiKey = $hasApiKey
            ? (Str::length($rawKey) > 6 ? '••••••••'.Str::substr($rawKey, -4) : '••••••')
            : null;

        $providerMeta = [];
        foreach ($providers as $key => $label) {
            $providerMeta[$key] = [
                'label' => $label,
                'default_model' => AiChatService::defaultModel($key),
                'has_env_key' => AiChatService::envApiKey($key) !== null,
            ];
        }

        $hasAnyEnvKey = collect($providerMeta)->contains(
            fn (array $meta): bool => $meta['has_env_key'],
        );

        $selectedMode = match (true) {
            $provider === 'groq' && ! filled($settings->ai_model) && ! $hasApiKey => 'preset_groq',
            $provider === 'gemini' && ! filled($settings->ai_model) && ! $hasApiKey => 'preset_gemini',
            default => 'custom',
        };

        $waDigits = preg_replace('/\D/', '', (string) ($settings->whatsapp_number ?? '')) ?: '';
        $socialCount = collect([
            $settings->shopee_store_url,
            $settings->instagram_url,
            $settings->tiktok_url,
        ])->filter(fn (?string $url): bool => filled($url))->count();

        return view('admin.settings.edit', [
            'settings' => $settings,
            'providers' => $providers,
            'defaultProvider' => $defaultProvider,
            'selectedMode' => $selectedMode,
            'providerMeta' => $providerMeta,
            'hasAnyEnvKey' => $hasAnyEnvKey,
            'statusSummary' => [
                'whatsapp_configured' => $waDigits !== '',
                'whatsapp_display' => $waDigits !== '' ? $waDigits : 'Belum diisi',
                'chatbot_enabled' => (bool) $settings->chatbot_enabled,
                'has_api_key' => $hasApiKey,
                'uses_env_default_key' => $usesEnvDefaultKey,
                'masked_api_key' => $maskedApiKey,
                'provider_label' => $providers[$provider] ?? ucfirst($provider),
                'effective_model' => $effectiveModel,
                'uses_default_model' => ! filled($settings->ai_model),
                'social_count' => $socialCount,
                'store_location_enabled' => (bool) $settings->store_location_enabled,
                'spin_wheel_enabled' => (bool) $settings->spin_wheel_enabled,
                'match_game_enabled' => (bool) $settings->match_game_enabled,
                'voucher_games_enabled' => $settings->hasVoucherMiniGamesEnabled(),
                'voucher_duration_hours' => (int) ($settings->voucher_duration_hours ?: 24),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $normalizedWhatsapp = $this->normalizeWhatsappInput($request->input('whatsapp_number'));
        $request->merge(['whatsapp_number' => $normalizedWhatsapp]);

        $aiMode = (string) $request->input('ai_mode', 'custom');
        $isPresetMode = in_array($aiMode, ['preset_groq', 'preset_gemini'], true);

        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'regex:/^[0-9]{8,16}$/'],
            'shopee_store_url' => ['nullable', 'url', 'max:2048'],
            'instagram_url' => ['nullable', 'url', 'max:2048'],
            'tiktok_url' => ['nullable', 'url', 'max:2048'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'chatbot_enabled' => ['sometimes', 'boolean'],
            'ai_mode' => ['sometimes', 'string', Rule::in(['preset_groq', 'preset_gemini', 'custom'])],
            'ai_provider' => [
                Rule::requiredIf(! $isPresetMode),
                'nullable',
                'string',
                Rule::in(array_keys(AiChatService::providers())),
            ],
            'ai_model' => ['nullable', 'string', 'max:255'],
            'ai_api_key' => ['nullable', 'string', 'max:500'],
            'clear_ai_api_key' => ['sometimes', 'boolean'],
            'ai_system_prompt' => ['nullable', 'string', 'max:5000'],
            'store_location_enabled' => ['sometimes', 'boolean'],
            'store_location_name' => ['nullable', 'string', 'max:255'],
            'store_location_address' => ['nullable', 'string', 'max:500'],
            'store_location_hours' => ['nullable', 'string', 'max:255'],
            'store_location_map_query' => ['nullable', 'string', 'max:500'],
            'store_location_map_url' => ['nullable', 'url', 'max:2048'],
            'spin_wheel_enabled' => ['sometimes', 'boolean'],
            'match_game_enabled' => ['sometimes', 'boolean'],
            'voucher_duration_hours' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:720'],
            'voucher_promo_ends_at' => ['sometimes', 'nullable', 'date'],
        ], [
            'brand_name.required' => 'Nama brand wajib diisi.',
            'brand_name.max' => 'Nama brand maksimal 255 karakter.',
            'whatsapp_number.regex' => 'Nomor WhatsApp harus berupa 8–16 digit angka dengan kode negara (contoh: 6281234567890).',
            'shopee_store_url.url' => 'Tautan toko Shopee harus berupa URL yang valid (diawali https://).',
            'instagram_url.url' => 'Tautan Instagram harus berupa URL yang valid (diawali https://).',
            'tiktok_url.url' => 'Tautan TikTok harus berupa URL yang valid (diawali https://).',
            'hero_title.max' => 'Tagline hero maksimal 255 karakter.',
            'hero_subtitle.max' => 'Subjudul toko maksimal 1000 karakter.',
            'ai_mode.in' => 'Mode provider AI tidak valid.',
            'ai_provider.required' => 'Pilih provider AI.',
            'ai_provider.in' => 'Provider AI tidak valid. Pilih OpenAI, Anthropic, Groq, Google Gemini, atau xAI Grok.',
            'ai_model.max' => 'Nama model AI maksimal 255 karakter.',
            'ai_api_key.max' => 'API key terlalu panjang.',
            'ai_system_prompt.max' => 'Instruksi AI maksimal 5000 karakter.',
            'store_location_name.max' => 'Nama studio maksimal 255 karakter.',
            'store_location_address.max' => 'Alamat studio maksimal 500 karakter.',
            'store_location_hours.max' => 'Jam operasional maksimal 255 karakter.',
            'store_location_map_query.max' => 'Koordinat atau query peta maksimal 500 karakter.',
            'store_location_map_url.url' => 'Tautan Google Maps harus berupa URL yang valid (diawali https://).',
            'store_location_map_url.max' => 'Tautan Google Maps maksimal 2048 karakter.',
            'voucher_duration_hours.integer' => 'Durasi voucher harus berupa angka jam bulat.',
            'voucher_duration_hours.min' => 'Durasi voucher minimal 1 jam.',
            'voucher_duration_hours.max' => 'Durasi voucher maksimal 720 jam.',
            'voucher_promo_ends_at.date' => 'Waktu berakhir promo tidak valid.',
        ]);

        $settings = SiteSetting::current();

        $resolvedMode = $validated['ai_mode'] ?? 'custom';

        $payload = [
            'brand_name' => trim($validated['brand_name']),
            'whatsapp_number' => $validated['whatsapp_number'] !== '' ? $validated['whatsapp_number'] : null,
            'shopee_store_url' => filled($validated['shopee_store_url'] ?? null) ? trim((string) $validated['shopee_store_url']) : null,
            'instagram_url' => filled($validated['instagram_url'] ?? null) ? trim((string) $validated['instagram_url']) : null,
            'tiktok_url' => filled($validated['tiktok_url'] ?? null) ? trim((string) $validated['tiktok_url']) : null,
            'hero_title' => filled($validated['hero_title'] ?? null) ? trim((string) $validated['hero_title']) : null,
            'hero_subtitle' => filled($validated['hero_subtitle'] ?? null) ? trim((string) $validated['hero_subtitle']) : null,
            'chatbot_enabled' => $request->boolean('chatbot_enabled'),
            'ai_system_prompt' => filled($validated['ai_system_prompt'] ?? null) ? trim((string) $validated['ai_system_prompt']) : null,
        ];

        if ($resolvedMode === 'preset_groq') {
            $payload['ai_provider'] = 'groq';
            $payload['ai_model'] = null;
            $payload['ai_api_key'] = null;
        } elseif ($resolvedMode === 'preset_gemini') {
            $payload['ai_provider'] = 'gemini';
            $payload['ai_model'] = null;
            $payload['ai_api_key'] = null;
        } else {
            $payload['ai_provider'] = (string) $validated['ai_provider'];
            $payload['ai_model'] = filled($validated['ai_model'] ?? null) ? trim((string) $validated['ai_model']) : null;

            if ($request->boolean('clear_ai_api_key')) {
                $payload['ai_api_key'] = null;
            } elseif (filled($validated['ai_api_key'] ?? null)) {
                $payload['ai_api_key'] = trim((string) $validated['ai_api_key']);
            }
        }

        if ($request->has('store_location_enabled')) {
            $payload['store_location_enabled'] = $request->boolean('store_location_enabled');
        }

        if ($request->has('spin_wheel_enabled')) {
            $payload['spin_wheel_enabled'] = $request->boolean('spin_wheel_enabled');
        }

        if ($request->has('match_game_enabled')) {
            $payload['match_game_enabled'] = $request->boolean('match_game_enabled');
        }

        if ($request->exists('voucher_duration_hours')) {
            $duration = $validated['voucher_duration_hours'] ?? null;
            $payload['voucher_duration_hours'] = $duration !== null ? (int) $duration : 24;
        }

        if ($request->exists('voucher_promo_ends_at')) {
            $payload['voucher_promo_ends_at'] = filled($validated['voucher_promo_ends_at'] ?? null)
                ? Carbon::parse((string) $validated['voucher_promo_ends_at'], config('app.timezone'))
                : null;
        }

        foreach ([
            'store_location_name',
            'store_location_address',
            'store_location_hours',
            'store_location_map_query',
            'store_location_map_url',
        ] as $locationField) {
            if ($request->exists($locationField)) {
                $payload[$locationField] = filled($validated[$locationField] ?? null)
                    ? trim((string) $validated[$locationField])
                    : null;
            }
        }

        $settings->fill($payload);
        $settings->save();

        Cache::forget('site_settings.id');
        Cache::forget('site_settings');
        Cache::forget('chatbot_catalog');
        StorefrontCache::forgetAll();

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan toko berhasil disimpan.');
    }

    private function normalizeWhatsappInput(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        // Allow formatting characters like spaces, dashes, parentheses, and leading +
        $stripped = preg_replace('/[\s\-\(\)]+/', '', $trimmed) ?? $trimmed;
        if (str_starts_with($stripped, '+')) {
            $stripped = substr($stripped, 1);
        }

        // Convert Indonesian local 08... prefix to international 628...
        if (preg_match('/^0[0-9]+$/', $stripped) === 1) {
            $stripped = '62'.substr($stripped, 1);
        }

        return $stripped;
    }
}
