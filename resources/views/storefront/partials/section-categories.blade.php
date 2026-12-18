<section id="kategori" class="reveal-section scroll-mt-24 border-b border-line/70 py-10 md:py-14">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sage-deep">Kategori</p>
        <h2 class="mt-2 font-serif text-3xl text-ink md:text-4xl">Belanja menurut mood</h2>
        <p class="mt-2 max-w-md text-sm text-ink-muted">Geser untuk eksplor — tap kartu untuk langsung filter katalog.</p>

        <div class="category-rail hide-scrollbar mt-7 flex gap-3 overflow-x-auto pb-1 md:gap-4">
            @foreach ($categories as $i => $category)
                <button
                    type="button"
                    class="category-card category-card--text press-tactile reveal-child group shrink-0 text-left"
                    style="--reveal-delay: {{ min($i, 4) * 45 }}ms"
                    @click="jumpToCategory('{{ $category->slug }}')"
                >
                    <span class="category-card-frame category-card-frame--text">
                        <span class="category-card__label">{{ $category->name }}</span>
                    </span>
                </button>
            @endforeach
        </div>
    </div>
</section>
