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
