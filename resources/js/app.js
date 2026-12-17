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

function bindRevealObserver(root) {
    if (prefersReducedMotion()) {
        root.querySelectorAll('.reveal-section').forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            }
        },
        { rootMargin: '-8% 0px -6% 0px', threshold: 0.12 },
    );

    root.querySelectorAll('.reveal-section').forEach((el) => observer.observe(el));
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
        detailOpen: false,
        detailProduct: null,
        detailSize: 'M',
        detailImage: 0,
        detailTouchStartX: null,
        catalogFading: false,
        koleksiIndex: 0,
        koleksiAtStart: true,
        koleksiAtEnd: false,

        formatIdr,
        sizeRows,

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
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
            });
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
            document.body.classList.remove('overflow-hidden');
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
                this.$nextTick(() => {
                    if (!window.location.hash) {
                        return;
                    }
                    document.getElementById('ukuran')?.scrollIntoView({
                        behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                        block: 'start',
                    });
                });
            }
            window.addEventListener('hashchange', () => {
                const tab = guideTabFromHash();
                if (tab) {
                    this.activeTab = tab;
                }
            });

            window.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') {
                    return;
                }
                if (this.detailOpen) {
                    this.closeDetail();
                } else if (this.navOpen) {
                    this.closeNav();
                }
            });
        },
    }));
});

window.Alpine = Alpine;
Alpine.start();
