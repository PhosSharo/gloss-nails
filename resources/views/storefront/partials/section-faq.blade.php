@php
    $chapterNumber = $chapterNumber ?? '04';
    $faqItems = [
        [
            'q' => 'Tahan berapa lama setelah dipasang?',
            'a' => 'Dengan sticky gel tabs tahan sekitar 1–3 hari untuk pemakaian acara singkat. Jika menggunakan lem kuku cair, ketahanan bisa mencapai 1–2 minggu tergantung aktivitas harian.',
        ],
        [
            'q' => 'Apakah bisa dilepas-pasang untuk wudhu?',
            'a' => 'Bisa. Pemakaian sticky gel tabs memudahkan kamu melepas kuku secara perlahan sebelum wudhu lalu memasangnya kembali dengan rapi setelah selesai.',
        ],
        [
            'q' => 'Apakah kuku bisa dipakai ulang?',
            'a' => 'Ya, press-on handmade dengan lapisan gel tebal dapat dipakai ulang berkali-kali. Cukup bersihkan sisa perekat secara lembut dan simpan kembali di kotak Glossnails.',
        ],
        [
            'q' => 'Berapa lama estimasi pengiriman?',
            'a' => 'Set ready-to-ship dikirim dalam 1–2 hari kerja, sedangkan pesanan custom ukuran atau permintaan desain khusus diproses dalam 2–3 hari kerja.',
        ],
    ];
@endphp

<section id="tanya-jawab" class="faq-section scroll-mt-24" data-reveal="rule" aria-labelledby="faq-judul">
    <div class="faq-section__inner">
        <div class="faq-section__grid">
            <div class="faq-section__intro">
                <p class="faq-section__eyebrow" data-reveal="fade">
                    Tanya jawab <span class="faq-section__chapter" aria-hidden="true">/ {{ $chapterNumber }}</span>
                </p>
                <h2 class="faq-section__headline" id="faq-judul" data-reveal="mask">
                    <span class="reveal-mask"><span class="reveal-mask__inner">Hal yang sering ditanyakan.</span></span>
                </h2>
                <p class="faq-section__note" data-reveal="support" data-reveal-delay="75">
                    Masih ada pertanyaan soal ukuran atau custom desain?
                    @if ($chatbotEnabled ?? false)
                        <button
                            type="button"
                            class="faq-section__inline-link"
                            @click="window.dispatchEvent(new CustomEvent('gloss-open-chatbot'))"
                        >Tanya AI</button>
                        atau
                    @endif
                    <a
                        href="{{ $waGeneral }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="faq-section__inline-link"
                    >chat WhatsApp</a>.
                </p>
            </div>

            <div class="faq-section__sheet" data-reveal="unclip">
                <div class="faq-accordion" x-data="{ openIndex: null }">
                @foreach ($faqItems as $index => $item)
                    <div class="faq-item @if ($index > 0) faq-item--divided @endif">
                        <h3 class="faq-item__heading">
                            <button
                                type="button"
                                id="faq-trigger-{{ $index }}"
                                class="faq-item__trigger"
                                aria-controls="faq-panel-{{ $index }}"
                                :aria-expanded="openIndex === {{ $index }} ? 'true' : 'false'"
                                @click="openIndex = openIndex === {{ $index }} ? null : {{ $index }}"
                            >
                                <span class="faq-item__question">{{ $item['q'] }}</span>
                                <span
                                    class="faq-item__icon"
                                    :class="openIndex === {{ $index }} && 'is-open'"
                                    aria-hidden="true"
                                >
                                    <x-icons.plus-minus class="gn-icon--sm" width="14" height="14" />
                                </span>
                            </button>
                        </h3>

                        <div
                            id="faq-panel-{{ $index }}"
                            class="faq-item__panel"
                            :class="openIndex === {{ $index }} && 'is-open'"
                            role="region"
                            aria-labelledby="faq-trigger-{{ $index }}"
                            :inert="openIndex !== {{ $index }}"
                        >
                            <div class="faq-item__panel-inner">
                                <p class="faq-item__answer">{{ $item['a'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
