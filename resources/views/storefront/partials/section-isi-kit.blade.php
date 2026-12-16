<section id="isi-kit" class="reveal-section scroll-mt-24 border-y border-line bg-lavender/35 py-12 md:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-cta-deep">Isi kit</p>
        <h2 class="mt-2 font-serif text-3xl text-ink md:text-4xl">Semua yang kamu butuhkan</h2>
        <p class="mt-2 max-w-xl text-sm text-ink-muted">Satu set siap pasang — tanpa bolak-balik ke salon.</p>

        <ul class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['icon' => 'kit-press-ons', 'title' => '24 pcs press-on', 'note' => '12 ukuran per set'],
                ['icon' => 'kit-glue', 'title' => 'Perekat tab', 'note' => 'Kuat & mudah dilepas'],
                ['icon' => 'kit-file', 'title' => 'Mini file', 'note' => 'Haluskan permukaan kuku'],
                ['icon' => 'kit-pusher', 'title' => 'Cuticle pusher', 'note' => 'Siapkan area kutikula'],
                ['icon' => 'kit-prep', 'title' => 'Alkohol pad & stik', 'note' => 'Bersihkan minyak kuku'],
                ['icon' => 'kit-card', 'title' => 'Kartu ukuran', 'note' => 'Pilih XS–L dalam mm'],
            ] as $i => $item)
                <li class="reveal-child flex items-start gap-3 rounded-2xl border border-line/80 bg-surface/90 p-4" style="--reveal-delay: {{ min($i, 5) * 50 }}ms">
                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-line bg-canvas text-cta">
                        <x-dynamic-component :component="'icons.'.$item['icon']" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-ink">{{ $item['title'] }}</p>
                        <p class="mt-0.5 text-xs text-ink-muted">{{ $item['note'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
