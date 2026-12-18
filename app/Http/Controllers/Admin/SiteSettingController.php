<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\Storefront\StorefrontCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::current();
        $provider = $settings->ai_provider ?: 'openai';
        $defaultModel = $provider === 'anthropic' ? 'claude-sonnet-4-20250514' : 'gpt-4o-mini';
        $effectiveModel = filled($settings->ai_model) ? (string) $settings->ai_model : $defaultModel;

        $rawKey = (string) ($settings->ai_api_key ?? '');
        $hasApiKey = $rawKey !== '';
        $maskedApiKey = $hasApiKey
            ? (Str::length($rawKey) > 6 ? '••••••••'.Str::substr($rawKey, -4) : '••••••')
            : null;

        $waDigits = preg_replace('/\D/', '', (string) ($settings->whatsapp_number ?? '')) ?: '';
        $socialCount = collect([
            $settings->shopee_store_url,
            $settings->instagram_url,
            $settings->tiktok_url,
        ])->filter(fn (?string $url): bool => filled($url))->count();

        return view('admin.settings.edit', [
            'settings' => $settings,
            'providers' => [
                'openai' => 'OpenAI',
                'anthropic' => 'Anthropic',
            ],
            'statusSummary' => [
                'whatsapp_configured' => $waDigits !== '',
                'whatsapp_display' => $waDigits !== '' ? $waDigits : 'Belum diisi',
                'chatbot_enabled' => (bool) $settings->chatbot_enabled,
                'has_api_key' => $hasApiKey,
                'masked_api_key' => $maskedApiKey,
                'provider_label' => $provider === 'anthropic' ? 'Anthropic' : 'OpenAI',
                'effective_model' => $effectiveModel,
                'uses_default_model' => ! filled($settings->ai_model),
                'social_count' => $socialCount,
                'store_location_enabled' => (bool) $settings->store_location_enabled,
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $normalizedWhatsapp = $this->normalizeWhatsappInput($request->input('whatsapp_number'));
        $request->merge(['whatsapp_number' => $normalizedWhatsapp]);

        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'regex:/^[0-9]{8,16}$/'],
            'shopee_store_url' => ['nullable', 'url', 'max:2048'],
            'instagram_url' => ['nullable', 'url', 'max:2048'],
            'tiktok_url' => ['nullable', 'url', 'max:2048'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'chatbot_enabled' => ['sometimes', 'boolean'],
            'ai_provider' => ['required', 'string', Rule::in(['openai', 'anthropic'])],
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
        ], [
            'brand_name.required' => 'Nama brand wajib diisi.',
            'brand_name.max' => 'Nama brand maksimal 255 karakter.',
            'whatsapp_number.regex' => 'Nomor WhatsApp harus berupa 8–16 digit angka dengan kode negara (contoh: 6281234567890).',
            'shopee_store_url.url' => 'Tautan toko Shopee harus berupa URL yang valid (diawali https://).',
            'instagram_url.url' => 'Tautan Instagram harus berupa URL yang valid (diawali https://).',
            'tiktok_url.url' => 'Tautan TikTok harus berupa URL yang valid (diawali https://).',
            'hero_title.max' => 'Tagline hero maksimal 255 karakter.',
            'hero_subtitle.max' => 'Subjudul toko maksimal 1000 karakter.',
            'ai_provider.required' => 'Pilih provider AI.',
            'ai_provider.in' => 'Provider AI tidak valid. Pilih OpenAI atau Anthropic.',
            'ai_model.max' => 'Nama model AI maksimal 255 karakter.',
            'ai_api_key.max' => 'API key terlalu panjang.',
            'ai_system_prompt.max' => 'Instruksi AI maksimal 5000 karakter.',
            'store_location_name.max' => 'Nama studio maksimal 255 karakter.',
            'store_location_address.max' => 'Alamat studio maksimal 500 karakter.',
            'store_location_hours.max' => 'Jam operasional maksimal 255 karakter.',
            'store_location_map_query.max' => 'Koordinat atau query peta maksimal 500 karakter.',
            'store_location_map_url.url' => 'Tautan Google Maps harus berupa URL yang valid (diawali https://).',
            'store_location_map_url.max' => 'Tautan Google Maps maksimal 2048 karakter.',
        ]);

        $settings = SiteSetting::current();

        $payload = [
            'brand_name' => trim($validated['brand_name']),
            'whatsapp_number' => $validated['whatsapp_number'] !== '' ? $validated['whatsapp_number'] : null,
            'shopee_store_url' => filled($validated['shopee_store_url'] ?? null) ? trim((string) $validated['shopee_store_url']) : null,
            'instagram_url' => filled($validated['instagram_url'] ?? null) ? trim((string) $validated['instagram_url']) : null,
            'tiktok_url' => filled($validated['tiktok_url'] ?? null) ? trim((string) $validated['tiktok_url']) : null,
            'hero_title' => filled($validated['hero_title'] ?? null) ? trim((string) $validated['hero_title']) : null,
            'hero_subtitle' => filled($validated['hero_subtitle'] ?? null) ? trim((string) $validated['hero_subtitle']) : null,
            'chatbot_enabled' => $request->boolean('chatbot_enabled'),
            'ai_provider' => $validated['ai_provider'],
            'ai_model' => filled($validated['ai_model'] ?? null) ? trim((string) $validated['ai_model']) : null,
            'ai_system_prompt' => filled($validated['ai_system_prompt'] ?? null) ? trim((string) $validated['ai_system_prompt']) : null,
        ];

        if ($request->boolean('clear_ai_api_key')) {
            $payload['ai_api_key'] = null;
        } elseif (filled($validated['ai_api_key'] ?? null)) {
            $payload['ai_api_key'] = trim((string) $validated['ai_api_key']);
        }

        if ($request->has('store_location_enabled')) {
            $payload['store_location_enabled'] = $request->boolean('store_location_enabled');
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
