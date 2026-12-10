import Alpine from 'alpinejs';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import './stackingScroll';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
const prefersReducedMotion = () => reducedMotionQuery.matches;

/* --------------------------------------------------------------------------
 | Global preferences: theme + language
 | Persisted in localStorage and shared through an Alpine store so every
 | navbar and page control stays in sync in real time.
 | ----------------------------------------------------------------------- */

const translations = {
    id: {
        nav: {
            home: 'Beranda',
            about: 'Tentang',
            shop: 'Belanja',
            why: 'Keunggulan',
            reviews: 'Ulasan',
            offers: 'Promo',
            faq: 'FAQ',
            locations: 'Lokasi',
            contact: 'Hubungi Kami',
            catalog: 'Lihat Katalog',
            dashboard: 'Dashboard',
            login: 'Masuk',
            logout: 'Keluar',
        },
        ui: {
            language: 'Bahasa',
            theme: 'Tema',
            light: 'Terang',
            dark: 'Gelap',
            lightMode: 'Aktifkan mode terang',
            darkMode: 'Aktifkan mode gelap',
            search: 'Cari produk',
            cart: 'Buka Keranjang Belanja',
            menu: 'Buka menu navigasi',
            closeMenu: 'Tutup menu navigasi',
            backHome: 'Kembali ke Beranda',
            openSite: 'Lihat Situs',
            mainNav: 'Navigasi utama',
            mobileNav: 'Navigasi seluler',
        },
    },
    en: {
        nav: {
            home: 'Home',
            about: 'About',
            shop: 'Shop',
            why: 'Why Us',
            reviews: 'Reviews',
            offers: 'Offers',
            faq: 'FAQ',
            locations: 'Locations',
            contact: 'Contact Us',
            catalog: 'View Catalog',
            dashboard: 'Dashboard',
            login: 'Sign In',
            logout: 'Log Out',
        },
        ui: {
            language: 'Language',
            theme: 'Theme',
            light: 'Light',
            dark: 'Dark',
            lightMode: 'Switch to light mode',
            darkMode: 'Switch to dark mode',
            search: 'Search products',
            cart: 'Open shopping cart',
            menu: 'Open navigation menu',
            closeMenu: 'Close navigation menu',
            backHome: 'Back to Home',
            openSite: 'View Site',
            mainNav: 'Main navigation',
            mobileNav: 'Mobile navigation',
        },
    },
};

const currentTheme = () => (document.documentElement.classList.contains('dark') ? 'dark' : 'light');
const currentLanguage = () => (window.localStorage.getItem('yudindo_lang') === 'en' ? 'en' : 'id');

const broadcastPreferences = (theme, lang) => {
    window.dispatchEvent(new CustomEvent('yudindo:prefs-changed', {
        detail: { theme, lang },
    }));
};

const applyTheme = (theme) => {
    const next = theme === 'dark' ? 'dark' : 'light';

    document.documentElement.classList.toggle('dark', next === 'dark');

    try {
        window.localStorage.setItem('yudindo_theme', next);
    } catch {
        // Ignore storage errors in restricted contexts.
    }

    broadcastPreferences(next, currentLanguage());

    return next;
};

const applyLanguage = (lang) => {
    const next = lang === 'en' ? 'en' : 'id';

    document.documentElement.setAttribute('lang', next);

    try {
        window.localStorage.setItem('yudindo_lang', next);
    } catch {
        // Ignore storage errors in restricted contexts.
    }

    broadcastPreferences(currentTheme(), next);

    return next;
};

const translate = (key) => {
    const dictionary = translations[currentLanguage()] ?? translations.id;

    return key
        .split('.')
        .reduce((value, part) => (value && typeof value === 'object' ? value[part] : undefined), dictionary) ?? key;
};

window.yudindoPrefs = {
    theme: currentTheme,
    lang: currentLanguage,
    setTheme: applyTheme,
    setLang: applyLanguage,
    toggleTheme: () => applyTheme(currentTheme() === 'dark' ? 'light' : 'dark'),
    translate,
};

