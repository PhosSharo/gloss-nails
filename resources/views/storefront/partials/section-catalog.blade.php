<section id="katalog" class="reveal-section scroll-mt-24 py-12 md:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-cta-deep">Koleksi</p>
        <h2 class="mt-2 font-serif text-3xl text-ink md:text-4xl">Katalog press-on</h2>
        <p class="mt-2 max-w-lg text-sm text-ink-muted">Tap kartu untuk ukuran, detail finish, dan link order.</p>

        <div class="sticky top-[3.25rem] z-30 -mx-4 mt-8 border-y border-line/70 bg-canvas/92 px-4 py-3 backdrop-blur-md sm:-mx-6 sm:px-6">
            <div class="hide-scrollbar flex gap-2 overflow-x-auto pb-0.5">
                <template x-for="tab in categories" :key="tab.slug">
                    <button type="button" class="press-tactile inline-flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium transition-colors duration-200" :class="activeCategory === tab.slug ? 'border-cta bg-cta text-white shadow-[0_6px_18px_rgba(226,104,132,0.35)]' : 'border-line bg-surface text-ink'" @click="setCategory(tab.slug)">
                        <span x-text="tab.name"></span>
                        <span class="tabular-price rounded-full px-1.5 py-0.5 text-[11px]" :class="activeCategory === tab.slug ? 'bg-white/20 text-white' : 'bg-canvas text-ink-muted'" x-text="tab.count"></span>
                    </button>
                </template>
            </div>
        </div>

        <ul class="sr-only" aria-hidden="true">
            @foreach ($catalog as $product)
                <li>{{ $product['name'] }}</li>
            @endforeach
        </ul>

        <div class="catalog-grid mt-8 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4" :class="catalogFading ? 'opacity-60' : 'opacity-100'">
            <template x-for="(product, idx) in filteredProducts" :key="product.id">
                <article class="reveal-child" :style="`--reveal-delay: ${Math.min(idx, 6) * 45}ms`">
                    <button type="button" class="group w-full text-left" @click="openDetail(product)">
                        <div class="product-card-sheen editorial-card relative aspect-[4/5] overflow-hidden rounded-2xl border border-line/80">
                            <img :src="productImage(product)" :alt="product.name" class="h-full w-full object-cover" loading="lazy" />
                            <template x-if="product.badge">
                                <span class="absolute left-2 top-2 z-10 rounded-full border border-white/50 bg-surface/92 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-ink shadow-sm" x-text="product.badge"></span>
                            </template>
                            <template x-if="discountLabel(product)">
                                <span class="absolute right-2 top-2 z-10 rounded-full bg-ink px-2 py-1 text-[10px] font-semibold text-white tabular-price" x-text="discountLabel(product)"></span>
                            </template>
                        </div>
                        <h3 class="mt-2.5 line-clamp-2 text-sm font-semibold leading-snug text-ink" x-text="product.name"></h3>
                        <div class="mt-1 flex flex-wrap items-baseline gap-1.5 tabular-price">
                            <span class="text-sm font-bold text-ink" x-text="formatIdr(product.discount_price ?? product.price)"></span>
                            <template x-if="product.discount_price">
                                <span class="text-xs text-ink-muted line-through" x-text="formatIdr(product.price)"></span>
                            </template>
                        </div>
                    </button>
                </article>
            </template>
        </div>

        <p x-show="filteredProducts.length === 0" class="mt-10 text-center text-sm text-ink-muted">Belum ada produk di kategori ini.</p>
    </div>
</section>
