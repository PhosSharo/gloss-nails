@php
    use App\Support\Storefront\StorefrontAssets;

    $spinWheelEnabled = (bool) ($settings->spin_wheel_enabled ?? true);
    $matchGameEnabled = (bool) ($settings->match_game_enabled ?? true);
    $showTabs = $spinWheelEnabled && $matchGameEnabled;
    $defaultTab = $spinWheelEnabled ? 'wheel' : 'match';

    $durationHours = max(1, (int) ($settings->voucher_duration_hours ?: 24));
    $promoEndsAtIso = $settings->voucher_promo_ends_at?->toIso8601String();
    $initialCountdown = str_pad((string) $durationHours, 2, '0', STR_PAD_LEFT).':00:00';
    $brandName = filled($settings->brand_name) ? trim((string) $settings->brand_name) : 'Gloss Nails';

    $matchItems = array_values($matchProducts ?? []);
    $matchPairCount = count($matchItems);
    $cardBackLogoUrl = StorefrontAssets::logoDark();

    $initialHeadline = $defaultTab === 'wheel'
        ? 'Putar roda, klaim potongan khusus.'
        : ($matchPairCount > 0
            ? "Cocokkan {$matchPairCount} pasang koleksi dalam 45 detik."
            : 'Cocokkan 4 pasang koleksi dalam 45 detik.');

    $initialLede = $defaultTab === 'wheel'
        ? 'Putar satu kali untuk mendapatkan kode voucher digital yang langsung berlaku untuk pemesanan via WhatsApp.'
        : 'Temukan seluruh pasangan foto koleksi sebelum waktu habis. Selesaikan dalam 20 detik untuk Diskon 15%.';

    $wheelSegments = [
        [
            'index' => 0,
            'path' => 'M 200 200 L 200 16 A 184 184 0 0 1 359.35 108 Z',
            'fill' => '#FFFFFF',
            'kickerColor' => 'rgba(24, 21, 22, 0.56)',
            'valueColor' => '#181516',
            'midDeg' => 30,
            'kicker' => 'DISKON',
            'lines' => ['5%'],
            'fontSize' => 27,
        ],
        [
            'index' => 1,
            'path' => 'M 200 200 L 359.35 108 A 184 184 0 0 1 359.35 292 Z',
            'fill' => '#F6F2EB',
            'kickerColor' => 'rgba(24, 21, 22, 0.56)',
            'valueColor' => '#181516',
            'midDeg' => 90,
            'kicker' => 'DISKON',
            'lines' => ['10%'],
            'fontSize' => 27,
        ],
        [
            'index' => 2,
            'path' => 'M 200 200 L 359.35 292 A 184 184 0 0 1 200 384 Z',
            'fill' => '#F4D3DA',
            'kickerColor' => 'rgba(24, 21, 22, 0.64)',
            'valueColor' => '#181516',
            'midDeg' => 150,
            'kicker' => 'BONUS',
            'lines' => ['Sticky', 'Tabs'],
            'fontSize' => 18.5,
        ],
        [
            'index' => 3,
            'path' => 'M 200 200 L 200 384 A 184 184 0 0 1 40.65 292 Z',
            'fill' => '#FFFFFF',
            'kickerColor' => 'rgba(24, 21, 22, 0.56)',
            'valueColor' => '#181516',
            'midDeg' => 210,
            'kicker' => 'DISKON',
            'lines' => ['15%'],
            'fontSize' => 27,
        ],
        [
            'index' => 4,
            'path' => 'M 200 200 L 40.65 292 A 184 184 0 0 1 40.65 108 Z',
            'fill' => '#F6F2EB',
            'kickerColor' => 'rgba(24, 21, 22, 0.56)',
            'valueColor' => '#181516',
            'midDeg' => 270,
            'kicker' => 'DISKON',
            'lines' => ['5%'],
            'fontSize' => 27,
        ],
        [
            'index' => 5,
            'path' => 'M 200 200 L 40.65 108 A 184 184 0 0 1 200 16 Z',
            'fill' => '#181516',
            'kickerColor' => '#EFB8C2',
            'valueColor' => '#F6F2EB',
            'midDeg' => 330,
            'kicker' => 'DISKON',
            'lines' => ['20%'],
            'fontSize' => 27,
        ],
    ];
@endphp

