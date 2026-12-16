import Alpine from 'alpinejs';

export const NAIL_SIZES = {
    XS: { thumb: 14, index: 10, middle: 11, ring: 10, pinky: 7 },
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

function fingerScale(sizeKey, fingerKey) {
    const sizeRow = NAIL_SIZES[sizeKey];
    const baseRow = NAIL_SIZES.M;
    if (!sizeRow || !baseRow) {
        return 1;
    }

    return sizeRow[fingerKey] / baseRow[fingerKey];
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

function bindHeaderScroll() {
    const header = document.querySelector('[data-store-header]');
    if (!header) {
        return;
    }

    const onScroll = () => {
        header.classList.toggle('glass-header-scrolled', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

document.addEventListener('alpine:init', () => {
    Alpine.store('glossUi', {
        productDetailOpen: false,
    });

    Alpine.data('glossChatbot', (config = {}) => ({
        chatUrl: config.chatUrl ?? '/chat',
        brand: config.brand ?? 'Gloss Nails',
        open: false,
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
        whatsapp: config.whatsapp ?? '',
        heroFeatured: config.heroFeatured ?? [],
        activeCategory: 'all',
        sizingActive: 'M',
        heroPreviewSlug: config.heroFeatured?.[0]?.slug ?? null,
        detailOpen: false,
        detailProduct: null,
        detailSize: 'M',
        detailImage: 0,
        detailTouchStartX: null,
        catalogFading: false,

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

        get heroPreviewProduct() {
            if (!this.heroPreviewSlug) {
                return this.products[0] ?? null;
            }
            return this.products.find((p) => p.slug === this.heroPreviewSlug) ?? this.products[0] ?? null;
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

        sizingFingers() {
            return FINGER_META.map((finger) => ({
                ...finger,
                mm: NAIL_SIZES[this.sizingActive][finger.key],
                scale: fingerScale(this.sizingActive, finger.key),
            }));
        },

        detailFingerScale(fingerKey) {
            return fingerScale(this.detailSize, fingerKey);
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
            if (prefersReducedMotion()) {
                this.activeCategory = slug;
                return;
            }
            this.catalogFading = true;
            window.setTimeout(() => {
                this.activeCategory = slug;
                this.catalogFading = false;
            }, 140);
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
            bindHeaderScroll();

            window.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && this.detailOpen) {
                    this.closeDetail();
                }
            });
        },
    }));
});

window.Alpine = Alpine;
Alpine.start();
