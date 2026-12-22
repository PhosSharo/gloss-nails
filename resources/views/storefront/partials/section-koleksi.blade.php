@php
    $totalProducts = $totalProducts ?? 0;
@endphp

<section id="koleksi" class="koleksi-section section-koleksi scroll-mt-28" aria-labelledby="koleksi-judul">
    <div class="koleksi-section__head">
        <div class="koleksi-section__titles">
            <p class="koleksi-section__eyebrow" data-reveal="fade">Koleksi pilihan <span aria-hidden="true">/ 02</span></p>
            <h2 class="koleksi-section__heading" id="koleksi-judul" data-reveal="mask">
                <span class="reveal-mask"><span class="reveal-mask__inner">Pilihan favorit harian.</span></span>
            </h2>
        </div>
        <div class="koleksi-section__controls" data-reveal="support" data-reveal-delay="65">
            <p class="koleksi-section__indicator tabular-price" x-text="koleksiIndicator" aria-live="polite"></p>
            <div class="koleksi-section__arrows">
                <button type="button" class="koleksi-arrow" @click="scrollKoleksi(-1)" :disabled="koleksiAtStart" aria-label="Produk sebelumnya">
                    <x-icons.chevron class="gn-icon" direction="left" />
                </button>
                <button type="button" class="koleksi-arrow" @click="scrollKoleksi(1)" :disabled="koleksiAtEnd" aria-label="Produk berikutnya">
                    <x-icons.chevron class="gn-icon" direction="right" />
                </button>
            </div>
        </div>
    </div>

    <ul class="sr-only" aria-hidden="true">
        @foreach ($curatedJson as $product)
            <li>{{ $product['name'] }}</li>
        @endforeach
    </ul>

    <div
        class="koleksi-rail koleksi-rail--landing hide-scrollbar"
        data-reveal="rail"
        x-ref="koleksiTrack"
        @scroll.passive="syncKoleksiIndicator()"
    >
        <template x-for="(product, idx) in curatedProducts" :key="product.id">
            <div class="koleksi-rail__slide" :style="`--slide-index: ${idx}`">
                @include('storefront.partials.koleksi-card')
            </div>
        </template>
        <div class="koleksi-rail__slide koleksi-rail__slide--gateway">
            <a href="{{ route('storefront.catalog') }}" class="koleksi-gateway">
                <div class="koleksi-gateway__frame">
                    <p class="koleksi-gateway__kicker">Katalog Lengkap</p>
                    <p class="koleksi-gateway__title">Lihat semua desain.</p>
                    <p class="koleksi-gateway__count tabular-price">{{ $totalProducts }} desain</p>
                    <x-icons.arrow-up-right class="koleksi-gateway__icon" width="18" height="18" />
                </div>
            </a>
        </div>
    </div>
</section>
