@php
    $home = url('/');
    $onCatalog = request()->routeIs('storefront.catalog');
    $guideBase = $onCatalog ? $home : '';
@endphp

<footer class="storefront-footer" data-reveal="footer">
    <div class="storefront-footer__inner">
        <div class="storefront-footer__band">
            <div class="storefront-footer__intro">
                <div class="storefront-footer__lockup">
                    <x-brand-logo :alt="$settings->brand_name" variant="light" class="h-8 w-auto object-contain md:h-10" />
                    <span class="storefront-footer__lockup-rule" aria-hidden="true"></span>
                    <div class="storefront-footer__lockup-meta" aria-hidden="true">
                        <span>Press-on</span>
                        <span>Studio</span>
                    </div>
                </div>

                <div class="storefront-footer__statement">
                    <p class="storefront-footer__statement-line">Kuku salon di rumah.</p>
                    <p class="storefront-footer__statement-line">Rapi dalam hitungan menit.</p>
                </div>
            </div>

            <div class="storefront-footer__links-grid">
                <nav class="storefront-footer__link-col" aria-label="Navigasi situs">
                    <p class="storefront-footer__col-label">Jelajahi</p>
                    <ul class="storefront-footer__links">
                        <li><a href="{{ route('storefront.catalog') }}">Katalog</a></li>
                        <li><a href="{{ $guideBase }}#ukuran">Panduan Ukuran</a></li>
                        <li><a href="{{ $guideBase }}#ukuran-kit">Isi Kit</a></li>
                        <li>
                            @if ($chatbotEnabled ?? false)
                                <button type="button" class="storefront-footer__link-btn" @click="window.dispatchEvent(new CustomEvent('gloss-open-chatbot'))">
                                    Tanya AI
                                </button>
                            @else
                                <a href="{{ $waGeneral }}" target="_blank" rel="noopener noreferrer">Tanya via WhatsApp</a>
                            @endif
                        </li>
                    </ul>
                </nav>

                <div class="storefront-footer__link-col">
                    <p class="storefront-footer__col-label">Hubungi Kami</p>
                    <ul class="storefront-footer__links">
                        @if ($settings->shopee_store_url)
                            <li>
                                <a href="{{ $settings->shopee_store_url }}" target="_blank" rel="noopener noreferrer">Shopee</a>
                            </li>
                        @endif
                        @if ($settings->instagram_url)
                            <li>
                                <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer">Instagram</a>
                            </li>
                        @endif
                        @if ($settings->tiktok_url)
                            <li>
                                <a href="{{ $settings->tiktok_url }}" target="_blank" rel="noopener noreferrer">TikTok</a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ $waGeneral }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="storefront-footer__micro">
            <p class="storefront-footer__micro-item">&copy; 2026 {{ $settings->brand_name }}</p>
            <p class="storefront-footer__micro-item storefront-footer__micro-center">Handmade. Presisi. Siap pakai.</p>
            <button type="button" class="storefront-footer__micro-item storefront-footer__back-top" @click="scrollToTop()">
                <span>Kembali ke atas</span>
                <x-icons.arrow-up class="storefront-footer__back-top-icon" width="11" height="11" />
            </button>
        </div>
    </div>
</footer>
