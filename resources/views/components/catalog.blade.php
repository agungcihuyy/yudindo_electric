
@props([
    'products' => collect(config('yudindo.products', []))->sortBy('sort_order')->values()->all(),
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

            return [
                'sku' => data_get($product, 'sku'),
                'name' => data_get($product, 'name'),
                'slug' => data_get($product, 'slug'),
                'category' => data_get($product, 'category'),
                'category_label' => data_get($product, 'category_label'),
                'brand' => data_get($product, 'brand'),
                'price' => data_get($product, 'price'),
                'description' => data_get($product, 'description'),
                'specs' => array_values((array) data_get($product, 'specs', [])),
                'stock_status' => data_get($product, 'stock_status'),
                'stock_note' => data_get($product, 'stock_note'),
                'image' => $sources['image'],
                'card_image' => $sources['card_image'],
                'card_srcset' => $sources['card_srcset'],
                'detail_image' => $sources['detail_image'],
                'detail_srcset' => $sources['detail_srcset'],
                'tag' => data_get($product, 'tag'),
                'highlight' => data_get($product, 'highlight'),
            ];
        })
        ->values()
        ->all();
@endphp

<section
    id="produk"
    x-data="productCatalog(@js($catalogProducts))"
    @catalog:search.window="applyHeroSearch($event.detail.query)"
    @filter-catalog.window="applyHeroSearch($event.detail.query)"
    @shop:open-cart.window="cartDrawerOpen = true"
    @keydown.escape.window="cartDrawerOpen = false"
    class="relative z-20 -mt-[2px] overflow-hidden bg-[#F8F8F6] py-16 sm:py-24"