<section
    id="voucher-spesial"
    class="voucher-game scroll-mt-24"
    data-reveal="rule"
    aria-labelledby="voucher-spesial-judul"
    x-data="glossVoucherGames({
        whatsapp: @js($settings->whatsapp_number ?? ''),
        brandName: @js($brandName),
        durationHours: @js($durationHours),
        promoEndsAt: @js($promoEndsAtIso),
        spinEnabled: @js($spinWheelEnabled),
        matchEnabled: @js($matchGameEnabled),
        matchProducts: @js($matchItems),
    })"
>
    <div class="voucher-game__inner">
        <div class="voucher-game__card" data-reveal="split">
            @if ($showTabs)
                <div class="voucher-game__tabs" role="tablist" aria-label="Pilih permainan voucher">
                    <button
                        type="button"
                        id="voucher-tab-wheel"
                        role="tab"
                        class="voucher-game__tab"
                        :class="activeTab === 'wheel' && 'is-active'"
                        :aria-selected="activeTab === 'wheel' ? 'true' : 'false'"
                        aria-controls="voucher-panel-wheel"
                        :disabled="isSpinning"
                        @click="switchTab('wheel')"
                    >
                        <span class="voucher-game__tab-dot" aria-hidden="true"></span>
                        <span>PUTAR RODA</span>
                    </button>

                    <button
                        type="button"
                        id="voucher-tab-match"
                        role="tab"
                        class="voucher-game__tab"
                        :class="activeTab === 'match' && 'is-active'"
                        :aria-selected="activeTab === 'match' ? 'true' : 'false'"
                        aria-controls="voucher-panel-match"
                        :disabled="isSpinning"
                        @click="switchTab('match')"
                    >
                        <span class="voucher-game__tab-dot" aria-hidden="true"></span>
                        <span>COCOKKAN KOLEKSI</span>
                    </button>
                </div>
            @endif

            <div class="voucher-game__body">
                <div class="voucher-game__copy">
                    <div class="voucher-game__head">
                        <div class="voucher-game__meta-bar" data-reveal="fade">
                            <p class="voucher-game__eyebrow">
                                Voucher spesial <span class="voucher-game__chapter" aria-hidden="true">/ 04</span>
                            </p>

                            <div
                                class="voucher-game__timer-badge"
                                :class="isPromoExpired && !activeVoucher && 'is-expired'"
                                aria-live="off"
                            >
                                <span class="voucher-game__timer-dot" aria-hidden="true"></span>
                                <span class="voucher-game__timer-label" x-text="timerBadgeLabel">Sisa waktu</span>
                                <span class="voucher-game__timer-value tabular-price" x-text="headerCountdown">{{ $initialCountdown }}</span>
                            </div>
                        </div>

                        <h2 class="voucher-game__headline" id="voucher-spesial-judul" data-reveal="mask">
                            <span class="reveal-mask">
                                <span class="reveal-mask__inner" x-text="activeHeadline">{{ $initialHeadline }}</span>
                            </span>
                        </h2>

                        <p class="voucher-game__lede" data-reveal="support" data-reveal-delay="75" x-text="activeLede">
                            {{ $initialLede }}
                        </p>
                    </div>

                    <div class="voucher-game__action-slot" data-reveal="support" data-reveal-delay="110">
                        {{-- Shared Post-Win / Locked Voucher Result Card --}}
                        <div
                            x-show="activeVoucher"
                            x-cloak
                            x-transition:enter="voucher-game__swap-enter"
                            x-transition:enter-start="voucher-game__swap-from"
                            x-transition:enter-end="voucher-game__swap-to"
                            class="voucher-game__result"
                            role="region"
                            aria-label="Voucher digital yang dimenangkan"
                        >
                            <div class="voucher-game__result-top">
                                <span class="voucher-game__result-tag" x-text="activeVoucherSourceLabel">Voucher aktif</span>
                                <span class="voucher-game__result-expiry tabular-price">
                                    Berlaku selama <strong x-text="voucherCountdown">00:00:00</strong>
                                </span>
                            </div>

                            <p class="voucher-game__result-reward" x-text="activeVoucher?.reward ?? ''"></p>

                            <div class="voucher-game__code-box">
                                <span class="voucher-game__code-label">Kode</span>
                                <code class="voucher-game__code-value tabular-price" translate="no" x-text="activeVoucher?.code ?? ''"></code>
                            </div>

                            <div class="voucher-game__result-actions">
                                <button
                                    type="button"
                                    class="voucher-game__btn voucher-game__btn--copy"
                                    :class="copied && 'is-copied'"
                                    @click="copyCode()"
                                >
                                    <svg
                                        x-show="!copied"
                                        class="gn-icon gn-icon--sm"
                                        width="14"
                                        height="14"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.75"
                                        stroke-linecap="square"
                                        stroke-linejoin="miter"
                                        aria-hidden="true"
                                        focusable="false"
                                    >
                                        <rect x="9" y="9" width="11" height="11" />
                                        <path d="M5 15H4V4h11v1" />
                                    </svg>
                                    <svg
                                        x-show="copied"
                                        x-cloak
                                        class="gn-icon gn-icon--sm"
                                        width="14"
                                        height="14"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.9"
                                        stroke-linecap="square"
                                        stroke-linejoin="miter"
                                        aria-hidden="true"
                                        focusable="false"
                                    >
                                        <path d="M5 12.5 9.5 17 19 7.5" />
                                    </svg>
                                    <span x-text="copied ? 'Tersalin' : 'SALIN KODE'">SALIN KODE</span>
                                </button>

                                <a
                                    :href="voucherWaUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="voucher-game__btn voucher-game__btn--wa"
                                    :aria-disabled="!hasWhatsapp ? 'true' : null"
                                    @click="if (!hasWhatsapp) $event.preventDefault()"
                                >
                                    <x-icons.whatsapp class="gn-icon--brand" width="15" height="15" />
                                    <span>CO VIA WHATSAPP</span>
                                </a>
                            </div>
                        </div>

                        {{-- Wheel Controls (when Putar Roda tab is active and no active voucher) --}}
                        @if ($spinWheelEnabled)
                            <div
                                x-show="!activeVoucher && activeTab === 'wheel'"
                                x-transition:enter="voucher-game__swap-enter"
                                x-transition:enter-start="voucher-game__swap-from"
                                x-transition:enter-end="voucher-game__swap-to"
                                class="voucher-game__cta-block"
                            >
                                <button
                                    type="button"
                                    class="voucher-game__primary-btn"
                                    :disabled="isSpinning || isPromoExpired"
                                    :aria-busy="isSpinning ? 'true' : 'false'"
                                    @click="spin()"
                                >
                                    <span x-text="spinButtonLabel">PUTAR RODA</span>
                                </button>

                                <p class="voucher-game__footnote" x-text="wheelFootnoteText">
                                    1× klaim per sesi · Berlaku {{ $durationHours }} jam untuk checkout WhatsApp.
                                </p>
                            </div>
                        @endif

                        {{-- Memory Match Controls & Live Round HUD (when Cocokkan Koleksi tab is active and no active voucher) --}}
                        @if ($matchGameEnabled)
                            <div
                                x-show="!activeVoucher && activeTab === 'match'"
                                @if ($defaultTab !== 'match') x-cloak @endif
                                x-transition:enter="voucher-game__swap-enter"
                                x-transition:enter-start="voucher-game__swap-from"
                                x-transition:enter-end="voucher-game__swap-to"
                                class="voucher-game__cta-block"
                            >
                                @if ($matchPairCount > 0)
                                    <dl class="match-hud" aria-label="Status ronde Cocokkan Koleksi">
                                        <div class="match-hud__cell">
                                            <dt class="match-hud__label">Waktu</dt>
                                            <dd
                                                class="match-hud__value tabular-price"
                                                :class="matchStatus === 'playing' && matchTimeLeft <= 10 && 'is-urgent'"
                                                x-text="formattedMatchTimer"
                                            >00:45</dd>
                                        </div>
                                        <div class="match-hud__cell">
                                            <dt class="match-hud__label">Pasangan</dt>
                                            <dd class="match-hud__value tabular-price" x-text="`${matchPairsFound} / ${matchTotalPairs}`">0 / {{ $matchPairCount }}</dd>
                                        </div>
                                        <div class="match-hud__cell">
                                            <dt class="match-hud__label">Langkah</dt>
                                            <dd class="match-hud__value tabular-price" x-text="matchMoves">0</dd>
                                        </div>
                                    </dl>

                                    <div
                                        x-show="matchStatus === 'timeout'"
                                        x-cloak
                                        class="match-timeout"
                                        role="status"
                                    >
                                        <p class="match-timeout__title">Waktu habis — coba lagi</p>
                                        <p class="match-timeout__note" x-text="`${matchPairsFound} dari ${matchTotalPairs} pasang cocok · Sesi voucher belum terpakai.`"></p>
                                    </div>

                                    <button
                                        type="button"
                                        class="voucher-game__primary-btn"
                                        :disabled="isPromoExpired || matchStatus === 'playing'"
                                        @click="startMatchGame()"
                                    >
                                        <span x-text="matchButtonLabel">MULAI PERMAINAN</span>
                                    </button>

                                    <p class="voucher-game__footnote" x-text="matchFootnoteText">
                                        Selesai ≤ 20 detik: Diskon 15% · Selesai ≤ 45 detik: Diskon 10%.
                                    </p>
                                @else
                                    <p class="voucher-game__footnote">
                                        Koleksi foto produk belum tersedia untuk permainan saat ini.
                                    </p>
                                @endif
                            </div>
                        @endif

                        <p class="sr-only" role="status" aria-live="polite" x-text="liveAnnouncement"></p>
                    </div>
                </div>

                <div class="voucher-game__stage">
                    {{-- Stage 1: SVG Spin Wheel --}}
                    @if ($spinWheelEnabled)
                        <div
                            id="voucher-panel-wheel"
                            @if ($showTabs) role="tabpanel" aria-labelledby="voucher-tab-wheel" @endif
                            x-show="activeTab === 'wheel'"
                            class="voucher-game__stage-panel"
                        >
                            <div class="spin-wheel__dial" :class="activeVoucher && 'is-locked'">
                                <svg
                                    class="spin-wheel__bezel"
                                    viewBox="0 0 400 400"
                                    fill="none"
                                    aria-hidden="true"
                                    focusable="false"
                                >
                                    <circle cx="200" cy="200" r="193" stroke="rgba(24, 21, 22, 0.12)" stroke-width="1" />
                                    <circle cx="200" cy="7" r="1.5" fill="rgba(24, 21, 22, 0.28)" />
                                    <circle cx="367.14" cy="103.5" r="1.5" fill="rgba(24, 21, 22, 0.22)" />
                                    <circle cx="367.14" cy="296.5" r="1.5" fill="rgba(24, 21, 22, 0.22)" />
                                    <circle cx="200" cy="393" r="1.5" fill="rgba(24, 21, 22, 0.22)" />
                                    <circle cx="32.86" cy="296.5" r="1.5" fill="rgba(24, 21, 22, 0.22)" />
                                    <circle cx="32.86" cy="103.5" r="1.5" fill="rgba(24, 21, 22, 0.22)" />
                                </svg>

                                <div
                                    class="spin-wheel__rotor"
                                    :class="{ 'is-spinning': isSpinning, 'is-animated': wheelAnimated }"
                                    :style="`transform: rotate(${rotation}deg)`"
                                    @transitionend="onWheelTransitionEnd($event)"
                                >
                                    <svg
                                        class="spin-wheel__svg"
                                        viewBox="0 0 400 400"
                                        role="img"
                                        aria-label="Roda voucher Gloss Nails dengan enam hadiah: Diskon 5%, Diskon 10%, Bonus Sticky Tabs, Diskon 15%, Diskon 5%, dan Diskon 20%"
                                    >
                                        @foreach ($wheelSegments as $segment)
                                            <path
                                                d="{{ $segment['path'] }}"
                                                fill="{{ $segment['fill'] }}"
                                                stroke="rgba(24, 21, 22, 0.14)"
                                                stroke-width="1"
                                                stroke-linejoin="miter"
                                            />
                                        @endforeach

                                        <circle
                                            cx="200"
                                            cy="200"
                                            r="184"
                                            fill="none"
                                            stroke="rgba(24, 21, 22, 0.24)"
                                            stroke-width="1.25"
                                        />

                                        @foreach ($wheelSegments as $segment)
                                            <g transform="rotate({{ $segment['midDeg'] }} 200 200)">
                                                <text
                                                    x="200"
                                                    y="{{ count($segment['lines']) > 1 ? 66 : 70 }}"
                                                    text-anchor="middle"
                                                    fill="{{ $segment['kickerColor'] }}"
                                                    class="spin-wheel__seg-kicker"
                                                >{{ $segment['kicker'] }}</text>

                                                @if (count($segment['lines']) === 1)
                                                    <text
                                                        x="200"
                                                        y="104"
                                                        text-anchor="middle"
                                                        fill="{{ $segment['valueColor'] }}"
                                                        font-size="{{ $segment['fontSize'] }}"
                                                        class="spin-wheel__seg-value"
                                                    >{{ $segment['lines'][0] }}</text>
                                                @else
                                                    <text
                                                        x="200"
                                                        y="89"
                                                        text-anchor="middle"
                                                        fill="{{ $segment['valueColor'] }}"
                                                        font-size="{{ $segment['fontSize'] }}"
                                                        class="spin-wheel__seg-value"
                                                    >
                                                        <tspan x="200" dy="0">{{ $segment['lines'][0] }}</tspan>
                                                        <tspan x="200" dy="20">{{ $segment['lines'][1] }}</tspan>
                                                    </text>
                                                @endif
                                            </g>
                                        @endforeach
                                    </svg>
                                </div>

                                <svg
                                    class="spin-wheel__overlay"
                                    viewBox="0 0 400 400"
                                    fill="none"
                                    aria-hidden="true"
                                    focusable="false"
                                >
                                    <circle cx="200" cy="200" r="32" fill="#181516" stroke="#FFFFFF" stroke-width="1.5" />
                                    <circle cx="200" cy="200" r="25" fill="none" stroke="rgba(246, 242, 235, 0.28)" stroke-width="1" />
                                    <text x="200" y="205.5" text-anchor="middle" fill="#F6F2EB" class="spin-wheel__cap-mark">GN</text>

                                    <polygon
                                        points="200,34 190,6 210,6"
                                        fill="#181516"
                                        stroke="#FFFFFF"
                                        stroke-width="1.75"
                                        stroke-linejoin="miter"
                                    />
                                    <rect x="197.5" y="10.5" width="5" height="5" fill="#EFB8C2" />
                                </svg>
                            </div>

                            <p class="voucher-game__stage-caption" x-text="wheelStageCaption">
                                6 hadiah digital · Klaim langsung via WhatsApp
                            </p>
                        </div>
                    @endif

                    {{-- Stage 2: 4x2 Real Product Photo Memory Match --}}
                    @if ($matchGameEnabled)
                        <div
                            id="voucher-panel-match"
                            @if ($showTabs) role="tabpanel" aria-labelledby="voucher-tab-match" @endif
                            x-show="activeTab === 'match'"
                            @if ($defaultTab !== 'match') x-cloak @endif
                            class="voucher-game__stage-panel voucher-game__stage-panel--match"
                        >
                            @if ($matchPairCount > 0)
                                <div
                                    class="match-grid"
                                    :class="{
                                        'is-locked': Boolean(activeVoucher) || isPromoExpired,
                                        'is-timeout': matchStatus === 'timeout' && !activeVoucher,
                                    }"
                                    role="group"
                                    aria-label="Papan kartu Cocokkan Koleksi"
                                >
                                    <template x-for="(card, index) in matchCards" :key="card.uid">
                                        <button
                                            type="button"
                                            class="match-card"
                                            :class="{
                                                'is-flipped': isCardRevealed(card),
                                                'is-matched': card.matched,
                                            }"
                                            :disabled="isCardDisabled(card)"
                                            :aria-pressed="isCardRevealed(card) ? 'true' : 'false'"
                                            :aria-label="matchCardAriaLabel(card, index)"
                                            @click="flipMatchCard(index)"
                                        >
                                            <span class="match-card__inner">
                                                <span class="match-card__face match-card__face--back" aria-hidden="true">
                                                    <span class="match-card__back-frame">
                                                        <img
                                                            src="{{ $cardBackLogoUrl }}"
                                                            alt=""
                                                            class="match-card__back-logo"
                                                            width="160"
                                                            height="40"
                                                            loading="lazy"
                                                            decoding="async"
                                                        />
                                                    </span>
                                                </span>

                                                <span class="match-card__face match-card__face--front">
                                                    <img
                                                        :src="card.image_url"
                                                        :alt="card.name"
                                                        class="match-card__photo"
                                                        width="320"
                                                        height="320"
                                                        loading="lazy"
                                                        decoding="async"
                                                    />
                                                    <span class="match-card__caption">
                                                        <span class="match-card__caption-name" x-text="card.name"></span>
                                                        <span
                                                            x-show="card.matched"
                                                            class="match-card__matched-dot"
                                                            aria-hidden="true"
                                                        ></span>
                                                    </span>
                                                </span>
                                            </span>
                                        </button>
                                    </template>
                                </div>

                                <p class="voucher-game__stage-caption" x-text="matchStageCaption">
                                    Ketuk kartu atau tekan Mulai Permainan · 45 detik
                                </p>
                            @else
                                <div class="match-empty">
                                    <p class="match-empty__title">Koleksi belum tersedia</p>
                                    <p class="match-empty__note">Tambahkan produk aktif dengan foto di admin untuk memainkan Cocokkan Koleksi.</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
