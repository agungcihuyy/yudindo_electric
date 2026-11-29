import Alpine from 'alpinejs';
import './stackingScroll';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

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
        document.getElementById('produk')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    },
}));

Alpine.data('productCatalog', (products = []) => ({
    products,
    activeCategory: 'all',
    query: '',
    selected: null,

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
        this.selected = product;
        document.documentElement.classList.add('overflow-hidden');
    },

    close() {
        this.selected = null;
        document.documentElement.classList.remove('overflow-hidden');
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
    messages: [
        {
            role: 'assistant',
            text: 'Selamat datang di Yudindo Elektrik. Ceritakan kebutuhan Anda — misalnya ukuran ruangan, anggaran, atau perangkat yang ingin dipadukan.',
            products: [],
        },
    ],

    get canSend() {
        return this.message.trim().length > 2 && !this.loading;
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
        this.messages.push({ role: 'user', text: message, products: [] });
        this.message = '';
        this.loading = true;
        this.$nextTick(() => this.scrollToLatest());

        try {
            const response = await fetch('/advisor/ask', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ message }),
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

window.Alpine = Alpine;

Alpine.start();
