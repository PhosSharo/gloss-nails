@php
    use App\Support\Storefront\StorefrontAssets;

    $promoSrc = StorefrontAssets::promoBanner();
    $promoTarget = $settings->shopee_store_url ?: $waGeneral;
@endphp

<section class="reveal-section py-8 md:py-10" aria-labelledby="promo-judul">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="promo-band relative overflow-hidden rounded-[1.75rem] border border-line/80">
            <img
                src="{{ $promoSrc }}"
                alt=""
                class="absolute inset-0 h-full w-full object-cover"
                width="1600"
                height="520"
                loading="lazy"
                aria-hidden="true"
            />
            <div class="promo-band-veil absolute inset-0" aria-hidden="true"></div>
            <div class="relative flex flex-col gap-4 px-6 py-8 sm:px-10 sm:py-10 md:max-w-xl">
                <p id="promo-judul" class="text-xs font-semibold uppercase tracking-[0.2em] text-cta-deep">Penawaran studio</p>
                <h2 class="font-serif text-2xl leading-tight text-ink sm:text-3xl">Set lengkap, ukuran jelas dalam mm</h2>
                <p class="text-sm leading-relaxed text-ink-muted">Checkout aman di Shopee atau tanya ukuran dulu lewat WhatsApp — tanpa keranjang di situs ini.</p>
                <a
                    href="{{ $promoTarget }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="press-tactile inline-flex w-fit items-center justify-center rounded-full bg-cta px-6 py-3 text-sm font-semibold text-white shadow-[0_10px_28px_rgba(226,104,132,0.32)] transition-colors hover:bg-cta-deep"
                >
                    Mulai belanja
                </a>
            </div>
        </div>
    </div>
</section>
