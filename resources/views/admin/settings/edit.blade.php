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

            <section
                class="admin-panel"
                aria-labelledby="heading-tanya-ai"
                x-data="{
                    revealKey: false,
                    clearSaved: @js((bool) old('clear_ai_api_key', false))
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

                    <div class="admin-form-row">
                        <div class="admin-field">
                            <label for="ai_provider">Provider AI</label>
                            <select
                                id="ai_provider"
                                name="ai_provider"
                                required
                                @if ($errors->has('ai_provider')) aria-invalid="true" aria-describedby="ai_provider_error" @endif
                            >
                                @foreach ($providers as $value => $label)
                                    <option value="{{ $value }}" @selected(old('ai_provider', $settings->ai_provider ?: 'openai') === $value)>{{ $label }}</option>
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
                                value="{{ old('ai_model', $settings->ai_model) }}"
                                placeholder="gpt-4o-mini / claude-sonnet-4-20250514…"
                                aria-describedby="ai_model_hint"
                                @if ($errors->has('ai_model')) aria-invalid="true" @endif
                            >
                            <p id="ai_model_hint" class="admin-field__hint">
                                Kosongkan untuk memakai model default provider (<span translate="no">gpt-4o-mini</span> atau <span translate="no">claude-sonnet-4-20250514</span>).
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
                                <span class="admin-key-badge" translate="no">
                                    Tersimpan: {{ $statusSummary['masked_api_key'] }}
                                </span>
                            @endif
                        </div>

                        <div class="admin-secret-input">
                            <input
                                id="ai_api_key"
                                name="ai_api_key"
                                :type="revealKey ? 'text' : 'password'"
                                :disabled="clearSaved"
                                autocomplete="new-password"
                                spellcheck="false"
                                value=""
                                placeholder="{{ $statusSummary['has_api_key'] ? 'Biarkan kosong untuk mempertahankan kunci tersimpan…' : 'Tempel API key OpenAI atau Anthropic…' }}"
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
                                Kunci terenkripsi sudah tersimpan. Biarkan kosong jika tidak ingin menggantinya.
                            @else
                                Belum ada API key tersimpan. Tanpa API key, Tanya AI akan mengarahkan pelanggan ke WhatsApp.
                            @endif
                        </p>

                        @if ($statusSummary['has_api_key'])
                            <label class="admin-check admin-settings-clear-key">
                                <input type="checkbox" name="clear_ai_api_key" value="1" x-model="clearSaved">
                                <span>Hapus API key yang tersimpan saat ini</span>
                            </label>
                        @endif

                        @error('ai_api_key')
                            <p class="admin-field__error">{{ $message }}</p>
                        @enderror
                    </div>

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
                            <span @class(['admin-status-dot', $statusSummary['has_api_key'] ? 'admin-status-dot--live' : 'admin-status-dot--muted']) aria-hidden="true"></span>
                            <span>API Key AI</span>
                        </div>
                        <span class="admin-status-list__value" translate="no">
                            {{ $statusSummary['has_api_key'] ? $statusSummary['masked_api_key'] : 'Belum diisi' }}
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
