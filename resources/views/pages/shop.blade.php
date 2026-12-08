@extends('layouts.app')

@section('title', 'Shop & Katalog Produk — Yudindo Elektrik')
@section('meta_description', 'Belanja perangkat elektronik pilihan bergaransi resmi di Yudindo Elektrik Pedungan, Denpasar Selatan. Bisa konsultasi dan nego harga hingga 20% via AI Advisor.')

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
            categories: @js($categories),
            whatsapp: @js($whatsapp),
        })"
        @keydown.escape.window="closeDetail(); drawerOpen = false; mobileFilterOpen = false"
        @shop:open-cart.window="drawerOpen = true"
        @shop:search.window="searchQuery = $event.detail?.query ?? ''; currentPage = 1"
        class="bg-[#F8F8F6] text-[#112428]"
    >
        {{-- 1. Banner Hero Atas dengan Oversized Typography --}}
        <section id="shop-hero" class="relative h-[320px] w-full overflow-hidden bg-[#112428] sm:h-[380px] lg:h-[420px]">
            <img
                src="{{ asset('images/shop/bg.jpeg') }}"
                alt="Interior ruang keluarga modern dengan perangkat elektronik Yudindo Elektrik"
                class="h-full w-full object-cover object-center"
                loading="eager"
                decoding="async"
            >
            {{-- Lapisan gelapan tipis agar teks & navigasi kontras --}}
            <div aria-hidden="true" class="absolute inset-0 bg-black/25"></div>
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-white/75 via-white/30 to-transparent"></div>

            {{-- Oversized Display Text di Tengah-Bawah Banner --}}
            <h1 class="pointer-events-none absolute bottom-4 left-1/2 z-10 -translate-x-1/2 select-none text-[96px] font-extrabold leading-none tracking-tighter text-white/95 sm:bottom-2 sm:text-[148px] lg:text-[190px]">
                Shop
            </h1>
        </section>

        {{-- 2. Overlapping Main Catalog Container (Full-Width Edge-to-Edge) --}}
        <section class="relative z-20 -mt-10 w-full sm:-mt-14">
            <div class="relative w-full overflow-hidden rounded-t-[28px] border-t border-[#112428]/[0.06] bg-white pb-14 pt-7 shadow-[0_-12px_40px_rgba(17,36,40,0.06)] sm:rounded-t-[36px] sm:pt-9">
                {{-- Background katalog: aurora teal lembut tanpa pola garis --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                    {{-- Aurora mesh: blob teal yang bergerak sangat lambat --}}
                    <div class="shop-aurora absolute -right-24 -top-24 h-[420px] w-[420px] rounded-full bg-[radial-gradient(circle,rgba(14,138,128,0.16)_0%,rgba(45,212,191,0.08)_45%,transparent_72%)] blur-3xl"></div>
                    <div class="shop-aurora absolute -left-32 top-1/3 h-[380px] w-[380px] rounded-full bg-[radial-gradient(circle,rgba(45,212,191,0.12)_0%,transparent_70%)] blur-3xl" style="animation-delay: -7s;"></div>
                    <div class="shop-aurora absolute -right-20 bottom-0 h-[300px] w-[300px] rounded-full bg-[radial-gradient(circle,rgba(14,138,128,0.10)_0%,transparent_70%)] blur-3xl" style="animation-delay: -12s;"></div>

                </div>

                <div class="relative z-10 mx-auto max-w-7xl px-5 sm:px-8">
                {{-- Sub-Header Katalog --}}
                <div class="border-b border-[#112428]/[0.08] pb-7">
                    <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0E8A80]">
                        Katalog Produk
                    </p>
                    <h2 class="mt-1.5 text-[22px] font-semibold leading-[1.1] tracking-[-0.035em] text-[#112428] sm:text-[28px]">
                        Semua Kebutuhan <span class="font-serif font-normal italic text-[#0E8A80]">Elektronik</span> Anda
                    </h2>
                    <p class="mt-1.5 text-[13px] leading-relaxed text-[#5C6F73]">
                        Unit baru bergaransi resmi &bull; Pengiriman cepat area Denpasar dari Pedungan
                    </p>
                </div>

                {{-- Toolbar Mobile & Tablet (< lg): Search Bar + Tombol Filter Produk --}}
                <div class="mt-6 flex items-center gap-2.5 lg:hidden">
                    <div class="relative flex-1">
                        <label for="mobile-catalog-search" class="sr-only">Cari produk elektronik</label>
                        <input
                            id="mobile-catalog-search"
                            type="search"
                            x-model="searchQuery"
                            @input="currentPage = 1"
                            placeholder="Cari produk, brand, atau kategori…"
                            class="w-full rounded-full border border-[#112428]/12 bg-[#F8F8F6] py-2 pl-9 pr-4 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 focus:border-[#0E8A80] focus:outline-none"
                        >
                        <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#5C6F73]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="6.5"></circle>
                            <path d="m20 20-3.4-3.4"></path>
                        </svg>
                    </div>

                    <button
                        type="button"
                        @click="mobileFilterOpen = ! mobileFilterOpen"
                        :aria-expanded="mobileFilterOpen.toString()"
                        class="bg-[#112428] text-white rounded-full px-4 py-2 text-xs font-semibold flex items-center gap-2 shrink-0 cursor-pointer transition-colors hover:bg-[#0E8A80]"
                    >
                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                </div>

                {{-- 3. Tata Letak 2 Kolom: Sidebar Filter Kiri + Grid Produk 3 Kolom --}}
                <div id="shop-grid" class="mt-6 flex flex-col items-start gap-8 lg:mt-8 lg:flex-row lg:gap-10">
                    {{-- Backdrop Drawer Filter Mobile (< lg) --}}
                    <div
                        x-show="mobileFilterOpen"
                        x-transition.opacity
                        @click="mobileFilterOpen = false"
                        class="fixed inset-0 z-40 bg-[#112428]/40 backdrop-blur-xs lg:hidden"
                        x-cloak
                    ></div>

                    {{-- Kolom Kiri — Sidebar Kategori & Filter --}}
                    <aside
                        :class="mobileFilterOpen
                            ? 'fixed inset-y-0 left-0 z-50 w-[300px] max-w-[85vw] overflow-y-auto bg-white p-5 shadow-2xl lg:static lg:z-auto lg:w-[240px] lg:max-w-none lg:overflow-visible lg:bg-transparent lg:p-0 lg:shadow-none'
                            : 'hidden lg:block lg:w-[240px]'"
                        class="w-full lg:w-[240px] shrink-0 space-y-6"
                        aria-label="Filter katalog produk"
                    >
                        {{-- Header Drawer Mobile --}}
                        <div class="flex items-center justify-between border-b border-[#112428]/[0.08] pb-3 lg:hidden">
                            <span class="font-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-[#112428]">Filter Produk</span>
                            <button
                                type="button"
                                @click="mobileFilterOpen = false"
                                aria-label="Tutup panel filter"
                                class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/12 text-[#5C6F73] transition-colors hover:bg-[#F4F4F1] hover:text-[#112428]"
                            >
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 6 6 18" />
                                    <path d="m6 6 12 12" />
                                </svg>
                            </button>
                        </div>

                        <div>
                            <h3 class="mb-3 font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5C6F73]">Kategori</h3>

                            {{-- Tree-View Category List --}}
                            <div>
                                <button
                                    type="button"
                                    @click="selectCategory('all')"
                                    class="flex w-full cursor-pointer items-center justify-between rounded-xl px-3 py-2 text-left text-xs transition-colors"
                                    :class="activeCategory === 'all'
                                        ? 'bg-[#F4F4F1] font-bold text-[#112428]'
                                        : 'font-medium text-[#5C6F73] hover:bg-[#F8F8F6] hover:text-[#112428]'"
                                >
                                    <span>Semua Produk</span>
                                    <span
                                        class="rounded-full bg-[#0E8A80] px-2 py-0.5 text-[10px] font-bold text-white"
                                        x-text="products.length"
                                    ></span>
                                </button>

                                <div class="ml-3 mt-2 space-y-1.5 border-l border-[#112428]/12 pl-3.5">
                                    <template x-for="category in subCategories" :key="category.slug">
                                        <button
                                            type="button"
                                            @click="selectCategory(category.slug)"
                                            class="flex w-full cursor-pointer items-center justify-between rounded-lg px-2.5 py-1.5 text-left text-xs transition-colors"
                                            :class="activeCategory === category.slug
                                                ? 'bg-[#F4F4F1] font-bold text-[#112428]'
                                                : 'font-medium text-[#5C6F73] hover:bg-[#F8F8F6] hover:text-[#112428]'"
                                        >
                                            <span x-text="category.label"></span>
                                            <span
                                                class="text-[10px] tabular-nums"
                                                :class="activeCategory === category.slug ? 'font-bold text-[#0E8A80]' : 'text-[#5C6F73]/75'"
                                                x-text="categoryCount(category.slug)"
                                            ></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Blok 1 — Filter Harga (Rentang Harga) --}}
                        <div class="border-t border-[#112428]/[0.08] pt-5" x-data="{ open: true }">
                            <button
                                type="button"
                                @click="open = ! open"
                                :aria-expanded="open.toString()"
                                class="flex w-full cursor-pointer items-center justify-between text-left font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5C6F73] transition-colors hover:text-[#112428]"
                            >
                                <span>Rentang Harga</span>
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-4 w-4 text-[#5C6F73] transition-transform duration-200"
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

                            <div x-show="open" x-collapse class="mt-3.5">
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
                                            class="w-full bg-[#F8F8F6] border border-[#112428]/12 focus:border-[#0E8A80] focus:ring-0 focus:outline-none rounded-xl px-3 py-2 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 tabular-nums"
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
                                            class="w-full bg-[#F8F8F6] border border-[#112428]/12 focus:border-[#0E8A80] focus:ring-0 focus:outline-none rounded-xl px-3 py-2 text-xs text-[#112428] placeholder:text-[#5C6F73]/70 tabular-nums"
                                        >
                                    </div>
                                </div>

                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                    <template x-for="preset in pricePresets" :key="preset.label">
                                        <button
                                            type="button"
                                            @click="selectPricePreset(preset.min, preset.max)"
                                            class="text-[11px] font-medium px-2.5 py-1 rounded-full border transition-colors cursor-pointer"
                                            :class="isPricePresetActive(preset.min, preset.max)
                                                ? 'bg-[#112428] text-white border-[#112428]'
                                                : 'bg-white hover:bg-[#F4F4F1] text-[#5C6F73] border-[#112428]/10'"
                                            x-text="preset.label"
                                        ></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Blok 2 — Filter Rating (Rating Pelanggan) --}}
                        <div class="border-t border-[#112428]/[0.08] pt-5" x-data="{ open: true }">
                            <button
                                type="button"
                                @click="open = ! open"
                                :aria-expanded="open.toString()"
                                class="flex w-full cursor-pointer items-center justify-between text-left font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5C6F73] transition-colors hover:text-[#112428]"
                            >
                                <span>Rating Pelanggan</span>
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-4 w-4 text-[#5C6F73] transition-transform duration-200"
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

                            <div x-show="open" x-collapse class="mt-3.5 space-y-1.5">
                                <template x-for="option in ratingOptions" :key="option.value">
                                    <button
                                        type="button"
                                        @click="minRating = option.value; currentPage = 1"
                                        class="flex w-full cursor-pointer items-center gap-2 rounded-xl px-3 py-2 text-left text-xs transition-colors"
                                        :class="minRating === option.value
                                            ? 'bg-[#F4F4F1] text-[#112428] font-bold'
                                            : 'font-medium text-[#5C6F73] hover:bg-[#F8F8F6] hover:text-[#112428]'"
                                    >
                                        <template x-if="option.value > 0">
                                            <span class="flex items-center gap-0.5 shrink-0" aria-hidden="true">
                                                <template x-for="star in 5" :key="star">
                                                    <svg
                                                        viewBox="0 0 20 20"
                                                        class="h-3.5 w-3.5"
                                                        :class="star <= option.value ? 'text-amber-400' : 'text-[#112428]/15'"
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
                        <div class="border-t border-[#112428]/[0.08] pt-5" x-data="{ open: true }">
                            <button
                                type="button"
                                @click="open = ! open"
                                :aria-expanded="open.toString()"
                                class="flex w-full cursor-pointer items-center justify-between text-left font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5C6F73] transition-colors hover:text-[#112428]"
                            >
                                <span>Merek / Brand</span>
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-4 w-4 text-[#5C6F73] transition-transform duration-200"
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

                            <div x-show="open" x-collapse class="mt-3.5 space-y-0.5">
                                <template x-for="brand in brandList" :key="brand">
                                    <label class="flex items-center justify-between py-1.5 cursor-pointer group">
                                        <span class="flex items-center gap-2.5">
                                            <input
                                                type="checkbox"
                                                :value="brand"
                                                x-model="selectedBrands"
                                                @change="currentPage = 1"
                                                class="h-3.5 w-3.5 rounded border-[#112428]/25 text-[#0E8A80] accent-[#0E8A80] focus:ring-[#0E8A80]/30"
                                            >
                                            <span class="text-xs text-[#112428]/85 group-hover:text-[#112428]" x-text="brand"></span>
                                        </span>
                                        <span class="font-mono text-[10px] text-[#5C6F73] tabular-nums" x-text="brandCount(brand)"></span>
                                    </label>
                                </template>
                            </div>
                        </div>

                        {{-- Filter Tambahan (Accordion / Collapsible) --}}
                        <div class="border-t border-[#112428]/[0.08] pt-5" x-data="{ open: true }">
                            <button
                                type="button"
                                @click="open = ! open"
                                :aria-expanded="open.toString()"
                                class="flex w-full cursor-pointer items-center justify-between text-left font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5C6F73] transition-colors hover:text-[#112428]"
                            >
                                <span>Filter Tambahan</span>
                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-4 w-4 text-[#5C6F73] transition-transform duration-200"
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

                            <div x-show="open" x-collapse class="mt-3.5 space-y-2.5">
                                <label class="flex cursor-pointer items-center justify-between gap-2 rounded-lg px-1 py-1 text-xs text-[#5C6F73] transition-colors hover:text-[#112428]">
                                    <span class="flex items-center gap-2.5">
                                        <input
                                            type="checkbox"
                                            x-model="onlyNew"
                                            @change="currentPage = 1"
                                            class="h-3.5 w-3.5 rounded border-[#112428]/25 accent-[#0E8A80]"
                                        >
                                        <span class="font-medium">Produk Terbaru</span>
                                    </span>
                                    <span class="text-[10px] text-[#5C6F73]/75" x-text="products.filter(p => p.is_new).length"></span>
                                </label>

                                <label class="flex cursor-pointer items-center justify-between gap-2 rounded-lg px-1 py-1 text-xs text-[#5C6F73] transition-colors hover:text-[#112428]">
                                    <span class="flex items-center gap-2.5">
                                        <input
                                            type="checkbox"
                                            x-model="onlyBestSeller"
                                            @change="currentPage = 1"
                                            class="h-3.5 w-3.5 rounded border-[#112428]/25 accent-[#0E8A80]"
                                        >
                                        <span class="font-medium">Paling Laris</span>
                                    </span>
                                    <span class="text-[10px] text-[#5C6F73]/75" x-text="products.filter(p => p.popularity >= 90).length"></span>
                                </label>

                                <label class="flex cursor-pointer items-center justify-between gap-2 rounded-lg px-1 py-1 text-xs text-[#5C6F73] transition-colors hover:text-[#112428]">
                                    <span class="flex items-center gap-2.5">
                                        <input
                                            type="checkbox"
                                            x-model="onlyNegotiable"
                                            @change="currentPage = 1"
                                            class="h-3.5 w-3.5 rounded border-[#112428]/25 accent-[#0E8A80]"
                                        >
                                        <span class="font-medium">Bisa Nego 20%</span>
                                    </span>
                                    <span class="text-[10px] text-[#5C6F73]/75" x-text="products.filter(p => p.negotiable).length"></span>
                                </label>
                            </div>
                        </div>

                        {{-- Tombol Reset Semua Filter --}}
                        <button
                            type="button"
                            x-show="hasActiveFilters"
                            @click="resetFilters()"
                            class="w-full mt-2 py-2.5 px-4 rounded-full border border-[#112428]/15 hover:bg-[#112428] hover:text-white text-[#112428] text-xs font-semibold transition-colors cursor-pointer"
                        >
                            Reset Semua Filter
                        </button>
                    </aside>

                    {{-- Kolom Kanan — Grid Produk 3 Kolom & Pagination --}}
                    <div class="w-full flex-1">
                        {{-- Info Bar --}}
                        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                            <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#5C6F73]">
                                Menampilkan <span class="font-semibold tabular-nums text-[#112428]" x-text="paginatedProducts.length"></span>
                                dari <span class="font-semibold tabular-nums text-[#112428]" x-text="filteredProducts.length"></span> produk
                            </p>

                            <div class="flex items-center gap-2">
                                <label for="shop-sort" class="text-xs text-[#5C6F73]">Urutkan:</label>
                                <select
                                    id="shop-sort"
                                    x-model="sortBy"
                                    @change="currentPage = 1"
                                    class="cursor-pointer rounded-full border border-[#112428]/12 bg-[#F8F8F6] px-3.5 py-1.5 text-xs font-semibold text-[#112428] outline-none focus:border-[#0E8A80]"
                                >
                                    <option value="popular">Paling Laris</option>
                                    <option value="newest">Produk Terbaru</option>
                                    <option value="price_asc">Harga Terendah</option>
                                    <option value="price_desc">Harga Tertinggi</option>
                                </select>
                            </div>
                        </div>

                        {{-- Empty State --}}
                        <template x-if="filteredProducts.length === 0">
                            <div class="rounded-2xl border border-dashed border-[#112428]/15 bg-[#F8F8F6] px-6 py-14 text-center">
                                <p class="text-base font-bold text-[#112428]">Produk tidak ditemukan</p>
                                <p class="mt-1.5 text-xs text-[#5C6F73]">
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

                        {{-- Grid Kartu Produk 3 Kolom --}}
                        <div
                            x-show="filteredProducts.length > 0"
                            class="grid grid-cols-2 gap-x-3.5 gap-y-6 sm:gap-x-5 sm:gap-y-8 xl:grid-cols-3"
                        >
                            <template x-for="product in paginatedProducts" :key="product.id">
                                <article class="flex flex-col">
                                    {{-- 1. Kotak Foto Abu-Abu Lembut --}}
                                    <div
                                        @click="openDetail(product)"
                                        class="group relative flex aspect-square cursor-pointer items-center justify-center overflow-hidden rounded-2xl bg-[#F4F4F1] p-3 sm:p-6"
                                    >
                                        <span
                                            class="absolute right-2 top-2 sm:right-3 sm:top-3 z-10 rounded-full border border-[#112428]/8 bg-white/95 px-2 py-0.5 sm:px-3 sm:py-1 text-[9px] sm:text-[10px] font-semibold text-[#112428] shadow-2xs"
                                            x-text="product.category_label"
                                        ></span>
                                        <img
                                            :src="product.image"
                                            :alt="product.name"
                                            loading="lazy"
                                            class="h-4/5 w-4/5 rounded-xl object-contain transition-transform duration-300 will-change-transform group-hover:scale-105"
                                        >
                                    </div>

                                    {{-- 2. Baris Merek, Nama Produk & Harga --}}
                                    <div class="mt-2.5 sm:mt-3.5">
                                        <p
                                            class="font-mono text-[9px] font-semibold uppercase tracking-[0.16em] text-[#0E8A80]"
                                            x-text="product.brand"
                                        ></p>
                                        <div class="mt-1 flex flex-col gap-0.5 sm:flex-row sm:items-baseline sm:justify-between sm:gap-2">
                                            <h3
                                                @click="openDetail(product)"
                                                class="line-clamp-1 cursor-pointer text-[13px] sm:text-sm font-semibold tracking-[-0.01em] text-[#112428] transition-colors hover:text-[#0E8A80]"
                                                x-text="product.name"
                                            ></h3>
                                            <span
                                                class="shrink-0 text-[13px] sm:text-sm font-bold tabular-nums tracking-[-0.01em] text-[#112428]"
                                                x-text="formatRupiah(product.price)"
                                            ></span>
                                        </div>
                                    </div>

                                    {{-- 3. Baris Rating & Ulasan --}}
                                    <div class="mt-1.5 flex flex-wrap items-center gap-x-1.5 gap-y-0.5 text-[10px] sm:text-[11px] text-[#5C6F73]">
                                        <svg viewBox="0 0 20 20" class="h-3.5 w-3.5 shrink-0 text-amber-400" fill="currentColor" aria-hidden="true">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <span class="font-semibold tabular-nums text-[#112428]" x-text="product.rating"></span>
                                        <span class="tabular-nums" x-text="`(${product.reviews_count} ulasan)`"></span>
                                        <template x-if="product.negotiable">
                                            <span class="font-medium text-[#0E8A80]">&middot; Bisa Nego 20%</span>
                                        </template>
                                    </div>

                                    {{-- 4. Dua Tombol Aksi Berdampingan --}}
                                    <div class="mt-3 sm:mt-3.5 grid grid-cols-1 gap-1.5 sm:grid-cols-2 sm:gap-2">
                                        <button
                                            type="button"
                                            @click="addToOrder(product, false)"
                                            class="cursor-pointer rounded-full border px-2.5 sm:px-3 py-1.5 sm:py-2 text-[11px] font-semibold transition-all duration-200 active:scale-95"
                                            :class="addedProductId === product.id
                                                ? 'border-[#0E8A80] bg-[#0E8A80] text-white shadow-sm'
                                                : 'border-[#112428]/15 bg-white text-[#112428] hover:bg-[#F4F4F1]'"
                                        >
                                            <span x-show="addedProductId !== product.id">Tambah ke Keranjang</span>
                                            <span x-cloak x-show="addedProductId === product.id" class="inline-flex items-center gap-1">
                                                Ditambahkan <span aria-hidden="true">&#10003;</span>
                                            </span>
                                        </button>
                                        <button
                                            type="button"
                                            @click="triggerOrder(product)"
                                            class="cursor-pointer rounded-full bg-[#112428] px-2.5 sm:px-3 py-1.5 sm:py-2 text-[11px] font-semibold text-white transition-all duration-200 hover:bg-[#0E8A80] active:scale-95"
                                            :class="orderingProductId === product.id ? 'scale-95 bg-[#0E8A80]' : ''"
                                        >
                                            Pesan Sekarang
                                        </button>
                                    </div>
                                </article>
                            </template>
                        </div>

                        {{-- Bar Pagination Bawah --}}
                        <div
                            x-show="totalPages > 1"
                            class="mt-12 flex items-center justify-between border-t border-[#112428]/[0.08] pt-6 text-xs"
                        >
                            <button
                                type="button"
                                @click="goToPage(currentPage - 1)"
                                :disabled="currentPage === 1"
                                class="inline-flex cursor-pointer items-center gap-1.5 font-semibold text-[#112428] transition-colors hover:text-[#0E8A80] disabled:cursor-not-allowed disabled:opacity-35"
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
                                            ? 'bg-[#F4F4F1] font-bold text-[#112428]'
                                            : 'font-medium text-[#5C6F73] hover:bg-[#F8F8F6] hover:text-[#112428]'"
                                    ></button>
                                </template>
                            </div>

                            <button
                                type="button"
                                @click="goToPage(currentPage + 1)"
                                :disabled="currentPage === totalPages"
                                class="inline-flex cursor-pointer items-center gap-1.5 font-semibold text-[#112428] transition-colors hover:text-[#0E8A80] disabled:cursor-not-allowed disabled:opacity-35"
                            >
                                Berikutnya <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </section>

        {{-- 4. Rekomendasi "Jelajahi rekomendasi kami" — Carousel Kartu Snap --}}
        <section id="rekomendasi" class="relative w-full overflow-hidden border-t border-[#112428]/[0.06] bg-[#F8F8F6] py-14">
            {{-- Background section rekomendasi: glow teal lembut --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                <div class="absolute left-1/2 top-0 h-64 w-[680px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[radial-gradient(circle,rgba(14,138,128,0.12)_0%,transparent_70%)] blur-2xl"></div>
            </div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
                <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-[#0E8A80]">
                            Pilihan Terbaik Yudindo
                        </p>
                        <h2 class="mt-1.5 text-[22px] font-semibold leading-[1.1] tracking-[-0.035em] text-[#112428] sm:text-[30px]">
                            Jelajahi <span class="font-serif font-normal italic text-[#0E8A80]">rekomendasi</span> kami
                        </h2>
                        <p class="mt-1.5 text-[13px] leading-relaxed text-[#5C6F73]">
                            Perangkat paling diminati pelanggan Denpasar dengan efisiensi daya terbaik &amp; garansi resmi.
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <button
                            type="button"
                            @click="scrollRecommendations(-1)"
                            aria-label="Geser rekomendasi ke kiri"
                            class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-[#112428]/12 bg-white text-[#112428] shadow-sm transition-all duration-200 hover:border-[#0E8A80] hover:text-[#0E8A80] active:scale-95"
                        >
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click="scrollRecommendations(1)"
                            aria-label="Geser rekomendasi ke kanan"
                            class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-[#112428]/12 bg-white text-[#112428] shadow-sm transition-all duration-200 hover:border-[#0E8A80] hover:text-[#0E8A80] active:scale-95"
                        >
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div
                    x-ref="recommendationTrack"
                    class="no-scrollbar flex snap-x snap-mandatory gap-3 sm:gap-4 overflow-x-auto scroll-smooth px-1 pb-3 pt-1"
                >
                    <template x-for="(product, index) in visibleRecommendations" :key="'rec-' + product.id">
                        <article class="group/card flex w-[calc(50%-6px)] shrink-0 snap-start flex-col overflow-hidden rounded-[20px] sm:rounded-[26px] border border-[#112428]/[0.06] bg-white shadow-[0_14px_34px_-20px_rgba(17,36,40,0.30)] ring-1 ring-transparent transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_26px_54px_-24px_rgba(17,36,40,0.42)] hover:ring-[#0E8A80]/20 sm:w-[270px]">
                            <div
                                @click="openDetail(product)"
                                class="group/image relative flex aspect-square cursor-pointer items-center justify-center overflow-hidden bg-gradient-to-b from-[#F6F6F3] to-[#ECEEE8] p-7"
                            >
                                <span class="absolute left-3 top-3 z-10 flex items-center gap-1 rounded-full bg-[#112428] px-2.5 py-1 font-mono text-[9px] font-medium uppercase tracking-[0.16em] text-white">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#2DD4BF]" aria-hidden="true"></span>
                                    <span x-text="'#' + (index + 1)"></span> Rekomendasi
                                </span>
                                <span
                                    class="absolute right-3 top-3 z-10 rounded-full border border-[#112428]/8 bg-white/95 px-3 py-1 text-[10px] font-semibold text-[#112428] shadow-2xs"
                                    x-text="product.category_label"
                                ></span>
                                <img
                                    :src="product.image"
                                    :alt="product.name"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-full w-full object-contain drop-shadow-[0_16px_22px_rgba(17,36,40,0.16)] transition-transform duration-500 will-change-transform group-hover/image:scale-105"
                                >
                                <span class="pointer-events-none absolute inset-x-0 bottom-0 flex items-center justify-center bg-gradient-to-t from-white/90 to-transparent pb-3 pt-8 opacity-0 transition-opacity duration-300 group-hover/image:opacity-100">
                                    <span class="rounded-full bg-[#112428] px-3.5 py-1.5 text-[10px] font-semibold text-white">Lihat Detail</span>
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-mono text-[9px] font-semibold uppercase tracking-[0.14em] text-[#0E8A80]" x-text="product.brand"></p>
                                        <h3
                                            @click="openDetail(product)"
                                            class="mt-0.5 line-clamp-1 cursor-pointer text-sm font-semibold tracking-[-0.01em] text-[#112428] transition-colors hover:text-[#0E8A80]"
                                            x-text="product.name"
                                        ></h3>
                                    </div>
                                    <span class="shrink-0 rounded-full bg-[#0E8A80]/10 px-2 py-1 text-[9px] font-bold uppercase tracking-wider text-[#0E8A80]" x-text="product.wattage"></span>
                                </div>

                                <p class="mt-1 line-clamp-1 text-[11px] text-[#5C6F73]" x-text="product.highlight"></p>

                                <div class="mt-2 flex items-center gap-1.5 text-[11px] text-[#5C6F73]">
                                    <svg viewBox="0 0 20 20" class="h-3.5 w-3.5 shrink-0 text-amber-400" fill="currentColor" aria-hidden="true">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span class="font-semibold text-[#112428]" x-text="product.rating"></span>
                                    <span x-text="`· ${product.reviews_count} ulasan`"></span>
                                    <template x-if="product.negotiable">
                                        <span class="ml-auto shrink-0 rounded-full bg-[#EFF8F5] px-2 py-0.5 text-[9px] font-semibold text-[#0E8A80]">Nego 20%</span>
                                    </template>
                                </div>

                                <div class="mt-auto flex items-end justify-between gap-3 pt-3.5">
                                    <div class="min-w-0">
                                        <p class="font-mono text-[9px] uppercase tracking-[0.14em] text-[#5C6F73]/70">Harga</p>
                                        <p class="truncate text-base font-bold tabular-nums tracking-[-0.02em] text-[#112428]" x-text="formatRupiah(product.price)"></p>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="addToOrder(product, false)"
                                            :aria-label="'Tambah ' + product.name + ' ke keranjang'"
                                            class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border transition-all duration-200 active:scale-95"
                                            :class="addedProductId === product.id
                                                ? 'border-[#0E8A80] bg-[#0E8A80] text-white'
                                                : 'border-[#112428]/15 bg-white text-[#112428] hover:border-[#0E8A80] hover:text-[#0E8A80]'"
                                        >
                                            <span x-show="addedProductId !== product.id" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="9" cy="21" r="1" />
                                                    <circle cx="20" cy="21" r="1" />
                                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                                                </svg>
                                            </span>
                                            <span x-cloak x-show="addedProductId === product.id" aria-hidden="true">&#10003;</span>
                                        </button>

                                        <button
                                            type="button"
                                            @click="triggerOrder(product)"
                                            class="inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full bg-[#112428] px-3.5 text-[11px] font-semibold text-white transition-all duration-200 hover:bg-[#0E8A80] active:scale-95"
                                            :class="orderingProductId === product.id ? 'scale-95 bg-[#0E8A80]' : ''"
                                        >
                                            Pesan
                                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M5 12h14M13 6l6 6-6 6" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>
            </div>
        </section>

        {{-- 5. Special Offers — Card 3D Interaktif Menyesuaikan Ukuran Shop Page --}}
        <x-special-offers variant="shop" />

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
            :class="cartPulse ? 'scale-105 ring-4 ring-[#0E8A80]/30 bg-[#0E8A80]' : 'bg-[#112428] hover:bg-[#0E8A80]'"
            class="fixed bottom-5 left-5 z-[55] flex cursor-pointer items-center gap-2.5 rounded-full px-4 py-3 text-xs font-semibold text-white shadow-[0_14px_32px_rgba(17,36,40,0.28)] transition-all duration-200 sm:bottom-6 sm:left-6"
        >
            <svg viewBox="0 0 24 24" class="h-4 w-4 text-[#2DD4BF]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="21" r="1" />
                <circle cx="20" cy="21" r="1" />
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
            </svg>
            <span>Keranjang (<span x-text="totalItems"></span>)</span>
            <span class="rounded-full bg-white/15 px-2 py-0.5 text-[11px] tabular-nums" x-text="formatRupiah(totalPrice)"></span>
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
                class="relative z-10 flex h-full w-full max-w-md flex-col bg-white shadow-2xl"
            >
                <div class="flex items-center justify-between border-b border-[#112428]/10 px-6 py-5">
                    <div>
                        <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#0E8A80]">Yudindo Elektrik</p>
                        <h2 id="cart-drawer-title" class="mt-0.5 text-lg font-semibold tracking-[-0.02em] text-[#112428]">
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
                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 text-[#112428] transition-colors hover:bg-[#F4F4F1]"
                    >
                        &times;
                    </button>
                </div>
                </div>

                <div class="flex-1 overflow-y-auto px-6 py-5">
                    <template x-if="cart.length === 0">
                        <p class="py-12 text-center text-xs text-[#5C6F73]">
                            Keranjang belanja Anda masih kosong. Pilih produk dari katalog untuk mulai memesan.
                        </p>
                    </template>

                    <div class="space-y-4">
                        <template x-for="(item, index) in cart" :key="item.sku + '-' + index">
                            <div class="flex items-start justify-between gap-3 rounded-2xl border border-[#112428]/8 bg-[#F8F8F6] p-3.5">
                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-1 text-xs font-semibold text-[#112428]" x-text="item.name"></p>
                                    <p class="mt-0.5 text-[11px] font-semibold text-[#0E8A80]" x-text="formatRupiah(item.price)"></p>
                                    <template x-if="item.withInstallation">
                                        <span class="mt-1 inline-block rounded-full bg-white px-2 py-0.5 text-[10px] font-medium text-[#5C6F73]">
                                            + Jasa Instalasi Rapi
                                        </span>
                                    </template>
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="updateQty(index, -1)"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 bg-white text-xs font-bold text-[#112428] hover:bg-[#F4F4F1]"
                                    >
                                        &minus;
                                    </button>
                                    <span class="w-5 text-center text-xs font-bold tabular-nums" x-text="item.qty"></span>
                                    <button
                                        type="button"
                                        @click="updateQty(index, 1)"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 bg-white text-xs font-bold text-[#112428] hover:bg-[#F4F4F1]"
                                    >
                                        +
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="border-t border-[#112428]/10 bg-[#F8F8F6] px-6 py-5">
                    <div class="mb-4 flex items-center justify-between text-sm">
                        <span class="font-medium text-[#5C6F73]">Estimasi Total</span>
                        <span class="text-base font-bold tabular-nums tracking-[-0.02em] text-[#112428]" x-text="formatRupiah(totalPrice)"></span>
                    </div>

                    <a
                        :href="cart.length > 0 ? checkoutWhatsappUrl() : '#'"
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
                    class="relative z-10 grid max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-[28px] bg-white shadow-2xl md:grid-cols-2"
                >
                    <button
                        type="button"
                        @click="closeDetail()"
                        aria-label="Tutup detail produk"
                        class="absolute right-4 top-4 z-20 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 bg-white text-[#112428] hover:bg-[#F4F4F1]"
                    >
                        &times;
                    </button>

                    <div class="relative min-h-[260px] overflow-hidden bg-[#F4F4F1] md:min-h-full">
                        <img
                            :src="selectedProduct.image"
                            :alt="selectedProduct.name"
                            class="h-full w-full object-cover object-center"
                        >
                    </div>

                    <div class="flex flex-col justify-between p-6 sm:p-8">
                        <div>
                            <span
                                class="inline-block rounded-full bg-[#F4F4F1] px-3 py-1 text-[10px] font-semibold text-[#112428]"
                                x-text="selectedProduct.category_label"
                            ></span>
                            <h3 class="mt-3 text-xl font-semibold tracking-[-0.025em] text-[#112428]" x-text="selectedProduct.name"></h3>
                            <p class="mt-1 text-lg font-bold tabular-nums tracking-[-0.02em] text-[#0E8A80]" x-text="formatRupiah(selectedProduct.price)"></p>
                            <p class="mt-3 text-xs leading-relaxed text-[#5C6F73]" x-text="selectedProduct.description"></p>

                            <dl class="mt-4 space-y-1.5 border-t border-[#112428]/10 pt-3 text-xs">
                                <template x-for="(val, key) in selectedProduct.specs" :key="key">
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-[#5C6F73]" x-text="key"></dt>
                                        <dd class="text-right font-semibold text-[#112428]" x-text="val"></dd>
                                    </div>
                                </template>
                            </dl>

                            <label class="mt-4 flex cursor-pointer items-center gap-2 rounded-xl border border-[#112428]/10 bg-[#F8F8F6] px-3 py-2.5 text-xs">
                                <input type="checkbox" x-model="withInstallation" class="h-3.5 w-3.5 accent-[#0E8A80]">
                                <span class="font-medium text-[#112428]">Tambahkan jasa instalasi rapi teknisi Yudindo</span>
                            </label>
                        </div>

                        <div class="mt-6 space-y-2">
                            <div class="grid grid-cols-2 gap-2">
                                <button
                                    type="button"
                                    @click="addToOrder(selectedProduct)"
                                    class="cursor-pointer rounded-full border border-[#112428]/15 bg-white px-4 py-2.5 text-xs font-semibold text-[#112428] transition-colors hover:bg-[#F4F4F1]"
                                >
                                    + Keranjang
                                </button>
                                <a
                                    :href="directWhatsappUrl(selectedProduct)"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center justify-center rounded-full bg-[#112428] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                                >
                                    Pesan WhatsApp
                                </a>
                            </div>
                            <button
                                type="button"
                                @click="askAiToNegotiate(selectedProduct); closeDetail()"
                                class="w-full cursor-pointer rounded-full bg-[#EFF3F1] px-4 py-2.5 text-xs font-semibold text-[#0E8A80] transition-colors hover:bg-[#E2F1EC]"
                            >
                                Tanya Spesifikasi / Nego Diskon 20% via AI Advisor
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('shopCatalog', ({ products, categories, whatsapp }) => ({
            products,
            categories,
            whatsapp,
            searchQuery: '',
            activeCategory: 'all',
            priceMin: null,
            priceMax: null,
            minRating: 0,
            selectedBrands: [],
            mobileFilterOpen: false,
            onlyNew: false,
            onlyBestSeller: false,
            onlyNegotiable: false,
            pricePresets: [
                { label: 'Di bawah 1 Jt', min: 0, max: 1000000 },
                { label: '1 Jt – 5 Jt', min: 1000000, max: 5000000 },
                { label: '5 Jt – 10 Jt', min: 5000000, max: 10000000 },
                { label: '> 10 Jt', min: 10000000, max: null },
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
            withInstallation: false,
            cart: [],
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

                window.dispatchEvent(new CustomEvent('shop:cart-updated', {
                    detail: { count: this.totalItems },
                }));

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
                if (this.onlyNegotiable) {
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

                    if (this.onlyNegotiable && ! item.negotiable) {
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
                return [...this.products]
                    .sort((a, b) => b.popularity - a.popularity)
                    .slice(0, 6);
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

            scrollRecommendations(direction) {
                const track = this.$refs.recommendationTrack;
                if (! track) {
                    return;
                }
                const step = Math.max(280, Math.floor(track.clientWidth * 0.92));
                track.scrollBy({ left: direction * step, behavior: 'smooth' });
            },

            submitConsultation() {
                const topic = this.consultInput.trim() || 'Rekomendasi perangkat elektronik yang cocok & promo nego hingga 20%';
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
                this.onlyNegotiable = false;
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
                this.withInstallation = false;
            },

            closeDetail() {
                this.selectedProduct = null;
            },

            askAiToNegotiate(product) {
                const message = `Halo, saya mau tanya detail dan nego harga untuk ${product.name} (${this.formatRupiah(product.price)})`;
                window.dispatchEvent(new CustomEvent('advisor:ask', { detail: { message } }));
            },

            addToOrder(product, openDrawer = true) {
                const existing = this.cart.find((item) => item.sku === product.sku && item.withInstallation === this.withInstallation);

                if (existing) {
                    existing.qty += 1;
                } else {
                    this.cart.push({
                        sku: product.sku,
                        name: product.name,
                        price: product.price,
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
                const installText = this.withInstallation ? ' + sekalian jasa instalasi rapi' : '';
                const text = `Halo Yudindo Elektrik (Pedungan, Denpasar Selatan), saya ingin memesan ${product.name} (${this.formatRupiah(product.price)})${installText}. Apakah unit tersedia?`;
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
        }));
    });
</script>
@endpush
