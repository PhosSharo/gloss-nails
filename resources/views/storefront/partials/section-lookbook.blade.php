<section id="lookbook" class="reveal-section scroll-mt-24 border-t border-line bg-blush/25 py-12 md:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-cta-deep">Real nails</p>
        <h2 class="mt-2 font-serif text-3xl text-ink md:text-4xl">Pakai di tangan nyata</h2>
        <p class="mt-2 max-w-lg text-sm text-ink-muted">Hasil finish glossy dari koleksi studio — tanpa filter berlebihan.</p>

        <div class="hide-scrollbar mt-8 flex gap-3 overflow-x-auto pb-2 md:grid md:grid-cols-2 md:overflow-visible lg:grid-cols-4">
            @foreach ($lookbookUrls as $i => $src)
                <figure class="reveal-child w-[46%] shrink-0 overflow-hidden rounded-2xl border border-line/80 bg-surface shadow-sm md:w-auto" style="--reveal-delay: {{ min($i, 5) * 40 }}ms">
                    <div class="aspect-[4/5]">
                        <img src="{{ $src }}" alt="Lookbook Gloss Nails {{ $i + 1 }}" class="h-full w-full object-cover" loading="lazy" width="320" height="400" />
                    </div>
                </figure>
            @endforeach
        </div>
    </div>
</section>