const navbarOffset = () => {
    const bar = document.querySelector('header .container-editorial');

    return (bar?.getBoundingClientRect().height ?? 72) + 12;
};

let lenis = null;

if (!prefersReducedMotion()) {
    lenis = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
    });

    const raf = (time) => {
        lenis?.raf(time);
        window.requestAnimationFrame(raf);
    };

    window.requestAnimationFrame(raf);
}

window.lenis = lenis;

reducedMotionQuery.addEventListener?.('change', (event) => {
    if (! event.matches || ! lenis) {
        return;
    }

    lenis.destroy();
    lenis = null;
    window.lenis = null;
});

const scrollToTarget = (target, options = {}) => {
    const element = typeof target === 'string' ? document.querySelector(target) : target;

    if (! element) {
        return;
    }

    const offset = options.offset ?? -navbarOffset();

    if (lenis) {
        lenis.scrollTo(element, {
            offset,
            duration: options.duration ?? 1.15,
        });

        return;
    }

    const top = element.getBoundingClientRect().top + window.scrollY + offset;

    window.scrollTo({
        top,
        behavior: prefersReducedMotion() ? 'auto' : 'smooth',
    });
};

window.yudindoScrollTo = scrollToTarget;

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');

    if (! link) {
        return;
    }

    const href = link.getAttribute('href');

    if (! href || ! href.startsWith('#') || href === '#') {
        return;
    }

    let target = null;

    try {
        target = document.querySelector(href);
    } catch {
        return;
    }

    if (! target) {
        return;
    }

    event.preventDefault();
    scrollToTarget(target);

    if (href === '#main') {
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
    }

    window.history.pushState(null, '', href);
});

const progressBar = document.getElementById('scroll-progress');

const updateScrollProgress = () => {
    if (! progressBar) {
        return;
    }

    const max = document.documentElement.scrollHeight - window.innerHeight;
    const ratio = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;

    progressBar.style.transform = `scaleX(${ratio.toFixed(4)})`;
    progressBar.setAttribute('aria-valuenow', Math.round(ratio * 100).toString());
};

window.addEventListener('scroll', updateScrollProgress, { passive: true });
window.addEventListener('resize', updateScrollProgress);
updateScrollProgress();

lenis?.on('scroll', updateScrollProgress);

const parallaxItems = new Set();
let parallaxFrame = 0;

const paintParallax = () => {
    parallaxFrame = 0;
    const viewport = window.innerHeight;

    parallaxItems.forEach((item) => {
        const rect = item.root.getBoundingClientRect();

        if (rect.bottom < -viewport * 0.25 || rect.top > viewport * 1.25) {
            return;
        }

        const progress = Math.min(1, Math.max(0, (viewport - rect.top) / (viewport + rect.height)));
        const offset = (0.5 - progress) * item.range;

        item.root.style.setProperty('--parallax-y', `${offset.toFixed(2)}px`);
    });
};

const requestParallax = () => {
    if (! parallaxFrame) {
        parallaxFrame = window.requestAnimationFrame(paintParallax);
    }
};

window.addEventListener('scroll', requestParallax, { passive: true });
window.addEventListener('resize', requestParallax);

