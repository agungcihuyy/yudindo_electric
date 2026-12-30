import Alpine from 'alpinejs';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import './specialOffersGsap';
import { initCustomSelects } from './customSelect';

gsap.registerPlugin(ScrollTrigger);
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;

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
            skipToContent: 'Lewati ke konten utama',
            openHoursShort: 'Buka 16.00–23.00 WITA',
        },
        hero: {
            badge: 'Yudindo Elektrik hadir sejak 2025',
            headlinePrefix: 'Solusi',
            headlineAccent: 'elektronik',
            headlineSuffix: 'josjis untuk dunia yang modern.',
            subtitle: 'Dari Kipas angin hingga perangkat kerja, kami bantu memilih yang tepat dengan garansi resmi, instalasi rapi, dan pendampingan setelah pembelian.',
            searchTag: 'cari-produk',
            searchLabel: 'Cari perangkat elektronik',
            askAi: 'Tanya AI',
            askAiLabel: 'Tanya Yudindo AI',
            searchBtn: 'Cari',
            tryLabel: 'Coba:',
        },
        story: {
            eyebrow: 'OUR STORY — PERJALANAN YUDINDO ELEKTRIK',
            viewFullPhoto: 'Lihat Foto Penuh',
            prevMilestone: 'Milestone sebelumnya',
            nextMilestone: 'Milestone berikutnya',
            closeFullPhoto: 'Tutup foto penuh',
        },
        catalog: {
            eyebrow: 'Catalog Produk',
            titlePrefix: 'Koleksi',
            titleAccent: 'Terbaik',
            searchLabel: 'Cari produk',
            searchPlaceholder: 'Cari produk pilihan...',
            categoryAll: 'Semua Kategori',
            categoryPendingin: 'Kipas & Pendingin',
            categoryEnergy: 'Energy',
            categoryPenerangan: 'Lampu & Penerangan',
            categoryWorkspace: 'Workspace',
            showingNote: 'Menampilkan 6 perangkat pilihan teratas dari koleksi lengkap Yudindo Elektrik.',
            viewAll: 'Lihat Semua Koleksi',
            emptyTitle: 'Belum ada produk yang cocok.',
            emptySubtitle: 'Coba kata kunci lain atau reset filter untuk melihat seluruh koleksi.',
            resetFilter: 'Reset filter',
            addToCart: 'Keranjang',
            added: 'Ditambah',
            savePrefix: 'HEMAT',
        },
        drawer: {
            closeProduct: 'Tutup detail produk',
            selectVariant: 'Pilih Jenis / Varian',
            specFallback: 'Spesifikasi',
            addInstallation: 'Tambahkan jasa instalasi rapi teknisi Yudindo',
            addToCartBtn: '+ Keranjang',
            orderWhatsapp: 'Pesan WhatsApp',
            askAiBtn: 'Tanya Spesifikasi & Rekomendasi via AI Advisor',
            reviewsEyebrow: 'Ulasan Pembeli',
            reviewsTitle: 'Komentar & Rating Produk',
            justNow: 'Baru saja',
            noReviews: 'Belum ada komentar untuk produk ini. Jadilah yang pertama memberikan ulasan!',
            writeReview: 'Tulis Komentar Anda',
            namePlaceholder: 'Nama Anda',
            commentPlaceholder: 'Tulis pengalaman atau pertanyaan Anda tentang produk ini...',
            reviewNote: 'Komentar akan tampil dan tercatat langsung di dashboard admin.',
            submitReview: 'Kirim Komentar',
            submittingReview: 'Mengirim...',
            cartEyebrow: 'Keranjang Belanja',
            cartTitle: 'Ringkasan Daftar Pesanan',
            clearAll: 'Hapus Semua',
            closeCart: 'Tutup keranjang',
            emptyCart: 'Keranjang belanja Anda masih kosong. Pilih produk dari katalog untuk mulai memesan.',
            installationTag: '+ Jasa Instalasi Rapi',
            estimatedTotal: 'Estimasi Total',
            checkoutWhatsapp: 'Checkout via WhatsApp Admin',
        },
        brands: {
            eyebrow: 'MITRA & EKOSISTEM RESMI',
            titlePrefix: 'Dipercaya sebagai mitra resmi',
            titleAccent: 'merek elektronik terkemuka',
            titleSuffix: 'di Indonesia',
        },
        why: {
            titleLine1: 'Kenapa Harus Yudindo Elektrik?',
            titleLine2: '"Kami tidak pernah meragukan pelanggan',
            titleLine3: 'Meskipun permintaannya aneh aneh".',
            subtitle: 'Yudindo Elektrik memadukan kurasi perangkat berteknologi tinggi dengan pemahaman mendalam terhadap kebutuhan Anda, beberapa hal yang menjadikan kami pilihan terbaik untuk kebutuhan elektronik Anda.',
        },
        reviews: {
            titlePart1: 'Pengalaman',
            titlePart2: 'Nyata dari',
            titlePart3: 'Pelanggan',
            titlePart4: 'Kami.',
            subtitle: 'Cerita nyata dari pelanggan yang telah merasakan kualitas produk, pemasangan rapi, dan pendampingan tim Yudindo Elektrik di rumah maupun ruang kerja mereka.',
            readReview: 'Baca Ulasan',
            prevReview: 'Ulasan sebelumnya',
            nextReview: 'Ulasan berikutnya',
            closeReview: 'Tutup detail ulasan',
            modalEyebrow: 'ULASAN PELANGGAN',
            officialWarranty: 'GARANSI RESMI',
            viewRelatedProduct: 'Lihat Produk Terkait',
            closeBtn: 'Tutup',
        },
        offers: {
            badge: 'MEGA SALE BULAN INI',
            title1: 'Special',
            title2: 'Offers',
            title3: 'Untuk',
            title4: 'Kenyamanan',
            title5: 'Ruang.',
            description: 'Krisbow Industrial Fan 16 inch berbahan aluminium, Daya 90 watt, tegangan 220 volt.',
            bundleBadge: 'PAKET UNGGULAN • HEMAT RP 360.000',
            claimOffer: 'Klaim Penawaran Ini',
            shippingNote: '📍 Denpasar & Pengiriman Nasional',
            codePrefix: 'KODE: ',
            copied: 'TERSALIN ✓',
            modalBadge: '★ Promo Eksklusif Bulan Ini',
            modalEyebrow: 'PAKET SIAP PAKAI • GARANSI RESMI',
            modalTitle: 'KRISBOW INDUSTRIAL FAN',
            modalDesc: 'Kipas berdiri 3 bilah aerodinamis dengan 3 tingkat kecepatan, osilasi merata, rangka jaring kokoh, dan garansi motor resmi.',
            selectSize: 'Pilih Ukuran Baling-Baling',
            claimWhatsapp: 'Klaim via WhatsApp',
            askGemini: 'Tanya Gemini AI ♡',
            freeInstall: 'Gratis Instalasi & Garansi Resmi',
            included: '✓ TERMASUK',
            customerReviews: 'Ulasan Pelanggan (124)',
        },
        faq: {
            titleLine1: 'Pertanyaan yang',
            titleLine2: 'sering diajukan',
            titleLine2Prefix: 'sering',
            titleLine2Accent: 'diajukan',
            subtitle: 'Punya pertanyaan lebih lanjut? Hubungi tim konsultan kami atau jadwalkan diskusi langsung bersama spesialis produk.',
            contactTeam: 'Hubungi Tim Kami',
            consultAdvisor: 'Konsultasi Advisor ›',
        },
        locations: {
            badge: 'LOKASI GERAI RESMI',
            titleLine1: 'Kunjungi gerai',
            description: 'Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Kota Denpasar, Bali 80222 — lihat langsung unit pilihan dan konsultasikan kebutuhan perangkat Anda di tempat.',
            hoursLabel: 'JAM BUKA',
            closedDay: 'Kamis Tutup',
            accessLabel: 'AKSES LOKASI',
            openMaps: 'BUKA MAPS ↗',
        },
        footer: {
            tagline: 'Perangkat elektronik presisi untuk hunian & ruang kerja modern.',
            colProducts: 'Produk',
            colServices: 'Layanan',
            colCompany: 'Perusahaan',
            colHelp: 'Bantuan',
            prodKitchen: 'Peralatan Dapur',
            prodLighting: 'Lampu & Pencahayaan',
            prodAudioTv: 'Home Audio & TV Digital',
            prodElectrical: 'Kelistrikan & Perkakas',
            prodCooling: 'Kipas & Pendingin',
            svcDelivery: 'Pengiriman Cepat Denpasar',
            svcStoreCheck: 'Cek & Tes Unit di Gerai',
            svcAiConsult: 'Konsultasi Produk AI',
            svcWarranty: 'Garansi Resmi & Tukar Baru',
            svcWhatsappOrder: 'Pemesanan via WhatsApp',
            compAbout: 'Tentang Kami',
            compOffers: 'Penawaran Spesial',
            compPromoBadge: 'Promo',
            compPartners: 'Mitra Merek',
            compLocations: 'Lokasi Gerai',
            helpFaq: 'FAQ',
            helpReviews: 'Ulasan Pelanggan',
            helpAi: 'Tanya Gemini AI',
            helpWhatsapp: 'Hubungi WhatsApp',
            copyright: 'Yudindo Elektrik. Seluruh hak cipta dilindungi.',
            privacy: 'Kebijakan Privasi',
            terms: 'Syarat & Ketentuan',
            warranty: 'Jaminan Garansi',
        },
        advisor: {
            title: 'Konsultasi produk',
            placeholder: 'Tanya produk, lama pesan, atau garansi…',
            disclaimer: 'Yudindo AI Advisor · Jawaban tidak seperti AI live',
            buttonLabel: 'Tanya Advisor',
            typing: 'Advisor sedang mengetik',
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
            skipToContent: 'Skip to main content',
            openHoursShort: 'Open 16.00–23.00 WITA',
        },
        hero: {
            badge: 'Yudindo Elektrik serving since 2025',
            headlinePrefix: 'Smart',
            headlineAccent: 'electronics',
            headlineSuffix: 'solutions for modern living.',
            subtitle: 'From electric fans to workspace essentials, we help you choose the right gear with official warranty, neat installation, and after-sales care.',
            searchTag: 'find-product',
            searchLabel: 'Search electronic devices',
            askAi: 'Ask AI',
            askAiLabel: 'Ask Yudindo AI',
            searchBtn: 'Search',
            tryLabel: 'Try:',
        },
        story: {
            eyebrow: 'OUR STORY — THE YUDINDO ELEKTRIK JOURNEY',
            viewFullPhoto: 'View Full Photo',
            prevMilestone: 'Previous milestone',
            nextMilestone: 'Next milestone',
            closeFullPhoto: 'Close full photo',
        },
        catalog: {
            eyebrow: 'Product Catalog',
            titlePrefix: 'Curated',
            titleAccent: 'Collection',
            searchLabel: 'Search products',
            searchPlaceholder: 'Search curated products...',
            categoryAll: 'All Categories',
            categoryPendingin: 'Fans & Cooling',
            categoryEnergy: 'Energy',
            categoryPenerangan: 'Lamps & Lighting',
            categoryWorkspace: 'Workspace',
            showingNote: 'Showing 6 top-rated devices from the complete Yudindo Elektrik catalog.',
            viewAll: 'View Full Collection',
            emptyTitle: 'No matching products found.',
            emptySubtitle: 'Try another keyword or reset the filter to browse the entire collection.',
            resetFilter: 'Reset filter',
            addToCart: 'Add to Cart',
            added: 'Added',
            savePrefix: 'SAVE',
        },
        drawer: {
            closeProduct: 'Close product details',
            selectVariant: 'Select Type / Variant',
            specFallback: 'Specification',
            addInstallation: 'Add neat technician installation by Yudindo',
            addToCartBtn: '+ Add to Cart',
            orderWhatsapp: 'Order via WhatsApp',
            askAiBtn: 'Ask Specs & Recommendations via AI Advisor',
            reviewsEyebrow: 'Customer Reviews',
            reviewsTitle: 'Comments & Product Ratings',
            justNow: 'Just now',
            noReviews: 'No comments for this product yet. Be the first to leave a review!',
            writeReview: 'Write Your Review',
            namePlaceholder: 'Your Name',
            commentPlaceholder: 'Share your experience or questions about this product...',
            reviewNote: 'Reviews will appear here and sync directly to the admin dashboard.',
            submitReview: 'Submit Review',
            submittingReview: 'Sending...',
            cartEyebrow: 'Shopping Cart',
            cartTitle: 'Order Summary',
            clearAll: 'Clear All',
            closeCart: 'Close cart',
            emptyCart: 'Your shopping cart is empty. Pick products from the catalog to start ordering.',
            installationTag: '+ Neat Installation Service',
            estimatedTotal: 'Estimated Total',
            checkoutWhatsapp: 'Checkout via Admin WhatsApp',
        },
        brands: {
            eyebrow: 'OFFICIAL PARTNERS & ECOSYSTEM',
            titlePrefix: 'Trusted as an official partner of',
            titleAccent: 'leading electronics brands',
            titleSuffix: 'in Indonesia',
        },
        why: {
            titleLine1: 'Why Choose Yudindo Elektrik?',
            titleLine2: '"We never doubt our customers,',
            titleLine3: 'even when their requests are unconventional."',
            subtitle: 'Yudindo Elektrik combines high-tech product curation with a deep understanding of your needs—here is what makes us the best choice for your electronics.',
        },
        reviews: {
            titlePart1: 'Real',
            titlePart2: 'Stories from',
            titlePart3: 'Our',
            titlePart4: 'Customers.',
            subtitle: 'Honest stories from customers who have experienced our product quality, neat installation, and after-sales support at home and at work.',
            readReview: 'Read Review',
            prevReview: 'Previous review',
            nextReview: 'Next review',
            closeReview: 'Close review details',
            modalEyebrow: 'CUSTOMER REVIEW',
            officialWarranty: 'OFFICIAL WARRANTY',
            viewRelatedProduct: 'View Related Product',
            closeBtn: 'Close',
        },
        offers: {
            badge: 'MONTHLY MEGA SALE',
            title1: 'Special',
            title2: 'Offers',
            title3: 'For',
            title4: 'Everyday',
            title5: 'Comfort.',
            description: 'Krisbow 16-inch aluminum industrial fan, 90W power consumption, 220V voltage.',
            bundleBadge: 'FEATURED BUNDLE • SAVE RP 360,000',
            claimOffer: 'Claim This Offer',
            shippingNote: '📍 Denpasar & Nationwide Shipping',
            codePrefix: 'CODE: ',
            copied: 'COPIED ✓',
            modalBadge: '★ Exclusive Monthly Promo',
            modalEyebrow: 'READY-TO-USE BUNDLE • OFFICIAL WARRANTY',
            modalTitle: 'KRISBOW INDUSTRIAL FAN',
            modalDesc: '3-blade aerodynamic stand fan with 3 speed levels, wide oscillation, sturdy safety grille, and official motor warranty.',
            selectSize: 'Select Blade Size',
            claimWhatsapp: 'Claim via WhatsApp',
            askGemini: 'Ask Gemini AI ♡',
            freeInstall: 'Free Installation & Official Warranty',
            included: '✓ INCLUDED',
            customerReviews: 'Customer Reviews (124)',
        },
        faq: {
            titleLine1: 'Frequently asked',
            titleLine2: 'questions',
            titleLine2Prefix: '',
            titleLine2Accent: 'questions',
            subtitle: 'Have more questions? Reach out to our consultant team or schedule a direct chat with our product specialists.',
            contactTeam: 'Contact Our Team',
            consultAdvisor: 'Consult Advisor ›',
        },
        locations: {
            badge: 'OFFICIAL STORE LOCATION',
            titleLine1: 'Visit our store',
            description: 'Jl. Pulau Belitung, Pedungan, South Denpasar, Denpasar City, Bali 80222 — see our curated units in person and consult your needs on-site.',
            hoursLabel: 'OPENING HOURS',
            closedDay: 'Closed Thursday',
            accessLabel: 'STORE ACCESS',
            openMaps: 'OPEN MAPS ↗',
        },
        footer: {
            tagline: 'Precision electronics for modern homes & workspaces.',
            colProducts: 'Products',
            colServices: 'Services',
            colCompany: 'Company',
            colHelp: 'Support',
            prodKitchen: 'Kitchen Appliances',
            prodLighting: 'Lamps & Lighting',
            prodAudioTv: 'Home Audio & Digital TV',
            prodElectrical: 'Electrical & Tools',
            prodCooling: 'Fans & Cooling',
            svcDelivery: 'Fast Denpasar Delivery',
            svcStoreCheck: 'In-Store Unit Testing',
            svcAiConsult: 'AI Product Consultation',
            svcWarranty: 'Official Warranty & Exchange',
            svcWhatsappOrder: 'Order via WhatsApp',
            compAbout: 'About Us',
            compOffers: 'Special Offers',
            compPromoBadge: 'Promo',
            compPartners: 'Brand Partners',
            compLocations: 'Store Location',
            helpFaq: 'FAQ',
            helpReviews: 'Customer Reviews',
            helpAi: 'Ask Gemini AI',
            helpWhatsapp: 'Contact WhatsApp',
            copyright: 'Yudindo Elektrik. All rights reserved.',
            privacy: 'Privacy Policy',
            terms: 'Terms & Conditions',
            warranty: 'Warranty Guarantee',
        },
        advisor: {
            title: 'Product consultation',
            placeholder: 'Ask about products, order time, or warranty…',
            disclaimer: 'Yudindo AI Advisor · Simulated instant responses',
            buttonLabel: 'Ask Advisor',
            typing: 'Advisor is typing',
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

const resolveThemeTransitionOrigin = (source) => {
    if (source && typeof source === 'object') {
        if (typeof source.clientX === 'number' && typeof source.clientY === 'number' && (source.clientX !== 0 || source.clientY !== 0)) {
            return { x: source.clientX, y: source.clientY };
        }

        const targetEl = source.currentTarget instanceof Element
            ? source.currentTarget
            : (source instanceof Element ? source : null);

        if (targetEl) {
            const rect = targetEl.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0) {
                return {
                    x: rect.left + rect.width / 2,
                    y: rect.top + rect.height / 2,
                };
            }
        }
    }

    const activeEl = document.activeElement?.matches?.('[data-theme-toggle]')
        ? document.activeElement
        : document.querySelector('[data-theme-toggle]');
    const trigger = activeEl?.getBoundingClientRect?.();
    const hasTriggerRect = trigger && trigger.width > 0 && trigger.height > 0;

    return {
        x: hasTriggerRect ? trigger.left + trigger.width / 2 : window.innerWidth - 48,
        y: hasTriggerRect ? trigger.top + trigger.height / 2 : 28,
    };
};

