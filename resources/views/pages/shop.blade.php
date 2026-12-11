@extends('layouts.app')

@section('title', 'Shop & Katalog Produk — Yudindo Elektrik')
@section('meta_description', 'Belanja perangkat elektronik pilihan bergaransi resmi di Yudindo Elektrik Pedungan, Denpasar Selatan. Konsultasi spesifikasi dan rekomendasi produk berkualitas via AI Advisor.')

@push('head')
<style>
    @keyframes shop-aurora-drift {
        0%,
        100% {
            transform: translate3d(0, 0, 0) scale(1);
        }

        50% {
            transform: translate3d(0, -16px, 0) scale(1.06);
        }
    }

    .shop-aurora {
        animation: shop-aurora-drift 20s ease-in-out infinite;
        will-change: transform;
    }

    .shop-cv-auto {
        content-visibility: auto;
        contain-intrinsic-size: auto 560px;
    }

    @media (prefers-reduced-motion: reduce) {
        .shop-aurora {
            animation: none;
        }
    }
</style>
@endpush

@section('content')
    <div
        x-data="shopCatalog({
            products: @js($products),
            recommendations: @js($recommendations ?? []),
            categories: @js($categories),
            whatsapp: @js($whatsapp),
            reviews: @js($productReviews ?? []),
        })"
        @keydown.escape.window="closeDetail(); closeOfferModal(); drawerOpen = false; mobileFilterOpen = false"
        @shop:open-cart.window="drawerOpen = true"
        @shop:search.window="searchQuery = $event.detail?.query ?? ''; currentPage = 1"
        class="bg-[#F8F8F6] text-[#112428]"
    >
        {{-- 1. Banner Hero Atas dengan Oversized Typography --}}
        <section id="shop-hero" class="relative h-[320px] w-full overflow-hidden bg-[#112428] sm:h-[380px] lg:h-[420px]">
            <picture class="block h-full w-full">
                @if (is_file(public_path('images/shop/optimized/bg-1600.webp')))
                    <source
                        type="image/webp"
                        srcset="{{ asset('images/shop/optimized/bg-960.webp') }} 960w, {{ asset('images/shop/optimized/bg-1600.webp') }} 1600w"
                        sizes="100vw"
                    >
                @endif
                <img
                    src="{{ asset('images/shop/bg.jpeg') }}"
                    alt="Interior ruang keluarga modern dengan perangkat elektronik Yudindo Elektrik"
                    class="h-full w-full object-cover object-center"
                    loading="eager"
                    fetchpriority="high"
                    decoding="async"
                >
            </picture>
            {{-- Lapisan gelapan tipis agar teks & navigasi kontras --}}
            <div aria-hidden="true" class="absolute inset-0 bg-black/25"></div>
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-white/75 via-white/30 to-transparent"></div>

            {{-- Oversized Display Text di Tengah-Bawah Banner --}}
            <h1 class="pointer-events-none absolute bottom-3 left-1/2 z-10 -translate-x-1/2 select-none text-[116px] font-extrabold leading-none tracking-tighter text-white/95 sm:bottom-1 sm:text-[178px] lg:text-[230px]">
                Shop
            </h1>
        </section>

        {{-- 2. Overlapping Main Catalog Container (Full-Width Edge-to-Edge) --}}
        <section class="relative z-20 -mt-10 w-full sm:-mt-14">
            <div class="relative w-full overflow-hidden rounded-t-[28px] border-t border-[#112428]/[0.08] bg-[#F8F8F6] pb-16 pt-7 shadow-[0_-12px_40px_rgba(17,36,40,0.06)] sm:rounded-t-[36px] sm:pb-20 sm:pt-9">
                {{-- Background katalog: beragam desain wireframe (ribbon FAQ + beberapa wireframe geometris 3D SVG) yang memenuhi latar #F8F8F6 --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden select-none [contain:strict]">
                    {{-- 1. Kiri Atas: Wireframe Ribbon (desain FAQ) --}}
                    <img
                        src="{{ asset('images/faq-wireframe-ribbon.png') }}"
                        alt=""
                        draggable="false"
                        loading="lazy"
                        decoding="async"
                        class="absolute -left-8 top-[160px] w-[52vw] max-w-[540px] object-contain opacity-65 sm:left-0 sm:w-[40vw] sm:opacity-80"
                    >

                    {{-- 2. Kanan Atas: 3D Wireframe Orbital Torus / Elliptical Mesh --}}
                    <svg
                        viewBox="0 0 520 520"
                        fill="none"
                        class="absolute -right-24 top-[40px] w-[320px] opacity-45 sm:-right-16 sm:w-[440px] lg:w-[520px]"
                    >
                        <g stroke="#0E8A80" stroke-opacity="0.28" stroke-width="1">
                            <ellipse cx="260" cy="260" rx="220" ry="82" transform="rotate(-24 260 260)" />
                            <ellipse cx="260" cy="260" rx="220" ry="82" transform="rotate(-12 260 260)" />
                            <ellipse cx="260" cy="260" rx="220" ry="82" transform="rotate(0 260 260)" />
                            <ellipse cx="260" cy="260" rx="220" ry="82" transform="rotate(12 260 260)" />
                            <ellipse cx="260" cy="260" rx="220" ry="82" transform="rotate(24 260 260)" />
                            <ellipse cx="260" cy="260" rx="220" ry="82" transform="rotate(36 260 260)" />
                            <ellipse cx="260" cy="260" rx="220" ry="82" transform="rotate(48 260 260)" />
                            <ellipse cx="260" cy="260" rx="220" ry="82" transform="rotate(60 260 260)" />
                            <ellipse cx="260" cy="260" rx="220" ry="82" transform="rotate(72 260 260)" />
                        </g>
                        <g stroke="#112428" stroke-opacity="0.12" stroke-width="0.9">
                            <circle cx="260" cy="260" r="140" />
                            <circle cx="260" cy="260" r="185" stroke-dasharray="4 6" />
                            <circle cx="260" cy="260" r="228" />
                        </g>
                    </svg>

                    {{-- 3. Kanan Tengah: 3D Wireframe Geodesic Sphere / Meridian Globe --}}
                    <svg
                        viewBox="0 0 460 460"
                        fill="none"
                        class="absolute -right-28 top-[34%] w-[300px] opacity-40 sm:-right-20 sm:w-[400px] lg:w-[470px]"
                    >
                        <g stroke="#112428" stroke-opacity="0.18" stroke-width="1">
                            <circle cx="230" cy="230" r="190" />
                            <ellipse cx="230" cy="230" rx="152" ry="190" />
                            <ellipse cx="230" cy="230" rx="108" ry="190" />
                            <ellipse cx="230" cy="230" rx="60" ry="190" />
                            <ellipse cx="230" cy="230" rx="18" ry="190" />
                        </g>
                        <g stroke="#0E8A80" stroke-opacity="0.22" stroke-width="1">
                            <ellipse cx="230" cy="230" rx="190" ry="145" />
                            <ellipse cx="230" cy="230" rx="190" ry="96" />
                            <ellipse cx="230" cy="230" rx="190" ry="48" />
                            <line x1="40" y1="230" x2="420" y2="230" />
                        </g>
                    </svg>

                    {{-- 4. Kiri Tengah: Wireframe Parametric Wave Mesh --}}
                    <svg
                        viewBox="0 0 640 360"
                        fill="none"
                        class="absolute -left-24 top-[44%] w-[360px] opacity-45 sm:-left-12 sm:w-[500px] lg:w-[620px]"
                    >
                        <g stroke="#0E8A80" stroke-opacity="0.26" stroke-width="1">
                            <path d="M-20 70 C 120 10, 260 170, 420 110 C 510 76, 580 40, 660 85" />
                            <path d="M-20 96 C 125 36, 265 196, 425 136 C 515 102, 585 66, 660 111" />
                            <path d="M-20 122 C 130 62, 270 222, 430 162 C 520 128, 590 92, 660 137" />
                            <path d="M-20 148 C 135 88, 275 248, 435 188 C 525 154, 595 118, 660 163" />
                            <path d="M-20 174 C 140 114, 280 274, 440 214 C 530 180, 600 144, 660 189" />
                            <path d="M-20 200 C 145 140, 285 300, 445 240 C 535 206, 605 170, 660 215" />
                            <path d="M-20 226 C 150 166, 290 326, 450 266 C 540 232, 610 196, 660 241" />
                            <path d="M-20 252 C 155 192, 295 352, 455 292 C 545 258, 615 222, 660 267" />
                        </g>
                        <g stroke="#112428" stroke-opacity="0.12" stroke-width="0.9">
                            <path d="M60 44 L95 232" />
                            <path d="M145 58 L180 248" />
                            <path d="M230 98 L265 288" />
                            <path d="M315 124 L350 310" />
                            <path d="M405 110 L440 295" />
                            <path d="M495 82 L530 265" />
                        </g>
                    </svg>

                    {{-- 5. Kiri Bawah (Area Rekomendasi): Wireframe Twisted Helix / Architectural Curve --}}
                    <svg
                        viewBox="0 0 560 420"
                        fill="none"
                        class="absolute -left-20 bottom-[220px] w-[320px] opacity-45 sm:-left-10 sm:w-[440px] lg:w-[540px]"
                    >
                        <g stroke="#112428" stroke-opacity="0.16" stroke-width="1">
                            <path d="M-20 340 Q 140 60, 320 220 T 580 90" />
                            <path d="M-20 315 Q 150 95, 330 205 T 580 120" />
                            <path d="M-20 290 Q 160 130, 340 190 T 580 150" />
                            <path d="M-20 265 Q 170 165, 350 175 T 580 180" />
                            <path d="M-20 240 Q 180 200, 360 160 T 580 210" />
                            <path d="M-20 215 Q 190 235, 370 145 T 580 240" />
                        </g>
                        <g stroke="#0E8A80" stroke-opacity="0.24" stroke-width="1">
                            <path d="M-20 185 Q 190 270, 375 130 T 580 275" />
                            <path d="M-20 155 Q 200 305, 385 115 T 580 305" />
                            <path d="M-20 125 Q 210 340, 395 100 T 580 335" />
                            <circle cx="290" cy="190" r="110" stroke-dasharray="3 6" />
                            <circle cx="290" cy="190" r="158" />
                        </g>
                    </svg>

                    {{-- 6. Kanan Bawah (Area Rekomendasi & Special Offers): Wireframe Ribbon Mirrored + Concentric Arcs --}}
                    <img
                        src="{{ asset('images/faq-wireframe-ribbon.png') }}"
                        alt=""
                        draggable="false"
                        loading="lazy"
                        decoding="async"
                        class="absolute -right-8 bottom-[70px] w-[48vw] max-w-[500px] -scale-x-100 rotate-12 object-contain opacity-55 sm:right-0 sm:w-[36vw] sm:opacity-70"
                    >
                    <svg
                        viewBox="0 0 420 420"
                        fill="none"
                        class="absolute bottom-[-80px] left-1/2 w-[340px] -translate-x-1/2 opacity-30 sm:w-[460px]"
                    >
                        <g stroke="#0E8A80" stroke-opacity="0.24" stroke-width="1">
                            <circle cx="210" cy="210" r="70" />
                            <circle cx="210" cy="210" r="110" />
                            <circle cx="210" cy="210" r="150" stroke-dasharray="5 5" />
                            <circle cx="210" cy="210" r="190" />
                        </g>
                    </svg>

                    {{-- 7. Tengah Atas: 3D Wireframe Isometric Prism / Cube Lattice --}}
                    <svg
                        viewBox="0 0 420 340"
                        fill="none"
                        class="absolute left-[26%] top-[18px] w-[260px] opacity-35 sm:w-[360px] lg:w-[420px]"
                    >
                        <g stroke="#112428" stroke-opacity="0.14" stroke-width="1">
                            <polygon points="210,30 350,110 210,190 70,110" />
                            <polygon points="210,70 350,150 210,230 70,150" />
                            <polygon points="210,110 350,190 210,270 70,190" />
                            <line x1="210" y1="30" x2="210" y2="270" />
                            <line x1="70" y1="110" x2="70" y2="190" />
                            <line x1="350" y1="110" x2="350" y2="190" />
                        </g>
                        <g stroke="#0E8A80" stroke-opacity="0.24" stroke-width="1" stroke-dasharray="3 5">
                            <line x1="140" y1="70" x2="280" y2="230" />
                            <line x1="280" y1="70" x2="140" y2="230" />
                            <polygon points="210,50 315,110 210,170 105,110" />
                        </g>
                    </svg>

                    {{-- 8. Kanan Tengah Atas: Wireframe Hyperbolic Saddle Mesh --}}
                    <svg
                        viewBox="0 0 460 360"
                        fill="none"
                        class="absolute right-[8%] top-[18%] w-[260px] opacity-35 sm:w-[360px] lg:w-[440px]"
                    >
                        <g stroke="#0E8A80" stroke-opacity="0.24" stroke-width="1">
                            <line x1="40" y1="40" x2="420" y2="320" />
                            <line x1="90" y1="30" x2="380" y2="330" />
                            <line x1="150" y1="25" x2="330" y2="335" />
                            <line x1="210" y1="25" x2="270" y2="335" />
                            <line x1="270" y1="25" x2="210" y2="335" />
                            <line x1="330" y1="25" x2="150" y2="335" />
                            <line x1="380" y1="30" x2="90" y2="330" />
                            <line x1="420" y1="40" x2="40" y2="320" />
                        </g>
                        <g stroke="#112428" stroke-opacity="0.12" stroke-width="0.9">
                            <path d="M40 40 Q 230 180, 420 40" />
                            <path d="M40 320 Q 230 180, 420 320" />
                            <path d="M40 40 Q 170 180, 40 320" />
                            <path d="M420 40 Q 290 180, 420 320" />
                        </g>
                    </svg>

                    {{-- 9. Kiri Tengah Atas: Wireframe Concentric Diamond Lattice --}}
                    <svg
                        viewBox="0 0 380 380"
                        fill="none"
                        class="absolute -left-16 top-[25%] w-[240px] opacity-35 sm:w-[320px] lg:w-[380px]"
                    >
                        <g stroke="#0E8A80" stroke-opacity="0.24" stroke-width="1">
                            <polygon points="190,20 360,190 190,360 20,190" />
                            <polygon points="190,60 320,190 190,320 60,190" />
                            <polygon points="190,100 280,190 190,280 100,190" />
                            <polygon points="190,140 240,190 190,240 140,190" />
                        </g>
                        <g stroke="#112428" stroke-opacity="0.13" stroke-width="0.9" stroke-dasharray="4 5">
                            <line x1="190" y1="20" x2="190" y2="360" />
                            <line x1="20" y1="190" x2="360" y2="190" />
                        </g>
                    </svg>

                    {{-- 10. Kanan Tengah Bawah: 3D Wireframe Vortex Funnel / Cone Rings --}}
                    <svg
                        viewBox="0 0 460 400"
                        fill="none"
                        class="absolute -right-12 top-[58%] w-[280px] opacity-40 sm:w-[380px] lg:w-[460px]"
                    >
                        <g stroke="#0E8A80" stroke-opacity="0.25" stroke-width="1">
                            <ellipse cx="230" cy="70" rx="190" ry="48" />
                            <ellipse cx="230" cy="120" rx="154" ry="39" />
                            <ellipse cx="230" cy="170" rx="120" ry="30" />
                            <ellipse cx="230" cy="220" rx="88" ry="22" />
                            <ellipse cx="230" cy="270" rx="58" ry="15" />
                            <ellipse cx="230" cy="316" rx="30" ry="8" />
                        </g>
                        <g stroke="#112428" stroke-opacity="0.14" stroke-width="0.9">
                            <line x1="40" y1="70" x2="200" y2="316" />
                            <line x1="420" y1="70" x2="260" y2="316" />
                            <line x1="110" y1="108" x2="215" y2="322" />
                            <line x1="350" y1="108" x2="245" y2="322" />
                            <line x1="230" y1="22" x2="230" y2="324" stroke-dasharray="3 5" />
                        </g>
                    </svg>
                </div>

                <div class="relative z-10 mx-auto max-w-7xl px-5 sm:px-8">
                {{-- Sub-Header Katalog --}}
                <div class="border-b border-[#112428]/12 dark:border-white/10 pb-7">
                    <h2 class="text-[26px] font-extrabold leading-[1.08] tracking-[-0.035em] text-[#112428] dark:text-[#F4F4F1] sm:text-[34px] lg:text-[38px]">
                        <span x-text="$store.prefs.lang === 'en' ? 'All Your' : 'Semua Kebutuhan'">Semua Kebutuhan</span>
                        <span class="font-serif font-normal italic text-[#0E8A80]" x-text="$store.prefs.lang === 'en' ? 'Electronics' : 'Elektronik'">Elektronik</span>
                        <span x-text="$store.prefs.lang === 'en' ? 'Needs' : 'Anda'">Anda</span>
                    </h2>
                    <p class="mt-2 max-w-2xl text-[13px] leading-relaxed text-[#5C6F73] dark:text-slate-400 sm:text-sm" x-text="$store.prefs.lang === 'en' ? 'Brand-new units with official warranty • Fast delivery across Denpasar from Pedungan' : 'Unit baru bergaransi resmi • Pengiriman cepat area Denpasar dari Pedungan'">
                        Unit baru bergaransi resmi &bull; Pengiriman cepat area Denpasar dari Pedungan
                    </p>
                </div>

                {{-- 3. Tata Letak 2 Kolom: Sidebar Filter Kiri + Grid Produk 3 Kolom --}}
                <div id="shop-grid" class="mt-8 flex flex-col items-start gap-8 lg:flex-row lg:gap-8">
                    {{-- Backdrop Drawer Filter Mobile (< lg) --}}
                    <div
                        x-show="mobileFilterOpen"
                        x-transition.opacity
                        @click="mobileFilterOpen = false"
                        class="fixed inset-0 z-40 bg-[#112428]/45 backdrop-blur-xs lg:hidden"
                        x-cloak
                    ></div>

                    {{-- Kolom Kiri — Sidebar Kategori & Filter (Dipertegas) --}}
                    <aside
                        :class="mobileFilterOpen
                            ? 'fixed inset-y-0 left-0 z-50 w-[308px] max-w-[86vw] overflow-y-auto bg-white dark:bg-[#131E24] p-5 shadow-2xl lg:static lg:z-auto lg:w-[264px] lg:max-w-none lg:overflow-visible lg:rounded-[24px] lg:border lg:border-[#112428]/14 lg:bg-white lg:p-5 lg:shadow-[0_12px_30px_-12px_rgba(17,36,40,0.10)]'
                            : 'hidden lg:block lg:w-[264px] lg:rounded-[24px] lg:border lg:border-[#112428]/14 lg:bg-white lg:p-5 lg:shadow-[0_12px_30px_-12px_rgba(17,36,40,0.10)]'"
                        class="w-full lg:w-[264px] shrink-0 space-y-5"
                        aria-label="Filter katalog produk"
                    >
                        {{-- Header Filter Panel (Desktop & Mobile) --}}
                        <div class="flex items-center justify-between border-b border-[#112428]/12 dark:border-white/10 pb-3.5">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#112428] text-white">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 6h18" />
                                        <path d="M7 12h10" />
                                        <path d="M10 18h4" />
                                    </svg>
                                </span>
                                <span class="font-mono text-[11px] font-bold uppercase tracking-[0.15em] text-[#112428] dark:text-[#F4F4F1]">Filter Produk</span>
                                <span
                                    x-cloak
                                    x-show="activeFilterCount > 0"
                                    x-text="activeFilterCount"
                                    class="inline-flex h-4 min-w-[16px] items-center justify-center rounded-full bg-[#0E8A80] px-1 text-[10px] font-bold text-white tabular-nums"
                                ></span>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    x-cloak
                                    x-show="hasActiveFilters"
                                    @click="resetFilters()"
                                    class="hidden cursor-pointer text-[11px] font-bold text-[#0E8A80] hover:underline lg:inline"
                                >
                                    Reset
                                </button>
                                <button
                                    type="button"
                                    @click="mobileFilterOpen = false"
                                    aria-label="Tutup panel filter"
                                    class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/18 dark:border-white/15 text-[#112428] dark:text-slate-300 transition-colors hover:bg-[#F4F4F1] dark:hover:bg-white/5 lg:hidden"
                                >
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <h3 class="mb-3 font-mono text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#112428] dark:text-slate-300">Kategori</h3>

                            {{-- Tree-View Category List --}}
                            <div>
                                <button
                                    type="button"
                                    @click="selectCategory('all')"
                                    class="flex w-full cursor-pointer items-center justify-between rounded-xl px-3 py-2 text-left text-xs transition-colors"
                                    :class="activeCategory === 'all'
                                        ? 'bg-[#112428] font-bold text-white shadow-xs'
                                        : 'font-semibold text-[#5C6F73] dark:text-slate-400 hover:bg-[#F4F4F1] dark:hover:bg-[#0D262D] hover:text-[#112428] dark:hover:text-white'"
                                >
                                    <span>Semua Produk</span>
                                    <span
                                        class="rounded-full px-2 py-0.5 text-[10px] font-bold tabular-nums"
                                        :class="activeCategory === 'all' ? 'bg-[#0E8A80] text-white' : 'bg-[#112428]/10 text-[#112428]'"
                                        x-text="products.length"
                                    ></span>
                                </button>

                                <div class="ml-3 mt-2 space-y-1 border-l-2 border-[#112428]/12 pl-3">
                                    <template x-for="category in subCategories" :key="category.slug">
                                        <button
                                            type="button"
                                            @click="selectCategory(category.slug)"
                                            class="flex w-full cursor-pointer items-center justify-between rounded-lg px-2.5 py-1.5 text-left text-xs transition-colors"
                                            :class="activeCategory === category.slug
                                                ? 'bg-[#E6F4F2] font-bold text-[#0F766E] ring-1 ring-[#0E8A80]/30'
                                                : 'font-medium text-[#5C6F73] dark:text-slate-400 hover:bg-[#F4F4F1] dark:hover:bg-[#0D262D] hover:text-[#112428] dark:hover:text-white'"
                                        >
                                            <span x-text="category.label"></span>
                                            <span
                                                class="text-[10px] tabular-nums"
                                                :class="activeCategory === category.slug ? 'font-bold text-[#0E8A80]' : 'text-[#5C6F73] dark:text-slate-400/75'"
                                                x-text="categoryCount(category.slug)"
                                            ></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Blok 1 — Filter Harga (Rentang Harga) --}}
                        <div class="border-t border-[#112428]/12 dark:border-white/10 pt-4" x-data="{ open: true }">
                            <button
                                type="button"
                                @click="open = ! open"
                                :aria-expanded="open.toString()"
                                class="flex w-full cursor-pointer items-center justify-between text-left font-mono text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#112428] dark:text-slate-300 transition-colors hover:text-[#0E8A80]"
                            >
                                <span>Rentang Harga</span>
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-4 w-4 text-[#112428]/60 dark:text-slate-400 transition-transform duration-200"
                                    :class="open ? 'rotate-180' : ''"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div x-show="open" x-collapse class="mt-3">
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label for="filter-price-min" class="sr-only">Harga Minimum</label>
                                        <input
                                            id="filter-price-min"
                                            type="number"
                                            min="0"
                                            step="50000"
                                            x-model.number="priceMin"
                                            @input="currentPage = 1"
                                            placeholder="Min Rp"
                                            class="w-full rounded-xl border border-[#112428]/20 bg-[#F8F8F6] px-3 py-2 text-xs font-medium text-[#112428] placeholder:text-[#5C6F73] tabular-nums focus:border-[#0E8A80] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0E8A80]/15 dark:bg-[#112428] dark:border-white/15 dark:text-[#F4F4F1]"
                                        >
                                    </div>
                                    <div>
                                        <label for="filter-price-max" class="sr-only">Harga Maksimum</label>
                                        <input
                                            id="filter-price-max"
                                            type="number"
                                            min="0"
                                            step="50000"
                                            x-model.number="priceMax"
                                            @input="currentPage = 1"
                                            placeholder="Max Rp"
                                            class="w-full rounded-xl border border-[#112428]/20 bg-[#F8F8F6] px-3 py-2 text-xs font-medium text-[#112428] placeholder:text-[#5C6F73] tabular-nums focus:border-[#0E8A80] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0E8A80]/15 dark:bg-[#112428] dark:border-white/15 dark:text-[#F4F4F1]"
                                        >
                                    </div>
                                </div>

                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                    <template x-for="preset in pricePresets" :key="preset.label">
                                        <button
                                            type="button"
                                            @click="selectPricePreset(preset.min, preset.max)"
                                            class="text-[11px] font-semibold px-2.5 py-1 rounded-full border transition-colors cursor-pointer"
                                            :class="isPricePresetActive(preset.min, preset.max)
                                                ? 'bg-[#112428] text-white border-[#112428] shadow-xs'
                                                : 'bg-[#F8F8F6] dark:bg-[#131E24] hover:border-[#0E8A80]/50 hover:text-[#112428] text-[#5C6F73] dark:text-slate-400 border-[#112428]/16 dark:border-white/10'"
                                            x-text="preset.label"
                                        ></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Blok 2 — Filter Rating (Rating Pelanggan) --}}
                        <div class="border-t border-[#112428]/12 dark:border-white/10 pt-4" x-data="{ open: true }">
                            <button
                                type="button"
                                @click="open = ! open"
                                :aria-expanded="open.toString()"
                                class="flex w-full cursor-pointer items-center justify-between text-left font-mono text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#112428] dark:text-slate-300 transition-colors hover:text-[#0E8A80]"
                            >
                                <span>Rating Pelanggan</span>
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-4 w-4 text-[#112428]/60 dark:text-slate-400 transition-transform duration-200"
                                    :class="open ? 'rotate-180' : ''"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div x-show="open" x-collapse class="mt-3 space-y-1">
                                <template x-for="option in ratingOptions" :key="option.value">
                                    <button
                                        type="button"
                                        @click="minRating = option.value; currentPage = 1"
                                        class="flex w-full cursor-pointer items-center gap-2 rounded-xl px-3 py-1.5 text-left text-xs transition-colors"
                                        :class="minRating === option.value
                                            ? 'bg-[#E6F4F2] text-[#0F766E] font-bold ring-1 ring-[#0E8A80]/30'
                                            : 'font-medium text-[#5C6F73] dark:text-slate-400 hover:bg-[#F4F4F1] dark:hover:bg-[#0D262D] hover:text-[#112428] dark:hover:text-white'"
                                    >
                                        <template x-if="option.value > 0">
                                            <span class="flex items-center gap-0.5 shrink-0" aria-hidden="true">
                                                <template x-for="star in 5" :key="star">
                                                    <svg
                                                        viewBox="0 0 20 20"
                                                        class="h-3.5 w-3.5"
                                                        :class="star <= option.value ? 'text-amber-400' : 'text-[#112428]/15 dark:text-[#F4F4F1]/15'"
                                                        fill="currentColor"
                                                    >
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                    </svg>
                                                </template>
                                            </span>
                                        </template>
                                        <span x-text="option.label"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- Blok 3 — Filter Brand (Merek / Brand) --}}
                        <div class="border-t border-[#112428]/12 dark:border-white/10 pt-4" x-data="{ open: true }">
                            <button
                                type="button"
                                @click="open = ! open"
                                :aria-expanded="open.toString()"
                                class="flex w-full cursor-pointer items-center justify-between text-left font-mono text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#112428] dark:text-slate-300 transition-colors hover:text-[#0E8A80]"
                            >
                                <span>Merek / Brand</span>
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-4 w-4 text-[#112428]/60 dark:text-slate-400 transition-transform duration-200"
                                    :class="open ? 'rotate-180' : ''"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div x-show="open" x-collapse class="mt-3 space-y-0.5">
                                <template x-for="brand in brandList" :key="brand">
                                    <label class="flex items-center justify-between rounded-lg px-2 py-1.5 cursor-pointer group hover:bg-[#F4F4F1]">
                                        <span class="flex items-center gap-2.5">
                                            <input
                                                type="checkbox"
                                                :value="brand"
                                                x-model="selectedBrands"
                                                @change="currentPage = 1"
                                                class="h-3.5 w-3.5 rounded border-[#112428]/30 text-[#0E8A80] accent-[#0E8A80] focus:ring-[#0E8A80]/30"
                                            >
                                            <span class="text-xs font-medium text-[#112428] dark:text-[#F4F4F1]/85 group-hover:text-[#0E8A80]" x-text="brand"></span>
                                        </span>
                                        <span class="rounded-md bg-[#112428]/[0.06] px-1.5 py-0.5 font-mono text-[10px] font-semibold text-[#5C6F73] dark:text-slate-400 tabular-nums" x-text="brandCount(brand)"></span>
                                    </label>
                                </template>
                            </div>
                        </div>

                        {{-- Filter Tambahan (Accordion / Collapsible) --}}
                        <div class="border-t border-[#112428]/12 dark:border-white/10 pt-4" x-data="{ open: true }">
                            <button
                                type="button"
                                @click="open = ! open"
                                :aria-expanded="open.toString()"
                                class="flex w-full cursor-pointer items-center justify-between text-left font-mono text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#112428] dark:text-slate-300 transition-colors hover:text-[#0E8A80]"
                            >
                                <span>Filter Tambahan</span>
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-4 w-4 text-[#112428]/60 dark:text-slate-400 transition-transform duration-200"
                                    :class="open ? 'rotate-180' : ''"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div x-show="open" x-collapse class="mt-3 space-y-1.5">
                                <label class="flex cursor-pointer items-center justify-between gap-2 rounded-lg px-2 py-1.5 text-xs text-[#112428] dark:text-slate-300 transition-colors hover:bg-[#F4F4F1]">
                                    <span class="flex items-center gap-2.5">
                                        <input
                                            type="checkbox"
                                            x-model="onlyNew"
                                            @change="currentPage = 1"
                                            class="h-3.5 w-3.5 rounded border-[#112428]/30 accent-[#0E8A80]"
                                        >
                                        <span class="font-medium">Produk Terbaru</span>
                                    </span>
                                    <span class="rounded-md bg-[#112428]/[0.06] px-1.5 py-0.5 font-mono text-[10px] font-semibold text-[#5C6F73]" x-text="products.filter(p => p.is_new).length"></span>
                                </label>

                                <label class="flex cursor-pointer items-center justify-between gap-2 rounded-lg px-2 py-1.5 text-xs text-[#112428] dark:text-slate-300 transition-colors hover:bg-[#F4F4F1]">
                                    <span class="flex items-center gap-2.5">
                                        <input
                                            type="checkbox"
                                            x-model="onlyBestSeller"
                                            @change="currentPage = 1"
                                            class="h-3.5 w-3.5 rounded border-[#112428]/30 accent-[#0E8A80]"
                                        >
                                        <span class="font-medium">Paling Laris</span>
                                    </span>
                                    <span class="rounded-md bg-[#112428]/[0.06] px-1.5 py-0.5 font-mono text-[10px] font-semibold text-[#5C6F73]" x-text="products.filter(p => p.popularity >= 90).length"></span>
                                </label>
                            </div>
                        </div>

                        {{-- Tombol Reset Semua Filter --}}
                        <button
                            type="button"
                            x-show="hasActiveFilters"
                            @click="resetFilters()"
                            class="w-full mt-2 py-2.5 px-4 rounded-full bg-[#112428] hover:bg-[#0E8A80] text-white text-xs font-bold transition-colors cursor-pointer shadow-xs"
                        >
                            Reset Semua Filter
                        </button>
                    </aside>

                    {{-- Kolom Kanan — Grid Produk 3 Kolom & Pagination --}}
                    <div class="w-full flex-1">
                        {{-- Info Bar --}}
                        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#112428]/10 bg-white/90 px-3.5 py-2.5 shadow-[0_4px_14px_-6px_rgba(17,36,40,0.06)] sm:px-4">
                            <p class="font-mono text-[10.5px] font-semibold uppercase tracking-[0.12em] text-[#5C6F73] dark:text-slate-400">
                                Menampilkan <span class="font-extrabold tabular-nums text-[#112428] dark:text-[#F4F4F1]" x-text="paginatedProducts.length"></span>
                                dari <span class="font-extrabold tabular-nums text-[#112428] dark:text-[#F4F4F1]" x-text="filteredProducts.length"></span> produk
                            </p>

                            <div class="flex w-full flex-nowrap items-center justify-between gap-2 lg:w-auto lg:justify-end">
                                <button
                                    type="button"
                                    @click="mobileFilterOpen = ! mobileFilterOpen"
                                    :aria-expanded="mobileFilterOpen.toString()"
                                    class="bg-[#112428] text-white rounded-full px-3 py-1.5 text-[11px] sm:px-3.5 sm:text-xs font-bold flex items-center gap-1.5 shrink-0 cursor-pointer shadow-xs transition-colors hover:bg-[#0E8A80] lg:hidden"
                                >
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 6h18" />
                                        <path d="M7 12h10" />
                                        <path d="M10 18h4" />
                                    </svg>
                                    <span>Filter Produk</span>
                                    <span
                                        x-show="activeFilterCount > 0"
                                        x-text="activeFilterCount"
                                        class="inline-flex h-4 min-w-[16px] items-center justify-center rounded-full bg-[#0E8A80] px-1 text-[10px] font-bold text-white tabular-nums"
                                    ></span>
                                </button>

                                <div class="ml-auto flex shrink-0 items-center gap-1.5 sm:gap-2 lg:ml-0">
                                    <label for="shop-sort" class="text-[11px] font-semibold text-[#5C6F73] dark:text-slate-400 sm:text-xs">Urutkan:</label>
                                    <select
                                        id="shop-sort"
                                        x-model="sortBy"
                                        @change="currentPage = 1"
                                        class="cursor-pointer rounded-full border border-[#112428]/18 dark:border-white/15 bg-white dark:bg-[#0B1215] px-2.5 py-1.5 text-[11px] font-bold text-[#112428] dark:text-[#F4F4F1] outline-none focus:border-[#0E8A80] sm:px-3.5 sm:text-xs"
                                    >
                                        <option value="popular">Paling Laris</option>
                                        <option value="newest">Produk Terbaru</option>
                                        <option value="price_asc">Harga Terendah</option>
                                        <option value="price_desc">Harga Tertinggi</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Empty State --}}
                        <template x-if="filteredProducts.length === 0">
                            <div class="rounded-2xl border border-dashed border-[#112428]/15 dark:border-white/15 bg-[#F8F8F6] dark:bg-[#0B1215] px-6 py-14 text-center">
                                <p class="text-base font-bold text-[#112428] dark:text-[#F4F4F1]">Produk tidak ditemukan</p>
                                <p class="mt-1.5 text-xs text-[#5C6F73] dark:text-slate-400">
                                    Coba ubah kata kunci pencarian atau atur ulang filter kategori di sebelah kiri.
                                </p>
                                <button
                                    type="button"
                                    @click="resetFilters()"
                                    class="mt-5 cursor-pointer rounded-full bg-[#112428] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                                >
                                    Reset Filter
                                </button>
                            </div>
                        </template>

                        {{-- Grid Kartu Produk --}}
                        <div
                            x-show="filteredProducts.length > 0"
                            class="grid grid-cols-2 md:grid-cols-2 xl:grid-cols-3 gap-2.5 sm:gap-5"
                        >
                            <template x-for="product in paginatedProducts" :key="product.id">
                                <x-product-card
                                    imageSrc="product.card_image || product.image"
                                    imageSrcset="product.card_srcset"
                                />
                            </template>
                        </div>

                        {{-- Bar Pagination Bawah --}}
                        <div
                            x-show="totalPages > 1"
                            class="mt-12 flex items-center justify-between border-t border-[#112428]/[0.08] dark:border-white/10 pt-6 text-xs"
                        >
                            <button
                                type="button"
                                @click="goToPage(currentPage - 1)"
                                :disabled="currentPage === 1"
                                class="inline-flex cursor-pointer items-center gap-1.5 font-semibold text-[#112428] dark:text-[#F4F4F1] transition-colors hover:text-[#0E8A80] disabled:cursor-not-allowed disabled:opacity-35"
                            >
                                <span aria-hidden="true">&larr;</span> Sebelumnya
                            </button>

                            <div class="flex items-center gap-1.5">
                                <template x-for="page in totalPages" :key="page">
                                    <button
                                        type="button"
                                        @click="goToPage(page)"
                                        x-text="page"
                                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-xs transition-colors"
                                        :class="currentPage === page
                                            ? 'bg-[#F4F4F1] dark:bg-[#112428] font-bold text-[#112428] dark:text-[#F4F4F1]'
                                            : 'font-medium text-[#5C6F73] dark:text-slate-400 hover:bg-[#F8F8F6] dark:hover:bg-[#0D262D] hover:text-[#112428] dark:hover:text-white'"
                                    ></button>
                                </template>
                            </div>

                            <button
                                type="button"
                                @click="goToPage(currentPage + 1)"
                                :disabled="currentPage === totalPages"
                                class="inline-flex cursor-pointer items-center gap-1.5 font-semibold text-[#112428] dark:text-[#F4F4F1] transition-colors hover:text-[#0E8A80] disabled:cursor-not-allowed disabled:opacity-35"
                            >
                                Berikutnya <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>
                </div>

                {{-- 4. Rekomendasi "Jelajahi rekomendasi kami" — Menyatu langsung tanpa pemisah pada kanvas #F8F8F6 --}}
                <section
                    id="rekomendasi"
                    class="shop-cv-auto relative z-10 w-full pb-10 pt-14 sm:pb-12 sm:pt-18"
                >
                    <div
                        x-data="scrollReveal"
                        data-reveal-group
                        class="mx-auto max-w-7xl px-5 sm:px-8"
                    >
                        <div data-reveal class="mb-7">
                            <div>
                                <h2 class="text-[26px] font-extrabold leading-[1.08] tracking-[-0.035em] text-[#112428] sm:text-[34px] lg:text-[38px]">
                                    <span x-text="$store.prefs.lang === 'en' ? 'Explore our' : 'Jelajahi'">Jelajahi</span>
                                    <span class="font-serif font-normal italic text-[#0E8A80]" x-text="$store.prefs.lang === 'en' ? 'recommendations' : 'rekomendasi'">rekomendasi</span>
                                    <span x-text="$store.prefs.lang === 'en' ? '' : 'kami'">kami</span>
                                </h2>
                                <p class="mt-2 max-w-2xl text-[13px] leading-relaxed text-[#5C6F73] sm:text-sm" x-text="$store.prefs.lang === 'en' ? 'Most popular electronics in Denpasar with top energy efficiency & official warranty.' : 'Perangkat paling diminati pelanggan Denpasar dengan efisiensi daya terbaik & garansi resmi.'">
                                    Perangkat paling diminati pelanggan Denpasar dengan efisiensi daya terbaik &amp; garansi resmi.
                                </p>
                            </div>
                        </div>

                        {{-- Carousel Kartu Rekomendasi dengan Tombol Previous & Next di Kiri-Kanan Kartu --}}
                        <div data-reveal style="--reveal-delay: 110ms" class="relative">
                            <button
                                type="button"
                                @click="scrollRecommendations(-1)"
                                aria-label="Geser rekomendasi ke kiri"
                                class="absolute left-0 top-1/2 z-20 inline-flex h-9 w-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-[#112428]/14 bg-white/95 text-[#112428] shadow-[0_8px_22px_rgba(17,36,40,0.14)] transition-[transform,color,background-color,border-color] duration-200 hover:scale-105 hover:border-[#0E8A80] hover:bg-[#0E8A80] hover:text-white active:scale-95 sm:-left-3 sm:h-11 sm:w-11 lg:-left-5"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4 sm:h-[18px] sm:w-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                            </button>

                            <button
                                type="button"
                                @click="scrollRecommendations(1)"
                                aria-label="Geser rekomendasi ke kanan"
                                class="absolute right-0 top-1/2 z-20 inline-flex h-9 w-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-[#112428]/14 bg-white/95 text-[#112428] shadow-[0_8px_22px_rgba(17,36,40,0.14)] transition-[transform,color,background-color,border-color] duration-200 hover:scale-105 hover:border-[#0E8A80] hover:bg-[#0E8A80] hover:text-white active:scale-95 sm:-right-3 sm:h-11 sm:w-11 lg:-right-5"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4 sm:h-[18px] sm:w-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>

                            <div class="overflow-hidden py-8 -my-8 -mx-4 [contain:layout_paint]">
                                <div
                                    class="flex transform-gpu transition-transform duration-400 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform [backface-visibility:hidden]"
                                    :style="`transform: translate3d(-${recPage * 100}%, 0, 0)`"
                                >
                                    <template x-for="(pageProducts, pageIndex) in recommendationPages" :key="'rec-page-' + pageIndex">
                                        <div class="w-full shrink-0 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-5 px-4 [contain:layout_style]">
                                            <template x-for="product in pageProducts" :key="'rec-' + product.id">
                                                <x-product-card
                                                    :soft-shadow="true"
                                                    :compact="true"
                                                    imageSrc="product.card_image || product.image"
                                                    imageSrcset="product.card_srcset"
                                                />
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 5. Special Offers — Banner Horizontal Super Kompak di Responsive --}}
                <section id="penawaran" aria-labelledby="shop-special-offers-title" class="relative z-10 w-full pb-2 pt-1 sm:pb-4 sm:pt-2">
                    <div class="mx-auto max-w-7xl px-3 sm:px-6">
                        <div class="relative overflow-hidden rounded-[15px] border border-[#0E8A80]/15 bg-gradient-to-r from-[#567C71] via-[#3E6A60] to-[#2B534B] shadow-[0_12px_28px_-14px_rgba(17,36,40,0.26)] sm:rounded-[22px] lg:rounded-[26px]">
                            {{-- Lapisan cahaya lembut atmosferik terpotong rapi di sudut banner --}}
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden rounded-[15px] sm:rounded-[22px] lg:rounded-[26px]">
                                <div class="h-full w-full bg-[radial-gradient(ellipse_55%_120%_at_34%_45%,rgba(255,255,255,0.16)_0%,rgba(45,212,191,0.06)_45%,transparent_75%)]"></div>
                            </div>

                            {{-- Konten Horizontal: Sangat Ringkas di Mobile (< lg) & Lega di Desktop --}}
                            <div class="relative z-10 flex flex-col items-stretch gap-2 px-3 py-2.5 sm:gap-3 sm:px-5 sm:py-3.5 lg:flex-row lg:items-center lg:justify-between lg:gap-7 lg:py-4 lg:pl-6 lg:pr-9">
                                {{-- Grup Foto Produk + Judul (Sejajar Horizontal Ringkas di Mobile) --}}
                                <div class="flex items-center gap-2.5 sm:gap-3.5 lg:gap-6">
                                    <div class="relative flex h-[48px] w-[48px] shrink-0 items-center justify-center sm:h-[72px] sm:w-[72px] lg:h-[132px] lg:w-[132px]">
                                        <img
                                            src="{{ asset('images/kipas-stand-3d.png') }}"
                                            alt="Krisbow Stand Fan 16 Inch Special Offer"
                                            x-on:error="$event.target.src = 'https://placehold.co/240x320/2B534B/FFFFFF?text=Krisbow+Fan'"
                                            loading="lazy"
                                            decoding="async"
                                            class="pointer-events-none h-full w-full select-none object-contain drop-shadow-[0_6px_12px_rgba(7,22,24,0.34)]"
                                        />
                                    </div>

                                    <div class="min-w-0 text-left lg:max-w-[290px] lg:shrink-0">
                                        <h2 id="shop-special-offers-title" class="text-[14px] font-extrabold leading-[1.15] tracking-[-0.025em] text-white sm:text-[19px] lg:text-[31px]">
                                            <span>Special Offers</span>
                                            <br>
                                            <span class="font-semibold text-white/95" x-text="$store.prefs.lang === 'en' ? 'Up to 25% Off' : 'Diskon hingga 25%'">Diskon hingga 25%</span>
                                        </h2>
                                        <div class="mt-0.5 flex items-baseline gap-1.5 sm:mt-1 sm:gap-2">
                                            <span class="text-[11px] font-bold tabular-nums text-white sm:text-xs lg:text-[15px]">Rp 890.000</span>
                                            <span class="text-[9.5px] tabular-nums text-white/55 line-through sm:text-[11px] lg:text-xs">Rp 1.250.000</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Garis Pemisah Vertikal Halus --}}
                                <div aria-hidden="true" class="hidden h-16 w-px shrink-0 bg-white/25 lg:block"></div>

                                {{-- Sisi Kanan: Tombol Pill Putih "Klaim Promo Ini" + Info Kode Promo --}}
                                <div class="w-full lg:max-w-[440px] lg:flex-1">
                                    <button
                                        type="button"
                                        @click="claimSpecialOffer()"
                                        class="group flex w-full cursor-pointer items-center justify-between gap-2 rounded-[10px] bg-white p-1 pl-3 text-left shadow-[0_6px_16px_rgba(7,22,24,0.14)] transition-[transform,box-shadow] duration-200 hover:-translate-y-0.5 hover:shadow-[0_12px_26px_rgba(7,22,24,0.20)] active:scale-[0.99] sm:rounded-[14px] sm:p-1.5 sm:pl-4 lg:rounded-[16px] lg:pl-5"
                                    >
                                        <span class="text-[11px] font-bold tracking-[-0.01em] text-[#112428] sm:text-xs lg:text-sm" x-text="$store.prefs.lang === 'en' ? 'Claim This Offer' : 'Klaim Promo Ini'">
                                            Klaim Promo Ini
                                        </span>
                                        <span class="inline-flex h-7 shrink-0 items-center justify-center rounded-[8px] bg-[#163D36] px-2.5 text-white transition-colors duration-200 group-hover:bg-[#0E8A80] sm:h-9 sm:rounded-[10px] sm:px-3.5 lg:h-10 lg:rounded-[12px] lg:px-4">
                                            <svg viewBox="0 0 24 24" class="h-3 w-3 sm:h-3.5 sm:w-3.5 lg:h-4 lg:w-4" fill="currentColor" aria-hidden="true">
                                                <path d="M21.426 2.574a1.25 1.25 0 0 0-1.3-.278L2.88 9.21a1.25 1.25 0 0 0 .095 2.35l6.43 2.025 2.025 6.43a1.25 1.25 0 0 0 2.35.095l6.914-17.246a1.25 1.25 0 0 0-.268-1.29ZM11.77 12.23l-1.263 4.01-1.084-3.443 5.207-5.207-2.86 4.64Z" />
                                            </svg>
                                        </span>
                                    </button>

                                    <label class="mt-1.5 flex cursor-pointer items-center gap-1.5 text-[9.5px] leading-snug text-white/90 sm:mt-2 sm:gap-2 sm:text-[11px] lg:text-xs">
                                        <input
                                            type="checkbox"
                                            x-model="offerSubscribed"
                                            class="h-3 w-3 shrink-0 rounded border-white/50 bg-white accent-[#163D36] sm:h-3.5 sm:w-3.5"
                                        >
                                        <span>
                                            <span x-text="$store.prefs.lang === 'en' ? 'Use code' : 'Gunakan kode'">Gunakan kode</span>
                                            <strong class="font-mono font-semibold text-white">YUDINDO25</strong>
                                            <span x-text="$store.prefs.lang === 'en' ? 'for exclusive promos & latest product updates.' : 'untuk promo eksklusif & info produk terbaru.'">untuk promo eksklusif &amp; info produk terbaru.</span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </section>

        {{-- Toast Notifikasi Tambah Keranjang --}}
        <div
            x-cloak
            x-show="cartToast !== ''"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 translate-y-3 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-3 scale-95"
            class="fixed bottom-20 left-5 z-[65] flex items-center gap-2 rounded-full bg-[#112428] px-4 py-2.5 text-xs font-semibold text-white shadow-xl sm:bottom-22 sm:left-6"
            role="status"
            aria-live="polite"
        >
            <span class="flex h-4 w-4 items-center justify-center rounded-full bg-[#0E8A80] text-[10px] text-white">&#10003;</span>
            <span x-text="cartToast"></span>
        </div>

        {{-- Floating Cart Trigger Pill (Muncul saat keranjang terisi) --}}
        <button
            type="button"
            x-cloak
            x-show="totalItems > 0"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 scale-90 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            @click="drawerOpen = true"
            :class="cartPulse ? 'scale-105 ring-4 ring-[#0E8A80]/35 bg-[#0E8A80]' : 'bg-[#112428] hover:bg-[#0D262D]'"
            class="fixed bottom-4 left-4 z-[55] flex cursor-pointer items-center gap-2.5 rounded-full border border-white/15 py-2 pl-2 pr-2.5 text-xs font-semibold text-white shadow-[0_14px_34px_rgba(11,30,34,0.34)] transition-[transform,background-color,box-shadow] duration-200 sm:bottom-6 sm:left-6 sm:gap-3 sm:py-2 sm:pl-2.5 sm:pr-3"
        >
            <span class="relative flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0E8A80] text-white shadow-xs">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="21" r="1" />
                    <circle cx="20" cy="21" r="1" />
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                </svg>
                <span
                    class="absolute -right-1 -top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-white px-1 text-[9.5px] font-extrabold tabular-nums text-[#112428] shadow-xs"
                    x-text="totalItems"
                ></span>
            </span>
            <span class="hidden text-xs font-bold tracking-[-0.01em] text-white sm:inline">Keranjang</span>
            <span
                class="rounded-full bg-white px-2.5 py-1 text-[11px] font-extrabold tabular-nums text-[#112428] shadow-2xs"
                x-text="formatRupiah(totalPrice)"
            ></span>
        </button>

        {{-- 6. Floating Cart Drawer (Slide-Over Keranjang Pesanan) --}}
        <div
            x-cloak
            x-show="drawerOpen"
            class="fixed inset-0 z-[70] flex justify-end"
            role="dialog"
            aria-modal="true"
            aria-labelledby="cart-drawer-title"
        >
            <div
                x-show="drawerOpen"
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="drawerOpen = false"
                class="fixed inset-0 bg-[#112428]/50 backdrop-blur-xs"
            ></div>

            <div
                x-show="drawerOpen"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="relative z-10 flex h-full w-full max-w-md flex-col bg-white dark:bg-[#131E24] shadow-2xl"
            >
                <div class="flex items-center justify-between border-b border-[#112428]/10 dark:border-white/10 px-6 py-5">
                    <div>
                        <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#0E8A80]">Yudindo Elektrik</p>
                        <h2 id="cart-drawer-title" class="mt-0.5 text-lg font-semibold tracking-[-0.02em] text-[#112428] dark:text-[#F4F4F1]">
                            Ringkasan Daftar Pesanan
                        </h2>
                    </div>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        x-show="cart.length > 0"
                        @click="clearCart()"
                        class="cursor-pointer rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[11px] font-semibold text-red-600 transition-colors hover:bg-red-100"
                    >
                        Hapus Semua
                    </button>

                    <button
                        type="button"
                        @click="drawerOpen = false"
                        aria-label="Tutup keranjang"
                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 dark:border-white/10 text-[#112428] dark:text-[#F4F4F1] transition-colors hover:bg-[#F4F4F1] dark:hover:bg-white/5"
                    >
                        &times;
                    </button>
                </div>
                </div>

                <div class="flex-1 overflow-y-auto px-6 py-5">
                    <template x-if="cart.length === 0">
                        <p class="py-12 text-center text-xs text-[#5C6F73] dark:text-slate-400">
                            Keranjang belanja Anda masih kosong. Pilih produk dari katalog untuk mulai memesan.
                        </p>
                    </template>

                    <div class="space-y-4">
                        <template x-for="(item, index) in cart" :key="item.sku + '-' + index">
                            <div class="flex items-start justify-between gap-3 rounded-2xl border border-[#112428]/8 bg-[#F8F8F6] dark:bg-[#0B1215] p-3.5">
                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-1 text-xs font-semibold text-[#112428] dark:text-[#F4F4F1]" x-text="item.name"></p>
                                    <p class="mt-0.5 text-[11px] font-semibold text-[#0E8A80]" x-text="formatRupiah(item.price)"></p>
                                    <template x-if="item.withInstallation">
                                        <span class="mt-1 inline-block rounded-full bg-white dark:bg-[#131E24] px-2 py-0.5 text-[10px] font-medium text-[#5C6F73] dark:text-slate-400">
                                            + Jasa Instalasi Rapi
                                        </span>
                                    </template>
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="updateQty(index, -1)"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 dark:border-white/15 bg-white dark:bg-[#131E24] text-xs font-bold text-[#112428] dark:text-[#F4F4F1] hover:bg-[#F4F4F1] dark:hover:bg-white/5"
                                    >
                                        &minus;
                                    </button>
                                    <span class="w-5 text-center text-xs font-bold tabular-nums" x-text="item.qty"></span>
                                    <button
                                        type="button"
                                        @click="updateQty(index, 1)"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 dark:border-white/15 bg-white dark:bg-[#131E24] text-xs font-bold text-[#112428] dark:text-[#F4F4F1] hover:bg-[#F4F4F1] dark:hover:bg-white/5"
                                    >
                                        +
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="border-t border-[#112428]/10 dark:border-white/10 bg-[#F8F8F6] dark:bg-[#0B1215] px-6 py-5">
                    <div class="mb-4 flex items-center justify-between text-sm">
                        <span class="font-medium text-[#5C6F73] dark:text-slate-400">Estimasi Total</span>
                        <span class="text-base font-bold tabular-nums tracking-[-0.02em] text-[#112428] dark:text-[#F4F4F1]" x-text="formatRupiah(totalPrice)"></span>
                    </div>

                    <a
                        :href="cart.length > 0 ? checkoutWhatsappUrl() : '#'"
                        @click="recordWhatsappCheckout()"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[#112428] px-5 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                        :class="cart.length === 0 ? 'pointer-events-none opacity-40' : ''"
                    >
                        Checkout via WhatsApp Admin <span aria-hidden="true">&#8599;</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Product Detail & Quick Order Modal --}}
        <div
            x-cloak
            x-show="selectedProduct !== null"
            class="fixed inset-0 z-[75] flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="selectedProduct !== null"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="closeDetail()"
                class="fixed inset-0 bg-[#112428]/55 backdrop-blur-xs"
            ></div>

            <template x-if="selectedProduct">
                <div
                    x-show="selectedProduct !== null"
                    x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    data-lenis-prevent
                    @wheel.stop
                    @touchmove.stop
                    class="relative z-10 grid max-h-[90vh] w-full max-w-3xl overflow-y-auto overscroll-contain rounded-[28px] bg-white dark:bg-[#131E24] shadow-2xl md:grid-cols-2"
                >
                    <button
                        type="button"
                        @click="closeDetail()"
                        aria-label="Tutup detail produk"
                        class="absolute right-4 top-4 z-20 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 dark:border-white/10 bg-white dark:bg-[#131E24] text-[#112428] dark:text-[#F4F4F1] hover:bg-[#F4F4F1] dark:hover:bg-white/5"
                    >
                        &times;
                    </button>

                    <div class="relative min-h-[260px] overflow-hidden bg-[#F4F4F1] dark:bg-[#112428] md:min-h-full">
                        <img
                            :src="selectedProduct.card_image_lg || selectedProduct.image"
                            :alt="selectedProduct.name"
                            decoding="async"
                            class="h-full w-full object-cover object-center"
                        >
                    </div>

                    <div class="flex flex-col justify-between p-6 sm:p-8">
                        <div>
                            <span
                                class="inline-block rounded-full bg-[#F4F4F1] dark:bg-[#112428] px-3 py-1 text-[10px] font-semibold text-[#112428] dark:text-[#F4F4F1]"
                                x-text="selectedProduct.category_label"
                            ></span>
                            <h3 class="mt-3 text-xl font-semibold tracking-[-0.025em] text-[#112428] dark:text-[#F4F4F1]" x-text="selectedProduct.name"></h3>
                            <div class="mt-1 flex items-baseline gap-2.5">
                                <p class="text-lg font-bold tabular-nums tracking-[-0.02em] text-[#0E8A80]" x-text="formatRupiah(detailPrice)"></p>
                                <p
                                    x-cloak
                                    x-show="detailOriginalPrice && detailOriginalPrice > detailPrice"
                                    class="text-xs text-[#94A3B8] line-through tabular-nums"
                                    x-text="formatRupiah(detailOriginalPrice)"
                                ></p>
                            </div>
                            <p class="mt-3 text-xs leading-relaxed text-[#5C6F73] dark:text-slate-400" x-text="selectedProduct.description"></p>

                            {{-- Pilihan Jenis / Varian (Watt, PK, Ukuran, dll.) --}}
                            <div
                                x-show="Array.isArray(selectedProduct.variants) && selectedProduct.variants.length > 0"
                                class="mt-4 border-t border-[#112428]/10 pt-3"
                            >
                                <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.14em] text-[#5C6F73]">
                                    Pilih Jenis / Varian
                                </p>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <template x-for="(variant, vIdx) in (selectedProduct.variants || [])" :key="variant.label">
                                        <button
                                            type="button"
                                            @click="detailVariantIndex = vIdx"
                                            :aria-pressed="detailVariantIndex === vIdx ? 'true' : 'false'"
                                            :class="detailVariantIndex === vIdx
                                                ? 'border-[#0E8A80] bg-[#E6F4F2] text-[#0E8A80] font-bold shadow-2xs'
                                                : 'border-[#112428]/12 bg-[#F8F8F6] text-[#112428] hover:border-[#0E8A80]/50'"
                                            class="cursor-pointer rounded-full border px-3 py-1.5 font-mono text-[11px] transition-colors"
                                            x-text="variant.label"
                                        ></button>
                                    </template>
                                </div>
                            </div>

                            <dl class="mt-4 space-y-1.5 border-t border-[#112428]/10 dark:border-white/10 pt-3 text-xs">
                                <template x-for="(val, key) in selectedProduct.specs" :key="key">
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-[#5C6F73] dark:text-slate-400" x-text="key"></dt>
                                        <dd class="text-right font-semibold text-[#112428] dark:text-[#F4F4F1]" x-text="val"></dd>
                                    </div>
                                </template>
                            </dl>

                            <label class="mt-4 flex cursor-pointer items-center gap-2 rounded-xl border border-[#112428]/10 dark:border-white/10 bg-[#F8F8F6] dark:bg-[#0B1215] px-3 py-2.5 text-xs">
                                <input type="checkbox" x-model="withInstallation" class="h-3.5 w-3.5 accent-[#0E8A80]">
                                <span class="font-medium text-[#112428] dark:text-[#F4F4F1]">Tambahkan jasa instalasi rapi teknisi Yudindo</span>
                            </label>
                        </div>

                        <div class="mt-6 space-y-2">
                            <div class="grid grid-cols-2 gap-2">
                                <button
                                    type="button"
                                    @click="addToOrder(selectedProduct, true, activeDetailVariant)"
                                    class="cursor-pointer rounded-full border border-[#112428]/15 dark:border-white/15 bg-white dark:bg-[#131E24] px-4 py-2.5 text-xs font-semibold text-[#112428] dark:text-[#F4F4F1] transition-colors hover:bg-[#F4F4F1] dark:hover:bg-white/5"
                                >
                                    + Keranjang
                                </button>
                                <a
                                    :href="directWhatsappUrl(selectedProduct)"
                                    @click="recordDirectWhatsappOrder(selectedProduct)"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center justify-center rounded-full bg-[#112428] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                                >
                                    Pesan WhatsApp
                                </a>
                            </div>
                            <button
                                type="button"
                                @click="askAiAboutProduct(selectedProduct); closeDetail()"
                                class="w-full cursor-pointer rounded-full bg-[#E6F4F2] dark:bg-white/5 px-4 py-2.5 text-xs font-semibold text-[#0E8A80] transition-colors hover:bg-[#E2F1EC]"
                            >
                                Tanya Spesifikasi &amp; Rekomendasi via AI Advisor
                            </button>
                        </div>
                    </div>

                    {{-- Bagian Ulasan & Komentar Produk (Full Width di Bawah Detail Modal) --}}
                    <div class="border-t border-[#112428]/10 bg-[#F8F8F6] px-6 py-5 sm:px-8 md:col-span-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Ulasan Pembeli</p>
                                <h4 class="mt-0.5 text-sm font-bold text-[#112428]">
                                    Komentar &amp; Rating Produk
                                    <span class="ml-1 rounded-full bg-[#0E8A80]/12 px-2 py-0.5 font-mono text-[10px] font-bold text-[#0E8A80]" x-text="selectedProductReviews.length"></span>
                                </h4>
                            </div>
                        </div>

                        {{-- Daftar Komentar untuk Produk Ini --}}
                        <div class="mt-3.5 space-y-2.5" x-show="selectedProductReviews.length > 0">
                            <template x-for="rev in selectedProductReviews" :key="'prod-rev-' + rev.id">
                                <div class="rounded-2xl border border-[#112428]/10 bg-white px-4 py-3 shadow-2xs">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-[#112428]" x-text="rev.customer"></span>
                                            <span class="flex items-center gap-0.5 text-amber-400" aria-hidden="true">
                                                <template x-for="s in 5" :key="'rs-' + rev.id + '-' + s">
                                                    <svg viewBox="0 0 20 20" class="h-3 w-3" :class="s <= rev.rating ? 'text-amber-400' : 'text-[#112428]/15'" fill="currentColor">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                    </svg>
                                                </template>
                                            </span>
                                        </div>
                                        <span class="text-[10px] text-[#5C6F73]" x-text="rev.date || 'Baru saja'"></span>
                                    </div>
                                    <p class="mt-1.5 text-xs leading-relaxed text-[#5C6F73]" x-text="rev.comment"></p>
                                </div>
                            </template>
                        </div>

                        <p x-show="selectedProductReviews.length === 0" class="mt-3 rounded-xl border border-dashed border-[#112428]/15 bg-white/70 px-4 py-3 text-center text-xs text-[#5C6F73]">
                            Belum ada komentar untuk produk ini. Jadilah yang pertama memberikan ulasan!
                        </p>

                        {{-- Form Tambah Komentar Produk --}}
                        <form @submit.prevent="submitProductReview()" class="mt-4 rounded-2xl border border-[#112428]/12 bg-white p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#112428]">Tulis Komentar Anda</span>
                                <div class="flex items-center gap-1" role="radiogroup" aria-label="Pilih rating bintang">
                                    <template x-for="star in 5" :key="'form-star-' + star">
                                        <button
                                            type="button"
                                            @click="reviewForm.rating = star"
                                            :aria-label="'Beri rating ' + star + ' bintang'"
                                            class="cursor-pointer p-0.5 transition-transform hover:scale-110"
                                        >
                                            <svg viewBox="0 0 20 20" class="h-4 w-4" :class="star <= reviewForm.rating ? 'text-amber-400' : 'text-[#112428]/20'" fill="currentColor">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                            </svg>
                                        </button>
                                    </template>
                                    <span class="ml-1 font-mono text-[11px] font-bold text-[#112428]" x-text="reviewForm.rating + '.0'"></span>
                                </div>
                            </div>

                            <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                                <div class="sm:col-span-1">
                                    <label for="shop-review-name" class="sr-only">Nama Anda</label>
                                    <input
                                        id="shop-review-name"
                                        type="text"
                                        x-model="reviewForm.customer"
                                        required
                                        maxlength="100"
                                        placeholder="Nama Anda"
                                        class="w-full rounded-xl border border-[#112428]/16 bg-[#F8F8F6] px-3 py-2 text-xs text-[#112428] placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                    >
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="shop-review-comment" class="sr-only">Komentar produk</label>
                                    <input
                                        id="shop-review-comment"
                                        type="text"
                                        x-model="reviewForm.comment"
                                        required
                                        maxlength="600"
                                        placeholder="Tulis pengalaman atau pertanyaan Anda tentang produk ini..."
                                        class="w-full rounded-xl border border-[#112428]/16 bg-[#F8F8F6] px-3 py-2 text-xs text-[#112428] placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:bg-white focus:outline-none"
                                    >
                                </div>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                                <p x-show="reviewError !== ''" x-text="reviewError" class="text-[11px] font-semibold text-rose-600"></p>
                                <p x-show="reviewError === ''" class="text-[10.5px] text-[#5C6F73]">Komentar akan tampil dan tercatat langsung di dashboard admin.</p>
                                <button
                                    type="submit"
                                    :disabled="reviewSubmitting"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-[#0E8A80] px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-[#112428] disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    <span x-show="!reviewSubmitting">Kirim Komentar</span>
                                    <span x-cloak x-show="reviewSubmitting">Mengirim...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>
        </div>

        {{-- Modal Detail Special Offer (Sama Persis dengan Special Offers Homepage) --}}
        <div
            x-cloak
            x-show="offerModalOpen"
            x-transition.opacity.duration.200ms
            class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="shop-special-offer-modal-title"
        >
            <div class="absolute inset-0 bg-[#071216]/85 backdrop-blur-sm" @click="closeOfferModal()" aria-hidden="true"></div>

            <div
                x-show="offerModalOpen"
                x-transition:enter="transition duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
                x-transition:enter-start="translate-y-4 scale-[0.98] opacity-0"
                x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                x-transition:leave="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
                x-transition:leave-start="translate-y-0 scale-100 opacity-100"
                x-transition:leave-end="translate-y-3 scale-[0.98] opacity-0"
                data-lenis-prevent
                @wheel.stop
                @touchmove.stop
                class="relative max-h-[90vh] w-full max-w-5xl overflow-y-auto overscroll-contain rounded-[32px] border border-[#112428]/10 bg-[#F8F8F6] p-6 text-[#112428] shadow-2xl sm:p-10"
            >
                <button
                    type="button"
                    @click="closeOfferModal()"
                    aria-label="Tutup detail penawaran"
                    class="absolute right-5 top-5 z-10 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 bg-white text-[#112428] transition hover:bg-[#112428] hover:text-white"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>

                <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                    {{-- Kolom Kiri: Panggung 3D Produk + 4 Thumbnail Sudut Pandang --}}
                    <div class="lg:col-span-6">
                        <div class="relative flex h-72 flex-col items-center justify-center rounded-3xl border border-[#112428]/10 bg-white p-4 sm:h-80">
                            <span class="absolute left-4 top-4 z-10 rounded-full bg-[#E2F1EC] px-3 py-1 font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-[#0E8A80]">
                                ★ Promo Eksklusif Bulan Ini
                            </span>

                            <model-viewer
                                x-ref="shopOfferFanViewer"
                                src="{{ asset('models/kipas-berdiri.glb') }}"
                                poster="{{ asset('images/kipas-stand-3d.png') }}"
                                alt="Model 3D Kipas Angin Krisbow"
                                camera-controls
                                disable-zoom
                                interaction-prompt="none"
                                shadow-intensity="1"
                                exposure="1.05"
                                camera-orbit="0deg 78deg auto"
                                class="h-60 w-full cursor-grab bg-transparent outline-none active:cursor-grabbing sm:h-68"
                                style="--poster-color: transparent;"
                            ></model-viewer>
                        </div>

                        <div class="mt-3.5 grid grid-cols-4 gap-2.5">
                            <template x-for="(angle, index) in offerAngles" :key="'shop-offer-thumb-' + angle.label">
                                <button
                                    type="button"
                                    @click="setOfferAngle(index, angle.deg)"
                                    :class="offerActiveAngle === index
                                        ? 'border-[#112428] bg-white shadow-xs'
                                        : 'border-[#112428]/10 bg-white/60 opacity-75 hover:opacity-100'"
                                    class="flex cursor-pointer flex-col items-center gap-1 rounded-2xl border p-2 transition-all"
                                >
                                    <div class="flex h-10 w-full items-center justify-center" style="perspective: 400px;">
                                        <img
                                            src="{{ asset('images/kipas-stand-3d.png') }}"
                                            :alt="angle.label"
                                            class="h-10 w-full object-contain"
                                            :style="`transform: rotateY(${angle.deg}deg)`"
                                            draggable="false"
                                        >
                                    </div>
                                    <span class="line-clamp-1 font-mono text-[9px] uppercase tracking-wider text-[#5C6F73]" x-text="angle.label"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Info Detail, Pemilih Ukuran & Aksi --}}
                    <div class="lg:col-span-6">
                        <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#0E8A80]">PAKET SIAP PAKAI • GARANSI RESMI</p>
                        <h3 id="shop-special-offer-modal-title" class="mt-2 text-2xl font-black uppercase tracking-tight text-[#112428] sm:text-3xl">
                            KIPAS ANGIN KRISBOW
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-[#5C6F73]">
                            Kipas berdiri 3 bilah aerodinamis dengan 3 tingkat kecepatan, osilasi merata, rangka jaring kokoh, dan garansi motor resmi.
                        </p>

                        <div class="mt-5 flex items-baseline gap-3 tabular-nums">
                            <span class="text-3xl font-extrabold text-[#112428]" x-text="formatRupiah(selectedOfferSize.promoPrice)"></span>
                            <span class="text-sm font-medium text-[#5C6F73]/70 line-through" x-text="formatRupiah(selectedOfferSize.normalPrice)"></span>
                        </div>

                        {{-- Pemilih Ukuran Baling-Baling --}}
                        <div class="mt-6">
                            <p class="mb-2.5 font-mono text-[10px] uppercase tracking-[0.16em] text-[#5C6F73]">Pilih Ukuran Baling-Baling</p>
                            <div class="flex flex-wrap items-center gap-2.5" role="radiogroup" aria-label="Pilih ukuran kipas">
                                <template x-for="(size, sIndex) in offerSizes" :key="'shop-size-' + size.label">
                                    <button
                                        type="button"
                                        role="radio"
                                        :aria-checked="offerActiveSize === sIndex ? 'true' : 'false'"
                                        @click="offerActiveSize = sIndex"
                                        :class="offerActiveSize === sIndex
                                            ? 'bg-[#112428] text-white border-[#112428]'
                                            : 'bg-white text-[#112428] border-[#112428]/15 hover:border-[#112428]'"
                                        class="cursor-pointer rounded-full border px-5 py-2 font-mono text-xs font-semibold transition-all"
                                        x-text="size.label"
                                    ></button>
                                </template>
                            </div>
                        </div>

                        {{-- 2 Tombol Sejajar --}}
                        <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                            <a
                                :href="offerWhatsappUrl"
                                @click="recordSpecialOfferWhatsapp()"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-[#112428] px-6 py-3.5 text-xs font-semibold text-white transition hover:bg-[#0E8A80]"
                            >
                                <span>Klaim via WhatsApp</span>
                                <span aria-hidden="true">↗</span>
                            </a>

                            <button
                                type="button"
                                @click="askOfferGeminiAi()"
                                class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-full border border-[#112428]/20 bg-white px-6 py-3.5 text-xs font-semibold text-[#112428] transition hover:border-[#0E8A80] hover:text-[#0E8A80]"
                            >
                                <span>Tanya Gemini AI ♡</span>
                            </button>
                        </div>

                        {{-- Baris Info Jaminan & Ulasan --}}
                        <div class="mt-6 space-y-2 border-t border-[#112428]/10 pt-5 text-xs text-[#5C6F73]">
                            <div class="flex items-center justify-between">
                                <span>Gratis Instalasi &amp; Garansi Resmi</span>
                                <span class="font-mono text-[10px] uppercase tracking-wider text-[#0E8A80]">✓ TERMASUK</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Ulasan Pelanggan (124)</span>
                                <span class="font-semibold text-[#112428]">★★★★★</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('shopCatalog', ({ products, recommendations = [], categories, whatsapp, reviews = [] }) => ({
            products,
            recommendations,
            categories,
            whatsapp,
            reviews,
            reviewForm: { customer: '', rating: 5, comment: '' },
            reviewSubmitting: false,
            reviewError: '',
            searchQuery: '',
            activeCategory: 'all',
            priceMin: null,
            priceMax: null,
            minRating: 0,
            selectedBrands: [],
            mobileFilterOpen: false,
            onlyNew: false,
            onlyBestSeller: false,
            pricePresets: [
                { label: 'Di bawah 50rb', min: 0, max: 50000 },
                { label: '50rb – 150rb', min: 50000, max: 150000 },
                { label: '150rb – 250rb', min: 150000, max: 250000 },
                { label: '> 250rb', min: 250000, max: null },
            ],
            ratingOptions: [
                { label: 'Semua Rating', value: 0 },
                { label: '5.0', value: 5 },
                { label: '4.0', value: 4 },
                { label: '3.0', value: 3 },
                { label: '2.0', value: 2 },
                { label: '1.0', value: 1 },
            ],
            brandList: ['Daikin', 'LG', 'Samsung', 'Panasonic', 'Sharp', 'Krisbow', 'Sony', 'Philips'],
            sortBy: 'popular',
            currentPage: 1,
            perPage: 9,
            consultInput: '',
            selectedProduct: null,
            detailVariantIndex: 0,
            withInstallation: false,
            cart: [],
            wishlistIds: [],
            recPage: 0,
            recPerPage: 4,
            offerContact: '',
            offerSubscribed: true,
            offerModalOpen: false,
            offerActiveAngle: 0,
            offerActiveSize: 0,
            offerAngles: [
                { label: 'Tampak Depan', deg: 0 },
                { label: 'Samping Kanan', deg: 90 },
                { label: 'Tampak Belakang', deg: 180 },
                { label: 'Samping Kiri', deg: 270 },
            ],
            offerSizes: [
                { label: '16 Inch', promoPrice: 890000, normalPrice: 1250000 },
                { label: '18 Inch', promoPrice: 1090000, normalPrice: 1490000 },
                { label: '20 Inch', promoPrice: 1290000, normalPrice: 1750000 },
            ],
            drawerOpen: false,
            addedProductId: null,
            orderingProductId: null,
            cartPulse: false,
            cartToast: '',
            toastTimer: null,
            addedTimer: null,
            pulseTimer: null,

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
                    detail: { count: this.totalItems },
                }));

                this.updateRecPerPage();
                let resizeTimer = null;
                window.addEventListener('resize', () => {
                    if (resizeTimer) {
                        window.clearTimeout(resizeTimer);
                    }
                    resizeTimer = window.setTimeout(() => this.updateRecPerPage(), 120);
                }, { passive: true });

                this.$watch('cart', (value) => {
                    try {
                        window.localStorage.setItem('yudindo_cart', JSON.stringify(value));
                    } catch {
                        // Ignore storage errors in restricted contexts.
                    }

                    window.dispatchEvent(new CustomEvent('shop:cart-updated', {
                        detail: { count: this.totalItems },
                    }));
                }, { deep: true });
            },

            get subCategories() {
                return this.categories.filter((cat) => cat.slug !== 'all');
            },

            get normalizedPriceMin() {
                return (this.priceMin !== null && this.priceMin !== '' && ! Number.isNaN(Number(this.priceMin)))
                    ? Number(this.priceMin)
                    : null;
            },

            get normalizedPriceMax() {
                return (this.priceMax !== null && this.priceMax !== '' && ! Number.isNaN(Number(this.priceMax)))
                    ? Number(this.priceMax)
                    : null;
            },

            get activeFilterCount() {
                let count = 0;

                if (this.activeCategory !== 'all') {
                    count += 1;
                }
                if (this.searchQuery.trim() !== '') {
                    count += 1;
                }
                if (this.normalizedPriceMin !== null || this.normalizedPriceMax !== null) {
                    count += 1;
                }
                if (this.minRating > 0) {
                    count += 1;
                }
                if (this.selectedBrands.length > 0) {
                    count += this.selectedBrands.length;
                }
                if (this.onlyNew) {
                    count += 1;
                }
                if (this.onlyBestSeller) {
                    count += 1;
                }

                return count;
            },

            get hasActiveFilters() {
                return this.activeFilterCount > 0;
            },

            get filteredProducts() {
                const query = this.searchQuery.trim().toLowerCase();
                const minPrice = this.normalizedPriceMin;
                const maxPrice = this.normalizedPriceMax;

                let list = this.products.filter((item) => {
                    if (this.activeCategory !== 'all' && item.category !== this.activeCategory) {
                        return false;
                    }

                    if (minPrice !== null && item.price < minPrice) {
                        return false;
                    }

                    if (maxPrice !== null && item.price > maxPrice) {
                        return false;
                    }

                    if (this.minRating > 0 && Number(item.rating || 0) < this.minRating) {
                        return false;
                    }

                    if (this.selectedBrands.length > 0 && ! this.selectedBrands.includes(item.brand)) {
                        return false;
                    }

                    if (this.onlyNew && ! item.is_new) {
                        return false;
                    }

                    if (this.onlyBestSeller && item.popularity < 90) {
                        return false;
                    }

                    if (query !== '') {
                        const haystack = `${item.name} ${item.brand} ${item.category} ${item.category_label} ${item.highlight} ${item.sku}`.toLowerCase();
                        return haystack.includes(query);
                    }

                    return true;
                });

                if (this.sortBy === 'price_asc') {
                    list = [...list].sort((a, b) => a.price - b.price);
                } else if (this.sortBy === 'price_desc') {
                    list = [...list].sort((a, b) => b.price - a.price);
                } else if (this.sortBy === 'newest') {
                    list = [...list].sort((a, b) => Number(b.is_new) - Number(a.is_new) || b.id - a.id);
                } else {
                    list = [...list].sort((a, b) => b.popularity - a.popularity);
                }

                return list;
            },

            get totalPages() {
                return Math.max(1, Math.ceil(this.filteredProducts.length / this.perPage));
            },

            get paginatedProducts() {
                const safePage = Math.min(this.currentPage, this.totalPages);
                const start = (safePage - 1) * this.perPage;
                return this.filteredProducts.slice(start, start + this.perPage);
            },

            get visibleRecommendations() {
                if (Array.isArray(this.recommendations) && this.recommendations.length > 0) {
                    return this.recommendations;
                }

                return [...this.products]
                    .sort((a, b) => b.popularity - a.popularity)
                    .slice(0, 8);
            },

            get recommendationPages() {
                const items = this.visibleRecommendations;
                const pages = [];

                for (let i = 0; i < items.length; i += this.recPerPage) {
                    pages.push(items.slice(i, i + this.recPerPage));
                }

                return pages;
            },

            get recTotalPages() {
                return Math.max(1, this.recommendationPages.length);
            },

            get paginatedRecommendations() {
                const start = this.recPage * this.recPerPage;
                return this.visibleRecommendations.slice(start, start + this.recPerPage);
            },

            isWishlisted(id) {
                return this.wishlistIds.includes(id);
            },

            toggleWishlist(id) {
                if (this.isWishlisted(id)) {
                    this.wishlistIds = this.wishlistIds.filter((item) => item !== id);
                    this.showCartToast('Dihapus dari wishlist');
                } else {
                    this.wishlistIds.push(id);
                    this.showCartToast('Disimpan ke wishlist');
                }

                try {
                    window.localStorage.setItem('yudindo_wishlist', JSON.stringify(this.wishlistIds));
                } catch {
                    // Ignore storage errors
                }
            },

            get totalItems() {
                return this.cart.reduce((sum, item) => sum + item.qty, 0);
            },

            get totalPrice() {
                return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            },

            categoryCount(slug) {
                return this.products.filter((item) => item.category === slug).length;
            },

            brandCount(brand) {
                return this.products.filter((item) => item.brand === brand).length;
            },

            isPricePresetActive(min, max) {
                const currentMin = this.normalizedPriceMin;
                const currentMax = this.normalizedPriceMax;

                return currentMin === min && currentMax === max;
            },

            selectPricePreset(min, max) {
                if (this.isPricePresetActive(min, max)) {
                    this.priceMin = null;
                    this.priceMax = null;
                } else {
                    this.priceMin = min;
                    this.priceMax = max;
                }
                this.currentPage = 1;
            },

            selectCategory(slug) {
                this.activeCategory = slug;
                this.currentPage = 1;
            },

            goToPage(page) {
                if (page < 1 || page > this.totalPages) {
                    return;
                }
                this.currentPage = page;
                this.scrollToGrid();
            },

            updateRecPerPage() {
                const width = window.innerWidth;
                const nextCatalogPerPage = width < 1280 ? 10 : 9;
                if (this.perPage !== nextCatalogPerPage) {
                    this.perPage = nextCatalogPerPage;
                    if (this.currentPage > this.totalPages) {
                        this.currentPage = this.totalPages;
                    }
                }

                const nextPerPage = width < 768 ? 2 : (width < 1024 ? 3 : 4);
                if (this.recPerPage !== nextPerPage) {
                    this.recPerPage = nextPerPage;
                    if (this.recPage >= this.recTotalPages) {
                        this.recPage = Math.max(0, this.recTotalPages - 1);
                    }
                }
            },

            recommendationsForPage(pageIndex) {
                const start = pageIndex * this.recPerPage;
                return this.visibleRecommendations.slice(start, start + this.recPerPage);
            },

            scrollRecommendations(direction) {
                const total = this.recTotalPages;
                if (total <= 1) {
                    return;
                }
                this.recPage = (this.recPage + direction + total) % total;
            },

            get selectedOfferSize() {
                return this.offerSizes[this.offerActiveSize] ?? this.offerSizes[0];
            },

            get offerWhatsappUrl() {
                const size = this.selectedOfferSize;
                const message = `Halo Yudindo Elektrik, saya ingin klaim Special Offer Kipas Angin Krisbow (${size.label}) dengan harga promo ${this.formatRupiah(size.promoPrice)} menggunakan kode YUDINDO25.`;
                return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(message)}`;
            },

            ensureModelViewerLoaded() {
                if (window.__yudindoModelViewerLoading || customElements.get('model-viewer')) {
                    return;
                }
                window.__yudindoModelViewerLoading = true;
                const script = document.createElement('script');
                script.type = 'module';
                script.src = 'https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js';
                document.head.appendChild(script);
            },

            claimSpecialOffer() {
                this.ensureModelViewerLoaded();
                this.offerModalOpen = true;
                document.documentElement.classList.add('overflow-hidden');
                document.body.classList.add('overflow-hidden');
                window.lenis?.stop();
            },

            closeOfferModal() {
                if (! this.offerModalOpen) {
                    return;
                }
                this.offerModalOpen = false;
                if (! this.selectedProduct) {
                    document.documentElement.classList.remove('overflow-hidden');
                    document.body.classList.remove('overflow-hidden');
                    window.lenis?.start();
                }
            },

            setOfferAngle(index, deg) {
                this.offerActiveAngle = index;
                const viewer = this.$refs.shopOfferFanViewer;
                if (viewer) {
                    viewer.cameraOrbit = `${deg}deg 78deg auto`;
                }
            },

            recordSpecialOfferWhatsapp() {
                const size = this.selectedOfferSize;
                this.submitWhatsappOrder([{
                    name: `Kipas Angin Krisbow ${size.label} (Promo YUDINDO25)`,
                    sku: 'YD-OFFER-FAN',
                    price: size.promoPrice,
                    qty: 1,
                    withInstallation: true,
                }], size.promoPrice, 'shop_special_offer');
                this.showCartToast('Klaim promo dicatat untuk ACC admin & membuka WhatsApp');
            },

            askOfferGeminiAi() {
                const size = this.selectedOfferSize;
                const message = `Halo Yudindo AI Advisor, saya tertarik dengan Special Offer Kipas Angin Krisbow (${size.label}) seharga ${this.formatRupiah(size.promoPrice)} dengan kode YUDINDO25. Bisa jelaskan spesifikasinya?`;
                this.closeOfferModal();
                window.dispatchEvent(new CustomEvent('advisor:ask', { detail: { message } }));
            },

            submitConsultation() {
                const topic = this.consultInput.trim() || 'Rekomendasi perangkat elektronik berkualitas & hemat daya';
                const message = `Halo Yudindo AI Advisor, saya ingin konsultasi kebutuhan elektronik: ${topic}`;
                window.dispatchEvent(new CustomEvent('advisor:ask', { detail: { message } }));
                this.consultInput = '';
            },

            formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value) || 0);
            },

            scrollToGrid() {
                document.getElementById('shop-grid')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            },

            resetFilters() {
                this.searchQuery = '';
                this.activeCategory = 'all';
                this.priceMin = null;
                this.priceMax = null;
                this.minRating = 0;
                this.selectedBrands = [];
                this.onlyNew = false;
                this.onlyBestSeller = false;
                this.sortBy = 'popular';
                this.currentPage = 1;
            },

            triggerOrder(product) {
                this.orderingProductId = product.id;
                window.setTimeout(() => {
                    this.orderingProductId = null;
                    this.openDetail(product);
                }, 140);
            },

            openDetail(product) {
                this.selectedProduct = product;
                this.detailVariantIndex = product.default_variant_index ?? 0;
                this.withInstallation = false;
                document.documentElement.classList.add('overflow-hidden');
                document.body.classList.add('overflow-hidden');
                window.lenis?.stop();
            },

            get activeDetailVariant() {
                const variants = Array.isArray(this.selectedProduct?.variants) ? this.selectedProduct.variants : [];
                return variants[this.detailVariantIndex] ?? null;
            },

            get detailPrice() {
                return this.activeDetailVariant?.price ?? this.selectedProduct?.price ?? 0;
            },

            get detailOriginalPrice() {
                return this.activeDetailVariant?.original_price ?? this.selectedProduct?.original_price ?? null;
            },

            closeDetail() {
                this.selectedProduct = null;
                this.reviewError = '';
                document.documentElement.classList.remove('overflow-hidden');
                document.body.classList.remove('overflow-hidden');
                window.lenis?.start();
            },

            get selectedProductReviews() {
                if (! this.selectedProduct) {
                    return [];
                }
                return this.reviews.filter(
                    (rev) => Number(rev.product_id) === Number(this.selectedProduct.id)
                        || String(rev.product || '').toLowerCase() === String(this.selectedProduct.name || '').toLowerCase()
                );
            },

            async submitProductReview() {
                if (! this.selectedProduct || this.reviewSubmitting) {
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
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
                    const response = await fetch('{{ route('reviews.store') }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            product_id: this.selectedProduct.id,
                            product: this.selectedProduct.name,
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
                    this.showCartToast('Komentar berhasil dikirim & tercatat di admin');
                } catch {
                    this.reviewError = 'Koneksi bermasalah. Silakan coba beberapa saat lagi.';
                } finally {
                    this.reviewSubmitting = false;
                }
            },

            askAiAboutProduct(product) {
                const variant = this.selectedProduct && this.selectedProduct.id === product.id ? this.activeDetailVariant : null;
                const unitPrice = variant?.price ?? product.price;
                const variantText = variant?.label ? ` (${variant.label})` : '';
                const message = `Halo, saya mau tanya spesifikasi dan detail untuk ${product.name}${variantText} (${this.formatRupiah(unitPrice)})`;
                window.dispatchEvent(new CustomEvent('advisor:ask', { detail: { message } }));
            },

            addToOrder(product, openDrawer = true, variant = null) {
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
                        sku: product.sku,
                        name: itemName,
                        variant: variantLabel,
                        price: unitPrice,
                        qty: 1,
                        withInstallation: this.withInstallation,
                    });
                }

                this.addedProductId = product.id;
                window.clearTimeout(this.addedTimer);
                this.addedTimer = window.setTimeout(() => {
                    this.addedProductId = null;
                }, 900);

                this.cartPulse = true;
                window.clearTimeout(this.pulseTimer);
                this.pulseTimer = window.setTimeout(() => {
                    this.cartPulse = false;
                }, 450);

                this.cartToast = `${product.name} ditambahkan ke keranjang`;
                window.clearTimeout(this.toastTimer);
                this.toastTimer = window.setTimeout(() => {
                    this.cartToast = '';
                }, 2200);

                this.closeDetail();
                if (openDrawer) {
                    this.drawerOpen = true;
                }
            },

            updateQty(index, delta) {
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

            directWhatsappUrl(product) {
                const variant = this.selectedProduct && this.selectedProduct.id === product.id ? this.activeDetailVariant : null;
                const unitPrice = variant?.price ?? product.price;
                const variantText = variant?.label ? ` (${variant.label})` : '';
                const installText = this.withInstallation ? ' + sekalian jasa instalasi rapi' : '';
                const text = `Halo Yudindo Elektrik (Pedungan, Denpasar Selatan), saya ingin memesan ${product.name}${variantText} (${this.formatRupiah(unitPrice)})${installText}. Apakah unit tersedia?`;
                return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(text)}`;
            },

            checkoutWhatsappUrl() {
                const lines = this.cart.map((item, idx) => {
                    const install = item.withInstallation ? ' [+ Jasa Instalasi Rapi]' : '';
                    return `${idx + 1}. ${item.name} x${item.qty} (${this.formatRupiah(item.price * item.qty)})${install}`;
                });

                const text = `Halo Yudindo Elektrik (Jl. Pulau Belitung, Pedungan, Denpasar Selatan), saya ingin memesan:\n${lines.join('\n')}\nEstimasi Total: ${this.formatRupiah(this.totalPrice)}`;
                return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(text)}`;
            },

            submitWhatsappOrder(items, total, source = 'shop_checkout') {
                if (! Array.isArray(items) || items.length === 0) {
                    return;
                }

                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

                fetch('{{ route('checkout.whatsapp.store') }}', {
                    method: 'POST',
                    keepalive: true,
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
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

                this.submitWhatsappOrder(items, this.totalPrice, 'shop_cart');
                this.showCartToast('Pesanan dicatat untuk ACC admin & membuka WhatsApp');
            },

            recordDirectWhatsappOrder(product) {
                if (! product) {
                    return;
                }

                const variant = this.selectedProduct && this.selectedProduct.id === product.id ? this.activeDetailVariant : null;
                const unitPrice = Math.round(Number(variant?.price ?? product.price) || 0);
                const itemName = variant?.label ? `${product.name} (${variant.label})` : product.name;

                this.submitWhatsappOrder([{
                    name: itemName,
                    sku: product.sku ?? null,
                    price: unitPrice,
                    qty: 1,
                    withInstallation: Boolean(this.withInstallation),
                }], unitPrice, 'shop_direct');
                this.showCartToast('Pesanan dicatat untuk ACC admin & membuka WhatsApp');
            },
        }));
    });
</script>
@endpush
