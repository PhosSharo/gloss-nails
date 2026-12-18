<div
    x-show="quizOpen"
    x-cloak
    class="style-quiz-modal fixed inset-0 z-[60]"
    @keydown.escape.window="closeQuiz()"
    role="presentation"
>
    <div
        x-show="quizOpen"
        x-transition:enter="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="opacity-100"
        x-transition:leave-end="opacity-0"
        class="style-quiz-modal__scrim absolute inset-0"
        @click="closeQuiz()"
    ></div>

    <div class="pointer-events-none absolute inset-0 flex items-end justify-center p-0 md:items-center md:p-6">
        <div
            x-show="quizOpen"
            x-transition:enter="style-quiz-modal__sheet-enter"
            x-transition:enter-end="style-quiz-modal__sheet-enter-end"
            x-transition:leave="style-quiz-modal__sheet-enter-end"
            x-transition:leave-end="style-quiz-modal__sheet-enter"
            @click.stop
            class="style-quiz-modal__card pointer-events-auto flex max-h-[92dvh] w-full max-w-lg flex-col overflow-hidden md:max-h-[min(88vh,720px)]"
            role="dialog"
            aria-modal="true"
            aria-labelledby="style-quiz-title"
        >
            <div class="style-quiz-modal__progress" aria-hidden="true">
                <span class="style-quiz-modal__progress-fill" :style="`width: ${quizProgress}%`"></span>
            </div>

            <div class="style-quiz-modal__toolbar">
                <button
                    type="button"
                    class="style-quiz-modal__back"
                    x-show="quizStep > 1 && quizStep < 4"
                    @click="quizBack()"
                >
                    <x-icons.chevron class="gn-icon--sm -scale-x-100" width="12" height="12" />
                    Kembali
                </button>
                <span class="style-quiz-modal__counter tabular-price" x-text="quizStepLabel"></span>
                <button type="button" class="style-quiz-modal__close" @click="closeQuiz()" aria-label="Tutup tes gaya">
                    <x-icons.close class="gn-icon--sm" width="14" height="14" />
                </button>
            </div>

            <div class="style-quiz-modal__body min-h-0 flex-1 overflow-y-auto">
                <template x-if="quizStep === 1">
                    <div class="style-quiz-step">
                        <p class="style-quiz-step__eyebrow">Langkah 1</p>
                        <h2 class="style-quiz-step__title" id="style-quiz-title">Kuku ini paling sering dipakai untuk momen apa?</h2>
                        <div class="style-quiz-options style-quiz-options--quad">
                            <template x-for="option in quizMomentOptions" :key="option.value">
                                <button
                                    type="button"
                                    class="style-quiz-option"
                                    :class="quizPicking === option.value && 'is-picked'"
                                    @click="pickQuizMoment(option.value)"
                                >
                                    <span class="style-quiz-option__label" x-text="option.label"></span>
                                    <span class="style-quiz-option__hint" x-text="option.hint"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-if="quizStep === 2">
                    <div class="style-quiz-step">
                        <p class="style-quiz-step__eyebrow">Langkah 2</p>
                        <h2 class="style-quiz-step__title" id="style-quiz-title">Nuansa warna apa yang paling bikin kamu pede?</h2>
                        <div class="style-quiz-options style-quiz-options--quad">
                            <template x-for="cat in orderedQuizCategories" :key="cat.slug">
                                <button
                                    type="button"
                                    class="style-quiz-option"
                                    :class="quizPicking === cat.slug && 'is-picked'"
                                    @click="pickQuizColor(cat.slug)"
                                >
                                    <span class="style-quiz-option__label" x-text="cat.name"></span>
                                    <span class="style-quiz-option__hint" x-text="quizCategoryVibe(cat.slug, cat.name)"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-if="quizStep === 3">
                    <div class="style-quiz-step">
                        <p class="style-quiz-step__eyebrow">Langkah 3</p>
                        <h2 class="style-quiz-step__title" id="style-quiz-title">Seberapa mencolok detail yang kamu suka?</h2>
                        <div class="style-quiz-options style-quiz-options--finish">
                            <button type="button" class="style-quiz-option" :class="quizPicking === 'glossy' && 'is-picked'" @click="pickQuizFinish('glossy')">
                                <span class="style-quiz-option__label">Polos Glossy</span>
                                <span class="style-quiz-option__hint">Bersih, kilau halus</span>
                            </button>
                            <button type="button" class="style-quiz-option" :class="quizPicking === 'shimmer' && 'is-picked'" @click="pickQuizFinish('shimmer')">
                                <span class="style-quiz-option__label">Kilau / Shimmer Halus</span>
                                <span class="style-quiz-option__hint">Mutiara &amp; efek glazed</span>
                            </button>
                            <button type="button" class="style-quiz-option" :class="(quizPicking === 'detail' || quizPicking === 'statement') && 'is-picked'" @click="pickQuizFinish('detail')">
                                <span class="style-quiz-option__label">Aksen Detail / Statement</span>
                                <span class="style-quiz-option__hint">3D, pita, atau motif tegas</span>
                            </button>
                        </div>
                    </div>
                </template>

                <template x-if="quizStep === 4 && quizResult">
                    <div class="style-quiz-result">
                        <div class="style-quiz-result__persona">
                            <p class="style-quiz-result__match tabular-price" x-text="`${quizResult.matchPercent}% COCOK`"></p>
                            <h2 class="style-quiz-result__persona-title" id="style-quiz-title" x-text="quizResult.persona.title"></h2>
                            <p class="style-quiz-result__persona-note" x-text="quizResult.persona.note"></p>
                        </div>

                        <template x-if="quizResult.primary">
                            <div class="style-quiz-result__hero">
                                <div class="style-quiz-result__photo">
                                    <img :src="productImage(quizResult.primary)" :alt="quizResult.primary.name" loading="lazy" decoding="async" />
                                </div>
                                <div class="style-quiz-result__copy">
                                    <p class="style-quiz-result__kicker">Rekomendasi utama</p>
                                    <h3 class="style-quiz-result__product-name" x-text="quizResult.primary.name"></h3>
                                    <span class="style-quiz-result__category" x-text="quizResult.primary.category_name"></span>
                                    <div class="style-quiz-result__price tabular-price">
                                        <span class="style-quiz-result__price-now" x-text="formatIdr(quizResult.primary.discount_price ?? quizResult.primary.price)"></span>
                                        <template x-if="quizResult.primary.discount_price">
                                            <span class="style-quiz-result__price-was" x-text="formatIdr(quizResult.primary.price)"></span>
                                        </template>
                                    </div>
                                    <div class="style-quiz-result__actions">
                                        <button type="button" class="style-quiz-result__cta" @click="openDetailFromQuiz(quizResult.primary)">Lihat Detail</button>
                                        <a :href="quizResultWaUrl" target="_blank" rel="noopener noreferrer" class="style-quiz-result__wa">Tanya via WhatsApp</a>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="quizResult.runners.length > 0">
                            <div class="style-quiz-result__runners">
                                <p class="style-quiz-result__runners-label">Pilihan lainnya</p>
                                <div class="style-quiz-result__runner-grid">
                                    <template x-for="product in quizResult.runners" :key="product.id">
                                        <button type="button" class="style-quiz-runner" @click="openDetailFromQuiz(product)">
                                            <img :src="productImage(product)" :alt="product.name" loading="lazy" decoding="async" />
                                            <span x-text="product.name"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <div class="style-quiz-result__footer">
                            <a
                                class="style-quiz-result__link"
                                :href="`/katalog?kategori=${encodeURIComponent(quizResult.winningSlug)}`"
                            >Lihat kategori ini</a>
                            <button type="button" class="style-quiz-result__link" @click="retryQuiz()">Ulangi Tes</button>
                        </div>
                    </div>
                </template>
            </div>

            <p class="style-quiz-modal__brand">Temukan Gaya Kukumu</p>
        </div>
    </div>
</div>
