import Alpine from 'alpinejs';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import './stackingScroll';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
const prefersReducedMotion = () => reducedMotionQuery.matches;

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
    const percentage = max > 0 ? Math.min(100, Math.max(0, (window.scrollY / max) * 100)) : 0;

    progressBar.style.width = `${percentage.toFixed(2)}%`;
    progressBar.setAttribute('aria-valuenow', Math.round(percentage).toString());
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

Alpine.data('productCatalog', (products = []) => ({
    products,
    activeCategory: 'all',
    query: '',
    selected: null,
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
        this.withInstallation = false;
        document.documentElement.classList.add('overflow-hidden');
        window.lenis?.stop();
    },

    close() {
        this.selected = null;
        document.documentElement.classList.remove('overflow-hidden');
        window.lenis?.start();

        this.$nextTick(() => this.lastActiveElement?.focus?.());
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

    directWhatsappUrl(product, whatsapp = '6281234567890') {
        if (! product) {
            return '#';
        }

        const installText = this.withInstallation ? ' + sekalian jasa instalasi rapi' : '';
        const text = `Halo Yudindo Elektrik (Pedungan, Denpasar Selatan), saya ingin memesan ${product.name} (${this.formatPrice(product.price)})${installText}. Apakah unit tersedia?`;
        return `https://wa.me/${whatsapp}?text=${encodeURIComponent(text)}`;
    },

    checkoutWhatsappUrl(whatsapp = '6281234567890') {
        const lines = this.cart.map((item, idx) => {
            const install = item.withInstallation ? ' [+ Jasa Instalasi Rapi]' : '';
            return `${idx + 1}. ${item.name} x${item.qty} (${this.formatPrice(item.price * item.qty)})${install}`;
        });

        const text = `Halo Yudindo Elektrik (Jl. Pulau Belitung, Pedungan, Denpasar Selatan), saya ingin memesan:\n${lines.join('\n')}\nEstimasi Total: ${this.formatPrice(this.totalCartPrice)}`;
        return `https://wa.me/${whatsapp}?text=${encodeURIComponent(text)}`;
    },

    askAiToNegotiate(product) {
        if (! product) {
            return;
        }

        const message = `Saya tertarik dengan ${product.name} (${product.sku}) seharga ${this.formatPrice(product.price)}. Bisa jelaskan spesifikasi atau bantu nego diskon hingga 20%?`;

        window.dispatchEvent(new CustomEvent('advisor:ask', {
            detail: { message },
        }));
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
        'Apakah harga barang elektronik di sini bisa nego?',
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

window.Alpine = Alpine;

Alpine.start();
