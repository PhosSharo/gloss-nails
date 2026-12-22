@php
    $navVariant = $navVariant ?? 'landing';
    $isLanding = $navVariant === 'landing';
    $isKatalog = $navVariant === 'katalog';
    $homeUrl = url('/');
    $anchorPrefix = $isLanding ? '' : $homeUrl;
    $totalProductsPadded = str_pad((string) ($totalProducts ?? 0), 2, '0', STR_PAD_LEFT);
@endphp

<header data-store-header class="editorial-header" :class="headerScrolled && 'is-scrolled'">
    <div class="editorial-header__inner">
        <div class="editorial-header__left">
            <button
                type="button"
                class="btn-rose btn-rose--menu"
                @click="openNav()"
                aria-controls="gloss-nav-drawer"
                :aria-expanded="navOpen ? 'true' : 'false'"
                aria-label="Buka menu navigasi"
            >
                <x-icons.menu />
                <span class="btn-rose__label btn-rose__label--wide">Menu</span>
            </button>
            @if ($isKatalog)
                <a href="{{ $homeUrl }}" class="btn-rose btn-rose--mobile-back">
                    <x-icons.chevron class="gn-icon" direction="left" width="14" height="14" />
                    <span class="btn-rose__label">Beranda</span>
                </a>
            @else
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

        <a href="{{ $homeUrl }}" class="editorial-wordmark editorial-wordmark--logo" aria-label="{{ $settings->brand_name }}">
            <x-brand-logo :alt="$settings->brand_name" variant="light" class="h-8 w-auto object-contain md:h-9 lg:h-10" />
        </a>

        <nav class="desktop-nav" aria-label="Navigasi utama">
            <a
                href="{{ $homeUrl }}"
                class="desktop-nav__link"
                @if ($isLanding)
                    :class="activeNavSection === 'beranda' && 'is-active'"
                    :aria-current="activeNavSection === 'beranda' ? 'page' : false"
                    @click="onNavHomeClick($event)"
                @endif
            >
                Beranda
            </a>
            <a
                href="{{ route('storefront.catalog') }}"
                class="desktop-nav__link {{ $isKatalog ? 'is-active' : '' }}"
                @if ($isKatalog) aria-current="page" @endif
            >
                Katalog
            </a>
            <a
                href="{{ $anchorPrefix }}#ukuran"
                class="desktop-nav__link"
                @if ($isLanding)
                    :class="activeNavSection === 'ukuran' && 'is-active'"
                    :aria-current="activeNavSection === 'ukuran' ? 'location' : false"
                    @click="onNavSectionClick($event, 'ukuran', 'ukuran')"
                @endif
            >
                Panduan
            </a>
            <a
                href="{{ $anchorPrefix }}#tanya-jawab"
                class="desktop-nav__link"
                @if ($isLanding)
                    :class="activeNavSection === 'tanya-jawab' && 'is-active'"
                    :aria-current="activeNavSection === 'tanya-jawab' ? 'location' : false"
                    @click="onNavSectionClick($event, 'tanya-jawab')"
                @endif
            >
                Tanya Jawab
            </a>
            @if ((bool) ($settings->store_location_enabled ?? false))
                <a
                    href="{{ $anchorPrefix }}#lokasi-studio"
                    class="desktop-nav__link"
                    @if ($isLanding)
                        :class="activeNavSection === 'lokasi-studio' && 'is-active'"
                        :aria-current="activeNavSection === 'lokasi-studio' ? 'location' : false"
                        @click="onNavSectionClick($event, 'lokasi-studio')"
                    @endif
                >
                    Lokasi
                </a>
            @endif
        </nav>

        <div class="editorial-actions">
            @if ($chatbotEnabled ?? false)
                <div class="editorial-actions__pair">
                    <a
                        href="{{ $waGeneral }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-sage btn-sage--icon"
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
                    class="btn-sage"
                >
                    <x-icons.whatsapp class="gn-icon--brand" width="18" height="18" />
                    <span class="btn-rose__label">WhatsApp</span>
                </a>
            @endif
        </div>
    </div>
</header>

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

    <nav class="nav-drawer__body" aria-label="Navigasi mobile">
        <div class="nav-drawer__belanja">
            <a
                href="{{ $homeUrl }}"
                class="nav-link"
                @click="closeNav()"
            >
                <span>Beranda</span>
                <x-icons.chevron class="gn-icon" direction="right" />
            </a>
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
            <p class="nav-drawer__studio-label">Panduan &amp; Bantuan</p>
            <a
                href="{{ $anchorPrefix }}#ukuran"
                class="nav-guide-link"
                @if ($isLanding)
                    @click="closeNav(); onNavGuideLink($event, '#ukuran')"
                @else
                    @click="closeNav()"
                @endif
            >Panduan Ukuran</a>
            <a
                href="{{ $anchorPrefix }}#ukuran-kit"
                class="nav-guide-link"
                @if ($isLanding)
                    @click="closeNav(); onNavGuideLink($event, '#ukuran-kit')"
                @else
                    @click="closeNav()"
                @endif
            >Isi Kit</a>
            <a
                href="{{ $anchorPrefix }}#ukuran-pasang"
                class="nav-guide-link"
                @if ($isLanding)
                    @click="closeNav(); onNavGuideLink($event, '#ukuran-pasang')"
                @else
                    @click="closeNav()"
                @endif
            >Cara Pasang</a>
            <button
                type="button"
                class="nav-guide-link nav-guide-link--btn"
                @click="closeNav(); openQuiz()"
            >Tes Gaya Kuku</button>
            <a href="{{ $anchorPrefix }}#tanya-jawab" class="nav-guide-link" @click="closeNav()">Tanya Jawab</a>
            @if ((bool) ($settings->store_location_enabled ?? false))
                <a href="{{ $anchorPrefix }}#lokasi-studio" class="nav-guide-link" @click="closeNav()">Lokasi Studio</a>
            @endif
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
