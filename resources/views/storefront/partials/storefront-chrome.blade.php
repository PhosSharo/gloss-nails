@php
    $navVariant = $navVariant ?? 'landing';
    $totalProductsPadded = str_pad((string) ($totalProducts ?? 0), 2, '0', STR_PAD_LEFT);
@endphp

<header data-store-header class="editorial-header" :class="headerScrolled && 'is-scrolled'">
    <div class="editorial-header__inner">
        <div class="editorial-header__left">
            @if ($navVariant === 'katalog')
                <a href="{{ url('/') }}" class="btn-rose">
                    <x-icons.chevron class="gn-icon" direction="left" width="14" height="14" />
                    <span class="btn-rose__label">Beranda</span>
                </a>
                <a href="{{ url('/') }}#ukuran" class="header-aux-link">Panduan Ukuran</a>
            @else
                <button
                    type="button"
                    class="btn-rose btn-rose--menu"
                    @click="openNav()"
                    aria-controls="gloss-nav-drawer"
                    :aria-expanded="navOpen ? 'true' : 'false'"
                    aria-label="Menu"
                >
                    <x-icons.menu />
                    <span class="btn-rose__label btn-rose__label--wide">Menu</span>
                </button>
                <a
                    href="{{ route('storefront.catalog') }}"
                    class="btn-rose btn-rose--header-catalog"
                    aria-label="Lihat semua produk"
                >
                    <span class="btn-rose__label btn-rose__label--wide">Lihat semua produk</span>
                    <span class="btn-rose__label btn-rose__label--compact">Produk</span>
                </a>
            @endif
        </div>

        <a href="{{ url('/') }}" class="editorial-wordmark editorial-wordmark--logo" aria-label="{{ $settings->brand_name }}">
            <x-brand-logo :alt="$settings->brand_name" variant="light" class="h-8 w-auto object-contain md:h-10" />
        </a>

        <div class="editorial-actions">
            @if ($chatbotEnabled ?? false)
                <div class="editorial-actions__pair">
                    <a
                        href="{{ $waGeneral }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-rose btn-rose--icon"
                        aria-label="Chat WhatsApp"
                    >
                        <x-icons.whatsapp class="gn-icon--brand" width="18" height="18" />
                    </a>
                    <button
                        type="button"
                        class="btn-rose btn-rose--chat"
                        aria-label="Tanya asisten AI"
                        @click="window.dispatchEvent(new CustomEvent('gloss-open-chatbot'))"
                    >
                        <x-icons.sparkle class="gn-icon--sm" width="14" height="14" />
                        <span class="btn-rose__label btn-rose__label--wide">Tanya AI</span>
                        <span class="btn-rose__label btn-rose__label--compact">AI</span>
                    </button>
                </div>
            @else
                <a
                    href="{{ $waGeneral }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-rose"
                >
                    <x-icons.whatsapp width="18" height="18" />
                    <span class="btn-rose__label">WhatsApp</span>
                </a>
            @endif
        </div>
    </div>
</header>

@if ($navVariant === 'landing')
    <div
        id="gloss-nav-drawer"
        class="nav-drawer"
        :class="navOpen && 'is-open'"
        :inert="!navOpen"
        role="dialog"
        aria-modal="true"
        aria-label="Navigasi Gloss Nails"
        @keydown.escape.window="closeNav()"
        @keydown="trapNavFocus($event)"
    >
        <div class="nav-drawer__head">
            <span class="nav-drawer__eyebrow">{{ $settings->brand_name }}</span>
            <button type="button" class="nav-close" @click="closeNav()" aria-label="Tutup menu" x-ref="navClose">
                <x-icons.close width="14" height="14" />
            </button>
        </div>

        <nav class="nav-drawer__body" aria-label="Navigasi utama">
            <div class="nav-drawer__belanja">
                <a
                    href="{{ route('storefront.catalog') }}"
                    class="nav-link nav-link--belanja"
                    @click="closeNav()"
                >
                    <span>Semua Katalog</span>
                    <span class="nav-link__meta">
                        <span class="nav-link__count tabular-price" aria-label="{{ $totalProducts ?? 0 }} produk">{{ $totalProductsPadded }}</span>
                        <x-icons.chevron class="gn-icon" direction="right" />
                    </span>
                </a>
                @if (! empty($categories) && $categories->isNotEmpty())
                    <ul class="nav-drawer__categories">
                        @foreach ($categories as $category)
                            <li>
                                <a
                                    href="{{ route('storefront.catalog', ['kategori' => $category->slug]) }}"
                                    class="nav-cat-link"
                                    @click="closeNav()"
                                >
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="nav-drawer__studio" aria-label="Panduan studio">
                <p class="nav-drawer__studio-label">Panduan Studio</p>
                <a href="#ukuran" class="nav-guide-link" @click="closeNav(); onNavGuideLink($event, '#ukuran')">Panduan Ukuran</a>
                <a href="#ukuran-kit" class="nav-guide-link" @click="closeNav(); onNavGuideLink($event, '#ukuran-kit')">Isi Kit</a>
                <a href="#ukuran-pasang" class="nav-guide-link" @click="closeNav(); onNavGuideLink($event, '#ukuran-pasang')">Cara Pasang</a>
            </div>
        </nav>

        <div class="nav-drawer__foot">
            <p class="nav-drawer__note">Butuh bantuan ukuran? Tim kami membalas pada jam kerja.</p>
            <a href="{{ $waGeneral }}" target="_blank" rel="noopener noreferrer" class="nav-wa-link">
                <x-icons.whatsapp width="15" height="15" />
                Chat WhatsApp
            </a>
        </div>
    </div>

    <div class="nav-scrim" :class="navOpen && 'is-open'" @click="closeNav()" aria-hidden="true"></div>
@endif
