@php
    $catalog = $productsJson ?? [];
    $waDigits = preg_replace('/\D/', '', (string) ($settings->whatsapp_number ?? ''));
    $waGeneral = $waDigits ? 'https://wa.me/'.$waDigits.'?text='.urlencode('Halo Gloss Nails, saya mau tanya ukuran dan ketersediaan produk.') : '#';
    $navLinks = [
        ['label' => 'Beranda', 'href' => url('/')],
        ['label' => 'Koleksi', 'href' => url('/').'#koleksi'],
        ['label' => 'Katalog', 'href' => route('storefront.catalog')],
        ['label' => 'Panduan Ukuran', 'href' => url('/').'#ukuran'],
        ['label' => 'Isi Kit', 'href' => url('/').'#ukuran-kit'],
        ['label' => 'Cara Pasang', 'href' => url('/').'#ukuran-pasang'],
    ];
@endphp

<x-layouts.storefront
    :settings="$settings"
    :hero-image-url="$heroImageUrl"
    meta-title="Katalog — {{ $settings->brand_name }}"
    meta-description="Jelajahi semua koleksi press-on Gloss Nails. Filter kategori, lihat detail, dan order lewat Shopee atau WhatsApp."
>
    <div
        x-data="glossStorefront({
            products: @js($catalog),
            curatedProducts: [],
            whatsapp: @js($settings->whatsapp_number ?? ''),
            activeCategory: @js($initialCategory),
            syncCategoryQuery: true,
        })"
        x-init="headerScrolled = window.scrollY > 24"
        @scroll.window.passive="headerScrolled = window.scrollY > 24"
        class="relative overflow-x-clip"
    >
        @include('storefront.partials.storefront-chrome', [
            'navLinks' => $navLinks,
            'waGeneral' => $waGeneral,
            'chatbotEnabled' => (bool) $settings->chatbot_enabled,
        ])

        <main id="main" tabindex="-1" class="katalog-shell">
            @include('storefront.partials.section-catalog')
            @include('storefront.partials.section-footer', [
                'waGeneral' => $waGeneral,
                'chatbotEnabled' => (bool) $settings->chatbot_enabled,
            ])
        </main>

        @include('storefront.partials.product-detail')

        @if ($settings->chatbot_enabled)
            <x-chatbot-widget :brand-name="$settings->brand_name" :chat-url="url('/chat')" />
        @endif
    </div>
</x-layouts.storefront>
