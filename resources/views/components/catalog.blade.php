
@props([
    'products' => collect(config('yudindo.products', []))->sortBy('sort_order')->values()->all(),
    'reviews' => [],
])


@php
    /**
     * Build responsive image sources without touching the card layout.
     * Local catalog photos ship as multi-megapixel originals, so the grid
     * requests small WebP variants (480/960/1440w) instead of decoding the
     * full 12 MP file for a ~400 px card.
     *
     * @return array{image: string, card_image: string, card_srcset: ?string, detail_image: string, detail_srcset: ?string}
     */
    $imageSources = function (string $image): array {
        $fallback = preg_match('#^https?://#i', $image) === 1 ? $image : asset($image);
        $fallbackSources = [
            'image' => $fallback,
            'card_image' => $fallback,
            'card_srcset' => null,
            'detail_image' => $fallback,
            'detail_srcset' => null,
        ];

        if (preg_match('#^https?://#i', $image) === 1) {
            return $fallbackSources;
        }

        $directory = pathinfo($image, PATHINFO_DIRNAME);
        $basename = pathinfo($image, PATHINFO_FILENAME);
        $variants = [];

        foreach ([480, 960, 1440] as $width) {
            $relative = $directory.'/optimized/'.$basename.'-'.$width.'.webp';

            if (is_file(public_path($relative))) {
                $variants[$width] = asset($relative);
            }
        }

        if ($variants === []) {
            return $fallbackSources;
        }

        $srcset = collect($variants)
            ->map(fn (string $url, int $width): string => $url.' '.$width.'w')
            ->implode(', ');

        return [
            'image' => $fallback,
            'card_image' => $variants[960] ?? reset($variants),
            'card_srcset' => $srcset,
            'detail_image' => $variants[1440] ?? end($variants),
            'detail_srcset' => $srcset,
        ];
    };

    $catalogProducts = collect($products ?? [])
        ->map(function ($product) use ($imageSources): array {
            $sources = $imageSources((string) data_get($product, 'image'));
            $slug = (string) (data_get($product, 'slug') ?: \Illuminate\Support\Str::slug((string) data_get($product, 'name', 'produk')));

            return [
                'sku' => data_get($product, 'sku'),
                'name' => data_get($product, 'name'),
                'slug' => $slug,
                'detail_url' => route('products.show', ['slug' => $slug]),
                'category' => data_get($product, 'category'),
                'category_label' => data_get($product, 'category_label'),
                'brand' => data_get($product, 'brand'),
                'price' => data_get($product, 'price'),
                'original_price' => data_get($product, 'original_price'),
                'discount_label' => data_get($product, 'discount_label'),
                'service_badge' => data_get($product, 'service_badge', 'Garansi Resmi'),
                'rating' => data_get($product, 'rating', 5.0),
                'reviews_count' => data_get($product, 'reviews_count', 0),
                'variants' => array_values((array) data_get($product, 'variants', [])),
                'default_variant_index' => data_get($product, 'default_variant_index', 0),
                'description' => data_get($product, 'description'),
                'specs' => array_values((array) data_get($product, 'specs', [])),
                'stock' => max(0, (int) data_get($product, 'stock', 12)),
                'stock_status' => data_get($product, 'stock_status'),
                'stock_note' => data_get($product, 'stock_note'),
                'image' => $sources['image'],
                'card_image' => $sources['card_image'],
                'card_srcset' => $sources['card_srcset'],
                'detail_image' => $sources['detail_image'],
                'detail_srcset' => $sources['detail_srcset'],
                'tag' => data_get($product, 'tag'),
                'highlight' => data_get($product, 'highlight'),
                'tags' => collect([
                    data_get($product, 'highlight'),
                    data_get($product, 'category_label'),
                    data_get($product, 'tag'),
                ])->filter()->unique()->take(3)->values()->all(),
            ];
        })
        ->values()
        ->all();
@endphp

<section
    id="produk"
    x-data="productCatalog(@js($catalogProducts), @js($reviews))"
    @catalog:search.window="applyHeroSearch($event.detail.query)"
    @filter-catalog.window="applyHeroSearch($event.detail.query)"
    @shop:open-cart.window="cartDrawerOpen = true"
    @shop:cart-cleared.window="cart = []"
    @keydown.escape.window="cartDrawerOpen = false; catMenuOpen = false"
    class="relative z-20 -mt-[2px] overflow-x-clip bg-[#F8F8F6] dark:bg-[#0B1215] py-16 sm:py-24"