>
    <span id="katalog" class="sr-only" aria-hidden="true"></span>

    {{-- Residual mist: starts transparent at the join so the alabaster seam stays borderless, then hangs a soft haze behind the catalog heading. --}}
    <div
        class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-40"
        style="background: linear-gradient(to bottom, rgba(248,248,246,0) 0%, rgba(225,229,224,0.28) 55%, rgba(248,248,246,0) 100%);"
        aria-hidden="true"
    ></div>

    <div x-data="scrollReveal()" data-reveal-group class="container-editorial">
        <div data-reveal class="mb-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:gap-8">
                <p class="font-mono text-[11px] uppercase tracking-[0.18em] text-[#5C6F73] sm:pt-2">
                    Catalog Produk
                </p>

                <h2 class="text-3xl font-bold leading-[1.12] tracking-tight text-[#112428] sm:text-4xl lg:text-[42px]">
                    Koleksi <span class="font-serif italic font-semibold">Terbaik</span>
                </h2>
            </div>

            <div class="flex flex-col gap-4 lg:items-end">
                <div class="relative w-full sm:w-72">
                    <label for="product-search" class="sr-only">Cari produk</label>

                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#5C6F73]" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-3.5-3.5"></path>
                        </svg>
                    </span>

                    <input
                        id="product-search"
                        type="search"
                        x-model="query"
                        placeholder="Cari produk pilihan..."
                        class="w-full rounded-full border border-[#112428]/20 bg-white/60 py-2.5 pl-10 pr-4 text-[13px] text-[#112428] outline-none transition placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:bg-white"
                    >
                </div>

                <div class="flex flex-wrap gap-2" aria-label="Filter kategori produk">
                    <button
                        type="button"
                        class="rounded-full px-5 py-2.5 text-xs sm:text-[13px] font-medium transition-all cursor-pointer"
                        :class="activeCategory === 'all'
                            ? 'bg-[#111827] text-white shadow-xs'
                            : 'bg-transparent border border-[#112428]/25 text-[#112428] hover:border-[#112428] hover:bg-white/60'"
                        :aria-pressed="activeCategory === 'all'"
                        @click="activeCategory = 'all'"
                    >
                        Semua Kategori
                    </button>

                    <button
                        type="button"
                        class="rounded-full px-5 py-2.5 text-xs sm:text-[13px] font-medium transition-all cursor-pointer"
                        :class="activeCategory === 'pendingin'
                            ? 'bg-[#111827] text-white shadow-xs'
                            : 'bg-transparent border border-[#112428]/25 text-[#112428] hover:border-[#112428] hover:bg-white/60'"
                        :aria-pressed="activeCategory === 'pendingin'"
                        @click="activeCategory = 'pendingin'"
                    >
                        Kipas & Pendingin
                    </button>

                    <button
                        type="button"
                        class="rounded-full px-5 py-2.5 text-xs sm:text-[13px] font-medium transition-all cursor-pointer"
                        :class="activeCategory === 'energy'
                            ? 'bg-[#111827] text-white shadow-xs'
                            : 'bg-transparent border border-[#112428]/25 text-[#112428] hover:border-[#112428] hover:bg-white/60'"
                        :aria-pressed="activeCategory === 'energy'"
                        @click="activeCategory = 'energy'"
                    >
                        Energy
                    </button>

                    <button
                        type="button"
                        class="rounded-full px-5 py-2.5 text-xs sm:text-[13px] font-medium transition-all cursor-pointer"
                        :class="activeCategory === 'penerangan'
                            ? 'bg-[#111827] text-white shadow-xs'
                            : 'bg-transparent border border-[#112428]/25 text-[#112428] hover:border-[#112428] hover:bg-white/60'"
                        :aria-pressed="activeCategory === 'penerangan'"
                        @click="activeCategory = 'penerangan'"
                    >
                        Lampu & Penerangan
                    </button>

                    <button
                        type="button"
                        class="rounded-full px-5 py-2.5 text-xs sm:text-[13px] font-medium transition-all cursor-pointer"
                        :class="activeCategory === 'workspace'
                            ? 'bg-[#111827] text-white shadow-xs'
                            : 'bg-transparent border border-[#112428]/25 text-[#112428] hover:border-[#112428] hover:bg-white/60'"
                        :aria-pressed="activeCategory === 'workspace'"
                        @click="activeCategory = 'workspace'"
                    >
                        Workspace
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3.5 sm:gap-x-7 sm:gap-y-10 lg:grid-cols-3">
            <template x-for="(product, index) in filteredProducts" :key="product.sku">
                <div data-reveal :style="`--reveal-delay: ${(index % 3) * 90}ms`">
                    <article
                        class="group h-full bg-white rounded-[16px] sm:rounded-[22px] border border-[#112428]/8 p-2.5 sm:p-3.5 flex flex-col justify-between transition-all duration-500 shadow-[0_2px_10px_rgba(17,36,40,0.03)] hover:shadow-[0_14px_30px_rgba(17,36,40,0.06)] hover:border-[#0E8A80]/35 hover:-translate-y-1"
                    >
                        <div class="aspect-[4/3] rounded-[12px] sm:rounded-[16px] bg-[#F3F4F0] relative overflow-hidden">
                            <span
                                class="absolute left-2 top-2 sm:left-3 sm:top-3 z-10 bg-white/85 backdrop-blur-xs border border-[#112428]/8 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full font-mono text-[8px] sm:text-[10px] tracking-wider uppercase text-[#0E8A80]"
                                x-text="product.tag || 'GARANSI RESMI'"
                            ></span>

                            <img
                                :src="product.card_image"
                                :srcset="product.card_srcset"
                                sizes="(min-width: 1024px) 30vw, 45vw"
                                :alt="product.name"
                                class="h-full w-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-[1.04]"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                            >
                        </div>

                        <div>
                            <div class="mt-2.5 sm:mt-4 flex flex-wrap items-center justify-between gap-1.5 sm:gap-2">
                                <span
                                    class="font-mono text-[9px] sm:text-[10px] uppercase tracking-[0.14em] sm:tracking-[0.16em] text-[#5C6F73]"
                                    x-text="product.category_label"
                                ></span>

                                <span
                                    class="bg-[#F8F8F6] border border-[#112428]/8 text-[#112428]/80 font-mono text-[9px] sm:text-[10px] px-1.5 sm:px-2 py-0.5 rounded-md"
                                    x-text="product.highlight || product.specs[0] || ''"
                                ></span>
                            </div>

                            <h3
                                class="mt-1.5 sm:mt-2 text-[13px] sm:text-[17px] font-bold text-[#112428] group-hover:text-[#0E8A80] transition-colors line-clamp-1"
                                x-text="product.name"
                            ></h3>

                            <p
                                class="mt-1 text-[11px] sm:text-xs text-[#5C6F73] leading-relaxed line-clamp-2"
                                x-text="product.description"
                            ></p>

                            <div class="mt-3 sm:mt-4 pt-2.5 sm:pt-3 border-t border-[#112428]/6 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-mono text-[8px] sm:text-[9px] tracking-[0.16em] uppercase text-[#5C6F73]">HARGA</p>
                                    <p class="text-xs sm:text-base font-bold text-[#112428] tabular-nums truncate" x-text="formatPrice(product.price)"></p>
                                </div>

                                <button
                                    type="button"
                                    class="shrink-0 inline-flex items-center gap-1 sm:gap-1.5 px-2.5 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-[#F8F8F6] group-hover:bg-[#112428] text-[#112428] group-hover:text-white border border-[#112428]/10 text-[11px] sm:text-xs font-medium transition-all cursor-pointer"
                                    :aria-label="`Lihat detail ${product.name}`"
                                    @click="open(product)"
                                >
                                    Detail
                                    <span aria-hidden="true">↗</span>
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            </template>
        </div>

        <div class="mt-12 flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-[#112428]/10">
            <p class="text-xs sm:text-sm text-[#5C6F73]">
                Menampilkan 6 perangkat pilihan teratas dari koleksi lengkap Yudindo Elektrik.
            </p>

            <a
                href="{{ route('shop.index') }}"
                class="group/btn inline-flex items-center gap-3 px-6 py-3.5 rounded-full bg-[#112428] hover:bg-[#0E8A80] text-white text-xs sm:text-sm font-medium shadow-[0_4px_14px_rgba(17,36,40,0.12)] transition-all duration-300"
            >
                Lihat Semua Koleksi
                <span class="bg-white/15 px-2 py-0.5 rounded-full font-mono text-[11px]">24+</span>
                <span aria-hidden="true" class="group-hover/btn:translate-x-1 transition-transform">→</span>
            </a>
        </div>

        <div x-cloak x-show="filteredProducts.length === 0" class="mt-12 border-t border-[#112428]/10 pt-10 text-center">
            <p class="text-sm font-semibold text-[#112428]">Belum ada produk yang cocok.</p>
            <p class="mt-2 text-[13px] text-[#5C6F73]">Coba kata kunci lain atau reset filter untuk melihat seluruh koleksi.</p>

            <button
                type="button"
                class="mt-5 rounded-full bg-[#112428] px-5 py-2.5 text-[11px] font-semibold text-white transition hover:bg-[#0E8A80]"
                @click="activeCategory = 'all'; query = ''"
            >
                Reset filter
            </button>
        </div>
    </div>

    <x-product-drawer />
</section>
