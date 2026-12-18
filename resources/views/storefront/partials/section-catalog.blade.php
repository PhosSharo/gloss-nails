<section class="katalog-page reveal-section" aria-labelledby="katalog-judul">
    <div class="katalog-page__intro">
        <p class="katalog-page__eyebrow">Katalog lengkap</p>
        <h1 class="katalog-page__title" id="katalog-judul">Semua koleksi press-on</h1>
        <p class="katalog-page__lede">Filter menurut mood, tap kartu untuk detail ukuran, finish, dan link order.</p>
    </div>

    <div class="katalog-filter-row">
        <div class="katalog-filter" role="tablist" aria-label="Filter kategori">
        <button
            type="button"
            role="tab"
            class="katalog-filter__tab"
            :class="activeCategory === 'all' && 'is-active'"
            :aria-selected="activeCategory === 'all' ? 'true' : 'false'"
            @click="setCategory('all')"
        >
            Semua
        </button>
        @foreach ($categories as $category)
            <button
                type="button"
                role="tab"
                class="katalog-filter__tab"
                :class="activeCategory === @js($category->slug) && 'is-active'"
                :aria-selected="activeCategory === @js($category->slug) ? 'true' : 'false'"
                @click="setCategory(@js($category->slug))"
            >
                {{ $category->name }}
            </button>
        @endforeach
        </div>
        <button type="button" class="style-quiz-primary-cta style-quiz-strip__cta katalog-filter-row__quiz" @click="openQuiz()">
            <span>Bantu Pilihkan</span>
            <x-icons.chevron class="gn-icon--sm" direction="right" width="12" height="12" />
        </button>
    </div>

    <ul class="sr-only" aria-hidden="true">
        @foreach ($products as $product)
            <li>{{ $product->name }}</li>
        @endforeach
    </ul>

    <div class="katalog-grid" :class="catalogFading && 'is-fading'">
        <template x-for="(product, idx) in filteredProducts" :key="product.id">
            <div class="katalog-grid__cell reveal-child" :style="`--reveal-delay: ${Math.min(idx, 8) * 40}ms`">
                @include('storefront.partials.koleksi-card')
            </div>
        </template>
    </div>

    <p x-show="filteredProducts.length === 0" class="katalog-empty">Belum ada produk di kategori ini.</p>
</section>