>
    <span id="katalog" class="sr-only" aria-hidden="true"></span>

    {{-- Residual mist: starts transparent at the join so the alabaster seam stays borderless, then hangs a soft haze behind the catalog heading. --}}
    <div
        class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-40"
        style="background: linear-gradient(to bottom, rgba(248,248,246,0) 0%, rgba(225,229,224,0.28) 55%, rgba(248,248,246,0) 100%);"
        aria-hidden="true"
    ></div>

    <div x-data="scrollReveal()" data-reveal-group class="container-editorial">
        <div class="relative z-50 mb-7 flex flex-col gap-4 sm:mb-12 sm:gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div data-reveal class="flex flex-col gap-2 sm:flex-row sm:items-start sm:gap-8">
                <p class="font-mono text-[11px] uppercase tracking-[0.18em] text-[#5C6F73] dark:text-slate-400 sm:pt-2" x-text="$store.prefs.t('catalog.eyebrow')">
                    Catalog Produk
                </p>

                <h2 class="text-3xl font-bold leading-[1.12] tracking-tight text-[#112428] dark:text-[#F4F4F1] sm:text-4xl lg:text-[42px]">
                    <span x-text="$store.prefs.t('catalog.titlePrefix')">Koleksi</span> <span class="font-serif italic font-semibold" x-text="$store.prefs.t('catalog.titleAccent')">Terbaik</span>
                </h2>
            </div>

            <div class="flex flex-col gap-3 lg:items-end">
                {{-- Compact Search + Category Dropdown Row (Single sleek row on mobile/tablet, search + pills on desktop) --}}
                <div class="flex w-full items-center gap-2 lg:w-auto">
                    <div class="relative min-w-0 flex-1 lg:w-64 lg:flex-none">
                        <label for="product-search" class="sr-only" x-text="$store.prefs.t('catalog.searchLabel')">Cari produk</label>

                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#5C6F73] dark:text-slate-400" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-3.5-3.5"></path>
                            </svg>
                        </span>

                        <input
                            id="product-search"
                            type="search"
                            x-model="query"
                            :placeholder="$store.prefs.t('catalog.searchPlaceholder')"
                            placeholder="Cari produk..."
                            class="w-full rounded-full border border-[#112428]/18 bg-white/85 py-2 pl-9 pr-3 text-xs text-[#112428] outline-none transition placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:bg-white dark:border-white/15 dark:bg-[#131E24]/90 dark:text-[#F4F4F1] dark:placeholder:text-slate-400 dark:focus:bg-[#0D262D] sm:py-2.5 sm:pl-10 sm:pr-4 sm:text-[13px]"
                        >
                    </div>

                    {{-- Custom Animated Category Dropdown (Mobile & Tablet) --}}
                    <div
                        @click.outside="catMenuOpen = false"
                        class="relative shrink-0 lg:hidden"
                    >
                        <button
                            type="button"
                            @click="catMenuOpen = ! catMenuOpen"
                            :aria-expanded="catMenuOpen.toString()"
                            aria-haspopup="listbox"
                            aria-label="Filter kategori produk"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#112428]/18 bg-[#112428] px-3.5 py-2 text-xs font-semibold text-white shadow-2xs transition-colors hover:bg-[#0E8A80] dark:border-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] sm:px-4 sm:py-2.5"
                        >
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                            </svg>
                            <span class="max-w-[112px] truncate sm:max-w-[150px]" x-text="activeCategoryLabel">Semua Kategori</span>
                            <svg
                                viewBox="0 0 24 24"
                                class="h-3.5 w-3.5 shrink-0 transition-transform duration-200"
                                :class="catMenuOpen ? 'rotate-180' : ''"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>

                        <div
                            x-cloak
                            x-show="catMenuOpen"
                            x-transition:enter="transition ease-out duration-180"
                            x-transition:enter-start="opacity-0 -translate-y-1.5 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-120"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 -translate-y-1.5 scale-95"
                            role="listbox"
                            class="absolute right-0 top-full z-50 mt-2 w-56 origin-top-right rounded-2xl border border-[#112428]/12 bg-white/98 p-1.5 shadow-[0_20px_48px_-14px_rgba(17,36,40,0.22)] backdrop-blur-xl dark:border-white/15 dark:bg-[#131E24]"
                        >
                            <template x-for="cat in categoryOptions" :key="cat.key">
                                <button
                                    type="button"
                                    role="option"
                                    :aria-selected="(activeCategory === cat.key).toString()"
                                    @click="selectCategory(cat.key)"
                                    :class="activeCategory === cat.key
                                        ? 'bg-[#E6F4F2] text-[#0B5F58] font-bold dark:bg-[#0E8A80]/25 dark:text-[#2DD4BF]'
                                        : 'text-[#112428] hover:bg-[#F4F7F6] dark:text-slate-200 dark:hover:bg-white/8'"
                                    class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3 py-2.5 text-left text-xs transition-colors"
                                >
                                    <span x-text="$store.prefs.t(cat.tKey)"></span>
                                    <svg
                                        x-show="activeCategory === cat.key"
                                        viewBox="0 0 24 24"
                                        class="h-3.5 w-3.5 shrink-0 text-[#0E8A80] dark:text-[#2DD4BF]"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Desktop Category Pills --}}
                <div
                    class="hidden lg:flex lg:flex-wrap lg:items-center lg:gap-2"
                    aria-label="Filter kategori produk"
                >
                    <button
                        type="button"
                        class="cursor-pointer rounded-full border px-5 py-2.5 text-[13px] font-semibold transition-all duration-200 active:scale-[0.98]"
                        :class="activeCategory === 'all'
                            ? 'border-[#112428] bg-[#112428] text-white shadow-xs dark:border-[#0E8A80] dark:bg-[#0E8A80]'
                            : 'border-[#112428]/16 bg-white/85 text-[#475D61] hover:border-[#0E8A80] hover:text-[#112428] dark:border-white/15 dark:bg-[#131E24]/80 dark:text-slate-300 dark:hover:border-[#2DD4BF]/60 dark:hover:text-white'"
                        :aria-pressed="activeCategory === 'all'"
                        @click="activeCategory = 'all'"
                        x-text="$store.prefs.t('catalog.categoryAll')"
                    >
                        Semua Kategori
                    </button>

                    <button
                        type="button"
                        class="cursor-pointer rounded-full border px-5 py-2.5 text-[13px] font-semibold transition-all duration-200 active:scale-[0.98]"
                        :class="activeCategory === 'pendingin'
                            ? 'border-[#112428] bg-[#112428] text-white shadow-xs dark:border-[#0E8A80] dark:bg-[#0E8A80]'
                            : 'border-[#112428]/16 bg-white/85 text-[#475D61] hover:border-[#0E8A80] hover:text-[#112428] dark:border-white/15 dark:bg-[#131E24]/80 dark:text-slate-300 dark:hover:border-[#2DD4BF]/60 dark:hover:text-white'"
                        :aria-pressed="activeCategory === 'pendingin'"
                        @click="activeCategory = 'pendingin'"
                        x-text="$store.prefs.t('catalog.categoryPendingin')"
                    >
                        Kipas & Pendingin
                    </button>

                    <button
                        type="button"
                        class="cursor-pointer rounded-full border px-5 py-2.5 text-[13px] font-semibold transition-all duration-200 active:scale-[0.98]"
                        :class="activeCategory === 'energy'
                            ? 'border-[#112428] bg-[#112428] text-white shadow-xs dark:border-[#0E8A80] dark:bg-[#0E8A80]'
                            : 'border-[#112428]/16 bg-white/85 text-[#475D61] hover:border-[#0E8A80] hover:text-[#112428] dark:border-white/15 dark:bg-[#131E24]/80 dark:text-slate-300 dark:hover:border-[#2DD4BF]/60 dark:hover:text-white'"
                        :aria-pressed="activeCategory === 'energy'"
                        @click="activeCategory = 'energy'"
                        x-text="$store.prefs.t('catalog.categoryEnergy')"
                    >
                        Energy
                    </button>

                    <button
                        type="button"
                        class="cursor-pointer rounded-full border px-5 py-2.5 text-[13px] font-semibold transition-all duration-200 active:scale-[0.98]"
                        :class="activeCategory === 'penerangan'
                            ? 'border-[#112428] bg-[#112428] text-white shadow-xs dark:border-[#0E8A80] dark:bg-[#0E8A80]'
                            : 'border-[#112428]/16 bg-white/85 text-[#475D61] hover:border-[#0E8A80] hover:text-[#112428] dark:border-white/15 dark:bg-[#131E24]/80 dark:text-slate-300 dark:hover:border-[#2DD4BF]/60 dark:hover:text-white'"
                        :aria-pressed="activeCategory === 'penerangan'"
                        @click="activeCategory = 'penerangan'"
                        x-text="$store.prefs.t('catalog.categoryPenerangan')"
                    >
                        Lampu & Penerangan
                    </button>

                    <button
                        type="button"
                        class="cursor-pointer rounded-full border px-5 py-2.5 text-[13px] font-semibold transition-all duration-200 active:scale-[0.98]"
                        :class="activeCategory === 'workspace'
                            ? 'border-[#112428] bg-[#112428] text-white shadow-xs dark:border-[#0E8A80] dark:bg-[#0E8A80]'
                            : 'border-[#112428]/16 bg-white/85 text-[#475D61] hover:border-[#0E8A80] hover:text-[#112428] dark:border-white/15 dark:bg-[#131E24]/80 dark:text-slate-300 dark:hover:border-[#2DD4BF]/60 dark:hover:text-white'"
                        :aria-pressed="activeCategory === 'workspace'"
                        @click="activeCategory = 'workspace'"
                        x-text="$store.prefs.t('catalog.categoryWorkspace')"
                    >
                        Workspace
                    </button>
                </div>
            </div>
        </div>

        <div class="relative z-10 grid grid-cols-2 gap-4 sm:gap-7 md:grid-cols-3 lg:gap-8">
            <template x-for="(product, index) in filteredProducts" :key="`${activeCategory}-${product.sku}`">
                <div
                    data-reveal
                    class="h-full transition-all duration-300"
                    :style="`--reveal-delay: ${(index % 3) * 70}ms; animation: catalog-filter-in 320ms cubic-bezier(0.22, 1, 0.36, 1) ${(index % 3) * 55}ms both;`"
                >
                    <x-product-card
                        detailAction="open(product)"
                        wishlistKey="product.sku"
                        imageSrc="product.card_image"
                        imageSrcset="product.card_srcset"
                        formatFn="formatPrice"
                        ctaAction="addToCart(product, false, activeVariant)"
                        addedCheck="addedProductSku === product.sku"
                    />
                </div>
            </template>
        </div>
        <style>
            @keyframes catalog-filter-in {
                from { opacity: 0; transform: translate3d(0, 12px, 0) scale(0.98); }
                to { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
            }
            @media (prefers-reduced-motion: reduce) {
                #produk [data-reveal] { animation: none !important; }
            }
        </style>

        <div class="mt-12 flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-[#112428]/10 dark:border-white/10">
            <p class="text-xs sm:text-sm text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('catalog.showingNote')">
                Menampilkan 6 perangkat pilihan teratas dari koleksi lengkap Yudindo Elektrik.
            </p>

            <a
                href="{{ route('shop.index') }}"
                class="group/btn inline-flex items-center gap-3 px-6 py-3.5 rounded-full bg-[#112428] hover:bg-[#0E8A80] text-white text-xs sm:text-sm font-medium shadow-[0_4px_14px_rgba(17,36,40,0.12)] transition-all duration-300"
            >
                <span x-text="$store.prefs.t('catalog.viewAll')">Lihat Semua Koleksi</span>
                <span class="bg-white/15 dark:bg-[#131E24]/15 px-2 py-0.5 rounded-full font-mono text-[11px]">24+</span>
                <span aria-hidden="true" class="group-hover/btn:translate-x-1 transition-transform">→</span>
            </a>
        </div>

        <div x-cloak x-show="filteredProducts.length === 0" class="mt-12 border-t border-[#112428]/10 dark:border-white/10 pt-10 text-center">
            <p class="text-sm font-semibold text-[#112428] dark:text-[#F4F4F1]" x-text="$store.prefs.t('catalog.emptyTitle')">Belum ada produk yang cocok.</p>
            <p class="mt-2 text-[13px] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('catalog.emptySubtitle')">Coba kata kunci lain atau reset filter untuk melihat seluruh koleksi.</p>

            <button
                type="button"
                class="mt-5 rounded-full bg-[#112428] px-5 py-2.5 text-[11px] font-semibold text-white transition hover:bg-[#0E8A80]"
                @click="activeCategory = 'all'; query = ''"
                x-text="$store.prefs.t('catalog.resetFilter')"
            >
                Reset filter
            </button>
        </div>
    </div>

    <x-product-drawer />
    <x-midtrans-checkout-modal />
</section>
