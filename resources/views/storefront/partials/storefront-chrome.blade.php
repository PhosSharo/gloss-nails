<header data-store-header class="editorial-header" :class="headerScrolled && 'is-scrolled'">
    <div class="editorial-header__inner">
        <div class="editorial-header__left">
            <button
                type="button"
                class="btn-rose"
                @click="openNav()"
                aria-controls="gloss-nav-drawer"
                :aria-expanded="navOpen ? 'true' : 'false'"
            >
                <x-icons.menu />
                <span class="btn-rose__label">Menu</span>
            </button>
        </div>

        <a href="{{ url('/') }}" class="editorial-wordmark">{{ $settings->brand_name }}</a>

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
        @foreach ($navLinks as $link)
            <a href="{{ $link['href'] }}" class="nav-link" @click="closeNav(); onNavGuideLink($event, @js($link['href']))">
                <span>{{ $link['label'] }}</span>
                <x-icons.chevron class="gn-icon" direction="right" />
            </a>
        @endforeach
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