Alpine.data('heroSearch', (prompts = []) => ({
    query: '',
    promptIndex: 0,

    get placeholder() {
        return prompts[this.promptIndex % prompts.length] ?? 'Cari perangkat elektronik';
    },

    init() {
        if (prompts.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        window.setInterval(() => {
            this.promptIndex = (this.promptIndex + 1) % prompts.length;
        }, 2600);
    },

    submit(mode) {
        const query = this.query.trim();

        if (mode === 'ai') {
            window.dispatchEvent(new CustomEvent('advisor:ask', {
                detail: {
                    message: query || 'Rekomendasikan perangkat elektronik untuk rumah dan kerja saya.',
                },
            }));

            return;
        }

        window.dispatchEvent(new CustomEvent('catalog:search', { detail: { query } }));
        window.yudindoScrollTo?.('#produk');
    },
}));

Alpine.data('productCatalog', (products = [], reviews = []) => ({
    products,
    reviews,
    reviewForm: { customer: '', rating: 5, comment: '' },
    reviewSubmitting: false,
    reviewError: '',
    activeCategory: 'all',
    query: '',
    selected: null,
    selectedVariantIndex: 0,
    withInstallation: false,
    cart: [],
    wishlistIds: [],
    addedProductSku: null,
    addedTimer: null,
    cartDrawerOpen: false,
    cartToast: '',
    toastTimer: null,
    lastActiveElement: null,

    init() {
        try {
            const saved = JSON.parse(window.localStorage.getItem('yudindo_cart') || '[]');
            if (Array.isArray(saved)) {
                this.cart = saved;
            }
        } catch {
            this.cart = [];
        }

        try {
            const savedWishlist = JSON.parse(window.localStorage.getItem('yudindo_wishlist') || '[]');
            if (Array.isArray(savedWishlist)) {
                this.wishlistIds = savedWishlist;
            }
        } catch {
            this.wishlistIds = [];
        }

        window.dispatchEvent(new CustomEvent('shop:cart-updated', {
            detail: { count: this.totalCartItems },
        }));

        this.$watch('cart', (value) => {
            try {
                window.localStorage.setItem('yudindo_cart', JSON.stringify(value));
            } catch {
                // Ignore storage errors in restricted contexts.
            }

            window.dispatchEvent(new CustomEvent('shop:cart-updated', {
                detail: { count: this.totalCartItems },
            }));
        }, { deep: true });
    },

    get totalCartItems() {
        return this.cart.reduce((sum, item) => sum + item.qty, 0);
    },

    get totalCartPrice() {
        return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    },

    get categories() {
        const categories = new Map();

        this.products.forEach((product) => {
            categories.set(product.category, product.category_label);
        });

        return [
            { value: 'all', label: 'Semua' },
            ...Array.from(categories, ([value, label]) => ({ value, label })),
        ];
    },

    get filteredProducts() {
        const query = this.query.trim().toLowerCase();

        return this.products.filter((product) => {
            const matchesCategory = this.activeCategory === 'all' || product.category === this.activeCategory;
            const haystack = [product.name, product.brand, product.category_label, product.description]
                .join(' ')
                .toLowerCase();

            return matchesCategory && (query === '' || haystack.includes(query));
        });
    },

    applyHeroSearch(query) {
        this.query = query ?? '';
        this.activeCategory = 'all';
    },

    open(product) {
        this.lastActiveElement = document.activeElement;
        this.selected = product;
        this.selectedVariantIndex = product.default_variant_index ?? 0;
        this.withInstallation = false;
        document.documentElement.classList.add('overflow-hidden');
        window.lenis?.stop();
    },

    get activeDetailVariant() {
        const variants = Array.isArray(this.selected?.variants) ? this.selected.variants : [];
        return variants[this.selectedVariantIndex] ?? null;
    },

    get detailPrice() {
        return this.activeDetailVariant?.price ?? this.selected?.price ?? 0;
    },

    get detailOriginalPrice() {
        return this.activeDetailVariant?.original_price ?? this.selected?.original_price ?? null;
    },

    close() {
        this.selected = null;
        this.reviewError = '';
        document.documentElement.classList.remove('overflow-hidden');
        window.lenis?.start();

        this.$nextTick(() => this.lastActiveElement?.focus?.());
    },

    get selectedProductReviews() {
        if (! this.selected) {
            return [];
        }

        return this.reviews.filter(
            (rev) => String(rev.product || '').toLowerCase() === String(this.selected.name || '').toLowerCase()
        );
    },

    async submitProductReview() {
        if (! this.selected || this.reviewSubmitting) {
            return;
        }

        const customer = this.reviewForm.customer.trim();
        const comment = this.reviewForm.comment.trim();

        if (customer.length < 2 || comment.length < 3) {
            this.reviewError = 'Mohon isi nama (min. 2 huruf) dan komentar (min. 3 huruf).';
            return;
        }

        this.reviewSubmitting = true;
        this.reviewError = '';

        try {
            const response = await fetch('/reviews', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    product_id: this.selected.id ?? null,
                    product: this.selected.name,
                    customer,
                    rating: Number(this.reviewForm.rating) || 5,
                    comment,
                }),
            });

            if (! response.ok) {
                const err = await response.json().catch(() => ({}));
                this.reviewError = err.message || 'Gagal mengirim komentar. Coba lagi.';
                return;
            }

            const data = await response.json();
            if (data.review) {
                this.reviews.unshift(data.review);
            }
            this.reviewForm = { customer: '', rating: 5, comment: '' };
            this.cartToast = 'Komentar berhasil dikirim & tercatat di admin';
            window.clearTimeout(this.toastTimer);
            this.toastTimer = window.setTimeout(() => {
                this.cartToast = '';
            }, 2400);
        } catch {
            this.reviewError = 'Koneksi bermasalah. Silakan coba beberapa saat lagi.';
        } finally {
            this.reviewSubmitting = false;
        }
    },

    isWishlisted(id) {
        return this.wishlistIds.includes(id);
    },

    toggleWishlist(id) {
        if (this.isWishlisted(id)) {
            this.wishlistIds = this.wishlistIds.filter((item) => item !== id);
            this.cartToast = 'Dihapus dari wishlist';
        } else {
            this.wishlistIds.push(id);
            this.cartToast = 'Disimpan ke wishlist';
        }

        try {
            window.localStorage.setItem('yudindo_wishlist', JSON.stringify(this.wishlistIds));
        } catch {
            // Ignore storage errors in restricted contexts.
        }

        window.clearTimeout(this.toastTimer);
        this.toastTimer = window.setTimeout(() => {
            this.cartToast = '';
        }, 2200);
    },

    addToCart(product, closeModal = true, variant = null) {
        if (! product) {
            return;
        }

        const variantLabel = variant?.label ?? null;
        const unitPrice = variant?.price ?? product.price;
        const itemName = variantLabel ? `${product.name} (${variantLabel})` : product.name;

        const existing = this.cart.find(
            (item) => item.sku === product.sku
                && item.withInstallation === this.withInstallation
                && (item.variant ?? null) === variantLabel
        );

        if (existing) {
            existing.qty += 1;
        } else {
            this.cart.push({
                id: product.id,
                sku: product.sku,
                name: itemName,
                variant: variantLabel,
                price: unitPrice,
                withInstallation: this.withInstallation,
                qty: 1,
            });
        }

        this.addedProductSku = product.sku;
        window.clearTimeout(this.addedTimer);
        this.addedTimer = window.setTimeout(() => {
            this.addedProductSku = null;
        }, 900);

        this.cartToast = `${product.name} ditambahkan ke keranjang`;
        window.clearTimeout(this.toastTimer);
        this.toastTimer = window.setTimeout(() => {
            this.cartToast = '';
        }, 2200);

        if (closeModal) {
            this.close();
        }
    },

    updateCartQty(index, delta) {
        const item = this.cart[index];
        if (! item) {
            return;
        }

        item.qty += delta;
        if (item.qty <= 0) {
            this.cart.splice(index, 1);
        }
    },

    clearCart() {
        this.cart = [];
    },

    directWhatsappUrl(product, whatsapp = '6282115668611') {
        if (! product) {
            return '#';
        }

        const variant = this.selected && this.selected.sku === product.sku ? this.activeDetailVariant : null;
        const unitPrice = variant?.price ?? product.price;
        const variantText = variant?.label ? ` (${variant.label})` : '';
        const installText = this.withInstallation ? ' + sekalian jasa instalasi rapi' : '';
        const text = `Halo Yudindo Elektrik (Pedungan, Denpasar Selatan), saya ingin memesan ${product.name}${variantText} (${this.formatPrice(unitPrice)})${installText}. Apakah unit tersedia?`;
        return `https://wa.me/${whatsapp}?text=${encodeURIComponent(text)}`;
    },

    checkoutWhatsappUrl(whatsapp = '6282115668611') {
        const lines = this.cart.map((item, idx) => {
            const install = item.withInstallation ? ' [+ Jasa Instalasi Rapi]' : '';
            return `${idx + 1}. ${item.name} x${item.qty} (${this.formatPrice(item.price * item.qty)})${install}`;
        });

        const text = `Halo Yudindo Elektrik (Jl. Pulau Belitung, Pedungan, Denpasar Selatan), saya ingin memesan:\n${lines.join('\n')}\nEstimasi Total: ${this.formatPrice(this.totalCartPrice)}`;
        return `https://wa.me/${whatsapp}?text=${encodeURIComponent(text)}`;
    },

    submitWhatsappOrder(items, total, source = 'home_checkout') {
        if (! Array.isArray(items) || items.length === 0) {
            return;
        }

        fetch('/checkout/whatsapp', {
            method: 'POST',
            keepalive: true,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                items,
                total: Math.max(0, Math.round(Number(total) || 0)),
                customer: 'Pelanggan WhatsApp',
                source,
            }),
        }).catch(() => {
            // Do not block the WhatsApp redirect if network fails.
        });
    },

    recordWhatsappCheckout() {
        if (this.cart.length === 0) {
            return;
        }

        const items = this.cart.map((item) => ({
            name: item.name,
            sku: item.sku ?? null,
            price: Math.round(Number(item.price) || 0),
            qty: Math.max(1, Number(item.qty) || 1),
            withInstallation: Boolean(item.withInstallation),
        }));

        this.submitWhatsappOrder(items, this.totalCartPrice, 'home_cart');
        this.cartToast = 'Pesanan dicatat untuk ACC admin & membuka WhatsApp';
        window.clearTimeout(this.toastTimer);
        this.toastTimer = window.setTimeout(() => {
            this.cartToast = '';
        }, 2400);
    },

    recordDirectWhatsappOrder(product) {
        if (! product) {
            return;
        }

        const variant = this.selected && this.selected.sku === product.sku ? this.activeDetailVariant : null;
        const unitPrice = Math.round(Number(variant?.price ?? product.price) || 0);
        const itemName = variant?.label ? `${product.name} (${variant.label})` : product.name;

        this.submitWhatsappOrder([{
            name: itemName,
            sku: product.sku ?? null,
            price: unitPrice,
            qty: 1,
            withInstallation: Boolean(this.withInstallation),
        }], unitPrice, 'home_direct');
        this.cartToast = 'Pesanan dicatat untuk ACC admin & membuka WhatsApp';
        window.clearTimeout(this.toastTimer);
        this.toastTimer = window.setTimeout(() => {
            this.cartToast = '';
        }, 2400);
    },

    askAiToNegotiate(product) {
        this.askProduct(product);
    },

    askProduct(product) {
        if (! product) {
            return;
        }

        const message = `Saya tertarik dengan ${product.name} (${product.sku}) seharga ${this.formatPrice(product.price)}. Bisa jelaskan spesifikasi dan kecocokannya untuk kebutuhan saya?`;

        this.close();

        window.dispatchEvent(new CustomEvent('advisor:ask', {
            detail: { message },
        }));
    },

    formatPrice(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(value);
    },

    stockLabel(status) {
        return {
            in_stock: 'Tersedia',
            low_stock: 'Stok terbatas',
            preorder: 'Pre-order',
        }[status] ?? 'Hubungi kami';
    },
}));

