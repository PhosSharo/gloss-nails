<section id="ukuran" class="studio-guide scroll-mt-24" aria-labelledby="studio-guide-judul">
    <div class="studio-guide__inner">
        <header class="studio-guide__intro">
            <p class="studio-guide__eyebrow" data-reveal="fade">
                Panduan studio <span class="studio-guide__chapter" aria-hidden="true">/ 03</span>
            </p>
            <h2 class="studio-guide__headline" id="studio-guide-judul" data-reveal="mask">
                <span class="reveal-mask"><span class="reveal-mask__inner">Ukur sekali, pasang nyaman.</span></span>
            </h2>
        </header>

        <div class="studio-guide__tabs" role="tablist" aria-label="Panduan studio" data-reveal="support" data-reveal-delay="65">
            <button
                type="button"
                role="tab"
                class="studio-guide__tab"
                :class="activeTab === 'ukuran' && 'is-active'"
                :aria-selected="activeTab === 'ukuran'"
                @click="setGuideTab('ukuran')"
            >
                Panduan Ukuran
            </button>
            <button
                type="button"
                role="tab"
                class="studio-guide__tab"
                :class="activeTab === 'kit' && 'is-active'"
                :aria-selected="activeTab === 'kit'"
                @click="setGuideTab('kit')"
            >
                Isi Kit (6 Item)
            </button>
            <button
                type="button"
                role="tab"
                class="studio-guide__tab"
                :class="activeTab === 'pasang' && 'is-active'"
                :aria-selected="activeTab === 'pasang'"
                @click="setGuideTab('pasang')"
            >
                Cara Pasang
            </button>
        </div>

        <div class="studio-guide__split" data-reveal="split">
            <div class="studio-guide__media" role="tabpanel">
                <div class="studio-guide__media-stack" aria-hidden="true">
                    <img
                        src="{{ asset('images/storefront/guides/guide-ukuran.webp') }}"
                        alt=""
                        class="studio-guide__media-img"
                        :class="activeTab === 'ukuran' && 'is-active'"
                        width="1200"
                        height="900"
                        loading="lazy"
                        decoding="async"
                    />
                    <img
                        src="{{ asset('images/storefront/guides/guide-kit.webp') }}"
                        alt=""
                        class="studio-guide__media-img"
                        :class="activeTab === 'kit' && 'is-active'"
                        width="1200"
                        height="900"
                        loading="lazy"
                        decoding="async"
                    />
                    <img
                        src="{{ asset('images/storefront/guides/guide-pasang.webp') }}"
                        alt=""
                        class="studio-guide__media-img"
                        :class="activeTab === 'pasang' && 'is-active'"
                        width="1200"
                        height="900"
                        loading="lazy"
                        decoding="async"
                    />
                </div>
                <p class="studio-guide__caption" x-text="guideMeta().caption"></p>
            </div>

            <div class="studio-guide__panel">
                <div class="studio-guide__panel-head">
                    <span class="studio-guide__panel-topic" x-text="guideMeta().topic"></span>
                    <span class="studio-guide__panel-counter tabular-price" x-text="guideMeta().counter"></span>
                </div>

                <div class="studio-guide__panel-body">
                    <template x-if="activeTab === 'ukuran'">
                        <div>
                            <p class="studio-guide__lede">Ukur lebar kuku di titik terlebar dalam mm.</p>

                            <div class="studio-guide__sizes" role="group" aria-label="Pilih ukuran set">
                                @foreach (['XS', 'S', 'M', 'L'] as $size)
                                    <button
                                        type="button"
                                        class="studio-guide__size"
                                        :class="sizingActive === '{{ $size }}' && 'is-active'"
                                        @click="sizingActive = '{{ $size }}'"
                                    >{{ $size }}</button>
                                @endforeach
                            </div>

                            <dl class="studio-guide__mm-table">
                                <template x-for="(row, idx) in sizeRows(sizingActive)" :key="row.finger">
                                    <div class="studio-guide__mm-row" :class="idx > 0 && 'studio-guide__mm-row--divided'">
                                        <dt x-text="row.finger"></dt>
                                        <dd class="tabular-price" x-text="row.mm + ' mm'"></dd>
                                    </div>
                                </template>
                            </dl>

                            <a href="{{ $waGeneral }}" target="_blank" rel="noopener noreferrer" class="studio-guide__wa-link">
                                Ragu ukuran? Tanya via WhatsApp
                                <x-icons.arrow-up-right width="12" height="12" />
                            </a>
                        </div>
                    </template>

                    <template x-if="activeTab === 'kit'">
                        <ul class="studio-guide__list">
                            @foreach ([
                                '24 pcs press-on (12 ukuran)',
                                'Perekat tab kuat & aman',
                                'Mini nail file',
                                'Cuticle pusher kayu',
                                'Alkohol prep pad & stik',
                                'Kartu ukuran XS–L',
                            ] as $i => $line)
                                <li class="studio-guide__list-row" @if($i > 0) data-divided @endif>
                                    <span class="studio-guide__list-index tabular-price">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="studio-guide__list-text">{{ $line }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </template>

                    <template x-if="activeTab === 'pasang'">
                        <ol class="studio-guide__list">
                            @foreach ([
                                'Bersihkan & keringkan — sapu minyak dengan alkohol pad, rapikan kutikula.',
                                'Pilih ukuran per jari — sedikit lebih kecil lebih aman.',
                                'Tempel & tekan 30 detik — hindari air panas 2 jam pertama.',
                            ] as $i => $line)
                                <li class="studio-guide__list-row" @if($i > 0) data-divided @endif>
                                    <span class="studio-guide__list-index tabular-price">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="studio-guide__list-text">{{ $line }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </template>
                </div>

                <div class="studio-guide__panel-foot">
                    <a href="{{ route('storefront.catalog') }}" class="btn-arch btn-arch--porcelain">
                        <span>
                            Lihat Koleksi
                            <x-icons.arrow-up-right width="13" height="13" />
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
