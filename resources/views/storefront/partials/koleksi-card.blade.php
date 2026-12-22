<article class="koleksi-card">
    <button type="button" class="koleksi-card__hit" @click="openDetail(product)">
        <div class="koleksi-card__frame">
            <img
                :src="productImage(product)"
                :alt="product.name"
                class="koleksi-card__img"
                width="640"
                height="640"
                loading="lazy"
                decoding="async"
            />
            <template x-if="product.badge">
                <span class="koleksi-card__tag" x-text="product.badge"></span>
            </template>
            <span class="koleksi-card__quick" aria-hidden="true">
                <svg class="gn-icon" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M12 5v14M5 12h14" />
                </svg>
            </span>
        </div>
        <div class="koleksi-card__body">
            <div class="koleksi-card__row koleksi-card__row--title">
                <h3 class="koleksi-card__name" x-text="product.name"></h3>
                <div class="koleksi-card__price tabular-price">
                    <span
                        class="koleksi-card__price-was"
                        :class="product.discount_price ? '' : 'koleksi-card__price-was--empty'"
                        x-text="product.discount_price ? formatIdr(product.price) : ' '"
                    ></span>
                    <span class="koleksi-card__price-now" x-text="formatIdr(product.discount_price ?? product.price)"></span>
                </div>
            </div>
            <p class="koleksi-card__teaser" x-text="product.description_teaser"></p>
            <div class="koleksi-card__meta">
                <span x-text="product.category_name ?? 'Koleksi'"></span>
                <span>24 PCS · XS–L</span>
            </div>
        </div>
    </button>
</article>