Alpine.data('advisorChat', () => ({
    open: false,
    message: '',
    loading: false,
    suggestionDragging: false,
    suggestionMoved: false,
    suggestionStartX: 0,
    suggestionScrollLeft: 0,
    suggestions: [
        'Rekomendasi kipas angin hemat listrik untuk kamar',
        'Rekomendasi produk elektronik berkualitas & hemat daya?',
        'Berapa lama proses pemesanan & pengiriman?',
        'Bagaimana ketentuan garansi resmi & instalasi?',
        'Dimana alamat toko dan jam buka Yudindo Elektrik?',
    ],
    messages: [
        {
            role: 'assistant',
            text: 'Halo! Selamat datang di Yudindo Elektrik. Saya Yudindo AI Advisor. Tanyakan seputar rekomendasi barang elektronik, lama pemesanan, garansi resmi, atau lokasi toko kami.',
            products: [],
        },
    ],

    get canSend() {
        return this.message.trim().length > 0 && !this.loading;
    },

    get isTyping() {
        return this.loading;
    },

    toggle() {
        this.open = !this.open;

        if (this.open) {
            this.$nextTick(() => this.scrollToLatest());
        }
    },

    askFromHero(message) {
        this.open = true;
        this.message = message;
        this.$nextTick(() => this.send());
    },

    askSuggestion(question) {
        if (this.loading) {
            return;
        }

        this.message = question;
        this.send();
    },

    sendMessage(text) {
        this.askSuggestion(text);
    },

    handleSuggestionClick(text) {
        if (this.suggestionMoved) {
            this.suggestionMoved = false;
            return;
        }

        this.sendMessage(text);
    },

    startSuggestionDrag(event) {
        const track = this.$refs.suggestionTrack;

        if (!track) {
            return;
        }

        this.suggestionDragging = true;
        this.suggestionMoved = false;
        this.suggestionStartX = event.pageX;
        this.suggestionScrollLeft = track.scrollLeft;
    },

    moveSuggestionDrag(event) {
        if (!this.suggestionDragging) {
            return;
        }

        const track = this.$refs.suggestionTrack;

        if (!track) {
            return;
        }

        const deltaX = event.pageX - this.suggestionStartX;

        if (Math.abs(deltaX) > 4) {
            this.suggestionMoved = true;
            track.scrollLeft = this.suggestionScrollLeft - deltaX;
        }
    },

    endSuggestionDrag() {
        this.suggestionDragging = false;
    },

    wheelSuggestions(event) {
        const track = this.$refs.suggestionTrack;

        if (!track) {
            return;
        }

        track.scrollLeft += Math.abs(event.deltaY) > Math.abs(event.deltaX) ? event.deltaY : event.deltaX;
    },

    scrollSuggestions(direction) {
        const track = this.$refs.suggestionTrack;

        if (!track) {
            return;
        }

        track.scrollBy({
            left: direction * 180,
            behavior: 'smooth',
        });
    },

    formatPrice(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(value);
    },

    async send() {
        if (!this.canSend) {
            return;
        }

        const message = this.message.trim();
        const history = this.messages
            .slice(1)
            .slice(-8)
            .map((entry) => ({
                role: entry.role,
                text: entry.text,
            }));

        this.messages.push({ role: 'user', text: message, products: [] });
        this.message = '';
        this.loading = true;
        this.$nextTick(() => this.scrollToLatest());

        try {
            const response = await fetch('/advisor/chat', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ message, history }),
            });

            if (!response.ok) {
                throw new Error('Advisor request failed');
            }

            const data = await response.json();
            this.messages.push({
                role: 'assistant',
                text: data.answer,
                products: data.products ?? [],
            });
        } catch {
            this.messages.push({
                role: 'assistant',
                text: 'Koneksi ke advisor sedang sibuk. Silakan coba lagi atau hubungi tim Yudindo Elektrik melalui WhatsApp.',
                products: [],
            });
        } finally {
            this.loading = false;
            this.$nextTick(() => this.scrollToLatest());
        }
    },

    scrollToLatest() {
        const container = this.$refs.messages;

        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    },
}));

