<section id="ukuran" class="reveal-section scroll-mt-24 py-12 md:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="grid gap-10 md:grid-cols-2 md:items-start">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-cta-deep">Panduan ukuran</p>
                <h2 class="mt-2 font-serif text-3xl text-ink md:text-4xl">Ukur sekali, pasang nyaman</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-muted">Ukur lebar kuku (bukan panjang) di titik terlebar. Bandingkan dengan tabel mm per jari.</p>

                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach (['XS', 'S', 'M', 'L'] as $size)
                        <button
                            type="button"
                            class="press-tactile rounded-full border px-4 py-2 text-sm font-semibold transition-colors duration-200"
                            :class="sizingActive === '{{ $size }}' ? 'border-cta bg-cta text-white' : 'border-line bg-surface text-ink'"
                            @click="sizingActive = '{{ $size }}'"
                        >{{ $size }}</button>
                    @endforeach
                </div>

                @include('storefront.partials.sizing-hand')
            </div>

            <div class="reveal-child rounded-3xl border border-line bg-butter/50 p-6" style="--reveal-delay: 80ms">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">Cara pasang</p>
                <ol class="mt-4 space-y-4">
                    <li class="flex gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blush text-xs font-bold text-cta-deep">1</span>
                        <div>
                            <p class="text-sm font-semibold text-ink">Bersihkan & keringkan</p>
                            <p class="mt-0.5 text-xs text-ink-muted">Sapu minyak dengan alkohol pad, rapikan kutikula.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blush text-xs font-bold text-cta-deep">2</span>
                        <div>
                            <p class="text-sm font-semibold text-ink">Pilih ukuran per jari</p>
                            <p class="mt-0.5 text-xs text-ink-muted">Cocokkan dengan kartu ukuran — sedikit lebih kecil lebih aman.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blush text-xs font-bold text-cta-deep">3</span>
                        <div>
                            <p class="text-sm font-semibold text-ink">Tempel & tekan 30 detik</p>
                            <p class="mt-0.5 text-xs text-ink-muted">Hindari air panas 2 jam pertama untuk hasil maksimal.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>
