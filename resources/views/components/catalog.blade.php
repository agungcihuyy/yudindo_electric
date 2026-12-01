@props([
    'products' => [
        [
            'sku' => 'ACC-AC-001',
            'name' => 'AC Inverter 1 PK',
            'slug' => 'ac-inverter-1-pk',
            'category' => 'Pendingin & Udara',
            'category_label' => 'Pendingin & Udara',
            'brand' => 'Daikin',
            'price' => 4850000,
            'description' => 'Konsumsi daya 750 W hemat listrik, senyap 22 dB, termasuk garansi kompresor 5 tahun.',
            'specs' => ['750 W Low Watt', '22 dB Low Noise', 'Garansi Kompresor 5 Tahun'],
            'tag' => 'TERLARIS',
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia untuk pengiriman resmi dengan instalasi rapi oleh tim teknisi kami.',
            'image' => 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'sku' => 'ENT-TV-004',
            'name' => 'Smart TV 4K 55"',
            'slug' => 'smart-tv-4k-55',
            'category' => 'Smart Entertainment',
            'category_label' => 'Smart Entertainment',
            'brand' => 'Samsung',
            'price' => 7490000,
            'description' => 'Panel 4K HDR10+ dengan bezel tipis, mendukung AirPlay & Chromecast serta opsi pasang dinding.',
            'specs' => ['55 INCI 4K UHD', 'HDR10+', 'Bezel Tipis'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia untuk pengiriman resmi.',
            'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'sku' => 'AUD-SPK-002',
            'name' => 'Speaker Home Audio',
            'slug' => 'speaker-home-audio',
            'category' => 'Audio',
            'category_label' => 'Audio',
            'brand' => 'Bose',
            'price' => 2650000,
            'description' => 'Sepasang speaker aktif nirkabel 120 W dengan input optik & Bluetooth 5.3 untuk ruang tamu.',
            'specs' => ['HI-FI 120W', 'Bluetooth 5.3', 'Input Optik'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia untuk pengiriman resmi.',
            'image' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'sku' => 'WRK-LPT-003',
            'name' => 'Monitor Kerja 27" QHD',
            'slug' => 'monitor-kerja-27-qhd',
            'category' => 'Workspace',
            'category_label' => 'Workspace',
            'brand' => 'LG',
            'price' => 3790000,
            'description' => 'Panel IPS 99% sRGB dengan satu kabel USB-C pengisi daya laptop 65 W dan dudukan ergonomis.',
            'specs' => ['27" QHD IPS', '99% sRGB', 'USB-C 65W'],
            'tag' => 'USB-C 65W',
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia untuk pengiriman resmi.',
            'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'sku' => 'AUD-HP-005',
            'name' => 'Headphone ANC Pro',
            'slug' => 'headphone-anc-pro',
            'category' => 'Audio',
            'category_label' => 'Audio',
            'brand' => 'Sony',
            'price' => 1890000,
            'description' => 'Peredam bising aktif adaptif untuk fokus bekerja dan rapat daring dengan mikrofon jernih.',
            'specs' => ['ANC Aktif', '40 Jam Baterai', 'Mikrofon Jernih'],
            'stock_status' => 'in_stock',
            'stock_note' => 'Tersedia untuk pengiriman resmi.',
            'image' => 'https://images.unsplash.com/photo-1493576164268-7e799dfb2d4f8?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'sku' => 'ACC-APS-006',
            'name' => 'Smart Air Purifier H13',
            'slug' => 'smart-air-purifier-h13',
            'category' => 'Pendingin & Udara',
            'category_label' => 'Pendingin & Udara',
            'brand' => 'Blueair',
            'price' => 1950000,
            'description' => 'Filtrasi HEPA-13 untuk ruang hingga 45 m² dengan sensor kualitas udara otomatis & mode tidur.',
            'specs' => ['HEPA-13', '45 m² Coverage', 'Sensor IoT'],
            'stock_status' => 'preorder',
            'stock_note' => 'Pre-order dengan tanggal pengiriman yang ditentukan.',
            'image' => 'https://images.unsplash.com/photo-1558085165-974d0d4c4a3e?auto=format&fit=crop&w=900&q=80',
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
            'tag' => data_get($product, 'tag'),
            'stock_status' => data_get($product, 'stock_status'),
            'stock_note' => data_get($product, 'stock_note'),
            'image' => data_get($product, 'image'),
        ])
        ->take(6)
        ->values()
        ->all();
@endphp

<section
    id="produk"
    x-data="productCatalog(@js($catalogProducts))"
    @catalog:search.window="applyHeroSearch($event.detail.query)"
    @filter-catalog.window="applyHeroSearch($event.detail.query)"
    class="relative scroll-smooth overflow-hidden bg-[#F8F8F6]"
>
    <span id="katalog" class="sr-only" aria-hidden="true"></span>

    <div class="relative z-20 -mt-8 rounded-t-[32px] lg:rounded-t-[48px] bg-[#F8F8F6] shadow-[0_-20px_50px_rgba(9,25,31,0.18)]">
        <div class="bg-[radial-gradient(rgba(17,36,40,0.03)_1px,transparent_1px)] bg-[size:44px_44px]">
            <div x-data="scrollReveal()" data-reveal-group class="container-editorial">
                {{-- Baris 1 — Eyebrow Badge --}}
                <div data-reveal>
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#E2F1EC] px-3 py-1 font-mono text-[10px] uppercase tracking-[0.18em] text-[#0F766E]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0E8A80]" aria-hidden="true"></span>
                        KATALOG RESMI 2026
                    </span>
                </div>

                {{-- Baris 2 — Headline --}}
                <div data-reveal class="mt-5">
                    <h2 class="text-3xl font-bold tracking-tight text-[#112428] leading-[1.12] max-w-xl sm:text-5xl">
                        Kurasi <span class="font-serif italic font-normal">elektronik</span> untuk ruang kerja &amp; hunian.
                    </h2>
                </div>

                {{-- Baris 3 — Deskripsi & Pill Search --}}
                <div data-reveal class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <p class="max-w-md text-sm leading-relaxed text-[#5C6F73]">
                        Semua unit tersedia dengan garansi resmi pabrikan, opsi pengiriman terjadwal, serta layanan instalasi rapi oleh tim teknisi Yudindo Elektrik.
                    </p>

                    <div class="relative w-full rounded-full bg-white px-4 py-2.5 shadow-2xs focus-within:border-[#0E8A80] lg:w-80">
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center text-[#5C6F73]" aria-hidden="true">
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m20 20-3.5-3.5"></path>
                                </svg>
                            </span>
                            <input
                                id="product-search"
                                type="search"
                                x-model="query"
                                placeholder="Cari AC Inverter, Smart TV, audio..."
                                class="w-full bg-transparent py-2 pr-1 pl-7 text-sm text-[#112428] outline-none placeholder:text-[#5C6F73]"
                            >
                        </div>
                    </div>
                </div>

                {{-- Baris 4 — Filter Pill Tabs & Counter Produk --}}
                <div data-reveal class="mt-8 flex flex-wrap items-center justify-between gap-4 pb-2">
                    <div class="flex flex-wrap gap-2" aria-label="Filter kategori produk">
                        <template x-for="category in categories" :key="category.value">
                            <button
                                type="button"
                                class="rounded-full px-4 py-2 text-xs font-medium transition-colors duration-300"
                                :class="activeCategory === category.value
                                    ? 'bg-[#111827] text-white shadow-xs'
                                    : 'border border-slate-200/90 bg-white text-[#5C6F73] hover:border-slate-300 hover:text-[#112428]'"
                                @click="activeCategory = category.value"
                                x-text="category.label"
                            ></button>
                        </template>
                    </div>

                    <p class="font-mono text-[11px] uppercase tracking-[0.16em] text-[#5C6F73]" x-text="'MENAMPILKAN ' + filteredProducts.length + ' PRODUK'"></p>
                </div>

                {{-- Grid Produk --}}
                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <template x-for="(product, index) in filteredProducts" :key="product.sku">
                        <div data-reveal :style="`--reveal-delay: ${(index % 3) * 90}ms`">
                            <article
                                class="group flex h-full flex-col justify-between overflow-hidden rounded-[20px] border border-slate-200/80 bg-white transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(17,36,40,0.06)]"
                                tabindex="0"
                                role="button"
                                :aria-label="`Lihat detail produk: ${product.name}`"
                                @click="quickView(product)"
                                @keydown.enter="quickView(product)"
                            >
                                <div class="aspect-[4/3] w-full overflow-hidden bg-[#EFECE6]">
                                    <img
                                        :src="product.image"
                                        :alt="product.name"
                                        class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                </div>

                                <div class="flex flex-1 flex-col p-5">
                                    <div class="mb-2 flex items-center justify-between gap-2">
                                        <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#5C6F73] sm:text-[11px]" x-text="product.category_label"></p>
                                        <span
                                            x-if="product.tag"
                                            class="rounded-full bg-[#E2F1EC] px-2.5 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-[#0F766E]"
                                            x-text="product.tag"
                                        ></span>
                                        <span
                                            x-if="!product.tag && product.specs && product.specs.length"
                                            class="font-mono text-[10px] uppercase tracking-[0.12em] text-[#5C6F73] sm:text-[11px]"
                                            x-text="product.specs[0]"
                                        ></span>
                                    </div>

                                    <h3 class="mb-1.5 text-lg font-bold tracking-tight text-[#112428]" x-text="product.name"></h3>

                                    <p class="text-xs leading-relaxed text-[#5C6F73] sm:text-[13px] line-clamp-3" x-text="product.description"></p>
                                </div>

                                <div class="flex items-end justify-between gap-3 border-t border-slate-100 px-5 pb-5 pt-3.5">
                                    <div>
                                        <p class="font-mono text-[10px] uppercase tracking-[0.15em] text-[#5C6F73]">HARGA UNIT</p>
                                        <p class="text-base font-bold tabular-nums text-[#112428] sm:text-lg" x-text="formatPrice(product.price)"></p>
                                    </div>

                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#0D262D] px-4 py-2 text-xs font-medium text-white transition-all duration-300 hover:bg-[#0E8A80] cursor-pointer"
                                        @click="quickView(product)"
                                    >
                                        Pesan
                                        <span aria-hidden="true">↗</span>
                                    </button>
                                </div>
                            </article>
                        </div>
                    </template>
                </div>

                <div x-cloak x-show="filteredProducts.length === 0" class="mt-12 border-t border-slate-200/80 pt-10 text-center">
                    <p class="text-sm font-semibold text-[#112428]">Belum ada produk yang cocok.</p>
                    <p class="mt-2 text-[13px] text-[#5C6F73]">Coba kata kunci lain atau reset filter untuk melihat seluruh katalog.</p>
                    <button type="button" class="mt-5 rounded-full bg-[#18181B] px-5 py-2.5 text-[11px] font-semibold text-white transition hover:bg-[#2563EB]" @click="activeCategory = 'all'; query = ''">Reset filter</button>
                </div>
            </div>
        </div>
    </div>

    <x-product-drawer />

    {{-- Quick view spec sheet. --}}
    <template x-teleport="body">
        <div
            x-show="quickViewOpen"
            x-effect="document.body.style.overflow = quickViewOpen ? 'hidden' : ''"
            x-transition:opacity.duration.250ms
            class="fixed inset-0 z-[999] flex items-center justify-center p-4 sm:p-8"
            role="dialog"
            aria-modal="true"
            aria-labelledby="quick-view-title"
            @keydown.escape.window="quickViewClose()"
        >
            <div
                class="absolute inset-0 z-[999] bg-[#09119F]/80 backdrop-blur-sm"
                @click.self="quickViewClose()"
                aria-hidden="true"
            ></div>

            <div
                x-show="quickViewOpen"
                x-transition:enter="transition duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
                x-transition:enter-start="translate-y-4 scale-[0.98] opacity-0"
                x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                x-transition:leave="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
                x-transition:leave-start="translate-y-0 scale-100 opacity-100"
                x-transition:leave-end="translate-y-3 scale-[0.98] opacity-0"
                class="relative max-h-[90vh] w-full max-w-3xl overflow-hidden rounded-3xl bg-[#F8F8F6] shadow-2xl"
            >
                <button
                    type="button"
                    class="absolute right-2 top-2 z-20 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-[#09119F]/90 text-white shadow-lg transition-colors hover:bg-[#0E8A80]"
                    aria-label="Tutup detail produk"
                    @click="quickViewClose()"
                >
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18"></path>
                    </svg>
                </button>

                <div class="grid lg:grid-cols-2">
                    <div class="aspect-[4/3] overflow-hidden bg-[#EFECE6]">
                        <img class="h-full w-full object-cover" :src="selected.image" :alt="selected.name" />
                    </div>

                    <div class="p-6 sm:p-8">
                        <p class="font-mono text-[11px] uppercase tracking-[0.18em] text-[#5C6F73]">
                            <span x-text="selected.category_label"></span>
                            <span aria-hidden="true"> / </span>
                            <span x-text="selected.brand"></span>
                        </p>

                        <h3 id="quick-view-title" class="mt-2 text-2xl font-bold tracking-tight text-[#112428] sm:text-3xl" x-text="selected.name"></h3>

                        <p class="mt-3 text-base font-extrabold tabular-nums text-[#112428] sm:text-lg" x-text="formatPrice(selected.price)"></p>

                        <p class="mt-3 text-[13px] leading-6 text-[#5C6F73]" x-text="selected.description"></p>

                        <template x-if="selected.specs && selected.specs.length > 0">
                            <dl class="mt-5 border-y border-slate-200/80">
                                <template x-for="spec in selected.specs" :key="spec">
                                    <div class="flex items-start gap-3 py-3">
                                        <span class="font-mono text-[10px] text-[#94A3B8]" aria-hidden="true">—</span>
                                        <dd class="text-[13px] leading-6 text-[#112428]" x-text="spec"></dd>
                                    </div>
                                </template>
                            </dl>
                        </template>

                        <p class="mt-4 text-[11px] leading-5 text-[#5C6F73]" x-text="selected.stock_note"></p>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                            <button
                                type="button"
                                class="flex-1 rounded-full bg-[#0E8A80] px-6 py-3 text-center text-[12px] font-semibold text-white transition hover:bg-[#0B6E65]"
                                @click="askProduct(selected)"
                            >
                                Konsultasi dengan Gemini AI
                            </button>
                            <a
                                :href="'https://wa.me/6281234567890?text=' + encodeURIComponent('Halo Yudindo Elektrik, saya tertarik dengan ' + selected.name + ' (' + selected.sku + '). Harga: ' + formatPrice(selected.price) + '.')"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex-1 rounded-full bg-[#111827] px-6 py-3 text-center text-[12px] font-semibold text-white transition hover:bg-[#0E8A80]"
                            >
                                Pesan via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</section>
