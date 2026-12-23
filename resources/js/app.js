import Alpine from 'alpinejs';

export const NAIL_SIZES = {
    XS: { thumb: 14, index: 10, middle: 11, ring: 10, pinky: 8 },
    S: { thumb: 15, index: 11, middle: 12, ring: 11, pinky: 8 },
    M: { thumb: 16, index: 12, middle: 13, ring: 12, pinky: 9 },
    L: { thumb: 17, index: 13, middle: 14, ring: 13, pinky: 10 },
};

const FINGER_META = [
    { key: 'thumb', label: 'Jempol', x: 28 },
    { key: 'index', label: 'Telunjuk', x: 78 },
    { key: 'middle', label: 'Tengah', x: 128 },
    { key: 'ring', label: 'Manis', x: 178 },
    { key: 'pinky', label: 'Kelingking', x: 222 },
];

const idr = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
});

export function formatIdr(value) {
    return idr.format(value ?? 0);
}

export function sizeRows(sizeKey) {
    const row = NAIL_SIZES[sizeKey];
    if (!row) {
        return [];
    }

    return FINGER_META.map((finger) => ({
        finger: finger.label,
        mm: row[finger.key],
    }));
}

export function whatsappOrderUrl(number, productName, size) {
    const digits = String(number ?? '').replace(/\D/g, '');
    const text = `Halo Gloss Nails, saya mau pesan ${productName} ukuran ${size}. Mohon bantu cek ketersediaan ya.`;
    return `https://wa.me/${digits}?text=${encodeURIComponent(text)}`;
}

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function guideTabFromHash() {
    const hash = window.location.hash.replace(/^#/, '');
    if (hash === 'ukuran-kit' || hash === 'isi-kit') {
        return 'kit';
    }
    if (hash === 'ukuran-pasang') {
        return 'pasang';
    }
    if (hash === 'ukuran') {
        return 'ukuran';
    }
    return null;
}

export const QUIZ_MOMENT_OPTIONS = [
    {
        value: 'office',
        label: 'Harian & Ngantor',
        hint: 'Rapi, natural, nyaman seharian',
        shortLabel: 'Ngantor',
    },
    {
        value: 'hangout',
        label: 'Hangout & Kafe',
        hint: 'Cute & foto-friendly',
        shortLabel: 'Kafe',
    },
    {
        value: 'party',
        label: 'Kondangan & Pesta',
        hint: 'Tampil lebih glam',
        shortLabel: 'Pesta',
    },
    {
        value: 'special',
        label: 'Acara Spesial',
        hint: 'Momen yang ingin diingat',
        shortLabel: 'Spesial',
    },
];

const QUIZ_MOMENT_WEIGHTS = {
    office: { 'earth-tone-hangat': 3, 'manis-feminin': 2 },
    hangout: { 'manis-feminin': 2, 'pastel-kilau': 2 },
    party: { 'glamor-pesta': 4 },
    special: { 'glamor-pesta': 2, 'pastel-kilau': 3 },
};

const QUIZ_FINISH_META = {
    glossy: { slugs: {}, minimal: true },
    shimmer: { slugs: { 'pastel-kilau': 4 } },
    detail: { slugs: { 'glamor-pesta': 4 }, statement: true },
    statement: { slugs: { 'glamor-pesta': 4 }, statement: true },
};

const QUIZ_PERSONA_BY_SLUG = {
    'glamor-pesta': {
        title: 'Effortless Glam',
        note: 'Kilau berani yang tetap rapi dari siang sampai malam.',
    },
    'earth-tone-hangat': {
        title: 'Soft Minimalist',
        note: 'Earth tone hangat—elegan tanpa berlebihan.',
    },
    'manis-feminin': {
        title: 'Timeless Classic',
        note: 'Feminin lembut dengan siluet kuku yang selalu cocok.',
    },
    'pastel-kilau': {
        title: 'Bold Muse',
        note: 'Pastel bermain warna dengan kilau yang bikin orang nanya.',
    },
};

const QUIZ_CATEGORY_VIBE = {
    'glamor-pesta': 'Merah glam & statement pesta',
    'earth-tone-hangat': 'Cokelat hangat & earthy chic',
    'manis-feminin': 'Pink lembut & nude manis',
    'pastel-kilau': 'Pastel dreamy & kilau muted',
};

function quizPersonaForCategory(slug, name) {
    if (QUIZ_PERSONA_BY_SLUG[slug]) {
        return QUIZ_PERSONA_BY_SLUG[slug];
    }

    const lower = String(name ?? slug ?? '').toLowerCase();
    if (lower.includes('glam') || lower.includes('pesta')) {
        return QUIZ_PERSONA_BY_SLUG['glamor-pesta'];
    }
    if (lower.includes('earth') || lower.includes('hangat')) {
        return QUIZ_PERSONA_BY_SLUG['earth-tone-hangat'];
    }
    if (lower.includes('manis') || lower.includes('feminin')) {
        return QUIZ_PERSONA_BY_SLUG['manis-feminin'];
    }
    if (lower.includes('pastel') || lower.includes('kilau')) {
        return QUIZ_PERSONA_BY_SLUG['pastel-kilau'];
    }

    return {
        title: name || 'Gaya Kamu',
        note: 'Nuansa yang selaras dengan jawabanmu.',
    };
}

function quizCategoryVibe(slug, name) {
    return QUIZ_CATEGORY_VIBE[slug] ?? name ?? slug;
}

function quizScoreCategories(answers, categorySlugs) {
    const scores = {};
    for (const slug of categorySlugs) {
        scores[slug] = 0;
    }

    const moment = QUIZ_MOMENT_WEIGHTS[answers.moment] ?? {};
    for (const [slug, weight] of Object.entries(moment)) {
        if (slug in scores) {
            scores[slug] += weight;
        }
    }

    if (answers.colorCategory && answers.colorCategory in scores) {
        scores[answers.colorCategory] += 5;
    }

    const finish = QUIZ_FINISH_META[answers.finish] ?? {};
    for (const [slug, weight] of Object.entries(finish.slugs ?? {})) {
        if (slug in scores) {
            scores[slug] += weight;
        }
    }

    return scores;
}

function quizWinningSlug(scores, categorySlugs) {
    let best = categorySlugs[0] ?? null;
    let bestScore = -1;

    for (const slug of categorySlugs) {
        const value = scores[slug] ?? 0;
        if (value > bestScore) {
            bestScore = value;
            best = slug;
        }
    }

    return { slug: best, score: bestScore, scores };
}

function quizMatchPercent(scores) {
    const values = Object.values(scores).sort((a, b) => b - a);
    const top = values[0] ?? 0;
    const second = values[1] ?? 0;
    const margin = top - second;

    return Math.min(98, Math.max(84, 82 + margin * 3 + Math.min(top, 4)));
}

function quizProductScore(product, finish) {
    let score = 0;
    const desc = String(product.description ?? '');

    if (product.is_featured) {
        score += 1;
    }
    if (product.badge) {
        score += 1;
    }

    if (finish === 'shimmer' && /kilau|glazed|mutiara|shimmer|cat-eye/i.test(desc)) {
        score += 3;
    }

    if ((finish === 'statement' || finish === 'detail') && (product.badge || /akses|3D|pita|mutiara|bunga|artistik/i.test(desc))) {
        score += 3;
    }

    if (finish === 'glossy' && !product.badge && !/akses|3D|pita|bunga/i.test(desc)) {
        score += 2;
    }

    return score;
}

function quizWhatsAppStyleUrl(number, personaTitle, productName) {
    const digits = String(number ?? '').replace(/\D/g, '');
    const text = `Halo Gloss Nails, hasil tes gaya saya: ${personaTitle}. Saya tertarik ${productName}. Bisa bantu cek ukuran & ketersediaan?`;
    return `https://wa.me/${digits}?text=${encodeURIComponent(text)}`;
}

const VOUCHER_STORAGE_KEY = 'gloss_nails_voucher_v1';
const LEGACY_SPIN_VOUCHER_STORAGE_KEY = 'gloss_nails_spin_voucher_v1';
const VOUCHER_WINDOW_STORAGE_KEY = 'gloss_nails_voucher_window_v1';
const MATCH_DURATION_SECONDS = 45;
const MATCH_FAST_BONUS_SECONDS = 20;
const MATCH_MISMATCH_DELAY_MS = 650;

export const SPIN_WHEEL_SEGMENTS = [
    { index: 0, label: 'Diskon 5%', codePrefix: 'GLOSS5', weight: 30, midDeg: 30 },
    { index: 1, label: 'Diskon 10%', codePrefix: 'GLOSS10', weight: 18, midDeg: 90 },
    { index: 2, label: 'Bonus Sticky Tabs', codePrefix: 'GLOSSTAB', weight: 16, midDeg: 150 },
    { index: 3, label: 'Diskon 15%', codePrefix: 'GLOSS15', weight: 7, midDeg: 210 },
    { index: 4, label: 'Diskon 5%', codePrefix: 'GLOSS5', weight: 26, midDeg: 270 },
    { index: 5, label: 'Diskon 20%', codePrefix: 'GLOSS20', weight: 3, midDeg: 330 },
];

function spinRandomUnit() {
    if (typeof window !== 'undefined' && window.crypto?.getRandomValues) {
        const buffer = new Uint32Array(1);
        window.crypto.getRandomValues(buffer);
        return buffer[0] / 4294967296;
    }

    return Math.random();
}

export function pickWeightedSpinSegment(segments = SPIN_WHEEL_SEGMENTS) {
    const totalWeight = segments.reduce((sum, segment) => sum + segment.weight, 0);
    let roll = spinRandomUnit() * totalWeight;

    for (const segment of segments) {
        roll -= segment.weight;
        if (roll < 0) {
            return segment;
        }
    }

    return segments[0];
}

export function shuffleMatchCards(items) {
    const copy = [...items];
    for (let i = copy.length - 1; i > 0; i -= 1) {
        const j = Math.floor(spinRandomUnit() * (i + 1));
        [copy[i], copy[j]] = [copy[j], copy[i]];
    }
    return copy;
}

export function generateVoucherCode(prefix) {
    const digits = 1000 + Math.floor(spinRandomUnit() * 9000);
    return `${prefix}-${digits}`;
}

export function formatCountdownHms(remainingMs) {
    const totalSeconds = Math.max(0, Math.floor(remainingMs / 1000));
    const hours = Math.floor(totalSeconds / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = totalSeconds % 60;

    return [
        String(hours).padStart(2, '0'),
        String(minutes).padStart(2, '0'),
        String(seconds).padStart(2, '0'),
    ].join(':');
}

export function formatCountdownMs(totalSeconds) {
    const safe = Math.max(0, Math.floor(totalSeconds));
    const minutes = Math.floor(safe / 60);
    const seconds = safe % 60;

    return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
}

function readStorageJson(key) {
    try {
        const raw = window.localStorage.getItem(key);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

function writeStorageJson(key, value) {
    try {
        window.localStorage.setItem(key, JSON.stringify(value));
    } catch {
        // Ignore storage quota or private-mode restrictions.
    }
}

function removeStorageKey(key) {
    try {
        window.localStorage.removeItem(key);
    } catch {
        // Ignore storage restrictions.
    }
}

export function voucherWhatsAppUrl(number, brandName, reward, code, source = 'wheel') {
    const digits = String(number ?? '').replace(/\D/g, '');
    if (!digits) {
        return '#';
    }
    const brand = String(brandName ?? '').trim() || 'Gloss Nails';
    const gameName = source === 'match' ? 'Cocokkan Koleksi' : 'Putar Roda';
    const text = `Halo ${brand}, saya mendapatkan voucher ${reward} dengan kode ${code} dari ${gameName} di website. Saya mau checkout pesanan via WhatsApp.`;
    return `https://wa.me/${digits}?text=${encodeURIComponent(text)}`;
}

const REVEAL_MAX_DELAY_MS = 120;
const observedRevealNodes = new WeakSet();
let sharedRevealObserver = null;

function applyRevealDelay(el) {
    const raw = el.getAttribute('data-reveal-delay');
    if (raw === null) {
        return;
    }

    const parsed = Number.parseInt(raw, 10);
    if (Number.isNaN(parsed) || parsed <= 0) {
        el.style.transitionDelay = '0ms';
        return;
    }

    el.style.transitionDelay = `${Math.min(parsed, REVEAL_MAX_DELAY_MS)}ms`;
}

function markRevealVisible(target) {
    if (target.hasAttribute('data-reveal')) {
        target.classList.add('is-revealed');
        window.setTimeout(() => {
            target.classList.add('is-reveal-settled');
        }, 950);
    }
    if (target.classList.contains('reveal-section')) {
        target.classList.add('is-visible');
    }
}

function getSharedRevealObserver() {
    if (sharedRevealObserver) {
        return sharedRevealObserver;
    }

    sharedRevealObserver = new IntersectionObserver(
        (entries, observer) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) {
                    continue;
                }

                markRevealVisible(entry.target);
                observer.unobserve(entry.target);
            }
        },
        {
            threshold: 0.08,
            rootMargin: '0px 0px -40px 0px',
        },
    );

    return sharedRevealObserver;
}

function bindRevealObserver(root = document) {
    window.__gnRevealReady = true;

    const targets = root.querySelectorAll('[data-reveal], .reveal-section');
    if (targets.length === 0) {
        return;
    }

    if (prefersReducedMotion() || typeof IntersectionObserver === 'undefined') {
        document.documentElement.classList.remove('js-reveal');
        targets.forEach((el) => markRevealVisible(el));
        return;
    }

    document.documentElement.classList.add('js-reveal');
    const observer = getSharedRevealObserver();

    targets.forEach((el) => {
        if (observedRevealNodes.has(el)) {
            return;
        }
        observedRevealNodes.add(el);

        if (el.hasAttribute('data-reveal')) {
            applyRevealDelay(el);
        }

        if (el.getBoundingClientRect().bottom <= 0) {
            markRevealVisible(el);
            return;
        }

        observer.observe(el);
    });
}


document.addEventListener('alpine:init', () => {
    Alpine.store('glossUi', {
        productDetailOpen: false,
    });

    Alpine.data('glossVoucherGames', (config = {}) => ({
        whatsapp: config.whatsapp ?? '',
        brandName: config.brandName ?? 'Gloss Nails',
        durationHours: Math.max(1, Number.parseInt(config.durationHours ?? 24, 10) || 24),
        promoEndsAt: config.promoEndsAt ?? null,
        spinEnabled: Boolean(config.spinEnabled ?? true),
        matchEnabled: Boolean(config.matchEnabled ?? true),
        matchProducts: Array.isArray(config.matchProducts) ? config.matchProducts.slice(0, 4) : [],
        activeTab: config.spinEnabled === false ? 'match' : 'wheel',

        promoEndMs: null,
        rollingWindowEndMs: 0,
        now: Date.now(),

        // Shared voucher state
        activeVoucher: null,
        pendingVoucher: null,
        copied: false,
        liveAnnouncement: '',

        // Wheel state
        rotation: 30,
        wheelAnimated: false,
        isSpinning: false,

        // Memory Match state
        matchRoundSeq: 0,
        matchCards: [],
        matchStatus: 'idle', // 'idle' | 'playing' | 'timeout' | 'won'
        matchTimeLeft: MATCH_DURATION_SECONDS,
        matchMoves: 0,
        matchPairsFound: 0,
        matchFlippedIndices: [],
        matchLocked: false,

        // Timers & listeners
        tickInterval: null,
        spinTimeout: null,
        copyResetTimer: null,
        matchTimerInterval: null,
        matchMismatchTimer: null,
        matchWinTimer: null,
        storageListener: null,

        get durationMs() {
            return this.durationHours * 60 * 60 * 1000;
        },

        get hasWhatsapp() {
            return String(this.whatsapp ?? '').replace(/\D/g, '').length > 0;
        },

        get hasMatchProducts() {
            return this.matchProducts.length > 0;
        },

        get matchTotalPairs() {
            return this.matchProducts.length;
        },

        get isPromoExpired() {
            return this.promoEndMs !== null && this.promoEndMs <= this.now;
        },

        get headerCountdown() {
            if (this.promoEndMs !== null) {
                return formatCountdownHms(this.promoEndMs - this.now);
            }

            if (this.activeVoucher) {
                return formatCountdownHms(this.activeVoucher.expiresAt - this.now);
            }

            return formatCountdownHms(this.rollingWindowEndMs - this.now);
        },

        get voucherCountdown() {
            if (!this.activeVoucher) {
                return '00:00:00';
            }

            return formatCountdownHms(this.activeVoucher.expiresAt - this.now);
        },

        get formattedMatchTimer() {
            return formatCountdownMs(this.matchTimeLeft);
        },

        get timerBadgeLabel() {
            if (this.isPromoExpired && !this.activeVoucher) {
                return 'Promo berakhir';
            }

            if (this.activeVoucher) {
                return 'Berlaku';
            }

            return this.promoEndMs !== null ? 'Berakhir' : 'Sisa waktu';
        },

        get activeHeadline() {
            if (this.activeTab === 'match') {
                const pairs = this.matchTotalPairs || 4;
                return `Cocokkan ${pairs} pasang koleksi dalam ${MATCH_DURATION_SECONDS} detik.`;
            }

            return 'Putar roda, klaim potongan khusus.';
        },

        get activeLede() {
            if (this.activeTab === 'match') {
                return 'Temukan seluruh pasangan foto koleksi sebelum waktu habis. Selesaikan dalam 20 detik untuk Diskon 15%.';
            }

            return 'Putar satu kali untuk mendapatkan kode voucher digital yang langsung berlaku untuk pemesanan via WhatsApp.';
        },

        get activeVoucherSourceLabel() {
            if (!this.activeVoucher) {
                return 'Voucher aktif';
            }

            return this.activeVoucher.source === 'match'
                ? 'Voucher aktif · Cocokkan Koleksi'
                : 'Voucher aktif · Putar Roda';
        },

        get spinButtonLabel() {
            if (this.isSpinning) {
                return 'MEMUTAR…';
            }

            if (this.isPromoExpired) {
                return 'PROMO BERAKHIR';
            }

            return 'PUTAR RODA';
        },

        get matchButtonLabel() {
            if (this.isPromoExpired) {
                return 'PROMO BERAKHIR';
            }

            if (this.matchStatus === 'playing') {
                return `BERMAIN · ${this.formattedMatchTimer}`;
            }

            if (this.matchStatus === 'timeout') {
                return 'COBA LAGI';
            }

            return 'MULAI PERMAINAN';
        },

        get wheelFootnoteText() {
            if (this.isPromoExpired) {
                return 'Periode promo voucher ini telah berakhir. Nantikan penawaran berikutnya.';
            }

            return `1× klaim per sesi · Berlaku ${this.durationHours} jam untuk checkout WhatsApp.`;
        },

        get matchFootnoteText() {
            if (this.isPromoExpired) {
                return 'Periode promo voucher ini telah berakhir. Nantikan penawaran berikutnya.';
            }

            if (this.matchStatus === 'playing') {
                return 'Ketuk dua kartu untuk membuka pasangan koleksi yang sama.';
            }

            return `Selesai ≤ ${MATCH_FAST_BONUS_SECONDS} detik: Diskon 15% · Selesai ≤ ${MATCH_DURATION_SECONDS} detik: Diskon 10%.`;
        },

        get wheelStageCaption() {
            if (this.isSpinning) {
                return 'Menentukan voucher digital Anda…';
            }

            if (this.activeVoucher) {
                if (this.activeVoucher.source === 'match') {
                    return 'Voucher aktif sudah diklaim lewat Cocokkan Koleksi';
                }

                return `Terpilih: ${this.activeVoucher.reward} · Klaim langsung via WhatsApp`;
            }

            return '6 hadiah digital · Klaim langsung via WhatsApp';
        },

        get matchStageCaption() {
            if (this.activeVoucher) {
                if (this.activeVoucher.source === 'match') {
                    return `Semua pasangan cocok · ${this.activeVoucher.reward} siap diklaim`;
                }

                return 'Voucher aktif sudah diklaim lewat Putar Roda';
            }

            if (this.matchStatus === 'playing') {
                return `${this.matchPairsFound} dari ${this.matchTotalPairs} pasang cocok · Sisa ${this.formattedMatchTimer}`;
            }

            if (this.matchStatus === 'timeout') {
                return 'Waktu habis · Tekan Coba Lagi untuk ronde baru';
            }

            return `Ketuk kartu atau tekan Mulai Permainan · ${MATCH_DURATION_SECONDS} detik`;
        },

        get voucherWaUrl() {
            if (!this.activeVoucher) {
                return '#';
            }

            return voucherWhatsAppUrl(
                this.whatsapp,
                this.brandName,
                this.activeVoucher.reward,
                this.activeVoucher.code,
                this.activeVoucher.source,
            );
        },

        init() {
            this.now = Date.now();
            this.activeTab = this.spinEnabled ? 'wheel' : 'match';

            if (this.promoEndsAt) {
                const parsed = Date.parse(this.promoEndsAt);
                if (Number.isFinite(parsed)) {
                    this.promoEndMs = parsed;
                }
            }

            this.syncRollingWindow();
            this.prepareMatchDeck(false);
            this.restoreVoucher();

            this.storageListener = (event) => {
                if (event.key === VOUCHER_STORAGE_KEY || event.key === LEGACY_SPIN_VOUCHER_STORAGE_KEY) {
                    this.now = Date.now();
                    this.restoreVoucher();
                }
            };
            window.addEventListener('storage', this.storageListener);

            this.tickInterval = window.setInterval(() => {
                this.now = Date.now();

                if (this.activeVoucher && this.activeVoucher.expiresAt <= this.now) {
                    this.clearStoredVoucher();
                    this.activeVoucher = null;
                    this.copied = false;
                    this.prepareMatchDeck(false);
                    this.liveAnnouncement = 'Masa berlaku voucher telah habis. Anda dapat bermain kembali.';
                    this.syncRollingWindow(true);
                } else if (!this.activeVoucher && this.promoEndMs === null && this.rollingWindowEndMs <= this.now) {
                    this.syncRollingWindow(true);
                }
            }, 1000);
        },

        destroy() {
            if (this.tickInterval) {
                window.clearInterval(this.tickInterval);
            }
            if (this.spinTimeout) {
                window.clearTimeout(this.spinTimeout);
            }
            if (this.copyResetTimer) {
                window.clearTimeout(this.copyResetTimer);
            }
            this.clearMatchTimers();
            if (this.storageListener) {
                window.removeEventListener('storage', this.storageListener);
            }
        },

        clearMatchTimers() {
            if (this.matchTimerInterval) {
                window.clearInterval(this.matchTimerInterval);
                this.matchTimerInterval = null;
            }
            if (this.matchMismatchTimer) {
                window.clearTimeout(this.matchMismatchTimer);
                this.matchMismatchTimer = null;
            }
            if (this.matchWinTimer) {
                window.clearTimeout(this.matchWinTimer);
                this.matchWinTimer = null;
            }
        },

        clearStoredVoucher() {
            removeStorageKey(VOUCHER_STORAGE_KEY);
            removeStorageKey(LEGACY_SPIN_VOUCHER_STORAGE_KEY);
        },

        switchTab(tab) {
            if (this.isSpinning || tab === this.activeTab) {
                return;
            }
            if (tab === 'wheel' && !this.spinEnabled) {
                return;
            }
            if (tab === 'match' && !this.matchEnabled) {
                return;
            }

            if (this.activeTab === 'match' && this.matchStatus === 'playing') {
                if (this.matchTimerInterval) {
                    window.clearInterval(this.matchTimerInterval);
                    this.matchTimerInterval = null;
                }
            }

            this.activeTab = tab;

            if (tab === 'match' && this.matchStatus === 'playing' && !this.activeVoucher) {
                this.startMatchTimer();
            }
        },

        syncRollingWindow(forceReset = false) {
            if (this.promoEndMs !== null) {
                return;
            }

            const stored = forceReset ? null : readStorageJson(VOUCHER_WINDOW_STORAGE_KEY);
            if (
                stored &&
                stored.durationHours === this.durationHours &&
                typeof stored.endsAt === 'number' &&
                Number.isFinite(stored.endsAt) &&
                stored.endsAt > this.now
            ) {
                this.rollingWindowEndMs = stored.endsAt;
                return;
            }

            this.rollingWindowEndMs = this.now + this.durationMs;
            writeStorageJson(VOUCHER_WINDOW_STORAGE_KEY, {
                durationHours: this.durationHours,
                endsAt: this.rollingWindowEndMs,
            });
        },

        restoreVoucher() {
            let saved = readStorageJson(VOUCHER_STORAGE_KEY);

            if (!saved) {
                const legacy = readStorageJson(LEGACY_SPIN_VOUCHER_STORAGE_KEY);
                if (legacy && typeof legacy === 'object') {
                    saved = {
                        source: 'wheel',
                        segmentIndex: legacy.segmentIndex,
                        reward: legacy.reward,
                        code: legacy.code,
                        expiresAt: legacy.expiresAt,
                    };
                    if (typeof saved.expiresAt === 'number' && saved.expiresAt > this.now) {
                        writeStorageJson(VOUCHER_STORAGE_KEY, saved);
                    }
                    removeStorageKey(LEGACY_SPIN_VOUCHER_STORAGE_KEY);
                }
            }

            if (!saved || typeof saved !== 'object') {
                this.activeVoucher = null;
                return;
            }

            const source = saved.source === 'match' ? 'match' : 'wheel';
            const valid =
                typeof saved.reward === 'string' &&
                saved.reward.length > 0 &&
                typeof saved.code === 'string' &&
                saved.code.length > 0 &&
                typeof saved.expiresAt === 'number' &&
                Number.isFinite(saved.expiresAt);

            if (!valid || saved.expiresAt <= this.now) {
                this.clearStoredVoucher();
                this.activeVoucher = null;
                return;
            }

            this.clearMatchTimers();
            this.activeVoucher = {
                source,
                reward: saved.reward,
                code: saved.code,
                expiresAt: saved.expiresAt,
                segmentIndex: saved.segmentIndex,
            };

            if (source === 'wheel') {
                const segment = SPIN_WHEEL_SEGMENTS[saved.segmentIndex];
                if (segment) {
                    this.wheelAnimated = false;
                    this.rotation = (360 - segment.midDeg) % 360;
                }
                if (this.spinEnabled) {
                    this.activeTab = 'wheel';
                }
            } else if (source === 'match') {
                this.matchStatus = 'won';
                this.matchLocked = true;
                this.matchPairsFound = this.matchTotalPairs;
                this.matchCards = this.matchCards.map((card) => ({
                    ...card,
                    flipped: true,
                    matched: true,
                }));
                if (this.matchEnabled) {
                    this.activeTab = 'match';
                }
            }
        },

        // --- Game 1: Putar Roda (SVG Spin Wheel) ---

        spin() {
            if (!this.spinEnabled || this.activeTab !== 'wheel' || this.isSpinning || this.activeVoucher || this.isPromoExpired) {
                return;
            }

            const segment = pickWeightedSpinSegment(SPIN_WHEEL_SEGMENTS);
            const now = Date.now();
            this.now = now;

            const voucher = {
                source: 'wheel',
                segmentIndex: segment.index,
                reward: segment.label,
                code: generateVoucherCode(segment.codePrefix),
                expiresAt: now + this.durationMs,
            };

            writeStorageJson(VOUCHER_STORAGE_KEY, voucher);

            const targetMod = (360 - segment.midDeg) % 360;

            if (prefersReducedMotion()) {
                this.wheelAnimated = false;
                this.isSpinning = false;
                this.rotation = targetMod;
                this.activeVoucher = voucher;
                this.pendingVoucher = null;
                this.liveAnnouncement = `Voucher siap digunakan: ${voucher.reward}, kode ${voucher.code}.`;
                return;
            }

            const currentMod = ((this.rotation % 360) + 360) % 360;
            const deltaMod = (targetMod - currentMod + 360) % 360;
            const nextRotation = this.rotation + 6 * 360 + deltaMod;

            this.pendingVoucher = voucher;
            this.isSpinning = true;
            this.wheelAnimated = true;
            this.liveAnnouncement = 'Memutar roda voucher…';

            window.requestAnimationFrame(() => {
                window.requestAnimationFrame(() => {
                    this.rotation = nextRotation;
                });
            });

            if (this.spinTimeout) {
                window.clearTimeout(this.spinTimeout);
            }
            this.spinTimeout = window.setTimeout(() => {
                this.finishSpin();
            }, 4350);
        },

        onWheelTransitionEnd(event) {
            if (event.target !== event.currentTarget || event.propertyName !== 'transform') {
                return;
            }

            this.finishSpin();
        },

        finishSpin() {
            if (!this.isSpinning) {
                return;
            }

            if (this.spinTimeout) {
                window.clearTimeout(this.spinTimeout);
                this.spinTimeout = null;
            }

            this.isSpinning = false;

            if (this.pendingVoucher) {
                this.activeVoucher = this.pendingVoucher;
                this.pendingVoucher = null;
                this.now = Date.now();
                this.liveAnnouncement = `Selamat, Anda mendapatkan ${this.activeVoucher.reward} dengan kode ${this.activeVoucher.code}.`;
            }
        },

        // --- Game 2: Cocokkan Koleksi (4-Pair Product Photo Memory Match) ---

        prepareMatchDeck(startImmediately = false) {
            this.clearMatchTimers();
            this.matchRoundSeq += 1;

            const deck = [];
            for (const product of this.matchProducts) {
                for (let copy = 0; copy < 2; copy += 1) {
                    deck.push({
                        uid: `${this.matchRoundSeq}-${product.id}-${copy}`,
                        productId: product.id,
                        name: product.name,
                        image_url: product.image_url,
                        flipped: false,
                        matched: false,
                    });
                }
            }

            this.matchCards = shuffleMatchCards(deck);
            this.matchStatus = startImmediately ? 'playing' : 'idle';
            this.matchTimeLeft = MATCH_DURATION_SECONDS;
            this.matchMoves = 0;
            this.matchPairsFound = 0;
            this.matchFlippedIndices = [];
            this.matchLocked = false;

            if (startImmediately) {
                this.startMatchTimer();
            }
        },

        startMatchGame() {
            if (!this.matchEnabled || this.activeTab !== 'match' || !this.hasMatchProducts || this.activeVoucher || this.isPromoExpired) {
                return;
            }

            this.prepareMatchDeck(true);
            this.liveAnnouncement = `Permainan Cocokkan Koleksi dimulai. Waktu ${MATCH_DURATION_SECONDS} detik.`;
        },

        startMatchTimer() {
            if (this.matchTimerInterval) {
                window.clearInterval(this.matchTimerInterval);
            }

            this.matchTimerInterval = window.setInterval(() => {
                if (this.matchStatus !== 'playing' || this.activeVoucher) {
                    this.clearMatchTimers();
                    return;
                }

                this.matchTimeLeft -= 1;

                if (this.matchTimeLeft <= 0) {
                    this.matchTimeLeft = 0;
                    this.handleMatchTimeout();
                }
            }, 1000);
        },

        handleMatchTimeout() {
            this.clearMatchTimers();
            this.matchStatus = 'timeout';
            this.matchLocked = false;
            this.matchFlippedIndices = [];
            this.matchCards.forEach((card) => {
                if (!card.matched) {
                    card.flipped = false;
                }
            });
            this.liveAnnouncement = 'Waktu habis. Tekan Coba Lagi untuk memulai ronde baru.';
        },

        isCardRevealed(card) {
            return Boolean(card.flipped || card.matched);
        },

        isCardDisabled(card) {
            if (this.activeVoucher || this.isPromoExpired || !this.hasMatchProducts) {
                return true;
            }
            if (this.matchStatus === 'timeout' || this.matchStatus === 'won') {
                return true;
            }
            if (this.matchLocked || card.flipped || card.matched) {
                return true;
            }

            return false;
        },

        matchCardAriaLabel(card, index) {
            const number = index + 1;
            if (card.matched) {
                return `Kartu ${number}: ${card.name}, sudah cocok`;
            }
            if (card.flipped) {
                return `Kartu ${number}: ${card.name}, terbuka`;
            }

            return `Buka kartu ${number}`;
        },

        flipMatchCard(index) {
            const card = this.matchCards[index];
            if (!card || this.isCardDisabled(card)) {
                return;
            }

            // Tapping the first card starts the round immediately without moving the tapped card.
            if (this.matchStatus === 'idle') {
                this.matchStatus = 'playing';
                this.matchTimeLeft = MATCH_DURATION_SECONDS;
                this.startMatchTimer();
                this.liveAnnouncement = `Permainan dimulai. Waktu ${MATCH_DURATION_SECONDS} detik.`;
            }

            card.flipped = true;
            this.matchFlippedIndices.push(index);

            if (this.matchFlippedIndices.length < 2) {
                return;
            }

            this.matchMoves += 1;
            const [firstIndex, secondIndex] = this.matchFlippedIndices;
            const firstCard = this.matchCards[firstIndex];
            const secondCard = this.matchCards[secondIndex];

            if (!firstCard || !secondCard) {
                this.matchFlippedIndices = [];
                return;
            }

            if (firstCard.productId === secondCard.productId) {
                firstCard.matched = true;
                secondCard.matched = true;
                this.matchFlippedIndices = [];
                this.matchPairsFound += 1;

                if (this.matchPairsFound >= this.matchTotalPairs) {
                    this.completeMatchWin();
                } else {
                    this.liveAnnouncement = `Cocok: ${firstCard.name}. ${this.matchPairsFound} dari ${this.matchTotalPairs} pasang.`;
                }

                return;
            }

            this.matchLocked = true;
            this.matchMismatchTimer = window.setTimeout(() => {
                firstCard.flipped = false;
                secondCard.flipped = false;
                this.matchFlippedIndices = [];
                this.matchLocked = false;
                this.matchMismatchTimer = null;
            }, MATCH_MISMATCH_DELAY_MS);
        },

        completeMatchWin() {
            this.clearMatchTimers();
            this.matchStatus = 'won';
            this.matchLocked = true;

            const elapsedSeconds = Math.max(1, MATCH_DURATION_SECONDS - this.matchTimeLeft);
            const reward = elapsedSeconds <= MATCH_FAST_BONUS_SECONDS ? 'Diskon 15%' : 'Diskon 10%';
            const now = Date.now();
            this.now = now;

            const voucher = {
                source: 'match',
                reward,
                code: generateVoucherCode('GLOSSMATCH'),
                expiresAt: now + this.durationMs,
            };

            writeStorageJson(VOUCHER_STORAGE_KEY, voucher);

            const revealDelay = prefersReducedMotion() ? 0 : 380;
            this.matchWinTimer = window.setTimeout(() => {
                this.activeVoucher = voucher;
                this.now = Date.now();
                this.matchWinTimer = null;
                this.liveAnnouncement = `Selamat! Semua pasangan cocok dalam ${elapsedSeconds} detik. Anda mendapatkan ${voucher.reward} dengan kode ${voucher.code}.`;
            }, revealDelay);
        },

        // --- Shared Clipboard Copy ---

        async copyCode() {
            const code = this.activeVoucher?.code;
            if (!code) {
                return;
            }

            let ok = false;

            try {
                if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(code);
                    ok = true;
                }
            } catch {
                ok = false;
            }

            if (!ok) {
                try {
                    const textarea = document.createElement('textarea');
                    textarea.value = code;
                    textarea.setAttribute('readonly', '');
                    textarea.style.position = 'fixed';
                    textarea.style.opacity = '0';
                    document.body.appendChild(textarea);
                    textarea.select();
                    ok = document.execCommand('copy');
                    document.body.removeChild(textarea);
                } catch {
                    ok = false;
                }
            }

            if (ok) {
                this.copied = true;
                this.liveAnnouncement = `Kode voucher ${code} tersalin.`;
                if (this.copyResetTimer) {
                    window.clearTimeout(this.copyResetTimer);
                }
                this.copyResetTimer = window.setTimeout(() => {
                    this.copied = false;
                }, 2200);
            }
        },
    }));

    Alpine.data('glossChatbot', (config = {}) => ({
        chatUrl: config.chatUrl ?? '/chat',
        brand: config.brand ?? 'Gloss Nails',
        open: false,
        isMobileSheet: false,
        draft: '',
        typing: false,
        messages: [
            {
                role: 'assistant',
                content:
                    'Halo! Saya asisten Gloss Nails. Bisa bantu ukuran, rekomendasi desain, atau cara order.',
            },
        ],
        chips: ['Cara ukur kuku?', 'Rekomendasi best seller', 'Cara order'],

        openPanel() {
            this.open = true;
            if (window.innerWidth < 768) {
                document.body.classList.add('overflow-hidden');
            }
            this.$nextTick(() => this.$refs.input?.focus());
        },

        close() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
        },

        init() {
            const syncMobile = () => {
                this.isMobileSheet = window.innerWidth < 768;
            };
            syncMobile();
            window.addEventListener('resize', syncMobile, { passive: true });

            window.addEventListener('gloss-open-chatbot', () => {
                if (this.open) {
                    this.$refs.input?.focus();
                    return;
                }
                this.openPanel();
            });

            this.$watch('$store.glossUi.productDetailOpen', (isOpen) => {
                if (isOpen && this.open) {
                    this.close();
                }
            });
        },

        historyForApi() {
            return this.messages
                .filter((message) => message.role === 'user' || message.role === 'assistant')
                .slice(-8);
        },

        async send(preset = null) {
            const text = (preset ?? this.draft).trim();
            if (!text || this.typing) {
                return;
            }

            this.messages.push({ role: 'user', content: text });
            this.draft = '';
            this.typing = true;
            this.scrollToEnd();

            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const response = await fetch(this.chatUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': token ?? '',
                    },
                    body: JSON.stringify({
                        message: text,
                        history: this.historyForApi().slice(0, -1),
                    }),
                });

                const data = await response.json();
                const reply = data.reply ?? 'Maaf, balasan belum tersedia saat ini.';
                this.messages.push({ role: 'assistant', content: reply });
            } catch {
                this.messages.push({
                    role: 'assistant',
                    content:
                        'Koneksi terputus. Coba lagi sebentar, atau hubungi tim kami lewat WhatsApp.',
                });
            } finally {
                this.typing = false;
                this.scrollToEnd();
            }
        },

        scrollToEnd() {
            this.$nextTick(() => {
                const el = this.$refs.scroll;
                if (el) {
                    el.scrollTop = el.scrollHeight;
                }
            });
        },

        linkify(text) {
            const escape = (value) =>
                value
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');

            let safe = escape(String(text ?? ''));
            safe = safe.replace(/\n/g, '<br />');
            safe = safe.replace(
                /(https?:\/\/[^\s<]+)/g,
                '<a href="$1" target="_blank" rel="noopener noreferrer" class="text-cta-deep underline underline-offset-2">$1</a>',
            );

            return safe;
        },
    }));

    Alpine.data('glossStorefront', (config = {}) => ({
        products: config.products ?? [],
        curatedProducts: config.curatedProducts ?? [],
        whatsapp: config.whatsapp ?? '',
        activeCategory: config.activeCategory ?? 'all',
        syncCategoryQuery: config.syncCategoryQuery ?? false,
        sizingActive: 'M',
        activeTab: 'ukuran',
        navOpen: false,
        navReturnFocus: null,
        headerScrolled: false,
        activeNavSection: config.activeNavSection ?? 'beranda',
        navClickLockUntil: 0,
        detailOpen: false,
        detailProduct: null,
        detailSize: 'M',
        detailImage: 0,
        detailTouchStartX: null,
        catalogFading: false,
        koleksiIndex: 0,
        koleksiAtStart: true,
        koleksiAtEnd: false,
        categoryOrder: config.categoryOrder ?? [],
        quizOpen: false,
        quizStep: 1,
        quizAnswers: {},
        quizPicking: null,
        quizAdvancing: false,

        formatIdr,
        quizCategoryVibe,
        sizeRows,
        quizMomentOptions: QUIZ_MOMENT_OPTIONS,

        get categories() {
            const counts = new Map();
            for (const product of this.products) {
                const slug = product.category_slug ?? 'lainnya';
                counts.set(slug, (counts.get(slug) ?? 0) + 1);
            }

            const tabs = [{ slug: 'all', name: 'Semua', count: this.products.length }];
            const seen = new Set();

            for (const product of this.products) {
                const slug = product.category_slug;
                if (!slug || seen.has(slug)) {
                    continue;
                }
                seen.add(slug);
                tabs.push({
                    slug,
                    name: product.category_name ?? slug,
                    count: counts.get(slug) ?? 0,
                });
            }

            return tabs;
        },

        get filteredProducts() {
            if (this.activeCategory === 'all') {
                return this.products;
            }

            return this.products.filter((p) => p.category_slug === this.activeCategory);
        },

        get detailImages() {
            return this.detailProduct?.images?.length ? this.detailProduct.images : [];
        },

        get detailWaUrl() {
            if (!this.detailProduct) {
                return '#';
            }
            return whatsappOrderUrl(this.whatsapp, this.detailProduct.name, this.detailSize);
        },

        guideMeta() {
            const map = {
                ukuran: {
                    topic: 'Panduan ukuran',
                    counter: '01 / 03',
                    caption: '01 / UKURAN PRESISI',
                },
                kit: {
                    topic: 'Isi kit',
                    counter: '02 / 03',
                    caption: '02 / 6 ITEM LENGKAP',
                },
                pasang: {
                    topic: 'Cara pasang',
                    counter: '03 / 03',
                    caption: '03 / 3 LANGKAH MUDAH',
                },
            };
            return map[this.activeTab] ?? map.ukuran;
        },

        setGuideTab(tab) {
            if (!['ukuran', 'kit', 'pasang'].includes(tab)) {
                return;
            }
            this.activeTab = tab;
            const hashSlug = tab === 'ukuran' ? 'ukuran' : `ukuran-${tab}`;
            if (window.location.pathname === '/' || window.location.pathname === '') {
                const next = `#${hashSlug}`;
                if (window.location.hash !== next) {
                    history.replaceState(null, '', next);
                }
            }
            this.$nextTick(() => {
                document.getElementById('ukuran')?.scrollIntoView({
                    behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                    block: 'start',
                });
            });
        },

        scrollToTop() {
            this.activeNavSection = 'beranda';
            this.navClickLockUntil = Date.now() + 700;
            if (window.location.hash) {
                history.replaceState(null, '', window.location.pathname + window.location.search);
            }
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
            });
        },

        onNavHomeClick(event) {
            if (window.location.pathname === '/' || window.location.pathname === '') {
                event.preventDefault();
                this.scrollToTop();
            }
        },

        onNavSectionClick(event, sectionId, guideTab = null) {
            this.activeNavSection = sectionId;
            this.navClickLockUntil = Date.now() + 750;

            if (guideTab) {
                this.onNavGuideLink(event, `#${guideTab === 'ukuran' ? 'ukuran' : `ukuran-${guideTab}`}`);
                return;
            }

            const target = document.getElementById(sectionId);
            if (!target) {
                return;
            }

            event.preventDefault();
            const nextHash = `#${sectionId}`;
            if (window.location.hash !== nextHash) {
                history.replaceState(null, '', nextHash);
            }
            target.scrollIntoView({
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                block: 'start',
            });
        },

        syncActiveNavSection() {
            if (this.syncCategoryQuery) {
                this.activeNavSection = 'katalog';
                return;
            }

            if (Date.now() < this.navClickLockUntil) {
                return;
            }

            const sectionIds = ['lokasi-studio', 'tanya-jawab', 'ukuran'];
            const triggerLine = Math.min(window.innerHeight * 0.36, 260);

            for (const id of sectionIds) {
                const el = document.getElementById(id);
                if (!el) {
                    continue;
                }
                const rect = el.getBoundingClientRect();
                if (rect.top <= triggerLine && rect.bottom > 120) {
                    this.activeNavSection = id;
                    return;
                }
            }

            if (
                window.innerHeight + window.scrollY >=
                document.documentElement.scrollHeight - 48
            ) {
                for (const id of sectionIds) {
                    if (document.getElementById(id)) {
                        this.activeNavSection = id;
                        return;
                    }
                }
            }

            this.activeNavSection = 'beranda';
        },

        onNavGuideLink(event, href) {
            const hash = String(href ?? '').split('#')[1] ?? '';
            const tabFromHash =
                hash === 'ukuran-kit' || hash === 'isi-kit'
                    ? 'kit'
                    : hash === 'ukuran-pasang'
                      ? 'pasang'
                      : hash === 'ukuran'
                        ? 'ukuran'
                        : null;
            if (!tabFromHash) {
                return;
            }
            this.activeNavSection = 'ukuran';
            this.navClickLockUntil = Date.now() + 750;
            if (String(href).startsWith('#')) {
                event.preventDefault();
                this.setGuideTab(tabFromHash);
            }
        },

        productImage(product) {
            return product?.images?.[0] ?? '';
        },

        discountLabel(product) {
            const percent = product?.discount_percent;
            if (!percent) {
                return null;
            }
            return `-${percent}%`;
        },

        get orderedQuizCategories() {
            const order = this.categoryOrder ?? [];
            const bySlug = new Map();

            for (const product of this.products) {
                const slug = product.category_slug;
                if (!slug || bySlug.has(slug)) {
                    continue;
                }
                bySlug.set(slug, {
                    slug,
                    name: product.category_name ?? slug,
                });
            }

            const ordered = [];
            for (const slug of order) {
                if (bySlug.has(slug)) {
                    ordered.push(bySlug.get(slug));
                }
            }

            for (const cat of bySlug.values()) {
                if (!ordered.some((row) => row.slug === cat.slug)) {
                    ordered.push(cat);
                }
            }

            return ordered;
        },

        get quizCategorySlugs() {
            return this.orderedQuizCategories.map((cat) => cat.slug);
        },

        get quizResult() {
            if (this.quizStep < 4) {
                return null;
            }

            const slugs = this.quizCategorySlugs;
            if (slugs.length === 0 || this.products.length === 0) {
                return null;
            }

            const scores = quizScoreCategories(this.quizAnswers, slugs);
            const { slug: winningSlug, scores: allScores } = quizWinningSlug(scores, slugs);
            const winningCategory = this.orderedQuizCategories.find((cat) => cat.slug === winningSlug);
            const persona = quizPersonaForCategory(winningSlug, winningCategory?.name);

            const inCategory = this.products.filter((p) => p.category_slug === winningSlug);
            const pool = inCategory.length > 0 ? inCategory : [...this.products];

            const ranked = [...pool].sort((a, b) => {
                const diff = quizProductScore(b, this.quizAnswers.finish) - quizProductScore(a, this.quizAnswers.finish);
                if (diff !== 0) {
                    return diff;
                }
                return String(a.name).localeCompare(String(b.name), 'id');
            });

            const primary = ranked[0] ?? null;
            const runners = ranked.slice(1, 3);

            return {
                winningSlug,
                winningCategory,
                persona,
                matchPercent: quizMatchPercent(allScores),
                primary,
                runners,
            };
        },

        get quizProgress() {
            if (this.quizStep >= 4) {
                return 100;
            }

            return Math.round((this.quizStep / 3) * 100);
        },

        get quizStepLabel() {
            if (this.quizStep >= 4) {
                return 'HASIL';
            }

            return `${String(this.quizStep).padStart(2, '0')} / 03`;
        },

        get quizResultWaUrl() {
            const result = this.quizResult;
            if (!result?.primary) {
                return '#';
            }

            return quizWhatsAppStyleUrl(this.whatsapp, result.persona.title, result.primary.name);
        },

        get koleksiIndicator() {
            const total = this.curatedProducts.length;
            if (total === 0) {
                return '00–00';
            }
            const current = Math.min(this.koleksiIndex + 1, total);
            return `${String(current).padStart(2, '0')}–${String(total).padStart(2, '0')}`;
        },

        scrollKoleksi(direction) {
            const track = this.$refs.koleksiTrack;
            if (!track) {
                return;
            }
            const slide = track.querySelector('.koleksi-rail__slide');
            const styles = window.getComputedStyle(track);
            const gap = parseFloat(styles.columnGap || styles.gap || '0') || 0;
            const step = (slide?.offsetWidth ?? track.clientWidth * 0.78) + gap;
            track.scrollBy({
                left: direction * step,
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
            });
        },

        syncKoleksiIndicator() {
            const track = this.$refs.koleksiTrack;
            if (!track || this.curatedProducts.length === 0) {
                this.koleksiIndex = 0;
                this.koleksiAtStart = true;
                this.koleksiAtEnd = true;
                return;
            }
            const slides = [...track.querySelectorAll('.koleksi-rail__slide')];
            const scrollLeft = track.scrollLeft;
            let idx = 0;
            let minDist = Infinity;
            for (let i = 0; i < slides.length; i += 1) {
                const dist = Math.abs(slides[i].offsetLeft - scrollLeft);
                if (dist < minDist) {
                    minDist = dist;
                    idx = i;
                }
            }
            this.koleksiIndex = idx;
            this.koleksiAtStart = scrollLeft <= 4;
            this.koleksiAtEnd = scrollLeft + track.clientWidth >= track.scrollWidth - 4;
        },

        jumpToCategory(slug) {
            if (slug !== 'all') {
                this.setCategory(slug);
            }
            const target = document.getElementById('katalog');
            if (target) {
                target.scrollIntoView({
                    behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                    block: 'start',
                });
            }
        },

        setCategory(slug) {
            if (slug === this.activeCategory) {
                return;
            }
            const apply = () => {
                this.activeCategory = slug;
                if (this.syncCategoryQuery) {
                    const url = new URL(window.location.href);
                    if (slug === 'all') {
                        url.searchParams.delete('kategori');
                    } else {
                        url.searchParams.set('kategori', slug);
                    }
                    window.history.replaceState({}, '', url);
                }
            };
            if (prefersReducedMotion()) {
                apply();
                return;
            }
            this.catalogFading = true;
            window.setTimeout(() => {
                apply();
                this.catalogFading = false;
            }, 140);
        },

        openNav() {
            if (this.navOpen) {
                return;
            }
            this.navReturnFocus = document.activeElement;
            this.navOpen = true;
            document.body.classList.add('overflow-hidden');
            this.$nextTick(() => this.$refs.navClose?.focus());
        },

        trapNavFocus(event) {
            if (!this.navOpen || event.key !== 'Tab') {
                return;
            }
            const panel = this.$el.querySelector('.nav-drawer');
            const focusable = panel
                ? [...panel.querySelectorAll('a[href], button:not([disabled])')].filter(
                      (el) => el.offsetParent !== null,
                  )
                : [];
            if (focusable.length === 0) {
                return;
            }
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        },

        closeNav() {
            if (!this.navOpen) {
                return;
            }
            this.navOpen = false;
            document.body.classList.remove('overflow-hidden');
            const target = this.navReturnFocus;
            this.navReturnFocus = null;
            if (target && typeof target.focus === 'function') {
                target.focus({ preventScroll: true });
            }
        },

        resetQuiz() {
            this.quizStep = 1;
            this.quizAnswers = {};
            this.quizPicking = null;
            this.quizAdvancing = false;
        },

        openQuiz() {
            this.resetQuiz();
            this.quizOpen = true;
            document.body.classList.add('overflow-hidden');
        },

        openQuizFromStripMoment(value) {
            if (this.quizAdvancing) {
                return;
            }
            this.resetQuiz();
            this.quizOpen = true;
            document.body.classList.add('overflow-hidden');
            this.quizAnswers = { moment: value };
            this.quizStep = 2;
        },

        closeQuiz() {
            this.quizOpen = false;
            this.resetQuiz();
            if (!this.detailOpen && !this.navOpen) {
                document.body.classList.remove('overflow-hidden');
            }
        },

        quizBack() {
            if (this.quizAdvancing || this.quizStep <= 1) {
                return;
            }
            this.quizStep -= 1;
            this.quizPicking = null;
        },

        pickQuizMoment(value) {
            this.commitQuizAnswer('moment', value);
        },

        pickQuizColor(slug) {
            this.commitQuizAnswer('colorCategory', slug);
        },

        pickQuizFinish(value) {
            this.commitQuizAnswer('finish', value);
        },

        commitQuizAnswer(field, value) {
            if (this.quizAdvancing || this.quizStep > 3) {
                return;
            }

            this.quizPicking = value;
            this.quizAnswers = { ...this.quizAnswers, [field]: value };
            this.quizAdvancing = true;

            const delay = prefersReducedMotion() ? 0 : 260;
            window.setTimeout(() => {
                if (this.quizStep >= 3) {
                    this.quizStep = 4;
                } else {
                    this.quizStep += 1;
                }
                this.quizPicking = null;
                this.quizAdvancing = false;
            }, delay);
        },

        retryQuiz() {
            this.resetQuiz();
        },

        openDetailFromQuiz(product) {
            this.quizOpen = false;
            this.resetQuiz();
            this.openDetail(product);
        },

        openDetail(product) {
            this.detailProduct = product;
            this.detailSize = 'M';
            this.detailImage = 0;
            this.detailOpen = true;
            Alpine.store('glossUi').productDetailOpen = true;
            document.body.classList.add('overflow-hidden');
        },

        closeDetail() {
            this.detailOpen = false;
            this.detailProduct = null;
            Alpine.store('glossUi').productDetailOpen = false;
            if (!this.quizOpen && !this.navOpen) {
                document.body.classList.remove('overflow-hidden');
            }
        },

        selectDetailImage(index) {
            if (index >= 0 && index < this.detailImages.length) {
                this.detailImage = index;
            }
        },

        nextImage() {
            if (this.detailImages.length < 2) {
                return;
            }
            this.detailImage = (this.detailImage + 1) % this.detailImages.length;
        },

        prevImage() {
            if (this.detailImages.length < 2) {
                return;
            }
            this.detailImage = (this.detailImage - 1 + this.detailImages.length) % this.detailImages.length;
        },

        onDetailTouchStart(event) {
            this.detailTouchStartX = event.changedTouches?.[0]?.clientX ?? null;
        },

        onDetailTouchEnd(event) {
            if (this.detailTouchStartX === null) {
                return;
            }
            const endX = event.changedTouches?.[0]?.clientX ?? this.detailTouchStartX;
            const delta = endX - this.detailTouchStartX;
            this.detailTouchStartX = null;
            if (Math.abs(delta) < 40) {
                return;
            }
            if (delta < 0) {
                this.nextImage();
            } else {
                this.prevImage();
            }
        },

        init() {
            bindRevealObserver(this.$root);
            this.$nextTick(() => this.syncKoleksiIndicator());

            const initialTab = guideTabFromHash();
            if (initialTab) {
                this.activeTab = initialTab;
                this.activeNavSection = 'ukuran';
                this.navClickLockUntil = Date.now() + 750;
                this.$nextTick(() => {
                    if (!window.location.hash) {
                        return;
                    }
                    document.getElementById('ukuran')?.scrollIntoView({
                        behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                        block: 'start',
                    });
                });
            } else if (!this.syncCategoryQuery) {
                const rawHash = window.location.hash.replace(/^#/, '');
                if (rawHash === 'tanya-jawab' || rawHash === 'lokasi-studio') {
                    this.activeNavSection = rawHash;
                    this.navClickLockUntil = Date.now() + 750;
                } else {
                    this.syncActiveNavSection();
                }
            }

            if (!this.syncCategoryQuery) {
                let scrollTicking = false;
                const onScrollOrResize = () => {
                    if (scrollTicking) {
                        return;
                    }
                    scrollTicking = true;
                    window.requestAnimationFrame(() => {
                        scrollTicking = false;
                        this.syncActiveNavSection();
                    });
                };
                window.addEventListener('scroll', onScrollOrResize, { passive: true });
                window.addEventListener('resize', onScrollOrResize, { passive: true });
            }

            window.addEventListener('hashchange', () => {
                const tab = guideTabFromHash();
                if (tab) {
                    this.activeTab = tab;
                    this.activeNavSection = 'ukuran';
                    return;
                }
                const rawHash = window.location.hash.replace(/^#/, '');
                if (rawHash === 'tanya-jawab' || rawHash === 'lokasi-studio') {
                    this.activeNavSection = rawHash;
                }
            });

            window.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') {
                    return;
                }
                if (this.quizOpen) {
                    this.closeQuiz();
                } else if (this.detailOpen) {
                    this.closeDetail();
                } else if (this.navOpen) {
                    this.closeNav();
                }
            });
        },
    }));
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => bindRevealObserver(document), { once: true });
} else {
    bindRevealObserver(document);
}

window.Alpine = Alpine;
Alpine.start();
