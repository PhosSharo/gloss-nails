@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
    <header class="admin-workspace-head">
        <div>
            <p class="admin-eyebrow">KONFIGURASI TOKO</p>
            <h1 class="admin-display">Pengaturan</h1>
        </div>
        <div class="admin-workspace-head__tools">
            <button type="submit" form="admin-settings-form" class="admin-btn admin-btn--ink">
                Simpan Pengaturan
            </button>
        </div>
    </header>

    @if ($errors->any())
        <div class="admin-flash admin-flash--error admin-settings-alert" role="alert" aria-live="polite">
            <p>Periksa kembali kolom yang ditandai sebelum menyimpan pengaturan.</p>
        </div>
    @endif

    <div class="admin-products-layout">
        <form
            id="admin-settings-form"
            method="POST"
            action="{{ route('admin.settings.update') }}"
            class="admin-settings-stack"
            novalidate
        >
            @csrf
            @method('PUT')

            <section class="admin-panel" aria-labelledby="heading-store-channels">
                <div class="admin-panel__head">
                    <h2 id="heading-store-channels" class="admin-panel__title">Kontak &amp; Kanal Toko</h2>
                </div>

                <div class="admin-settings-fields">
                    <div class="admin-form-row">
                        <div class="admin-field">
                            <label for="brand_name">Nama Brand</label>
                            <input
                                id="brand_name"
                                name="brand_name"
                                type="text"
                                value="{{ old('brand_name', $settings->brand_name) }}"
                                required
                                autocomplete="organization"
                                placeholder="Gloss Nails…"
                                @if ($errors->has('brand_name')) aria-invalid="true" aria-describedby="brand_name_error" @endif
                            >
                            @error('brand_name')
                                <p id="brand_name_error" class="admin-field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="admin-field">
                            <label for="whatsapp_number">Nomor WhatsApp Default</label>
                            <input
                                id="whatsapp_number"
                                name="whatsapp_number"
                                type="tel"
                                inputmode="numeric"
                                autocomplete="off"
                                spellcheck="false"
                                value="{{ old('whatsapp_number', $settings->whatsapp_number) }}"
                                placeholder="6281234567890…"
                                aria-describedby="{{ $errors->has('whatsapp_number') ? 'whatsapp_number_error whatsapp_number_hint' : 'whatsapp_number_hint' }}"
                                @if ($errors->has('whatsapp_number')) aria-invalid="true" @endif
                            >
                            <p id="whatsapp_number_hint" class="admin-field__hint">
                                Gunakan kode negara tanpa spasi atau tanda + (contoh: <span translate="no" class="tabular-nums">6281234567890</span>). Dipakai untuk tombol WhatsApp dan fallback Tanya AI.
                            </p>
                            @error('whatsapp_number')
                                <p id="whatsapp_number_error" class="admin-field__error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="admin-field">
                        <label for="shopee_store_url">Tautan Toko Shopee</label>
                        <input
                            id="shopee_store_url"
                            name="shopee_store_url"
                            type="url"
                            autocomplete="off"
                            spellcheck="false"
                            value="{{ old('shopee_store_url', $settings->shopee_store_url) }}"
                            placeholder="https://shopee.co.id/…"
                            @if ($errors->has('shopee_store_url')) aria-invalid="true" aria-describedby="shopee_store_url_error" @endif
                        >
                        @error('shopee_store_url')
                            <p id="shopee_store_url_error" class="admin-field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="admin-form-row">
                        <div class="admin-field">
                            <label for="instagram_url">Tautan Instagram</label>
                            <input
                                id="instagram_url"
                                name="instagram_url"
                                type="url"
                                autocomplete="off"
                                spellcheck="false"
                                value="{{ old('instagram_url', $settings->instagram_url) }}"
                                placeholder="https://www.instagram.com/…"
                                @if ($errors->has('instagram_url')) aria-invalid="true" aria-describedby="instagram_url_error" @endif
                            >
                            @error('instagram_url')
                                <p id="instagram_url_error" class="admin-field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="admin-field">
                            <label for="tiktok_url">Tautan TikTok</label>
                            <input
                                id="tiktok_url"
                                name="tiktok_url"
                                type="url"
                                autocomplete="off"
                                spellcheck="false"
                                value="{{ old('tiktok_url', $settings->tiktok_url) }}"
                                placeholder="https://www.tiktok.com/@…"
                                @if ($errors->has('tiktok_url')) aria-invalid="true" aria-describedby="tiktok_url_error" @endif
                            >
                            @error('tiktok_url')
                                <p id="tiktok_url_error" class="admin-field__error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="admin-field">
                        <label for="hero_title">Tagline Beranda</label>
                        <input
                            id="hero_title"
                            name="hero_title"
                            type="text"
                            autocomplete="off"
                            value="{{ old('hero_title', $settings->hero_title) }}"
                            placeholder="Kuku Salon, Pasang Cepat, Di Rumah…"
                            aria-describedby="hero_title_hint"
                            @if ($errors->has('hero_title')) aria-invalid="true" @endif
                        >
                        <p id="hero_title_hint" class="admin-field__hint">
                            Ditampilkan di beranda bila deskripsi singkat toko dikosongkan.
                        </p>
                        @error('hero_title')
                            <p class="admin-field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="admin-field">
                        <label for="hero_subtitle">Deskripsi Singkat Toko</label>
                        <textarea
                            id="hero_subtitle"
                            name="hero_subtitle"
                            rows="3"
                            placeholder="Koleksi kuku press-on premium handmade…"
                            aria-describedby="hero_subtitle_hint"
                            @if ($errors->has('hero_subtitle')) aria-invalid="true" @endif
                        >{{ old('hero_subtitle', $settings->hero_subtitle) }}</textarea>
                        <p id="hero_subtitle_hint" class="admin-field__hint">
                            Tampil di hero halaman depan serta deskripsi meta tautan toko.
                        </p>
                        @error('hero_subtitle')
                            <p class="admin-field__error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            @php
                $activeMode = old('ai_mode', $selectedMode);
                if (! in_array($activeMode, ['preset_groq', 'preset_gemini', 'custom'], true)) {
                    $activeMode = $selectedMode;
                }
                if ($errors->hasAny(['ai_provider', 'ai_model', 'ai_api_key'])) {
                    $activeMode = 'custom';
                }

                $selectedProvider = $activeMode === 'custom'
                    ? old('ai_provider', $settings->ai_provider ?: 'openai')
                    : old('ai_provider', 'openai');
                if (! array_key_exists($selectedProvider, $providers)) {
                    $selectedProvider = 'openai';
                }
                $selectedProviderMeta = $providerMeta[$selectedProvider];
            @endphp

            <section
                class="admin-panel"
                aria-labelledby="heading-tanya-ai"
                x-data="{
                    mode: @js($activeMode),
                    revealKey: false,
                    clearSaved: @js((bool) old('clear_ai_api_key', false)),
                    hasSavedKey: @js($statusSummary['has_api_key']),
                    provider: @js($selectedProvider),
                    model: @js((string) old('ai_model', $settings->ai_model ?? '')),
                    providers: @js($providerMeta),
                    get currentProvider() {
                        return this.providers[this.provider] ?? Object.values(this.providers)[0];
                    },
                    get usesEnvDefaultKey() {
                        return (!this.hasSavedKey || this.clearSaved) && Boolean(this.currentProvider?.has_env_key);
                    },
                    get keyPlaceholder() {
                        if (this.hasSavedKey && !this.clearSaved) {
                            return 'Biarkan kosong untuk mempertahankan kunci tersimpan…';
                        }
                        if (this.usesEnvDefaultKey) {
                            return 'Opsional — default key server sudah aktif untuk ' + (this.currentProvider?.label ?? 'provider ini') + '…';
                        }
                        return 'Tempel API key ' + (this.currentProvider?.label ?? 'AI') + '…';
                    },
                    onProviderChange() {
                        const trimmed = this.model.trim();
                        if (!trimmed) {
                            return;
                        }
                        const defaultModels = Object.values(this.providers).map((item) => item.default_model);
                        if (defaultModels.includes(trimmed) && trimmed !== this.currentProvider?.default_model) {
                            this.model = '';
                        }
                    }
                }"
            >
                <div class="admin-panel__head">
                    <h2 id="heading-tanya-ai" class="admin-panel__title">Asisten Tanya AI</h2>
                </div>

                <div class="admin-settings-fields">
                    <div class="admin-toggle-row">
                        <input type="hidden" name="chatbot_enabled" value="0">
                        <label for="chatbot_enabled" class="admin-toggle-label">
                            <input
                                id="chatbot_enabled"
                                name="chatbot_enabled"
                                type="checkbox"
                                value="1"
                                class="admin-toggle-input"
                                @checked((bool) old('chatbot_enabled', $settings->chatbot_enabled))
                            >
                            <span class="admin-toggle-box" aria-hidden="true"></span>
                            <span class="admin-toggle-copy">
                                <span class="admin-toggle-title">Aktifkan Tanya AI di Storefront</span>
                                <span class="admin-toggle-desc">Menampilkan tombol Tanya AI di header, footer, dan widget chat pelanggan.</span>
                            </span>
                        </label>
                    </div>

                    <fieldset class="admin-ai-choices">
                        <legend class="admin-ai-choices__legend">Pilihan Provider AI</legend>

                        <div class="admin-ai-preset-grid">
                            <label
                                for="ai_mode_preset_groq"
                                class="admin-ai-choice"
                                :class="{ 'is-selected': mode === 'preset_groq' }"
                            >
                                <input
                                    id="ai_mode_preset_groq"
                                    type="radio"
                                    name="ai_mode"
                                    value="preset_groq"
                                    class="admin-ai-choice__radio"
                                    x-model="mode"
                                    @checked($activeMode === 'preset_groq')
                                >
                                <span class="admin-ai-choice__dot" aria-hidden="true"></span>
                                <span class="admin-ai-choice__body">
                                    <span class="admin-ai-choice__title">Groq Default</span>
                                    <span class="admin-ai-choice__model" translate="no">{{ $providerMeta['groq']['default_model'] }}</span>
                                    @if ($providerMeta['groq']['has_env_key'])
                                        <span class="admin-key-badge admin-key-badge--server">
                                            <span class="admin-status-dot admin-status-dot--live" aria-hidden="true"></span>
                                            <span>Menggunakan default key server</span>
                                        </span>
                                    @else
                                        <span class="admin-ai-choice__meta">Default key server belum diatur</span>
                                    @endif
                                </span>
                            </label>

                            <label
                                for="ai_mode_preset_gemini"
                                class="admin-ai-choice"
                                :class="{ 'is-selected': mode === 'preset_gemini' }"
                            >
                                <input
                                    id="ai_mode_preset_gemini"
                                    type="radio"
                                    name="ai_mode"
                                    value="preset_gemini"
                                    class="admin-ai-choice__radio"
                                    x-model="mode"
                                    @checked($activeMode === 'preset_gemini')
                                >
                                <span class="admin-ai-choice__dot" aria-hidden="true"></span>
                                <span class="admin-ai-choice__body">
                                    <span class="admin-ai-choice__title">Gemini Default</span>
                                    <span class="admin-ai-choice__model" translate="no">{{ $providerMeta['gemini']['default_model'] }}</span>
                                    @if ($providerMeta['gemini']['has_env_key'])
                                        <span class="admin-key-badge admin-key-badge--server">
                                            <span class="admin-status-dot admin-status-dot--live" aria-hidden="true"></span>
                                            <span>Menggunakan default key server</span>
                                        </span>
                                    @else
                                        <span class="admin-ai-choice__meta">Default key server belum diatur</span>
                                    @endif
                                </span>
                            </label>
                        </div>

                        @if ($statusSummary['has_api_key'])
                            <p
                                class="admin-field__hint"
                                x-show="mode !== 'custom'"
                                @if ($activeMode === 'custom') x-cloak @endif
                            >
                                Menyimpan preset default akan langsung memakai default key server dan menghapus API key kustom yang tersimpan saat ini.
                            </p>
                        @endif

                        <div
                            class="admin-ai-custom-box"
                            :class="{ 'is-selected': mode === 'custom' }"
                        >
                            <label for="ai_mode_custom" class="admin-ai-choice admin-ai-choice--custom">
                                <input
                                    id="ai_mode_custom"
                                    type="radio"
                                    name="ai_mode"
                                    value="custom"
                                    class="admin-ai-choice__radio"
                                    x-model="mode"
                                    @checked($activeMode === 'custom')
                                >
                                <span class="admin-ai-choice__dot" aria-hidden="true"></span>
                                <span class="admin-ai-choice__body">
                                    <span class="admin-ai-choice__title">Custom Provider</span>
                                    <span class="admin-ai-choice__meta">Pilih provider, model, dan API key sendiri (OpenAI, Anthropic, Groq, Google Gemini, xAI Grok).</span>
                                </span>
                            </label>

                            <div
                                class="admin-ai-custom-fields"
                                x-show="mode === 'custom'"
                                @if ($activeMode !== 'custom') x-cloak @endif
                            >
                                <div class="admin-form-row">
                                    <div class="admin-field">
                                        <label for="ai_provider">Provider AI</label>
                                        <select
                                            id="ai_provider"
                                            name="ai_provider"
                                            x-model="provider"
                                            :disabled="mode !== 'custom'"
                                            @change="onProviderChange()"
                                            @if ($errors->has('ai_provider')) aria-invalid="true" aria-describedby="ai_provider_error" @endif
                                        >
                                            @foreach ($providers as $value => $label)
                                                <option value="{{ $value }}" @selected($selectedProvider === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('ai_provider')
                                            <p id="ai_provider_error" class="admin-field__error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="admin-field">
                                        <label for="ai_model">Model AI</label>
                                        <input
                                            id="ai_model"
                                            name="ai_model"
                                            type="text"
                                            autocomplete="off"
                                            spellcheck="false"
                                            x-model="model"
                                            :disabled="mode !== 'custom'"
                                            value="{{ old('ai_model', $settings->ai_model) }}"
                                            placeholder="{{ $selectedProviderMeta['default_model'] }}…"
                                            :placeholder="(currentProvider?.default_model ?? '') + '…'"
                                            aria-describedby="ai_model_hint"
                                            @if ($errors->has('ai_model')) aria-invalid="true" @endif
                                        >
                                        <p id="ai_model_hint" class="admin-field__hint">
                                            Kosongkan untuk memakai model default <span x-text="currentProvider?.label">{{ $selectedProviderMeta['label'] }}</span> (<span translate="no" x-text="currentProvider?.default_model">{{ $selectedProviderMeta['default_model'] }}</span>).
                                        </p>
                                        @error('ai_model')
                                            <p class="admin-field__error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="admin-field">
                                    <div class="admin-field__label-row">
                                        <label for="ai_api_key">API Key AI</label>
                                        @if ($statusSummary['has_api_key'])
                                            <span
                                                class="admin-key-badge"
                                                translate="no"
                                                x-show="!clearSaved"
                                            >
                                                Tersimpan: {{ $statusSummary['masked_api_key'] }}
                                            </span>
                                        @endif
                                        @if ($hasAnyEnvKey)
                                            <span
                                                class="admin-key-badge admin-key-badge--server"
                                                x-show="usesEnvDefaultKey"
                                                @if (! $statusSummary['uses_env_default_key']) x-cloak @endif
                                            >
                                                <span class="admin-status-dot admin-status-dot--live" aria-hidden="true"></span>
                                                <span>Menggunakan default key server</span>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="admin-secret-input">
                                        <input
                                            id="ai_api_key"
                                            name="ai_api_key"
                                            :type="revealKey ? 'text' : 'password'"
                                            :disabled="mode !== 'custom' || clearSaved"
                                            autocomplete="new-password"
                                            spellcheck="false"
                                            value=""
                                            placeholder="{{ $statusSummary['has_api_key'] ? 'Biarkan kosong untuk mempertahankan kunci tersimpan…' : ($statusSummary['uses_env_default_key'] ? 'Opsional — default key server sudah aktif untuk '.$selectedProviderMeta['label'].'…' : 'Tempel API key '.$selectedProviderMeta['label'].'…') }}"
                                            :placeholder="keyPlaceholder"
                                            aria-describedby="ai_api_key_hint"
                                            @if ($errors->has('ai_api_key')) aria-invalid="true" @endif
                                        >
                                        <button
                                            type="button"
                                            class="admin-secret-input__toggle"
                                            @click="revealKey = !revealKey"
                                            :aria-pressed="revealKey ? 'true' : 'false'"
                                            :aria-label="revealKey ? 'Sembunyikan API key' : 'Tampilkan API key'"
                                            x-text="revealKey ? 'Sembunyikan' : 'Tampilkan'"
                                        >Tampilkan</button>
                                    </div>

                                    <p id="ai_api_key_hint" class="admin-field__hint">
                                        @if ($statusSummary['has_api_key'])
                                            <span x-show="!clearSaved">Kunci terenkripsi sudah tersimpan. Biarkan kosong jika tidak ingin menggantinya.</span>
                                        @endif
                                        @if ($hasAnyEnvKey)
                                            <span x-show="usesEnvDefaultKey" @if (! $statusSummary['uses_env_default_key']) x-cloak @endif>
                                                Default key server sudah tersedia untuk <span x-text="currentProvider?.label">{{ $selectedProviderMeta['label'] }}</span>. Biarkan kosong untuk langsung pakai, atau tempel API key sendiri untuk menimpanya.
                                            </span>
                                        @endif
                                        <span x-show="(!hasSavedKey || clearSaved) && !usesEnvDefaultKey" @if ($statusSummary['has_api_key'] || $statusSummary['uses_env_default_key']) x-cloak @endif>
                                            Belum ada API key tersimpan untuk <span x-text="currentProvider?.label">{{ $selectedProviderMeta['label'] }}</span>. Tanpa API key, Tanya AI akan mengarahkan pelanggan ke WhatsApp.
                                        </span>
                                    </p>

                                    @if ($statusSummary['has_api_key'])
                                        <label class="admin-check admin-settings-clear-key">
                                            <input type="checkbox" name="clear_ai_api_key" value="1" x-model="clearSaved" :disabled="mode !== 'custom'">
                                            <span>Hapus API key yang tersimpan saat ini</span>
                                        </label>
                                    @endif

                                    @error('ai_api_key')
                                        <p class="admin-field__error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        @error('ai_mode')
                            <p class="admin-field__error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <div class="admin-field">
                        <label for="ai_system_prompt">Instruksi AI (System Prompt)</label>
                        <textarea
                            id="ai_system_prompt"
                            name="ai_system_prompt"
                            rows="6"
                            placeholder="Kamu adalah konsultan cantik Gloss Nails…"
                            aria-describedby="ai_system_prompt_hint"
                            @if ($errors->has('ai_system_prompt')) aria-invalid="true" @endif
                        >{{ old('ai_system_prompt', $settings->ai_system_prompt) }}</textarea>
                        <p id="ai_system_prompt_hint" class="admin-field__hint">
                            Daftar katalog produk aktif serta aturan jawaban Bahasa Indonesia otomatis ditambahkan setelah instruksi ini.
                        </p>
                        @error('ai_system_prompt')
                            <p class="admin-field__error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="admin-panel" aria-labelledby="heading-voucher-games">
                <div class="admin-panel__head">
                    <h2 id="heading-voucher-games" class="admin-panel__title">Voucher &amp; Mini-Game</h2>
                </div>

                <div class="admin-settings-fields">
                    <div class="admin-toggle-row">
                        <input type="hidden" name="spin_wheel_enabled" value="0">
                        <label for="spin_wheel_enabled" class="admin-toggle-label">
                            <input
                                id="spin_wheel_enabled"
                                name="spin_wheel_enabled"
                                type="checkbox"
                                value="1"
                                class="admin-toggle-input"
                                @checked((bool) old('spin_wheel_enabled', $settings->spin_wheel_enabled ?? true))
                            >
                            <span class="admin-toggle-box" aria-hidden="true"></span>
                            <span class="admin-toggle-copy">
                                <span class="admin-toggle-title">Aktifkan Putar Roda (Spin Wheel)</span>
                                <span class="admin-toggle-desc">Menampilkan roda voucher digital 6 hadiah berbatas waktu dengan klaim langsung ke WhatsApp.</span>
                            </span>
                        </label>
                    </div>

                    <div class="admin-toggle-row">
                        <input type="hidden" name="match_game_enabled" value="0">
                        <label for="match_game_enabled" class="admin-toggle-label">
                            <input
                                id="match_game_enabled"
                                name="match_game_enabled"
                                type="checkbox"
                                value="1"
                                class="admin-toggle-input"
                                @checked((bool) old('match_game_enabled', $settings->match_game_enabled ?? true))
                            >
                            <span class="admin-toggle-box" aria-hidden="true"></span>
                            <span class="admin-toggle-copy">
                                <span class="admin-toggle-title">Aktifkan Cocokkan Koleksi (Memory Match)</span>
                                <span class="admin-toggle-desc">Menampilkan permainan mencocokkan 4 pasang foto produk asli dalam 45 detik untuk mendapatkan voucher.</span>
                            </span>
                        </label>
                    </div>

                    <div class="admin-form-row">
                        <div class="admin-field">
                            <label for="voucher_duration_hours">Durasi Voucher &amp; Jeda Klaim (Jam)</label>
                            <input
                                id="voucher_duration_hours"
                                name="voucher_duration_hours"
                                type="number"
                                inputmode="numeric"
                                min="1"
                                max="720"
                                step="1"
                                value="{{ old('voucher_duration_hours', $settings->voucher_duration_hours ?? 24) }}"
                                placeholder="24"
                                aria-describedby="{{ $errors->has('voucher_duration_hours') ? 'voucher_duration_hours_error voucher_duration_hours_hint' : 'voucher_duration_hours_hint' }}"
                                @if ($errors->has('voucher_duration_hours')) aria-invalid="true" @endif
                            >
                            <p id="voucher_duration_hours_hint" class="admin-field__hint">
                                Masa berlaku kode voucher sekaligus durasi kunci bersama sebelum pengunjung dapat bermain lagi (default <span class="tabular-nums">24</span> jam).
                            </p>
                            @error('voucher_duration_hours')
                                <p id="voucher_duration_hours_error" class="admin-field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="admin-field">
                            <label for="voucher_promo_ends_at">Batas Akhir Promo (Opsional)</label>
                            <input
                                id="voucher_promo_ends_at"
                                name="voucher_promo_ends_at"
                                type="datetime-local"
                                value="{{ old('voucher_promo_ends_at', $settings->voucher_promo_ends_at?->format('Y-m-d\TH:i')) }}"
                                aria-describedby="{{ $errors->has('voucher_promo_ends_at') ? 'voucher_promo_ends_at_error voucher_promo_ends_at_hint' : 'voucher_promo_ends_at_hint' }}"
                                @if ($errors->has('voucher_promo_ends_at')) aria-invalid="true" @endif
                            >
                            <p id="voucher_promo_ends_at_hint" class="admin-field__hint">
                                Opsional. Jika dikosongkan, timer beranda memakai hitungan mundur bergulir sesuai durasi jam di samping.
                            </p>
                            @error('voucher_promo_ends_at')
                                <p id="voucher_promo_ends_at_error" class="admin-field__error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-panel" aria-labelledby="heading-lokasi-studio">
                <div class="admin-panel__head">
                    <h2 id="heading-lokasi-studio" class="admin-panel__title">Lokasi Studio</h2>
                </div>

                <div class="admin-settings-fields">
                    <div class="admin-toggle-row">
                        <input type="hidden" name="store_location_enabled" value="0">
                        <label for="store_location_enabled" class="admin-toggle-label">
                            <input
                                id="store_location_enabled"
                                name="store_location_enabled"
                                type="checkbox"
                                value="1"
                                class="admin-toggle-input"
                                @checked((bool) old('store_location_enabled', $settings->store_location_enabled))
                            >
                            <span class="admin-toggle-box" aria-hidden="true"></span>
                            <span class="admin-toggle-copy">
                                <span class="admin-toggle-title">Tampilkan Lokasi Studio di Beranda</span>
                                <span class="admin-toggle-desc">Menampilkan bagian peta &amp; info studio di atas footer halaman depan.</span>
                            </span>
                        </label>
                    </div>

                    <div class="admin-form-row">
                        <div class="admin-field">
                            <label for="store_location_name">Nama Studio</label>
                            <input
                                id="store_location_name"
                                name="store_location_name"
                                type="text"
                                autocomplete="off"
                                value="{{ old('store_location_name', $settings->store_location_name) }}"
                                placeholder="Glossnails Studio…"
                                @if ($errors->has('store_location_name')) aria-invalid="true" aria-describedby="store_location_name_error" @endif
                            >
                            @error('store_location_name')
                                <p id="store_location_name_error" class="admin-field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="admin-field">
                            <label for="store_location_hours">Jam Operasional</label>
                            <input
                                id="store_location_hours"
                                name="store_location_hours"
                                type="text"
                                autocomplete="off"
                                value="{{ old('store_location_hours', $settings->store_location_hours) }}"
                                placeholder="Senin – Sabtu, 10.00 – 19.00 WIB…"
                                @if ($errors->has('store_location_hours')) aria-invalid="true" aria-describedby="store_location_hours_error" @endif
                            >
                            @error('store_location_hours')
                                <p id="store_location_hours_error" class="admin-field__error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="admin-field">
                        <label for="store_location_address">Alamat Studio</label>
                        <textarea
                            id="store_location_address"
                            name="store_location_address"
                            rows="2"
                            placeholder="Jl. Kemang Raya No. 48, Kemang, Jakarta Selatan 12730…"
                            @if ($errors->has('store_location_address')) aria-invalid="true" aria-describedby="store_location_address_error" @endif
                        >{{ old('store_location_address', $settings->store_location_address) }}</textarea>
                        @error('store_location_address')
                            <p id="store_location_address_error" class="admin-field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="admin-form-row">
                        <div class="admin-field">
                            <label for="store_location_map_query">Koordinat atau Query Peta</label>
                            <input
                                id="store_location_map_query"
                                name="store_location_map_query"
                                type="text"
                                autocomplete="off"
                                spellcheck="false"
                                value="{{ old('store_location_map_query', $settings->store_location_map_query) }}"
                                placeholder="-6.2607, 106.8133…"
                                aria-describedby="{{ $errors->has('store_location_map_query') ? 'store_location_map_query_error store_location_map_query_hint' : 'store_location_map_query_hint' }}"
                                @if ($errors->has('store_location_map_query')) aria-invalid="true" @endif
                            >
                            <p id="store_location_map_query_hint" class="admin-field__hint">
                                Masukkan koordinat (contoh: <span translate="no" class="tabular-nums">-6.2607, 106.8133</span>) atau alamat lengkap. Peta di beranda otomatis diperbarui tanpa memerlukan API key.
                            </p>
                            @error('store_location_map_query')
                                <p id="store_location_map_query_error" class="admin-field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="admin-field">
                            <label for="store_location_map_url">Tautan Google Maps</label>
                            <input
                                id="store_location_map_url"
                                name="store_location_map_url"
                                type="url"
                                autocomplete="off"
                                spellcheck="false"
                                value="{{ old('store_location_map_url', $settings->store_location_map_url) }}"
                                placeholder="https://maps.google.com/?q=-6.2607,106.8133…"
                                aria-describedby="{{ $errors->has('store_location_map_url') ? 'store_location_map_url_error store_location_map_url_hint' : 'store_location_map_url_hint' }}"
                                @if ($errors->has('store_location_map_url')) aria-invalid="true" @endif
                            >
                            <p id="store_location_map_url_hint" class="admin-field__hint">
                                Tautan tujuan tombol “Buka di Google Maps”. Bisa juga diisi URL embed khusus Google Maps bila diinginkan.
                            </p>
                            @error('store_location_map_url')
                                <p id="store_location_map_url_error" class="admin-field__error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </section>

            <div class="admin-settings-submit-bar">
                <p class="admin-settings-submit-bar__note">Perubahan berlaku langsung di seluruh toko setelah disimpan.</p>
                <button type="submit" class="admin-btn admin-btn--ink">
                    Simpan Pengaturan
                </button>
            </div>
        </form>

        <aside class="admin-rail" aria-label="Ringkasan pengaturan">
            <section class="admin-panel" aria-labelledby="heading-status-koneksi">
                <h2 id="heading-status-koneksi" class="admin-panel__title">Status Koneksi</h2>

                <ul class="admin-status-list" role="list">
                    <li class="admin-status-list__row">
                        <div class="admin-status-list__label">
                            <span @class(['admin-status-dot', $statusSummary['whatsapp_configured'] ? 'admin-status-dot--live' : 'admin-status-dot--muted']) aria-hidden="true"></span>
                            <span>WhatsApp Toko</span>
                        </div>
                        <span class="admin-status-list__value tabular-nums" translate="no">
                            {{ $statusSummary['whatsapp_configured'] ? $statusSummary['whatsapp_display'] : 'Belum diisi' }}
                        </span>
                    </li>

                    <li class="admin-status-list__row">
                        <div class="admin-status-list__label">
                            <span @class(['admin-status-dot', $statusSummary['chatbot_enabled'] ? 'admin-status-dot--live' : 'admin-status-dot--muted']) aria-hidden="true"></span>
                            <span>Tanya AI</span>
                        </div>
                        <span class="admin-status-list__value">
                            {{ $statusSummary['chatbot_enabled'] ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </li>

                    <li class="admin-status-list__row">
                        <div class="admin-status-list__label">
                            <span @class(['admin-status-dot', ($statusSummary['has_api_key'] || $statusSummary['uses_env_default_key']) ? 'admin-status-dot--live' : 'admin-status-dot--muted']) aria-hidden="true"></span>
                            <span>API Key AI</span>
                        </div>
                        <span class="admin-status-list__value" translate="no">
                            @if ($statusSummary['has_api_key'])
                                {{ $statusSummary['masked_api_key'] }}
                            @elseif ($statusSummary['uses_env_default_key'])
                                Default key server
                            @else
                                Belum diisi
                            @endif
                        </span>
                    </li>

                    <li class="admin-status-list__row">
                        <div class="admin-status-list__label">
                            <span @class(['admin-status-dot', $statusSummary['chatbot_enabled'] ? 'admin-status-dot--live' : 'admin-status-dot--muted']) aria-hidden="true"></span>
                            <span>Model Aktif</span>
                        </div>
                        <span class="admin-status-list__value" translate="no">
                            {{ $statusSummary['provider_label'] }} · {{ $statusSummary['effective_model'] }}
                        </span>
                    </li>

                    <li class="admin-status-list__row">
                        <div class="admin-status-list__label">
                            <span @class(['admin-status-dot', $statusSummary['social_count'] > 0 ? 'admin-status-dot--live' : 'admin-status-dot--muted']) aria-hidden="true"></span>
                            <span>Kanal Sosial</span>
                        </div>
                        <span class="admin-status-list__value tabular-nums">
                            {{ $statusSummary['social_count'] }} dari 3 terisi
                        </span>
                    </li>

                    <li class="admin-status-list__row">
                        <div class="admin-status-list__label">
                            <span @class(['admin-status-dot', $statusSummary['voucher_games_enabled'] ? 'admin-status-dot--live' : 'admin-status-dot--muted']) aria-hidden="true"></span>
                            <span>Voucher &amp; Mini-Game</span>
                        </div>
                        <span class="admin-status-list__value tabular-nums">
                            @if ($statusSummary['spin_wheel_enabled'] && $statusSummary['match_game_enabled'])
                                2 aktif · {{ $statusSummary['voucher_duration_hours'] }} jam
                            @elseif ($statusSummary['spin_wheel_enabled'])
                                Putar Roda · {{ $statusSummary['voucher_duration_hours'] }} jam
                            @elseif ($statusSummary['match_game_enabled'])
                                Cocokkan Koleksi · {{ $statusSummary['voucher_duration_hours'] }} jam
                            @else
                                Nonaktif
                            @endif
                        </span>
                    </li>

                    <li class="admin-status-list__row">
                        <div class="admin-status-list__label">
                            <span @class(['admin-status-dot', $statusSummary['store_location_enabled'] ? 'admin-status-dot--live' : 'admin-status-dot--muted']) aria-hidden="true"></span>
                            <span>Lokasi Studio</span>
                        </div>
                        <span class="admin-status-list__value">
                            {{ $statusSummary['store_location_enabled'] ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </li>
                </ul>
            </section>

            <section class="admin-panel admin-panel--espresso" aria-labelledby="heading-catatan-pengaturan">
                <h2 id="heading-catatan-pengaturan" class="admin-panel__title">Catatan Pengaturan</h2>
                <p class="admin-panel__note">
                    Perubahan pada halaman ini langsung memperbarui beranda, katalog, tautan footer, tombol WhatsApp, dan asisten Tanya AI di toko aktif.
                </p>
                <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="admin-panel__note-link">
                    Lihat Toko ↗
                </a>
            </section>
        </aside>
    </div>
@endsection
