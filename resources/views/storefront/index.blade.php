@php
    $catalog = $productsJson ?? [];
    $waDigits = preg_replace('/\D/', '', (string) ($settings->whatsapp_number ?? ''));
    $waGeneral = $waDigits ? 'https://wa.me/'.$waDigits.'?text='.urlencode('Halo Gloss Nails, saya mau tanya ukuran dan ketersediaan produk.') : '#';
    $heroFeatured = collect($catalog)->sortByDesc('is_featured')->take(5)->values()->all();
@endphp

<x-layouts.storefront :settings="$settings" :hero-image-url="$heroImageUrl">
    <div
        x-data="glossStorefront({
            products: @js($catalog),
            whatsapp: @js($settings->whatsapp_number ?? ''),
            heroFeatured: @js($heroFeatured),
        })"
        class="relative overflow-x-clip"
    >
        <header data-store-header class="sticky top-0 z-40 border-b border-line/70 glass-header transition-shadow duration-300">
            <div class="mx-auto flex h-[3.25rem] max-w-6xl items-center justify-between gap-3 px-4 sm:px-6">
                <a href="{{ url('/') }}" class="font-serif text-lg font-semibold tracking-tight text-ink">{{ $settings->brand_name }}</a>
                <nav class="hidden items-center gap-6 text-sm font-medium text-ink-muted md:flex" aria-label="Navigasi utama">
                    <a href="#kategori" class="transition-colors hover:text-ink">Kategori</a>
                    <a href="#katalog" class="transition-colors hover:text-ink">Katalog</a>
                    <a href="#ukuran" class="transition-colors hover:text-ink">Ukuran</a>
                    <a href="#isi-kit" class="transition-colors hover:text-ink">Isi kit</a>
                </nav>
                <a href="{{ $waGeneral }}" target="_blank" rel="noopener noreferrer" class="press-tactile inline-flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface text-ink" aria-label="Chat WhatsApp">
                    <x-icons.whatsapp class="h-4 w-4" />
                </a>
            </div>
        </header>

        <main>
            <section class="relative border-b border-line bg-[radial-gradient(ellipse_at_top,_var(--color-blush)_0%,_var(--color-canvas)_55%)]">
                <div class="mx-auto grid max-w-6xl gap-10 px-4 pb-4 pt-10 sm:px-6 md:grid-cols-2 md:items-center md:gap-12 md:pb-6 md:pt-14">
                    <div class="max-w-xl">
                        <p class="hero-enter text-xs font-semibold uppercase tracking-[0.2em] text-cta-deep">Press-on handmade</p>
                        <h1 class="hero-enter hero-enter-delay-1 mt-4 font-serif text-[2.35rem] leading-[1.05] text-ink sm:text-5xl">
                            @php
                                $heroTitle = $settings->hero_title ?? 'Press-On Cantik, Pasang Cepat';
                                $parts = preg_split('/\s+/', trim($heroTitle)) ?: [];
                                $accent = count($parts) > 1 ? array_pop($parts) : null;
                                $lead = $accent ? implode(' ', $parts) : $heroTitle;
                            @endphp
                            {{ $lead }}
                            @if ($accent)
                                <span class="block italic text-cta-deep sm:inline">{{ $accent }}</span>
                            @endif
                        </h1>
                        <p class="hero-enter hero-enter-delay-2 mt-4 text-base leading-relaxed text-ink-muted">{{ $settings->hero_subtitle }}</p>
                        <div class="hero-enter hero-enter-delay-3 mt-7 flex flex-wrap gap-3">
                            <a href="#katalog" class="press-tactile inline-flex items-center justify-center rounded-full bg-cta px-7 py-3 text-sm font-semibold text-white shadow-[0_10px_30px_rgba(226,104,132,0.35)] transition-colors hover:bg-cta-deep">Lihat Koleksi</a>
                            <a href="#ukuran" class="press-tactile inline-flex items-center justify-center rounded-full border border-line bg-surface/90 px-7 py-3 text-sm font-semibold text-ink">Panduan Ukuran</a>
                        </div>
                        <div class="hero-enter hero-enter-delay-4 mt-6 flex flex-wrap gap-2">
                            <template x-for="item in heroFeatured" :key="item.slug">
                                <button type="button" class="press-tactile rounded-full border px-3 py-1.5 text-xs font-medium transition-colors" :class="heroPreviewSlug === item.slug ? 'border-cta bg-cta text-white' : 'border-line bg-surface/80 text-ink-muted'" @click="heroPreviewSlug = item.slug" x-text="item.name"></button>
                            </template>
                        </div>
                    </div>

                    <div class="hero-enter hero-enter-delay-2 relative mx-auto w-full max-w-md md:max-w-none">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-[1.85rem] border border-white/70 bg-surface shadow-[0_26px_60px_rgba(53,43,51,0.12)]">
                            <img
                                src="{{ $heroImageUrl }}"
                                alt="{{ $settings->brand_name }}"
                                class="absolute inset-0 h-full w-full object-cover"
                                width="640"
                                height="800"
                                fetchpriority="high"
                            />
                            <template x-if="heroPreviewProduct">
                                <img
                                    :src="productImage(heroPreviewProduct)"
                                    :alt="heroPreviewProduct.name"
                                    class="absolute inset-0 h-full w-full object-cover transition-opacity duration-500"
                                />
                            </template>
                            <div class="hero-gloss-sweep pointer-events-none absolute inset-0"></div>
                        </div>
                    </div>
                </div>

                <ul class="mx-auto grid max-w-6xl grid-cols-2 gap-x-3 gap-y-2 border-t border-line/60 px-4 py-4 text-[11px] leading-snug text-ink-muted sm:grid-cols-3 sm:text-xs md:grid-cols-5 md:px-6">
                    <li class="flex items-center gap-2"><x-icons.trust-handmade class="h-4 w-4 text-cta" /> Handmade premium</li>
                    <li class="flex items-center gap-2"><x-icons.trust-kit class="h-4 w-4 text-cta" /> Kit lengkap</li>
                    <li class="flex items-center gap-2"><x-icons.trust-ruler class="h-4 w-4 text-cta" /> Ukuran XS&ndash;L (mm)</li>
                    <li class="flex items-center gap-2"><x-icons.trust-shopee class="h-4 w-4 text-cta" /> Checkout Shopee</li>
                    <li class="col-span-2 flex items-center gap-2 sm:col-span-1"><x-icons.trust-whatsapp class="h-4 w-4 text-[#4caf8f]" /> Bantuan ukuran via WA</li>
                </ul>
            </section>

            @include('storefront.partials.section-categories')
            @include('storefront.partials.section-catalog')
            @include('storefront.partials.section-promo')
            @include('storefront.partials.section-isi-kit')
            @include('storefront.partials.section-ukuran')
            @include('storefront.partials.section-lookbook')
            @include('storefront.partials.section-footer')
        </main>

        @include('storefront.partials.product-detail')

        @if ($settings->chatbot_enabled)
            <x-chatbot-widget :brand-name="$settings->brand_name" :chat-url="url('/chat')" />
        @endif
    </div>
</x-layouts.storefront>