Alpine.data('scrollReveal', () => ({
    observer: null,
    mutation: null,
    reduce: false,
    handleScroll: null,

    init() {
        this.reduce = prefersReducedMotion();

        if (this.reduce) {
            this.$el.querySelectorAll('[data-reveal], [data-reveal-mask]').forEach((element) => {
                element.classList.add('is-revealed');
            });

            return;
        }

        this.observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (! entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-revealed');
                this.observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.14,
            rootMargin: '0px 0px -8% 0px',
        });

        this.observeTargets();

        this.mutation = new MutationObserver(() => this.observeTargets());
        this.mutation.observe(this.$el, { childList: true, subtree: true });

        // Elemen di dasar halaman tidak pernah masuk viewport penuh, jadi
        // paksa reveal saat pengguna mencapai ujung dokumen.
        this.handleScroll = () => this.revealRemainingAtPageEnd();
        window.addEventListener('scroll', this.handleScroll, { passive: true });
        window.lenis?.on?.('scroll', this.handleScroll);
        this.handleScroll();
    },

    revealRemainingAtPageEnd() {
        const atPageEnd = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 8;

        if (! atPageEnd) {
            return;
        }

        this.$el.querySelectorAll('[data-reveal], [data-reveal-mask]').forEach((element) => {
            if (element.classList.contains('is-revealed')) {
                return;
            }

            element.classList.add('is-revealed');
            this.observer?.unobserve(element);
        });
    },

    observeTargets() {
        const groups = this.$el.matches('[data-reveal-group]')
            ? [this.$el, ...this.$el.querySelectorAll('[data-reveal-group]')]
            : [...this.$el.querySelectorAll('[data-reveal-group]')];

        groups.forEach((group) => {
            group.querySelectorAll('[data-reveal]').forEach((element, index) => {
                if (! element.style.getPropertyValue('--reveal-delay')) {
                    element.style.setProperty('--reveal-delay', `${index * 90}ms`);
                }
            });
        });

        this.$el.querySelectorAll('[data-reveal], [data-reveal-mask]').forEach((element) => {
            if (! element.classList.contains('is-revealed')) {
                this.observer?.observe(element);
            }
        });
    },

    destroy() {
        this.observer?.disconnect();
        this.mutation?.disconnect();

        if (this.handleScroll) {
            window.removeEventListener('scroll', this.handleScroll);
            window.lenis?.off?.('scroll', this.handleScroll);
        }
    },
}));