const currentPalette = () => (document.documentElement.classList.contains('palette-warm') ? 'warm' : 'teal');

const applyPalette = (palette) => {
    const next = palette === 'warm' ? 'warm' : 'teal';

    document.documentElement.classList.toggle('palette-warm', next === 'warm');

    try {
        window.localStorage.setItem('yudindo_palette', next);
    } catch {
        // Ignore storage errors in restricted contexts.
    }

    window.dispatchEvent(new CustomEvent('yudindo:palette-changed', {
        detail: { palette: next },
    }));

    return next;
};

const runCircularViewTransition = (applyFn, source = null) => {
    if (typeof document.startViewTransition !== 'function' || prefersReducedMotion()) {
        return applyFn();
    }

    const { x, y } = resolveThemeTransitionOrigin(source);
    const endRadius = Math.hypot(
        Math.max(x, window.innerWidth - x),
        Math.max(y, window.innerHeight - y),
    );

    document.documentElement.classList.add('theme-vt-active');

    let result;
    const transition = document.startViewTransition(() => {
        result = applyFn();
    });

    transition.ready.then(() => {
        document.documentElement.animate(
            {
                clipPath: [
                    `circle(0px at ${x}px ${y}px)`,
                    `circle(${endRadius}px at ${x}px ${y}px)`,
                ],
            },
            {
                duration: 720,
                easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                pseudoElement: '::view-transition-new(root)',
            },
        );
    }).catch(() => {
        // Ignore view transition animation errors if interrupted.
    });

    transition.finished.finally(() => {
        document.documentElement.classList.remove('theme-vt-active');
    });

    return result;
};

