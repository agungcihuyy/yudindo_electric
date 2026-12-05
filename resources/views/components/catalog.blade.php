@props([
    'products' => [
        [
            'sku' => 'AC-INV-001',
            'name' => 'AC Inverter 1 PK',
            'slug' => 'ac-inverter-1-pk',
            'category' => 'pendingin',
            'category_label' => 'Pendingin',
            'brand' => 'Daikin',
            'price' => 4850000,
            'description' => 'AC inverter 1 PK dengan konsumsi daya rendah, pendinginan cepat, dan mode senyap untuk kamar hingga 12 m².',
            'specs' => ['Kapasitas 1 PK', 'Inverter low watt', 'Mode senyap 22 dB', 'Garansi resmi 5 tahun'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia di semua gerai · instalasi bisa dijadwalkan.',
            'image' => 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1000&q=80',
            'tag' => 'TERLARIS',
            'highlight' => '1 PK • 750 W',
        ],
        [
            'sku' => 'TV-4K-055',
            'name' => 'Smart TV 4K 55"',
            'slug' => 'smart-tv-4k-55',
            'category' => 'smart-tv',
            'category_label' => 'Smart TV',
            'brand' => 'Samsung',
            'price' => 7490000,
            'description' => 'Panel 4K HDR10+ dengan bezel tipis, AirPlay & Chromecast, serta opsi pemasangan dinding yang rapi.',
            'specs' => ['55 inci 4K UHD', 'HDR10+', 'Bezel tipis', 'AirPlay & Chromecast'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia untuk pengiriman resmi.',
            'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?auto=format&fit=crop&w=1000&q=80',
            'tag' => 'GARANSI RESMI',
            'highlight' => '55" • 4K UHD',
        ],
        [
            'sku' => 'AUD-SPK-002',
            'name' => 'Speaker Home Audio',
            'slug' => 'speaker-home-audio',
            'category' => 'audio',
            'category_label' => 'Audio',
            'brand' => 'Bose',
            'price' => 2650000,
            'description' => 'Sepasang speaker aktif nirkabel 120 W dengan input optik dan Bluetooth 5.3 untuk ruang tamu.',
            'specs' => ['Hi-Fi 120 W', 'Bluetooth 5.3', 'Input optik', 'Desain compact'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia untuk pengiriman resmi.',
            'image' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=1000&q=80',
            'tag' => 'GARANSI RESMI',
            'highlight' => '120 W • BT 5.3',
        ],
        [
            'sku' => 'WRK-MON-003',
            'name' => 'Monitor Kerja 27" QHD',
            'slug' => 'monitor-kerja-27-qhd',
            'category' => 'workspace',
            'category_label' => 'Workspace',
            'brand' => 'LG',
            'price' => 3790000,
            'description' => 'Panel IPS 99% sRGB dengan USB-C 65 W dan dudukan ergonomis untuk meja kerja yang lebih rapi.',
            'specs' => ['27 inci QHD IPS', '99% sRGB', 'USB-C 65 W', 'Dudukan ergonomis'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia untuk pengiriman resmi.',
            'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=1000&q=80',
            'tag' => 'TERLARIS',
            'highlight' => '27" • QHD',
        ],
        [
            'sku' => 'AUD-HP-004',
            'name' => 'Headphone ANC Studio',
            'slug' => 'headphone-anc-studio',
            'category' => 'audio',
            'category_label' => 'Audio',
            'brand' => 'Sony',
            'price' => 1890000,
            'description' => 'Peredam bising aktif adaptif dengan mikrofon jernih dan baterai tahan lama untuk fokus bekerja.',
            'specs' => ['ANC adaptif', 'Baterai 40 jam', 'Mikrofon jernih', 'Bluetooth multipoint'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia untuk pengiriman resmi.',
            'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1000&q=80',
            'tag' => 'GARANSI RESMI',
            'highlight' => 'ANC • 40 JAM',
        ],
        [
            'sku' => 'ACC-APS-005',
            'name' => 'Air Purifier H13',
            'slug' => 'air-purifier-h13',
            'category' => 'pendingin',
            'category_label' => 'Pendingin',
            'brand' => 'Blueair',
            'price' => 1950000,
            'description' => 'Filtrasi HEPA-13 untuk ruang hingga 45 m² dengan sensor kualitas udara otomatis dan mode tidur.',
            'specs' => ['HEPA-13', 'Cakupan 45 m²', 'Sensor kualitas udara', 'Mode tidur'],
            'stock_status' => 'preorder',
            'stock_note' => 'Pre-order dengan tanggal pengiriman yang dikonfirmasi tim kami.',
            'image' => 'https://images.unsplash.com/photo-1558085165-974d0d4c4a3e?auto=format&fit=crop&w=1000&q=80',
            'tag' => 'GARANSI RESMI',
            'highlight' => 'HEPA-13 • 45 M²',
        ],
    ],
])

@php
    $catalogProducts = collect($products ?? [])
        ->map(fn ($product): array => [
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
            'image' => data_get($product, 'image'),
            'tag' => data_get($product, 'tag'),
            'highlight' => data_get($product, 'highlight'),
        ])
        ->values()
        ->all();
@endphp

<section
    id="produk"
    x-data="productCatalog(@js($catalogProducts))"
    @catalog:search.window="applyHeroSearch($event.detail.query)"
    @filter-catalog.window="applyHeroSearch($event.detail.query)"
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
                        Pendingin
                    </button>

                    <button
                        type="button"
                        class="rounded-full px-5 py-2.5 text-xs sm:text-[13px] font-medium transition-all cursor-pointer"
                        :class="activeCategory === 'smart-tv'
                            ? 'bg-[#111827] text-white shadow-xs'
                            : 'bg-transparent border border-[#112428]/25 text-[#112428] hover:border-[#112428] hover:bg-white/60'"
                        :aria-pressed="activeCategory === 'smart-tv'"
                        @click="activeCategory = 'smart-tv'"
                    >
                        Smart TV
                    </button>

                    <button
                        type="button"
                        class="rounded-full px-5 py-2.5 text-xs sm:text-[13px] font-medium transition-all cursor-pointer"
                        :class="activeCategory === 'audio'
                            ? 'bg-[#111827] text-white shadow-xs'
                            : 'bg-transparent border border-[#112428]/25 text-[#112428] hover:border-[#112428] hover:bg-white/60'"
                        :aria-pressed="activeCategory === 'audio'"
                        @click="activeCategory = 'audio'"
                    >
                        Audio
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

        <div class="grid grid-cols-1 gap-x-7 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="(product, index) in filteredProducts" :key="product.sku">
                <div data-reveal :style="`--reveal-delay: ${(index % 3) * 90}ms`">
                    <article
                        class="group h-full bg-white rounded-[22px] border border-[#112428]/8 p-3.5 flex flex-col justify-between transition-all duration-500 shadow-[0_2px_10px_rgba(17,36,40,0.03)] hover:shadow-[0_14px_30px_rgba(17,36,40,0.06)] hover:border-[#0E8A80]/35 hover:-translate-y-1"
                    >
                        <div class="aspect-[4/3] rounded-[16px] bg-[#F3F4F0] relative overflow-hidden flex items-center justify-center p-6">
                            <span
                                class="absolute left-3 top-3 z-10 bg-white/85 backdrop-blur-xs border border-[#112428]/8 px-2.5 py-1 rounded-full font-mono text-[10px] tracking-wider uppercase text-[#0E8A80]"
                                x-text="product.tag || 'GARANSI RESMI'"
                            ></span>

                            <img
                                :src="product.image"
                                :alt="product.name"
                                class="max-h-full max-w-full object-contain drop-shadow-[0_8px_14px_rgba(17,36,40,0.08)] transition-transform duration-500 ease-out group-hover:scale-[1.04]"
                                loading="lazy"
                            >
                        </div>

                        <div>
                            <div class="mt-4 flex items-center justify-between gap-2">
                                <span
                                    class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#5C6F73]"
                                    x-text="product.category_label"
                                ></span>

                                <span
                                    class="bg-[#F8F8F6] border border-[#112428]/8 text-[#112428]/80 font-mono text-[10px] px-2 py-0.5 rounded-md"
                                    x-text="product.highlight || product.specs[0] || ''"
                                ></span>
                            </div>

                            <h3
                                class="mt-2 text-base sm:text-[17px] font-bold text-[#112428] group-hover:text-[#0E8A80] transition-colors line-clamp-1"
                                x-text="product.name"
                            ></h3>

                            <p
                                class="mt-1 text-xs text-[#5C6F73] leading-relaxed line-clamp-2"
                                x-text="product.description"
                            ></p>

                            <div class="mt-4 pt-3 border-t border-[#112428]/6 flex items-center justify-between">
                                <div>
                                    <p class="font-mono text-[9px] tracking-[0.16em] uppercase text-[#5C6F73]">HARGA</p>
                                    <p class="text-sm sm:text-base font-bold text-[#112428] tabular-nums" x-text="formatPrice(product.price)"></p>
                                </div>

                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#F8F8F6] group-hover:bg-[#112428] text-[#112428] group-hover:text-white border border-[#112428]/10 text-xs font-medium transition-all cursor-pointer"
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
