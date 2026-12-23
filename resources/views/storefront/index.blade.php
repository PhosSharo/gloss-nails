@php
    use App\Support\Storefront\StorefrontAssets;

    $catalog = $productsJson ?? [];
    $curated = $curatedJson ?? [];
    $waDigits = preg_replace('/\D/', '', (string) ($settings->whatsapp_number ?? ''));
    $waGeneral = $waDigits ? 'https://wa.me/'.$waDigits.'?text='.urlencode('Halo Gloss Nails, saya mau tanya ukuran dan ketersediaan produk.') : '#';
    $spinWheelEnabled = (bool) ($settings->spin_wheel_enabled ?? true);
    $matchGameEnabled = (bool) ($settings->match_game_enabled ?? true);
    $voucherGamesEnabled = $spinWheelEnabled || $matchGameEnabled;
@endphp

<x-layouts.storefront :settings="$settings" :hero-image-url="$heroImageUrl">
    <div
        x-data="glossStorefront({
            products: @js($catalog),
            curatedProducts: @js($curated),
            whatsapp: @js($settings->whatsapp_number ?? ''),
            categoryOrder: @js($categories->pluck('slug')->values()->all()),
        })"
        x-init="headerScrolled = window.scrollY > 24"
        @scroll.window.passive="headerScrolled = window.scrollY > 24"
        class="relative overflow-x-clip"
    >
        @include('storefront.partials.storefront-chrome', [
            'navVariant' => 'landing',
            'categories' => $categories,
            'totalProducts' => $totalProducts,
            'waGeneral' => $waGeneral,
            'chatbotEnabled' => (bool) $settings->chatbot_enabled,
        ])

        <main id="main" tabindex="-1">
            <section class="hero-split" aria-labelledby="hero-judul">
                <div class="hero-copy">
                    <h1 class="hero-display" id="hero-judul">
                        <span class="hero-display__line"><span class="hero-display__inner hero-display__inner--lead">KUKU SALON,</span></span>
                        <span class="hero-display__line"><span class="hero-display__inner">PASANG CEPAT</span></span>
                        <span class="hero-display__line"><span class="hero-display__inner">DI RUMAH</span></span>
                    </h1>

                    <p class="hero-lede">{{ $settings->hero_subtitle ?: $settings->hero_title }}</p>

                    <div class="hero-actions">
                        <a href="{{ route('storefront.catalog') }}" class="btn-arch btn-arch--ink"><span>Lihat Koleksi</span></a>
                        <a href="#ukuran" class="btn-arch btn-arch--outline"><span>Panduan Ukuran</span></a>
                    </div>
                </div>

                <figure class="hero-portrait">
                    <img
                        src="{{ $heroImageUrl }}"
                        alt="{{ $settings->brand_name }} — press-on nails dipakai model dengan riasan natural"
                        class="hero-portrait__img"
                        width="1160"
                        height="1450"
                        fetchpriority="high"
                        decoding="async"
                    />

                    <div class="proof-glass-card">
                        <div class="proof-glass-card__top">
                            <div class="avatar-stack" aria-hidden="true">
                                <span class="avatar avatar--a"></span>
                                <span class="avatar avatar--b"></span>
                                <span class="avatar avatar--c"></span>
                            </div>
                            <a href="{{ route('storefront.catalog') }}" class="proof-arrow" aria-label="Lihat katalog press-on">
                                <x-icons.arrow-up-right width="15" height="15" />
                            </a>
                        </div>
                        <p class="proof-stat">99%+</p>
                        <p class="proof-copy">Pelanggan suka hasil pasang yang rapi.</p>
                    </div>
                </figure>

                <figure class="hero-frame">
                    <img
                        src="{{ StorefrontAssets::secondaryHero() }}"
                        alt="Dua tangan dengan kuku press-on nude siap dipakai"
                        width="750"
                        height="420"
                        loading="lazy"
                        decoding="async"
                    />
                </figure>
            </section>

            @include('storefront.partials.section-editorial-philosophy')
            @include('storefront.partials.section-koleksi', [
                'curatedJson' => $curated,
                'totalProducts' => $totalProducts,
            ])
            @include('storefront.partials.section-style-quiz-strip')
            @include('storefront.partials.section-tagline-strip')
            @include('storefront.partials.section-studio-guide', ['waGeneral' => $waGeneral])
            @if ($voucherGamesEnabled)
                @include('storefront.partials.section-voucher-games', [
                    'settings' => $settings,
                    'waGeneral' => $waGeneral,
                    'matchProducts' => $matchProducts ?? [],
                ])
            @endif
            @include('storefront.partials.section-faq', [
                'waGeneral' => $waGeneral,
                'chatbotEnabled' => (bool) $settings->chatbot_enabled,
                'chapterNumber' => $voucherGamesEnabled ? '05' : '04',
            ])
            @include('storefront.partials.section-studio-location', [
                'settings' => $settings,
                'chapterNumber' => $voucherGamesEnabled ? '06' : '05',
            ])
            @include('storefront.partials.section-footer', [
                'waGeneral' => $waGeneral,
                'chatbotEnabled' => (bool) $settings->chatbot_enabled,
            ])
        </main>

        @include('storefront.partials.product-detail')
        <x-style-quiz-modal />

        @if ($settings->chatbot_enabled)
            <x-chatbot-widget :brand-name="$settings->brand_name" :chat-url="url('/chat')" />
        @endif
    </div>
</x-layouts.storefront>