const toggleThemeWithTransition = (applyFn, source = null) => {
    const next = currentTheme() === 'dark' ? 'light' : 'dark';

    runCircularViewTransition(() => applyFn(next), source);

    return next;
};

const togglePaletteWithTransition = (applyFn, source = null) => {
    const next = currentPalette() === 'warm' ? 'teal' : 'warm';

    runCircularViewTransition(() => applyFn(next), source);

    return next;
};

window.yudindoPrefs = {
    theme: currentTheme,
    lang: currentLanguage,
    palette: currentPalette,
    setTheme: applyTheme,
    setLang: applyLanguage,
    setPalette: applyPalette,
    toggleTheme: (source = null) => toggleThemeWithTransition((next) => applyTheme(next), source),
    togglePalette: (source = null) => togglePaletteWithTransition((next) => applyPalette(next), source),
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

    // Run Lenis and GSAP ScrollTrigger inside the exact same RAF tick (zero sticky/pin desync jitter)
    gsap.ticker.add((time) => {
        lenis?.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);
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
lenis?.on('scroll', () => ScrollTrigger.update());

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
    catMenuOpen: false,
    categoryOptions: [
        { key: 'all', tKey: 'catalog.categoryAll', fallback: 'Semua Kategori' },
        { key: 'pendingin', tKey: 'catalog.categoryPendingin', fallback: 'Kipas & Pendingin' },
        { key: 'energy', tKey: 'catalog.categoryEnergy', fallback: 'Energy' },
        { key: 'penerangan', tKey: 'catalog.categoryPenerangan', fallback: 'Lampu & Penerangan' },
        { key: 'workspace', tKey: 'catalog.categoryWorkspace', fallback: 'Workspace' },
    ],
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
        if (window.yudindoCart) {
            this.cart = window.yudindoCart.load();
        } else {
            try {
                const saved = JSON.parse(window.localStorage.getItem('yudindo_cart') || '[]');
                if (Array.isArray(saved)) {
                    this.cart = saved;
                }
            } catch {
                this.cart = [];
            }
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
            if (window.yudindoCart) {
                window.yudindoCart.save(value);
            } else {
                try {
                    window.localStorage.setItem('yudindo_cart', JSON.stringify(value));
                } catch {
                    // Ignore storage errors in restricted contexts.
                }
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

    get selectedCartItems() {
        return this.cart.filter((item) => item.selected !== false);
    },

    get selectedCartCount() {
        return this.selectedCartItems.reduce((sum, item) => sum + (Number(item.qty) || 0), 0);
    },

    get selectedCartPrice() {
        return this.selectedCartItems.reduce((sum, item) => sum + ((Number(item.price) || 0) * (Number(item.qty) || 1)), 0);
    },

    get allCartSelected() {
        return this.cart.length > 0 && this.cart.every((item) => item.selected !== false);
    },

    toggleAllCart(checked) {
        this.cart.forEach((item) => {
            item.selected = Boolean(checked);
        });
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

    get activeCategoryLabel() {
        const found = this.categoryOptions.find((c) => c.key === this.activeCategory) || this.categoryOptions[0];

        return Alpine.store('prefs')?.t(found.tKey) ?? found.fallback;
    },

    selectCategory(key) {
        this.activeCategory = key;
        this.catMenuOpen = false;
    },

    applyHeroSearch(query) {
        this.query = query ?? '';
        this.activeCategory = 'all';
        this.catMenuOpen = false;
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
            this.reviewError = Alpine.store('prefs')?.isEn
                ? 'Please enter your name (min. 2 characters) and comment (min. 3 characters).'
                : 'Mohon isi nama (min. 2 huruf) dan komentar (min. 3 huruf).';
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
            this.cartToast = Alpine.store('prefs')?.isEn
                ? 'Review submitted & synced to admin'
                : 'Komentar berhasil dikirim & tercatat di admin';
            window.clearTimeout(this.toastTimer);
            this.toastTimer = window.setTimeout(() => {
                this.cartToast = '';
            }, 2400);
        } catch {
            this.reviewError = Alpine.store('prefs')?.isEn
                ? 'Connection issue. Please try again shortly.'
                : 'Koneksi bermasalah. Silakan coba beberapa saat lagi.';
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
                slug: product.slug || null,
                detail_url: product.detail_url || null,
                name: itemName,
                variant: variantLabel,
                image: product.card_image || product.image || null,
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

        this.cartToast = Alpine.store('prefs')?.isEn
            ? `${product.name} added to cart`
            : `${product.name} ditambahkan ke keranjang`;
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
        if (! this.cart || this.cart.length === 0) {
            return;
        }

        if (! window.confirm('Kosongkan semua produk di keranjang belanja Anda?')) {
            return;
        }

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
        this.cartToast = Alpine.store('prefs')?.isEn
            ? 'Order recorded for admin approval & opening WhatsApp'
            : 'Pesanan dicatat untuk ACC admin & membuka WhatsApp';
        window.clearTimeout(this.toastTimer);
        this.toastTimer = window.setTimeout(() => {
            this.cartToast = '';
        }, 2400);
    },

    checkoutMidtrans() {
        const selected = this.selectedCartItems;
        if (selected.length === 0) {
            return;
        }

        try {
            window.sessionStorage.setItem('yudindo_checkout_items', JSON.stringify(selected));
            window.sessionStorage.setItem('yudindo_checkout_source', 'cart_selection');
        } catch {
            // Ignore storage restrictions.
        }

        window.location.href = '/checkout';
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
        this.cartToast = Alpine.store('prefs')?.isEn
            ? 'Order recorded for admin approval & opening WhatsApp'
            : 'Pesanan dicatat untuk ACC admin & membuka WhatsApp';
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
        if (Alpine.store('prefs')?.isEn) {
            return {
                in_stock: 'In stock',
                low_stock: 'Low stock',
                preorder: 'Pre-order',
            }[status] ?? 'Contact us';
        }

        return {
            in_stock: 'Tersedia',
            low_stock: 'Stok terbatas',
            preorder: 'Pre-order',
        }[status] ?? 'Hubungi kami';
    },
}));

Alpine.data('advisorChat', (whatsapp = '6282115668611') => ({
    whatsapp,
    open: false,
    message: '',
    loading: false,
    suggestionDragging: false,
    suggestionMoved: false,
    suggestionStartX: 0,
    suggestionScrollLeft: 0,
    suggestionsByLang: {
        id: [
            'Rekomendasi kipas angin hemat listrik untuk kamar',
            'Rekomendasi produk elektronik berkualitas & hemat daya?',
            'Berapa lama proses pemesanan & pengiriman?',
            'Bagaimana ketentuan garansi resmi & instalasi?',
            'Dimana alamat toko dan jam buka Yudindo Elektrik?',
        ],
        en: [
            'Energy-saving fan recommendations for a bedroom',
            'Best quality & power-efficient electronics recommendations?',
            'How long does ordering & delivery take?',
            'What are the official warranty & installation terms?',
            'Where is Yudindo Elektrik located and what are the opening hours?',
        ],
    },
    messages: [
        {
            role: 'assistant',
            isGreeting: true,
            text: 'Halo! Selamat datang di Yudindo Elektrik. Saya Yudindo AI Advisor. Tanyakan seputar rekomendasi barang elektronik, lama pemesanan, garansi resmi, atau lokasi toko kami.',
            products: [],
        },
    ],

    get suggestions() {
        const lang = Alpine.store('prefs')?.lang === 'en' ? 'en' : 'id';

        return this.suggestionsByLang[lang];
    },

    greetingText() {
        return Alpine.store('prefs')?.lang === 'en'
            ? 'Hello! Welcome to Yudindo Elektrik. I am Yudindo AI Advisor. Ask me about product recommendations, delivery times, official warranty, or our store location.'
            : 'Halo! Selamat datang di Yudindo Elektrik. Saya Yudindo AI Advisor. Tanyakan seputar rekomendasi barang elektronik, lama pemesanan, garansi resmi, atau lokasi toko kami.';
    },

    formatMessageHtml(rawText, role = 'assistant') {
        const escaped = String(rawText ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');

        const linkClass = role === 'user'
            ? 'font-semibold underline underline-offset-2 text-white hover:opacity-85 break-all'
            : 'font-semibold text-[#0E8A80] underline decoration-[#0E8A80]/40 underline-offset-2 transition-colors hover:text-[#112428] dark:text-[#2DD4BF] dark:hover:text-white break-all';

        return escaped.replace(/(https?:\/\/[^\s<]+)/g, (match) => {
            const cleaned = match.replace(/[.,);!?]+$/, '');
            const trailing = match.slice(cleaned.length);

            return `<a href="${cleaned}" target="_blank" rel="noopener noreferrer" class="${linkClass}">${cleaned}</a>${trailing}`;
        });
    },

    resetChat() {
        this.messages = [this.messages[0]];
        this.message = '';
        this.$nextTick(() => this.scrollToLatest());
    },

    productWhatsappUrl(product) {
        const price = this.formatPrice(product.price ?? 0);
        const text = Alpine.store('prefs')?.isEn
            ? `Hello Yudindo Elektrik, I am interested in ${product.name} (${price}) recommended by Yudindo AI Advisor.`
            : `Halo Yudindo Elektrik, saya tertarik dengan ${product.name} (${price}) dari rekomendasi Yudindo AI Advisor.`;

        return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(text)}`;
    },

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
            threshold: 0.01,
            rootMargin: '0px 0px -3% 0px',
        });

        this.observeTargets();

        this.mutation = new MutationObserver(() => this.observeTargets());
        this.mutation.observe(this.$el, { childList: true, subtree: true });

        // Pastikan elemen yang sudah masuk viewport atau di dasar halaman
        // selalu ter-reveal (tidak pernah terjebak tersembunyi).
        this.handleScroll = () => this.revealVisibleOrPassed();
        window.addEventListener('scroll', this.handleScroll, { passive: true });
        window.lenis?.on?.('scroll', this.handleScroll);
        requestAnimationFrame(() => this.revealVisibleOrPassed());
    },

    revealVisibleOrPassed() {
        const viewportTrigger = window.innerHeight * 0.96;
        const atPageEnd = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 16;

        this.$el.querySelectorAll('[data-reveal], [data-reveal-mask]').forEach((element) => {
            if (element.classList.contains('is-revealed')) {
                return;
            }

            const rect = element.getBoundingClientRect();
            const isVisibleOrPassed = (rect.width > 0 || rect.height > 0) && rect.top <= viewportTrigger;

            if (atPageEnd || isVisibleOrPassed) {
                element.classList.add('is-revealed');
                this.observer?.unobserve(element);
            }
        });
    },

    observeTargets() {
        const groups = this.$el.matches('[data-reveal-group]')
            ? [this.$el, ...this.$el.querySelectorAll('[data-reveal-group]')]
            : [...this.$el.querySelectorAll('[data-reveal-group]')];

        groups.forEach((group) => {
            group.querySelectorAll('[data-reveal]').forEach((element, index) => {
                if (! element.style.getPropertyValue('--reveal-delay')) {
                    element.style.setProperty('--reveal-delay', `${Math.min(index, 8) * 75}ms`);
                }
            });
        });

        this.$el.querySelectorAll('[data-reveal], [data-reveal-mask]').forEach((element) => {
            if (! element.classList.contains('is-revealed')) {
                this.observer?.observe(element);
            }
        });

        this.revealVisibleOrPassed();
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
    palette: currentPalette(),

    init() {
        window.addEventListener('yudindo:prefs-changed', (event) => {
            this.theme = event.detail?.theme ?? this.theme;
            this.lang = event.detail?.lang ?? this.lang;
        });

        window.addEventListener('yudindo:palette-changed', (event) => {
            this.palette = event.detail?.palette ?? this.palette;
        });
    },

    get isEn() {
        return this.lang === 'en';
    },

    get isWarm() {
        return this.palette === 'warm';
    },

    pick(idText, enText) {
        return this.lang === 'en' ? (enText ?? idText) : idText;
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

    toggleTheme(source = null) {
        toggleThemeWithTransition((next) => {
            this.theme = applyTheme(next);
        }, source);
    },

    togglePalette(source = null) {
        togglePaletteWithTransition((next) => {
            this.palette = applyPalette(next);
        }, source);
    },
});

Alpine.store('stocks', {
    values: {},
    loading: false,
    pollTimer: null,
    started: false,

    init() {
        if (this.started) {
            return;
        }
        this.started = true;

        window.setTimeout(() => this.refresh(), 900);

        this.pollTimer = window.setInterval(() => {
            if (! document.hidden) {
                this.refresh();
            }
        }, 15000);

        document.addEventListener('visibilitychange', () => {
            if (! document.hidden) {
                this.refresh();
            }
        });

        window.addEventListener('yudindo:stocks-refresh', () => this.refresh());
    },

    async refresh() {
        if (this.loading) {
            return;
        }
        this.loading = true;
        try {
            const response = await fetch('/api/products/stocks', {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
            });
            if (! response.ok) {
                return;
            }
            const data = await response.json();
            if (data && typeof data.stocks === 'object' && data.stocks !== null) {
                this.values = { ...this.values, ...data.stocks };
            }
        } catch {
            // Keep existing stock values when offline or unavailable.
        } finally {
            this.loading = false;
        }
    },

    for(product, fallback = 12) {
        if (product && typeof product === 'object') {
            if (product.sku && Object.prototype.hasOwnProperty.call(this.values, product.sku)) {
                return Math.max(0, Number(this.values[product.sku]) || 0);
            }
            if (product.slug && Object.prototype.hasOwnProperty.call(this.values, product.slug)) {
                return Math.max(0, Number(this.values[product.slug]) || 0);
            }
            if (product.stock !== undefined && product.stock !== null && product.stock !== '') {
                return Math.max(0, Number(product.stock) || 0);
            }
        }
        return Math.max(0, Number(fallback) || 0);
    },
});

window.Alpine = Alpine;

Alpine.start();
initCustomSelects();