Alpine.data('scrollParallax', () => ({
    observer: null,
    item: null,
    image: null,
    reduce: false,

    init() {
        this.image = this.$el.querySelector('[data-parallax-image]');

        if (! this.image) {
            return;
        }

        this.reduce = prefersReducedMotion();

        if (this.reduce) {
            this.image.classList.add('is-parallax-ready');

            return;
        }

        this.$el.dataset.parallaxRoot = '';
        this.item = {
            root: this.$el,
            range: Number(this.$el.dataset.parallaxRange ?? 24),
        };

        parallaxItems.add(this.item);

        this.observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (! entry.isIntersecting) {
                    return;
                }

                this.image.classList.add('is-parallax-ready');
                this.observer.disconnect();
            });
        }, { threshold: 0.16 });

        this.observer.observe(this.$el);
        requestParallax();
    },

    destroy() {
        this.observer?.disconnect();

        if (this.item) {
            parallaxItems.delete(this.item);
        }
    },
}));

Alpine.store('prefs', {
    theme: currentTheme(),
    lang: currentLanguage(),

    init() {
        window.addEventListener('yudindo:prefs-changed', (event) => {
            this.theme = event.detail?.theme ?? this.theme;
            this.lang = event.detail?.lang ?? this.lang;
        });
    },

    t(key) {
        const dictionary = translations[this.lang] ?? translations.id;

        return key
            .split('.')
            .reduce((value, part) => (value && typeof value === 'object' ? value[part] : undefined), dictionary) ?? key;
    },

    setLang(lang) {
        this.lang = applyLanguage(lang);
    },

    setTheme(theme) {
        this.theme = applyTheme(theme);
    },

    toggleTheme() {
        this.theme = applyTheme(this.theme === 'dark' ? 'light' : 'dark');
    },
});

window.Alpine = Alpine;

Alpine.start();
