<div x-show="detailOpen" x-cloak class="fixed inset-0 z-50" @keydown.escape.window="closeDetail()">
    <div
        x-show="detailOpen"
        x-transition:enter="backdrop-enter opacity-0 backdrop-blur-none"
        x-transition:enter-end="opacity-100 backdrop-blur-[6px]"
        x-transition:leave="backdrop-enter opacity-100"
        x-transition:leave-end="opacity-0 backdrop-blur-none"
        class="absolute inset-0 bg-ink/40"
        @click="closeDetail()"
    ></div>

    <div class="pointer-events-none absolute inset-0 flex items-end justify-center md:items-center md:p-6">
        <div
            x-show="detailOpen"
            x-transition:enter="sheet-enter translate-y-8 md:translate-y-3 opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="sheet-enter translate-y-0 opacity-100"
            x-transition:leave-end="translate-y-8 md:translate-y-3 opacity-0"
            @click.stop
            class="pointer-events-auto flex max-h-[92dvh] w-full max-w-2xl flex-col overflow-hidden rounded-t-[1.75rem] border border-line bg-surface shadow-[0_28px_70px_rgba(53,43,51,0.22)] md:max-h-[min(88vh,820px)] md:rounded-[1.75rem]"
            role="dialog"
            aria-modal="true"
            :aria-label="detailProduct ? detailProduct.name : 'Detail produk'"
        >
            <div class="relative shrink-0">
                <div
                    class="detail-gallery relative aspect-[4/5] max-h-[42dvh] w-full overflow-hidden bg-blush/30 md:max-h-[50vh]"
                    @touchstart.passive="onDetailTouchStart($event)"
                    @touchend.passive="onDetailTouchEnd($event)"
                >
                    <template x-if="detailImages.length">
                        <img
                            :src="detailImages[detailImage]"
                            :alt="detailProduct?.name ?? ''"
                            class="detail-gallery-photo h-full w-full object-cover"
                            width="800"
                            height="1000"
                            :key="detailImage"
                        />
                    </template>

                    <button type="button" class="press-tactile absolute right-3 top-3 z-10 inline-flex h-10 w-10 items-center justify-center rounded-full border border-line bg-surface/90 text-ink backdrop-blur" @click="closeDetail()" aria-label="Tutup">
                        <x-icons.close class="gn-icon--sm" width="14" height="14" />
                    </button>

                    <template x-if="detailImages.length > 1">
                        <div class="pointer-events-none absolute inset-y-0 left-0 right-0 hidden items-center justify-between px-2 md:flex">
                            <button type="button" class="press-tactile pointer-events-auto inline-flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface/90 text-ink backdrop-blur" @click="prevImage()" aria-label="Gambar sebelumnya">
                                <x-icons.chevron class="gn-icon--sm -scale-x-100" width="14" height="14" />
                            </button>
                            <button type="button" class="press-tactile pointer-events-auto inline-flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface/90 text-ink backdrop-blur" @click="nextImage()" aria-label="Gambar berikutnya">
                                <x-icons.chevron class="gn-icon--sm" width="14" height="14" />
                            </button>
                        </div>
                    </template>

                    <template x-if="detailImages.length > 1">
                        <div class="absolute inset-x-0 bottom-3 flex justify-center gap-1.5">
                            <template x-for="(img, idx) in detailImages" :key="idx">
                                <button type="button" class="h-1.5 rounded-full transition-[width,background-color] duration-200" :class="detailImage === idx ? 'w-6 bg-cta' : 'w-1.5 bg-surface/80'" @click="selectDetailImage(idx)" :aria-label="'Gambar ' + (idx + 1)"></button>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex min-h-0 flex-1 flex-col">
                <div class="min-h-0 flex-1 overflow-y-auto px-5 pb-4 pt-4 md:px-6">
                    <template x-if="detailProduct">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ink-muted" x-text="detailProduct.category_name"></p>
                            <h2 class="mt-1 font-serif text-2xl leading-tight text-ink" x-text="detailProduct.name"></h2>
                            <div class="mt-3 flex flex-wrap items-baseline gap-2 tabular-price">
                                <span class="text-xl font-semibold text-ink" x-text="formatIdr(detailProduct.discount_price ?? detailProduct.price)"></span>
                                <template x-if="detailProduct.discount_price">
                                    <span class="text-sm text-ink-muted line-through" x-text="formatIdr(detailProduct.price)"></span>
                                </template>
                                <template x-if="discountLabel(detailProduct)">
                                    <span class="rounded-full bg-blush px-2 py-0.5 text-[11px] font-semibold text-cta-deep" x-text="discountLabel(detailProduct)"></span>
                                </template>
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-ink-muted" x-text="detailProduct.description"></p>

                            <div class="mt-5">
                                <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Pilih ukuran</p>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <template x-for="size in ['XS','S','M','L']" :key="size">
                                        <button type="button" class="press-tactile rounded-full border px-4 py-1.5 text-sm font-medium transition-colors duration-200" :class="detailSize === size ? 'border-sage-deep bg-sage text-sage-forest' : 'border-line bg-canvas text-ink'" @click="detailSize = size" x-text="size"></button>
                                    </template>
                                </div>
                                <div class="mt-3 rounded-2xl border border-sage/50 bg-sage-tint/70 p-3">
                                    <p class="text-xs font-medium text-ink-muted">Lebar kuku (<span x-text="detailSize"></span>) — satuan mm</p>
                                    <dl class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5 text-sm">
                                        <template x-for="row in sizeRows(detailSize)" :key="row.finger">
                                            <div class="flex justify-between gap-2">
                                                <dt class="text-ink-muted" x-text="row.finger"></dt>
                                                <dd class="tabular-price font-medium text-ink" x-text="row.mm + ' mm'"></dd>
                                            </div>
                                        </template>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="shrink-0 border-t border-line bg-surface px-4 pb-[max(1rem,env(safe-area-inset-bottom))] pt-3 md:px-6">
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <a :href="detailProduct?.shopee_url ?? '#'" target="_blank" rel="noopener noreferrer" class="press-tactile inline-flex flex-1 items-center justify-center gap-2 rounded-full border border-transparent bg-cta px-4 py-3 text-sm font-semibold text-ink transition-colors hover:border-cta-deep/30 hover:bg-cta-deep">
                            <x-icons.shopee class="h-4 w-4" /> Beli di Shopee
                        </a>
                        <template x-if="detailProduct?.tiktok_url">
                            <a :href="detailProduct.tiktok_url" target="_blank" rel="noopener noreferrer" class="press-tactile inline-flex flex-1 items-center justify-center gap-2 rounded-full border border-line bg-canvas px-4 py-3 text-sm font-semibold text-ink">
                                <x-icons.tiktok class="h-4 w-4" /> TikTok Shop
                            </a>
                        </template>
                    </div>
                    <a :href="detailWaUrl" target="_blank" rel="noopener noreferrer" class="press-tactile mt-2 inline-flex w-full items-center justify-center gap-2 rounded-full border border-sage-deep/40 bg-sage-tint px-4 py-3 text-sm font-semibold text-sage-forest transition-colors hover:bg-sage/60">
                        <x-icons.whatsapp class="gn-icon--sm text-sage-ink" width="14" height="14" /> Pesan via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
