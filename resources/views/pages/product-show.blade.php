@extends('layouts.app')

@php
    $mainImage = $product['card_image_lg'] ?: $product['image'];
    $model3dUrl = (string) ($product['slug'] ?? '') === 'krisbow-industrial-fan'
        ? asset('models/kipas-krisbow.glb')
        : ($product['model_3d'] ?? null);
    $seoImageUrl = \Illuminate\Support\Str::startsWith((string) $mainImage, ['http://', 'https://'])
        ? $mainImage
        : url((string) $mainImage);
    $seoStock = max(0, (int) ($product['stock'] ?? 12));
    $seoReviewCount = is_array($productReviews ?? null) ? count($productReviews) : 0;
    $seoRatingValue = $seoReviewCount > 0
        ? round(collect($productReviews)->avg('rating'), 1)
        : (float) ($product['rating'] ?? 5.0);
    $productStructuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => (string) ($product['name'] ?? 'Produk Yudindo Elektrik'),
        'description' => (string) ($product['description'] ?: ($product['highlight'] ?: 'Produk elektronik bergaransi resmi di Yudindo Elektrik.')),
        'sku' => (string) ($product['sku'] ?? ''),
        'image' => [$seoImageUrl],
        'brand' => [
            '@type' => 'Brand',
            'name' => (string) ($product['brand'] ?? 'Yudindo Elektrik'),
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => url()->current(),
            'priceCurrency' => 'IDR',
            'price' => (int) ($product['price'] ?? 0),
            'availability' => $seoStock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
            'seller' => [
                '@type' => 'Organization',
                'name' => 'Yudindo Elektrik',
            ],
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => number_format($seoRatingValue, 1, '.', ''),
            'reviewCount' => max(1, $seoReviewCount),
            'bestRating' => '5',
            'worstRating' => '1',
        ],
    ];
@endphp

@section('title', ($product['name'] ?? 'Detail Produk').' — Yudindo Elektrik')
@section('meta_description', $product['highlight'] ?: ($product['description'] ?: 'Detail spesifikasi, harga, garansi resmi, dan pembayaran online Midtrans di Yudindo Elektrik.'))
@section('og_type', 'product')
@section('og_image', $seoImageUrl)

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($productStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')

    <div
        x-data="productDetailPage({
            product: @js($product),
            reviews: @js($productReviews),
            whatsapp: @js($whatsapp),
            model3dUrl: @js($model3dUrl),
        })"
        @keydown.escape.window="cartDrawerOpen = false; specsModalOpen = false; lightboxOpen = false"
        @shop:open-cart.window="cartDrawerOpen = true"
        @shop:cart-cleared.window="cart = []"
        class="bg-white pb-20 pt-24 text-[#141414] transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F4F4F1] sm:pt-28"
    >
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            {{-- 1. Breadcrumb Bar (Figma Style with Dashed Divider) --}}
            <nav aria-label="Breadcrumb" class="border-t border-dashed border-[#E4E4E7] py-4 text-xs text-[#71717A] dark:border-white/12 dark:text-slate-400">
                <ol class="flex flex-wrap items-center gap-2">
                    <li>
                        <a href="{{ route('home') }}" class="transition-colors hover:text-[#141414] dark:hover:text-white" x-text="$store.prefs.t('nav.home')">Beranda</a>
                    </li>
                    <li aria-hidden="true" class="text-[#A1A1AA] dark:text-slate-600">&rsaquo;</li>
                    <li>
                        <a href="{{ route('shop.index') }}" class="transition-colors hover:text-[#141414] dark:hover:text-white" x-text="$store.prefs.t('nav.shop')">Belanja</a>
                    </li>
                    <li aria-hidden="true" class="text-[#A1A1AA] dark:text-slate-600">&rsaquo;</li>
                    <li class="text-[#71717A] dark:text-slate-400">{{ $product['category_label'] }}</li>
                    <li aria-hidden="true" class="text-[#A1A1AA] dark:text-slate-600">&rsaquo;</li>
                    <li class="line-clamp-1 font-semibold text-[#141414] dark:text-[#F4F4F1]">{{ $product['name'] }}</li>
                </ol>
            </nav>

            {{-- 2. Main Product Hero (2-Column Desktop ~45% Gallery / ~55% Info, Aligned Bottom) --}}
            <section class="grid grid-cols-1 gap-8 pt-2 lg:grid-cols-12 lg:items-stretch lg:gap-12">
                {{-- Left Column (~45%): Clean Main Studio Photo (+ Optional 3D Interactive Tab & Lightbox Zoom) --}}
                <div class="flex lg:col-span-5">
                    <div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-[#F5F5F5] ring-1 ring-inset ring-black/[0.04] dark:bg-[#131E24] dark:ring-white/10 lg:aspect-auto lg:h-full lg:min-h-[460px]">
                        {{-- Studio Photo View --}}
                        <div x-show="mediaTab === 'photo'" class="h-full w-full lg:absolute lg:inset-0">
                            <img
                                src="{{ $mainImage }}"
                                @if (! empty($product['card_srcset']))
                                    srcset="{{ $product['card_srcset'] }}"
                                    sizes="(min-width: 1024px) 42vw, 94vw"
                                @endif
                                alt="{{ $product['name'] }}"
                                @click="openLightbox()"
                                class="h-full w-full cursor-zoom-in object-cover object-center transition-transform duration-500 hover:scale-[1.02]"
                                loading="eager"
                                decoding="async"
                                x-on:error="$event.target.src = 'https://placehold.co/800x900/F5F5F5/141414?text=Yudindo+Elektrik'"
                            >
                        </div>

                        {{-- Interactive 3D Model View (Available for 3D-enabled products like Krisbow Industrial Fan) --}}
                        @if (! empty($model3dUrl))
                            <div
                                x-cloak
                                x-show="mediaTab === '3d'"
                                class="relative flex h-full w-full items-center justify-center bg-[#EEF5F4] dark:bg-[#0D1A1F]"
                            >
                                <template x-if="model3dMounted">
                                    <model-viewer
                                        src="{{ $model3dUrl }}"
                                        alt="Model 3D {{ $product['name'] }}"
                                        camera-controls
                                        auto-rotate
                                        rotation-per-second="18deg"
                                        shadow-intensity="0.45"
                                        exposure="1.05"
                                        interaction-prompt="none"
                                        loading="eager"
                                        class="h-full w-full"
                                    ></model-viewer>
                                </template>
                                <span class="pointer-events-none absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-[#0E8A80] shadow-xs dark:bg-[#131E24]/90 dark:text-[#2DD4BF]">
                                    <span x-text="$store.prefs.pick('Geser untuk Putar 360°', 'Drag to Rotate 360°')">Geser untuk Putar 360&deg;</span>
                                </span>
                            </div>
                        @endif

                        <span
                            x-cloak
                            x-show="mediaTab === 'photo' && discountText !== ''"
                            x-text="discountText"
                            class="absolute left-4 top-4 rounded-full bg-[#141414] px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-[0.12em] text-white shadow-xs dark:bg-[#0E8A80]"
                        ></span>

                        {{-- Zoom + Share Floating Buttons --}}
                        <div class="absolute right-4 top-4 z-10 flex flex-col gap-2">
                            <button
                                type="button"
                                x-show="mediaTab === 'photo'"
                                @click="openLightbox()"
                                :title="$store.prefs.pick('Perbesar foto', 'Zoom photo')"
                                :aria-label="$store.prefs.pick('Perbesar foto', 'Zoom photo')"
                                class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-white/95 text-[#141414] shadow-sm backdrop-blur-xs transition-colors hover:bg-[#141414] hover:text-white dark:bg-[#131E24]/95 dark:text-[#F4F4F1] dark:hover:bg-[#0E8A80]"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m21 21-4.3-4.3" />
                                    <path d="M11 8v6" />
                                    <path d="M8 11h6" />
                                </svg>
                            </button>

                            <button
                                type="button"
                                @click="shareProduct()"
                                :title="$store.prefs.pick('Bagikan produk', 'Share product')"
                                :aria-label="$store.prefs.pick('Bagikan produk', 'Share product')"
                                class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-white/95 text-[#141414] shadow-sm backdrop-blur-xs transition-colors hover:bg-[#141414] hover:text-white dark:bg-[#131E24]/95 dark:text-[#F4F4F1] dark:hover:bg-[#0E8A80]"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                    <polyline points="16 6 12 2 8 6" />
                                    <line x1="12" y1="2" x2="12" y2="15" />
                                </svg>
                            </button>
                        </div>

                        @if (! empty($product['service_badge']))
                            <span x-show="mediaTab === 'photo'" class="absolute bottom-4 left-4 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-semibold text-[#0E8A80] shadow-xs dark:bg-[#131E24]/95 dark:text-[#2DD4BF]">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                                <span>{{ $product['service_badge'] }}</span>
                            </span>
                        @endif

                        {{-- Segmented Studio Photo / 3D Interactive Switcher --}}
                        @if (! empty($model3dUrl))
                            <div
                                role="tablist"
                                aria-label="Mode tampilan produk"
                                class="absolute bottom-4 right-4 z-10 inline-flex items-center rounded-full border border-[#112428]/12 bg-white/95 p-1 text-[11px] font-bold shadow-sm backdrop-blur-xs dark:border-white/15 dark:bg-[#131E24]/95"
                            >
                                <button
                                    type="button"
                                    role="tab"
                                    :aria-selected="mediaTab === 'photo'"
                                    @click="switchMediaTab('photo')"
                                    :class="mediaTab === 'photo' ? 'bg-[#112428] text-white dark:bg-[#0E8A80]' : 'text-[#5C6F73] hover:text-[#112428] dark:text-slate-300 dark:hover:text-white'"
                                    class="cursor-pointer rounded-full px-3 py-1 transition-colors"
                                    x-text="$store.prefs.pick('Foto Studio', 'Studio Photo')"
                                >Foto Studio</button>
                                <button
                                    type="button"
                                    role="tab"
                                    :aria-selected="mediaTab === '3d'"
                                    @click="switchMediaTab('3d')"
                                    :class="mediaTab === '3d' ? 'bg-[#112428] text-white dark:bg-[#0E8A80]' : 'text-[#5C6F73] hover:text-[#112428] dark:text-slate-300 dark:hover:text-white'"
                                    class="cursor-pointer rounded-full px-3 py-1 transition-colors"
                                    x-text="$store.prefs.pick('3D Interaktif', 'Interactive 3D')"
                                >3D Interaktif</button>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Right Column (~55%): Brand, H1, Price & Sold/Rating, Inline Description, Variants, CTAs --}}
                <div class="flex flex-col justify-between lg:col-span-7">
                    <div>
                    <p class="text-xs font-medium text-[#71717A] dark:text-slate-400">
                        {{ $product['brand'] }} <span class="mx-1.5 text-[#D4D4D8] dark:text-slate-600">&bull;</span> <span class="font-mono text-[11px]">SKU: {{ $product['sku'] }}</span>
                    </p>

                    <h1 class="mt-1.5 text-2xl font-bold leading-snug tracking-[-0.025em] text-[#141414] dark:text-[#F4F4F1] sm:text-[32px]">
                        {{ $product['name'] }}
                    </h1>

                    {{-- Price & Social Proof Row (Dynamic Total Price Updating with Quantity) --}}
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="flex items-baseline gap-3">
                                <span
                                    x-cloak
                                    x-show="totalOriginalPrice && totalOriginalPrice > totalPrice"
                                    class="text-base font-medium text-[#A1A1AA] line-through tabular-nums dark:text-slate-500"
                                    x-text="formatRupiah(totalOriginalPrice)"
                                ></span>
                                <span class="text-2xl font-bold tabular-nums tracking-[-0.02em] text-[#141414] dark:text-[#F4F4F1] sm:text-[28px]" x-text="formatRupiah(totalPrice)"></span>
                            </div>
                            <p
                                x-cloak
                                x-show="qty > 1"
                                class="mt-0.5 text-xs font-medium text-[#71717A] tabular-nums dark:text-slate-400"
                                x-text="`${formatRupiah(currentPrice)} / unit × ${qty} ${$store.prefs.pick('unit', 'units')}`"
                            ></p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 text-xs text-[#52525B] dark:text-slate-400">
                            <span class="font-medium">{{ $product['badge'] ?? 'Ready Stok' }}</span>
                            <span aria-hidden="true" class="text-[#D4D4D8] dark:text-slate-600">&bull;</span>
                            @php
                                $availableStock = max(0, (int) ($product['stock'] ?? 12));
                            @endphp
                            <span
                                class="font-medium tabular-nums"
                                :class="liveStock <= 0 ? 'text-rose-600 dark:text-rose-400 font-semibold' : (liveStock <= 5 ? 'text-amber-600 dark:text-amber-400 font-semibold' : 'text-[#52525B] dark:text-slate-300')"
                                x-text="liveStock > 0
                                    ? $store.prefs.pick(`Stok: ${liveStock} unit`, `Stock: ${liveStock} units`)
                                    : $store.prefs.pick('Stok Habis', 'Out of Stock')"
                            >{{ $availableStock > 0 ? "Stok: {$availableStock} unit" : 'Stok Habis' }}</span>
                            <span aria-hidden="true" class="text-[#D4D4D8] dark:text-slate-600">&bull;</span>
                            <span class="inline-flex items-center gap-1 font-bold text-[#141414] dark:text-[#F4F4F1]">
                                <svg class="h-4 w-4 fill-current text-[#F59E0B]" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                </svg>
                                <span x-text="averageRating"></span>
                            </span>
                        </div>
                    </div>

                    {{-- Dashed Divider --}}
                    <hr class="my-5 border-t border-dashed border-[#E4E4E7] dark:border-white/12">

                    {{-- Inline Description Block --}}
                    <div>
                        <h2 class="text-sm font-bold text-[#141414] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Deskripsi:', 'Description:')">Deskripsi:</h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#52525B] dark:text-slate-300">
                            {{ $product['description'] ?: $product['highlight'] }}
                            @if (! empty($product['warranty']))
                                — {{ $product['warranty'] }}. {{ $product['stock_note'] ?? 'Tersedia di gerai Pedungan, Denpasar Selatan.' }}
                            @endif
                        </p>
                    </div>

                    {{-- Expandable Technical Specs Summary --}}
                    @if (! empty($product['specs']) && is_array($product['specs']))
                        <div class="mt-5 rounded-xl border border-dashed border-[#E4E4E7] bg-[#FAFAFA] p-4 dark:border-white/12 dark:bg-[#131E24]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#141414] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Detail & Kelengkapan Unit', 'Specifications & Included Items')">Detail &amp; Kelengkapan Unit</span>
                                <span class="text-[11px] font-medium text-[#0E8A80] dark:text-[#2DD4BF]">{{ $product['service_badge'] ?? 'Garansi Resmi' }}</span>
                            </div>
                            <dl class="mt-3 grid grid-cols-1 gap-x-6 gap-y-2 text-xs sm:grid-cols-2">
                                @foreach ($product['specs'] as $specKey => $specVal)
                                    <div class="flex items-start justify-between gap-2 border-b border-dashed border-[#E4E4E7]/80 pb-1.5 dark:border-white/10">
                                        <dt class="text-[#71717A] dark:text-slate-400">{{ is_int($specKey) ? 'Spesifikasi '.($specKey + 1) : $specKey }}</dt>
                                        <dd class="text-right font-semibold text-[#141414] dark:text-[#F4F4F1]">{{ $specVal }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endif

                    {{-- Variant / Capacity Selector (Figma Pill/Rounded-Rect Style) --}}
                    <div x-show="Array.isArray(product.variants) && product.variants.length > 0" class="mt-6">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#71717A] dark:text-slate-400">
                                <span x-text="$store.prefs.pick('Varian:', 'Variant:')">Varian:</span> <strong class="text-[#141414] dark:text-[#F4F4F1]" x-text="activeVariant?.label || 'Standard'"></strong>
                            </span>
                            <button
                                type="button"
                                @click="specsModalOpen = ! specsModalOpen"
                                class="cursor-pointer font-medium text-[#71717A] underline underline-offset-4 hover:text-[#141414] dark:text-slate-400 dark:hover:text-white"
                                x-text="$store.prefs.pick('Info Garansi & Pengiriman', 'Warranty & Shipping Info')"
                            >
                                Info Garansi &amp; Pengiriman
                            </button>
                        </div>

                        <div class="mt-2.5 flex flex-wrap gap-2">
                            <template x-for="(variant, vIdx) in (product.variants || [])" :key="variant.label">
                                <button
                                    type="button"
                                    @click="selectedVariantIndex = vIdx"
                                    :aria-pressed="selectedVariantIndex === vIdx ? 'true' : 'false'"
                                    :class="selectedVariantIndex === vIdx
                                        ? 'border-[#141414] bg-[#F5F5F5] font-bold text-[#141414] ring-1 ring-[#141414] dark:border-[#2DD4BF] dark:bg-[#0E8A80]/20 dark:text-white dark:ring-[#2DD4BF]'
                                        : 'border-[#E4E4E7] bg-white font-medium text-[#52525B] hover:border-[#141414] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300 dark:hover:border-[#2DD4BF]'"
                                    class="min-w-[68px] cursor-pointer rounded-lg border px-4 py-2 text-xs transition-all"
                                    x-text="variant.label"
                                ></button>
                            </template>
                        </div>
                    </div>

                    {{-- Quantity + Stock + Installation Row --}}
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="text-xs text-[#71717A] dark:text-slate-400" x-text="$store.prefs.pick('Jumlah:', 'Quantity:')">Jumlah:</span>
                            <div class="inline-flex items-center rounded-lg border border-[#E4E4E7] bg-white dark:border-white/15 dark:bg-[#131E24]">
                                <button
                                    type="button"
                                    @click="qty = Math.max(1, qty - 1)"
                                    :disabled="liveStock <= 0 || qty <= 1"
                                    aria-label="Kurangi jumlah"
                                    class="flex h-8 w-8 cursor-pointer items-center justify-center text-sm font-semibold text-[#141414] hover:bg-[#F5F5F5] disabled:cursor-not-allowed disabled:opacity-40 dark:text-[#F4F4F1] dark:hover:bg-white/10"
                                >&minus;</button>
                                <span class="min-w-8 text-center text-xs font-bold tabular-nums text-[#141414] dark:text-[#F4F4F1]" x-text="qty"></span>
                                <button
                                    type="button"
                                    @click="qty = Math.min(maxStockQty, qty + 1)"
                                    :disabled="liveStock <= 0 || qty >= maxStockQty"
                                    aria-label="Tambah jumlah"
                                    class="flex h-8 w-8 cursor-pointer items-center justify-center text-sm font-semibold text-[#141414] hover:bg-[#F5F5F5] disabled:cursor-not-allowed disabled:opacity-40 dark:text-[#F4F4F1] dark:hover:bg-white/10"
                                >+</button>
                            </div>
                            <span
                                class="text-xs font-medium tabular-nums"
                                :class="liveStock <= 0 ? 'text-rose-600 dark:text-rose-400' : (liveStock <= 5 ? 'text-amber-600 dark:text-amber-400' : 'text-[#52525B] dark:text-slate-300')"
                                x-text="liveStock > 0
                                    ? $store.prefs.pick(`Tersedia ${liveStock} unit`, `${liveStock} units available`)
                                    : $store.prefs.pick('Stok sementara habis', 'Temporarily out of stock')"
                            >
                                {{ $availableStock > 0 ? "Tersedia {$availableStock} unit" : 'Stok sementara habis' }}
                            </span>
                        </div>

                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-[#52525B] dark:text-slate-300">
                            <input type="checkbox" x-model="withInstallation" class="h-4 w-4 rounded border-[#D4D4D8] accent-[#141414] dark:border-white/20 dark:accent-[#0E8A80]">
                            <span x-text="$store.prefs.pick('+ Jasa instalasi rapi teknisi Yudindo', '+ Neat installation by Yudindo technician')">+ Jasa instalasi rapi teknisi Yudindo</span>
                        </label>
                    </div>
                    </div>

                    {{-- Bottom-Aligned Primary CTAs & Secondary Links (Flush with Product Photo Bottom) --}}
                    <div>
                    {{-- Side-by-Side Primary CTAs (Automatically switches to WhatsApp Restock CTA when out of stock) --}}
                    <div x-show="liveStock > 0" class="mt-7 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <button
                            type="button"
                            @click="addCurrentToCart()"
                            :disabled="liveStock <= 0"
                            class="flex h-12 cursor-pointer items-center justify-center gap-2 rounded-lg bg-[#141414] px-6 text-sm font-semibold text-white transition-colors hover:bg-[#0E8A80] disabled:cursor-not-allowed disabled:opacity-45 dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]"
                        >
                            <span x-show="!justAdded" x-text="$store.prefs.pick('+ Keranjang', '+ Add to Cart')">+ Keranjang</span>
                            <span x-cloak x-show="justAdded" x-text="$store.prefs.pick('✓ Ditambahkan ke Keranjang', '✓ Added to Cart')">&#10003; Ditambahkan ke Keranjang</span>
                        </button>

                        <button
                            type="button"
                            @click="buyNowWithMidtrans()"
                            :disabled="liveStock <= 0"
                            class="flex h-12 cursor-pointer items-center justify-center gap-2 rounded-lg border border-[#141414] bg-white px-6 text-sm font-semibold text-[#141414] transition-colors hover:bg-[#141414] hover:text-white disabled:cursor-not-allowed disabled:opacity-45 dark:border-white/25 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF] dark:hover:bg-[#0E8A80] dark:hover:text-white"
                        >
                            <span>Checkout</span>
                        </button>
                    </div>

                    {{-- Out-of-Stock Replacement CTA: Direct WhatsApp Restock Inquiry --}}
                    <div x-cloak x-show="liveStock <= 0" class="mt-7">
                        <a
                            :href="restockWhatsappUrl()"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-[#0E8A80] px-6 text-sm font-semibold text-white transition-colors hover:bg-[#0B1E22] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]"
                        >
                            <svg class="h-4 w-4 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.27-1.38a9.9 9.9 0 0 0 4.77 1.21h.01c5.46 0 9.9-4.45 9.9-9.91C21.95 6.45 17.5 2 12.04 2Zm0 18.15h-.01a8.2 8.2 0 0 1-4.18-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.37c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.83 2.42a8.19 8.19 0 0 1 2.41 5.83c0 4.55-3.7 8.22-8.25 8.22Z" />
                            </svg>
                            <span x-text="$store.prefs.pick('Stok Habis — Tanya Restok via WhatsApp', 'Out of Stock — Ask Restock on WhatsApp')">Stok Habis &mdash; Tanya Restok via WhatsApp</span>
                        </a>
                        <p class="mt-2 text-center text-[11px] text-[#71717A] dark:text-slate-400" x-text="$store.prefs.pick('Tim Yudindo Elektrik akan mengabarkan estimasi stok terbaru atau rekomendasi tipe pengganti.', 'Yudindo Elektrik will inform you of restock timing or suggest an equivalent model.')">
                            Tim Yudindo Elektrik akan mengabarkan estimasi stok terbaru atau rekomendasi tipe pengganti.
                        </p>
                    </div>

                    {{-- Secondary Links Below CTAs (Matching Figma "Delivery T&C" Footer Line) --}}
                    <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-[#71717A] dark:text-slate-400">
                        <a
                            :href="directWhatsappUrl()"
                            @click="recordDirectWhatsappOrder()"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-medium underline underline-offset-4 transition-colors hover:text-[#141414] dark:hover:text-white"
                        >
                            <span x-text="$store.prefs.pick('Pesan WhatsApp', 'Order via WhatsApp')">Pesan WhatsApp</span> &#8599;
                        </a>

                        <button
                            type="button"
                            @click="askAiAdvisor()"
                            class="cursor-pointer font-medium underline underline-offset-4 transition-colors hover:text-[#0E8A80] dark:hover:text-[#2DD4BF]"
                            x-text="$store.prefs.pick('Tanya AI Advisor', 'Ask AI Advisor')"
                        >
                            Tanya AI Advisor
                        </button>

                        <button
                            type="button"
                            @click="specsModalOpen = ! specsModalOpen"
                            class="cursor-pointer font-medium underline underline-offset-4 transition-colors hover:text-[#141414] dark:hover:text-white"
                            x-text="$store.prefs.pick('Syarat Pengiriman & Garansi', 'Shipping & Warranty Terms')"
                        >
                            Syarat Pengiriman &amp; Garansi
                        </button>
                    </div>
                    </div>

                    {{-- Collapsible Delivery & Warranty Drawer Box --}}
                    <div
                        x-cloak
                        x-show="specsModalOpen"
                        x-transition
                        class="mt-4 rounded-xl border border-dashed border-[#D4D4D8] bg-[#FAFAFA] p-4 text-xs leading-relaxed text-[#52525B] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300"
                    >
                        <p class="font-bold text-[#141414] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Ketentuan Pengiriman & Garansi Yudindo Elektrik', 'Yudindo Elektrik Shipping & Warranty Terms')">Ketentuan Pengiriman &amp; Garansi Yudindo Elektrik</p>
                        <ul class="mt-2 list-disc space-y-1 pl-4">
                            <li><strong class="dark:text-white" x-text="$store.prefs.pick('Garansi:', 'Warranty:')">Garansi:</strong> {{ $product['warranty'] ?? 'Garansi Resmi Pabrikan & Layanan Yudindo Elektrik' }}.</li>
                            <li><strong class="dark:text-white" x-text="$store.prefs.pick('Pengiriman:', 'Shipping:')">Pengiriman:</strong> <span x-text="$store.prefs.pick('Same-day area Denpasar & pengiriman nasional. Gerai Pedungan buka Senin–Rabu & Jumat–Minggu, 16.00–23.00 WITA (Kamis tutup).', 'Same-day delivery in Denpasar & nationwide shipping. Pedungan store open Mon–Wed & Fri–Sun, 16:00–23:00 WITA (Thu closed).')">Same-day area Denpasar &amp; pengiriman nasional. Gerai Pedungan buka Senin–Rabu &amp; Jumat–Minggu, 16.00–23.00 WITA (Kamis tutup).</span></li>
                            <li><strong class="dark:text-white" x-text="$store.prefs.pick('Pembayaran:', 'Payment:')">Pembayaran:</strong> <span x-text="$store.prefs.pick('Aman & terverifikasi via Midtrans (QRIS, GoPay, Virtual Account BCA/BRI/BNI/Mandiri, Kartu Kredit/Debit).', 'Secure & verified via Midtrans (QRIS, GoPay, BCA/BRI/BNI/Mandiri Virtual Account, Credit/Debit Card).')">Aman &amp; terverifikasi via Midtrans (QRIS, GoPay, Virtual Account BCA/BRI/BNI/Mandiri, Kartu Kredit/Debit).</span></li>
                        </ul>
                    </div>
                </div>
            </section>

            {{-- 3. Related Product Carousel (Horizontally Scrollable + Prev/Next Buttons + Elevated Cards) --}}
            @if (! empty($relatedProducts))
                <section class="mt-14 border-t border-dashed border-[#E4E4E7] pt-10 dark:border-white/12">
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Rekomendasi Serupa', 'Similar Picks')">Rekomendasi Serupa</p>
                            <h2 class="mt-0.5 text-xl font-bold tracking-[-0.02em] text-[#141414] dark:text-[#F4F4F1] sm:text-2xl" x-text="$store.prefs.pick('Produk Terkait', 'Related Products')">Produk Terkait</h2>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    @click="slideRelated(-1)"
                                    aria-label="Geser produk terkait ke kiri"
                                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#E4E4E7] bg-white text-[#141414] shadow-2xs transition-colors hover:border-[#141414] hover:bg-[#141414] hover:text-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#0E8A80] dark:hover:bg-[#0E8A80]"
                                >
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M19 12H5" />
                                        <path d="m12 19-7-7 7-7" />
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    @click="slideRelated(1)"
                                    aria-label="Geser produk terkait ke kanan"
                                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#E4E4E7] bg-white text-[#141414] shadow-2xs transition-colors hover:border-[#141414] hover:bg-[#141414] hover:text-white dark:border-white/15 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#0E8A80] dark:hover:bg-[#0E8A80]"
                                >
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </button>
                            </div>

                            <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#52525B] underline underline-offset-4 hover:text-[#141414] dark:text-slate-400 dark:hover:text-white" x-text="$store.prefs.pick('Lihat Semua', 'View All')">
                                Lihat Semua
                            </a>
                        </div>
                    </div>

                    <div
                        x-ref="relatedTrack"
                        @wheel="onRelatedWheel($event)"
                        class="-mx-1 flex gap-5 overflow-x-auto px-1 pb-4 pt-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:gap-6"
                    >
                        @foreach ($relatedProducts as $rel)
                            <a
                                href="{{ $rel['detail_url'] }}"
                                class="group flex w-[235px] shrink-0 flex-col rounded-[24px] border-[1.5px] border-[#C9DFDC] bg-[#F1F7F6] p-[3.5px] shadow-[0_12px_30px_-12px_rgba(14,138,128,0.14)] transition-all duration-300 hover:-translate-y-1 hover:border-[#0E8A80]/65 hover:bg-[#E2F3F0] hover:shadow-[0_20px_40px_-12px_rgba(14,138,128,0.22)] dark:border-[#2DD4BF]/20 dark:bg-[#18262E] dark:hover:border-[#2DD4BF]/55 dark:hover:bg-[#1D313B] sm:w-[272px] sm:rounded-[28px] sm:p-[4.5px]"
                            >
                                <div class="relative flex w-full flex-1 flex-col overflow-hidden rounded-[20.5px] bg-white dark:bg-[#131E24] sm:rounded-[23.5px]">
                                    <div class="pointer-events-none relative aspect-square w-full shrink-0 overflow-hidden bg-[#EAF3F1] dark:bg-[#0F1B20]">
                                        <img
                                            src="{{ $rel['card_image'] ?: $rel['image'] }}"
                                            alt="{{ $rel['name'] }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-105"
                                        >
                                        <div
                                            class="absolute inset-0"
                                            style="background: linear-gradient(212deg, rgba(14,84,80,0.62) 0%, rgba(14,84,80,0.20) 38%, rgba(14,84,80,0) 66%);"
                                            aria-hidden="true"
                                        ></div>
                                        <div
                                            class="absolute inset-x-0 bottom-0 h-8"
                                            style="background: linear-gradient(to top, rgba(14,138,128,0.12) 0%, rgba(14,138,128,0) 100%);"
                                            aria-hidden="true"
                                        ></div>

                                        {{-- Top-Right Exposed Meta Label --}}
                                        <div class="absolute right-2.5 top-2 z-20 max-w-[58%] text-right">
                                            <p class="truncate text-[10px] font-semibold leading-tight tracking-tight text-white drop-shadow-[0_1px_4px_rgba(17,36,40,0.65)] sm:text-[11px]">
                                                {{ $rel['brand'] ?? 'Yudindo' }}
                                            </p>
                                            <p class="mt-0.5 inline-flex items-center justify-end gap-0.5 text-[9.5px] font-medium leading-tight text-white/95 drop-shadow-[0_1px_4px_rgba(17,36,40,0.65)]">
                                                <svg class="h-2.5 w-2.5 fill-current text-amber-400" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                                </svg>
                                                <span class="tabular-nums">{{ number_format((float) ($rel['rating'] ?? 5.0), 1) }}</span>
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Low-Profile Sculpted Folder-Tab Sheet --}}
                                    <div class="relative z-20 -mt-[18px] flex flex-1 flex-col sm:-mt-[21px]">
                                        <svg
                                            viewBox="0 0 320 34"
                                            preserveAspectRatio="none"
                                            class="-mb-px block h-[18px] w-full shrink-0 [filter:drop-shadow(0_-4px_8px_rgba(17,36,40,0.12))] dark:[filter:drop-shadow(0_-4px_10px_rgba(0,0,0,0.45))] sm:h-[22px]"
                                            aria-hidden="true"
                                        >
                                            <path
                                                d="M0,12 C0,4 5,1 14,1 L120,1 C132,1 139,4 147,12 L155,20 C161,26 168,28 180,28 L306,28 C314,28 320,30 320,34 L320,34 L0,34 Z"
                                                class="fill-white dark:fill-[#131E24]"
                                            />
                                            <path
                                                d="M0,12 C0,4 5,1 14,1 L120,1 C132,1 139,4 147,12 L155,20 C161,26 168,28 180,28 L306,28 C314,28 320,30 320,34"
                                                fill="none"
                                                class="stroke-[#112428]/14 dark:stroke-[#2DD4BF]/25"
                                                stroke-width="1.2"
                                                vector-effect="non-scaling-stroke"
                                            />
                                        </svg>

                                        <div class="flex flex-1 flex-col bg-white px-3.5 pb-3.5 pt-0.5 dark:bg-[#131E24] sm:px-4 sm:pb-4">
                                            <div class="-mt-[14px] mb-1.5 max-w-[44%] sm:-mt-[17px]">
                                                <span class="block truncate text-[10px] font-bold tracking-tight text-[#0E8A80] dark:text-[#2DD4BF] sm:text-[10.5px]">
                                                    {{ $rel['category_label'] ?? ($rel['brand'] ?? 'Yudindo') }}
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-1.5">
                                                <h3 class="min-w-0 flex-1 truncate font-heading text-sm font-bold leading-snug text-[#112428] dark:text-[#F4F4F1] sm:text-[15px]">
                                                    {{ $rel['name'] }}
                                                </h3>
                                                @if (! empty($rel['service_badge']))
                                                    <span class="inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-[#0E8A80] text-white">
                                                        <svg class="h-2.5 w-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M20 6 9 17l-5-5" />
                                                        </svg>
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="mt-1 line-clamp-1 text-[11px] text-[#5C6F73] dark:text-slate-400 sm:text-xs">
                                                {{ $rel['highlight'] ?? ($rel['brand'] ?? 'Yudindo Elektrik') }}
                                            </p>

                                            @php
                                                $relStock = max(0, (int) ($rel['stock'] ?? 12));
                                            @endphp
                                            <p
                                                x-data="{
                                                    fallbackStock: {{ $relStock }},
                                                    sku: @js($rel['sku'] ?? ''),
                                                    slug: @js($rel['slug'] ?? ''),
                                                    get liveStock() {
                                                        return $store.stocks.for({ sku: this.sku, slug: this.slug }, this.fallbackStock);
                                                    },
                                                }"
                                                class="mt-1.5 text-[10px] font-medium tabular-nums sm:text-[11px]"
                                                :class="liveStock <= 0 ? 'text-rose-600 dark:text-rose-400 font-semibold' : (liveStock <= 5 ? 'text-amber-600 dark:text-amber-400 font-semibold' : 'text-[#5C6F73] dark:text-slate-400')"
                                                x-text="liveStock <= 0
                                                    ? $store.prefs.pick('Stok habis', 'Out of stock')
                                                    : (liveStock <= 5
                                                        ? $store.prefs.pick(`Sisa ${liveStock} unit`, `Only ${liveStock} left`)
                                                        : $store.prefs.pick(`Stok ${liveStock}`, `${liveStock} in stock`))"
                                            >{{ $relStock > 0 ? "Stok {$relStock}" : 'Stok habis' }}</p>

                                            <div class="mt-auto flex items-end justify-between gap-2 pt-3">
                                                <div class="min-w-0 flex-1">
                                                    @if (! empty($rel['original_price']) && (int) $rel['original_price'] > (int) ($rel['price'] ?? 0))
                                                        <p class="whitespace-nowrap text-[10px] text-[#5C6F73]/75 line-through tabular-nums dark:text-slate-400/75">
                                                            Rp {{ number_format((int) $rel['original_price'], 0, ',', '.') }}
                                                        </p>
                                                    @endif
                                                    <p class="whitespace-nowrap text-sm font-extrabold leading-tight tabular-nums text-[#112428] dark:text-[#F4F4F1] sm:text-base">
                                                        Rp {{ number_format((int) ($rel['price'] ?? 0), 0, ',', '.') }}
                                                    </p>
                                                </div>
                                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#112428] px-3.5 py-1.5 text-[11px] font-bold text-white shadow-sm transition-colors group-hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:group-hover:bg-[#14B8A6]">
                                                    <span x-text="$store.prefs.pick('Lihat', 'View')">Lihat</span>
                                                    <span aria-hidden="true">+</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- 4. Product Reviews Section (Figma Circular Gauge + 5-Tier Bar Breakdown + Filter Sidebar + Review List) --}}
            <section id="ulasan-produk" class="mt-14 border-t border-dashed border-[#E4E4E7] pt-10 dark:border-white/12">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-bold tracking-[-0.02em] text-[#141414] dark:text-[#F4F4F1] sm:text-2xl" x-text="$store.prefs.pick('Ulasan Produk', 'Product Reviews')">Ulasan Produk</h2>
                    <button
                        type="button"
                        @click="showReviewForm = ! showReviewForm"
                        class="cursor-pointer rounded-lg border border-[#141414] bg-white px-4 py-2 text-xs font-semibold text-[#141414] transition-colors hover:bg-[#141414] hover:text-white dark:border-white/25 dark:bg-[#131E24] dark:text-[#F4F4F1] dark:hover:border-[#0E8A80] dark:hover:bg-[#0E8A80]"
                    >
                        <span x-text="showReviewForm ? $store.prefs.pick('Tutup Form Ulasan', 'Close Review Form') : $store.prefs.pick('+ Tulis Ulasan', '+ Write a Review')">+ Tulis Ulasan</span>
                    </button>
                </div>

                {{-- Review Summary Card (Dashed Border) --}}
                <div class="grid grid-cols-1 items-center gap-6 rounded-xl border border-dashed border-[#D4D4D8] p-6 dark:border-white/15 dark:bg-[#131E24]/60 lg:grid-cols-12">
                    {{-- Left: Circular Orange Rating Gauge + Stars --}}
                    <div class="flex items-center gap-5 lg:col-span-5">
                        <div class="relative flex h-20 w-20 shrink-0 items-center justify-center">
                            <svg class="h-20 w-20 -rotate-90" viewBox="0 0 80 80" aria-hidden="true">
                                <circle cx="40" cy="40" r="34" fill="none" class="stroke-[#F4F4F5] dark:stroke-white/10" stroke-width="5" />
                                <circle
                                    cx="40"
                                    cy="40"
                                    r="34"
                                    fill="none"
                                    stroke="#F59E0B"
                                    stroke-width="5"
                                    stroke-linecap="round"
                                    :stroke-dasharray="213.6"
                                    :stroke-dashoffset="213.6 - (213.6 * (Number(averageRating) / 5))"
                                />
                            </svg>
                            <span class="absolute text-lg font-bold tabular-nums text-[#141414] dark:text-[#F4F4F1]" x-text="averageRating"></span>
                        </div>

                        <div>
                            <div class="flex items-center gap-0.5 text-[#F59E0B]" aria-hidden="true">
                                <template x-for="s in 5" :key="'sum-star-' + s">
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                    </svg>
                                </template>
                            </div>
                            <p class="mt-1 text-xs text-[#71717A] dark:text-slate-400">
                                <span x-text="$store.prefs.pick('dari', 'from')">dari</span> <strong class="text-[#141414] dark:text-[#F4F4F1]" x-text="reviews.length"></strong> <span x-text="$store.prefs.pick('ulasan terverifikasi', 'verified reviews')">ulasan terverifikasi</span>
                            </p>
                        </div>
                    </div>

                    {{-- Right: 5-Tier Rating Breakdown Bar Chart --}}
                    <div class="space-y-2 lg:col-span-7">
                        <template x-for="tier in [5, 4, 3, 2, 1]" :key="'tier-' + tier">
                            <div class="flex items-center gap-3 text-xs">
                                <span class="flex w-11 shrink-0 items-center gap-1 font-semibold tabular-nums text-[#141414] dark:text-[#F4F4F1]">
                                    <span x-text="tier + '.0'"></span>
                                    <svg class="h-3.5 w-3.5 fill-current text-[#F59E0B]" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                    </svg>
                                </span>
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-[#F4F4F5] dark:bg-white/10">
                                    <div
                                        class="h-full rounded-full bg-[#141414] transition-all duration-300 dark:bg-[#2DD4BF]"
                                        :style="`width: ${ratingPercent(tier)}%`"
                                    ></div>
                                </div>
                                <span class="w-8 shrink-0 text-right font-semibold tabular-nums text-[#141414] dark:text-[#F4F4F1]" x-text="ratingCount(tier)"></span>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Collapsible Write Review Form --}}
                <form
                    x-cloak
                    x-show="showReviewForm"
                    x-transition
                    @submit.prevent="submitReview()"
                    class="mt-6 rounded-xl border border-dashed border-[#D4D4D8] bg-[#FAFAFA] p-5 dark:border-white/15 dark:bg-[#131E24]"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-sm font-bold text-[#141414] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Tulis Ulasan & Rating Anda', 'Write Your Review & Rating')">Tulis Ulasan &amp; Rating Anda</span>
                        <div class="flex items-center gap-1" role="radiogroup" aria-label="Pilih rating bintang">
                            <template x-for="star in 5" :key="'detail-star-' + star">
                                <button
                                    type="button"
                                    @click="reviewForm.rating = star"
                                    :aria-label="'Beri rating ' + star + ' bintang'"
                                    class="cursor-pointer p-0.5 transition-transform hover:scale-110"
                                >
                                    <svg viewBox="0 0 20 20" class="h-5 w-5" :class="star <= reviewForm.rating ? 'text-[#F59E0B]' : 'text-[#D4D4D8] dark:text-slate-600'" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                    </svg>
                                </button>
                            </template>
                            <span class="ml-1 font-mono text-xs font-bold text-[#141414] dark:text-[#F4F4F1]" x-text="reviewForm.rating + '.0'"></span>
                        </div>
                    </div>

                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="sm:col-span-1">
                            <label for="detail-review-name" class="sr-only">Nama Anda</label>
                            <input
                                id="detail-review-name"
                                type="text"
                                x-model="reviewForm.customer"
                                required
                                maxlength="100"
                                :placeholder="$store.prefs.pick('Nama Anda', 'Your Name')"
                                placeholder="Nama Anda"
                                class="w-full rounded-lg border border-[#E4E4E7] bg-white px-3.5 py-2.5 text-xs text-[#141414] placeholder:text-[#A1A1AA] focus:border-[#141414] focus:outline-none dark:border-white/15 dark:bg-[#0B1215] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF]"
                            >
                        </div>
                        <div class="sm:col-span-2">
                            <label for="detail-review-comment" class="sr-only">Komentar produk</label>
                            <input
                                id="detail-review-comment"
                                type="text"
                                x-model="reviewForm.comment"
                                required
                                maxlength="600"
                                :placeholder="$store.prefs.pick('Tulis pengalaman Anda tentang produk ini...', 'Share your experience with this product...')"
                                placeholder="Tulis pengalaman Anda tentang produk ini..."
                                class="w-full rounded-lg border border-[#E4E4E7] bg-white px-3.5 py-2.5 text-xs text-[#141414] placeholder:text-[#A1A1AA] focus:border-[#141414] focus:outline-none dark:border-white/15 dark:bg-[#0B1215] dark:text-[#F4F4F1] dark:placeholder:text-slate-500 dark:focus:border-[#2DD4BF]"
                            >
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <p x-show="reviewError !== ''" x-text="reviewError" class="text-xs font-semibold text-rose-600 dark:text-rose-400"></p>
                        <p x-show="reviewError === ''" class="text-[11px] text-[#71717A] dark:text-slate-400" x-text="$store.prefs.pick('Ulasan langsung tampil dan tercatat di dashboard admin.', 'Reviews appear immediately and sync to the admin dashboard.')">Ulasan langsung tampil dan tercatat di dashboard admin.</p>
                        <button
                            type="submit"
                            :disabled="reviewSubmitting"
                            class="cursor-pointer rounded-lg bg-[#141414] px-5 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80] disabled:opacity-50 dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]"
                        >
                            <span x-show="!reviewSubmitting" x-text="$store.prefs.pick('Kirim Ulasan', 'Submit Review')">Kirim Ulasan</span>
                            <span x-cloak x-show="reviewSubmitting" x-text="$store.prefs.pick('Mengirim...', 'Submitting...')">Mengirim...</span>
                        </button>
                    </div>
                </form>

                {{-- Two-Column Reviews Body (25% Filter Sidebar + 75% Review List) --}}
                <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">
                    {{-- Left Sidebar: Reviews Filter (Dashed Border) --}}
                    <aside class="lg:col-span-3">
                        <div class="rounded-xl border border-dashed border-[#D4D4D8] p-5 dark:border-white/15 dark:bg-[#131E24]/50">
                            <div class="flex items-center justify-between border-b border-dashed border-[#E4E4E7] pb-3 dark:border-white/12">
                                <h3 class="text-sm font-bold text-[#141414] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Filter Ulasan', 'Filter Reviews')">Filter Ulasan</h3>
                                <button
                                    type="button"
                                    x-cloak
                                    x-show="selectedRatings.length > 0"
                                    @click="selectedRatings = []"
                                    class="cursor-pointer text-[11px] font-semibold text-[#0E8A80] hover:underline dark:text-[#2DD4BF]"
                                >Reset</button>
                            </div>

                            <div class="mt-4">
                                <p class="text-xs font-bold text-[#141414] dark:text-[#F4F4F1]">Rating</p>
                                <div class="mt-2.5 space-y-2">
                                    <template x-for="star in [5, 4, 3, 2, 1]" :key="'flt-star-' + star">
                                        <label class="flex cursor-pointer items-center gap-2.5 text-xs text-[#52525B] dark:text-slate-300">
                                            <input
                                                type="checkbox"
                                                :value="star"
                                                x-model.number="selectedRatings"
                                                class="h-4 w-4 rounded border-[#D4D4D8] accent-[#141414] dark:border-white/20 dark:accent-[#0E8A80]"
                                            >
                                            <svg class="h-3.5 w-3.5 fill-current text-[#F59E0B]" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                            </svg>
                                            <span class="font-medium text-[#141414] dark:text-[#F4F4F1]" x-text="star"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>

                            <div class="mt-5 border-t border-dashed border-[#E4E4E7] pt-4 dark:border-white/12">
                                <p class="text-xs font-bold text-[#141414] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Topik Ulasan', 'Review Topics')">Topik Ulasan</p>
                                <div class="mt-2.5 space-y-2">
                                    @foreach ([['Kualitas Produk', 'Product Quality'], ['Pelayanan Toko', 'Store Service'], ['Harga Produk', 'Pricing'], ['Pengiriman', 'Delivery'], ['Sesuai Deskripsi', 'Matches Description']] as [$topicId, $topicEn])
                                        <label class="flex cursor-pointer items-center gap-2.5 text-xs text-[#52525B] dark:text-slate-300">
                                            <input type="checkbox" class="h-4 w-4 rounded border-[#D4D4D8] accent-[#141414] dark:border-white/20 dark:accent-[#0E8A80]">
                                            <span x-text="$store.prefs.pick(@js($topicId), @js($topicEn))">{{ $topicId }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </aside>

                    {{-- Right Main Column: Review Lists --}}
                    <div class="lg:col-span-9">
                        <h3 class="text-sm font-bold text-[#141414] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Daftar Ulasan', 'Customer Reviews')">Daftar Ulasan</h3>

                        {{-- Filter Pill Tabs --}}
                        <div class="mt-3 flex flex-wrap gap-2">
                            <button
                                type="button"
                                @click="reviewTab = 'all'"
                                :class="reviewTab === 'all' ? 'border-[#141414] bg-[#F5F5F5] font-semibold text-[#141414] dark:border-[#2DD4BF] dark:bg-[#0E8A80]/20 dark:text-white' : 'border-[#E4E4E7] bg-white text-[#52525B] hover:border-[#141414] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300 dark:hover:border-[#2DD4BF]'"
                                class="cursor-pointer rounded-lg border px-3.5 py-1.5 text-xs transition-colors"
                                x-text="$store.prefs.pick('Semua Ulasan', 'All Reviews')"
                            >Semua Ulasan</button>
                            <button
                                type="button"
                                @click="reviewTab = 'five'"
                                :class="reviewTab === 'five' ? 'border-[#141414] bg-[#F5F5F5] font-semibold text-[#141414] dark:border-[#2DD4BF] dark:bg-[#0E8A80]/20 dark:text-white' : 'border-[#E4E4E7] bg-white text-[#52525B] hover:border-[#141414] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300 dark:hover:border-[#2DD4BF]'"
                                class="cursor-pointer rounded-lg border px-3.5 py-1.5 text-xs transition-colors"
                                x-text="$store.prefs.pick('Bintang 5', '5 Stars')"
                            >Bintang 5</button>
                            <button
                                type="button"
                                @click="reviewTab = 'described'"
                                :class="reviewTab === 'described' ? 'border-[#141414] bg-[#F5F5F5] font-semibold text-[#141414] dark:border-[#2DD4BF] dark:bg-[#0E8A80]/20 dark:text-white' : 'border-[#E4E4E7] bg-white text-[#52525B] hover:border-[#141414] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300 dark:hover:border-[#2DD4BF]'"
                                class="cursor-pointer rounded-lg border px-3.5 py-1.5 text-xs transition-colors"
                                x-text="$store.prefs.pick('Dengan Deskripsi', 'With Comments')"
                            >Dengan Deskripsi</button>
                        </div>

                        {{-- Review Items --}}
                        <div class="mt-5 divide-y divide-dashed divide-[#E4E4E7] dark:divide-white/12" x-show="filteredReviews.length > 0">
                            <template x-for="rev in filteredReviews" :key="'figma-rev-' + rev.id">
                                <article class="py-5 first:pt-2">
                                    <div class="flex items-center gap-0.5 text-[#F59E0B]" aria-hidden="true">
                                        <template x-for="s in 5" :key="'frs-' + rev.id + '-' + s">
                                            <svg class="h-4 w-4" :class="s <= rev.rating ? 'fill-current text-[#F59E0B]' : 'fill-current text-[#E4E4E7] dark:text-slate-700'" viewBox="0 0 24 24">
                                                <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                            </svg>
                                        </template>
                                    </div>

                                    <p class="mt-2.5 text-sm font-semibold text-[#141414] dark:text-[#F4F4F1]" x-text="rev.comment"></p>
                                    <p class="mt-1 text-[11px] text-[#A1A1AA] dark:text-slate-500" x-text="rev.date || $store.prefs.pick('Baru saja', 'Just now')"></p>

                                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex items-center gap-2.5">
                                            <span
                                                class="flex h-7 w-7 items-center justify-center rounded-full bg-[#141414] text-[10px] font-bold uppercase text-white dark:bg-[#0E8A80]"
                                                x-text="String(rev.customer || 'P').slice(0, 2)"
                                            ></span>
                                            <span class="text-xs font-semibold text-[#141414] dark:text-[#F4F4F1]" x-text="rev.customer"></span>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="voteReview(rev.id, 'up')"
                                                :class="reviewVotes[rev.id] === 'up' ? 'border-[#141414] bg-[#141414] text-white dark:border-[#0E8A80] dark:bg-[#0E8A80]' : 'border-[#E4E4E7] bg-white text-[#52525B] hover:border-[#141414] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300 dark:hover:border-[#2DD4BF]'"
                                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[11px] font-medium transition-colors"
                                            >
                                                <span>&#128077;</span>
                                                <span class="tabular-nums" x-text="reviewVotes[rev.id] === 'up' ? 1 : 0"></span>
                                            </button>
                                            <button
                                                type="button"
                                                @click="voteReview(rev.id, 'down')"
                                                :class="reviewVotes[rev.id] === 'down' ? 'border-[#141414] bg-[#141414] text-white dark:border-[#0E8A80] dark:bg-[#0E8A80]' : 'border-[#E4E4E7] bg-white text-[#52525B] hover:border-[#141414] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300 dark:hover:border-[#2DD4BF]'"
                                                class="inline-flex cursor-pointer items-center justify-center rounded-lg border px-2.5 py-1 text-[11px] transition-colors"
                                                aria-label="Tidak membantu"
                                            >
                                                <span>&#128078;</span>
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            </template>
                        </div>

                        <div x-show="filteredReviews.length === 0" class="mt-5 rounded-xl border border-dashed border-[#D4D4D8] bg-[#FAFAFA] px-5 py-10 text-center dark:border-white/15 dark:bg-[#131E24]/60">
                            <p class="text-xs font-medium text-[#71717A] dark:text-slate-400" x-text="$store.prefs.pick('Belum ada ulasan untuk filter ini. Jadilah yang pertama memberikan ulasan!', 'No reviews match this filter yet. Be the first to leave one!')">
                                Belum ada ulasan untuk filter ini. Jadilah yang pertama memberikan ulasan!
                            </p>
                            <button
                                type="button"
                                @click="showReviewForm = true"
                                class="mt-3 cursor-pointer rounded-lg bg-[#141414] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]"
                                x-text="$store.prefs.pick('Tulis Ulasan Pertama', 'Write First Review')"
                            >
                                Tulis Ulasan Pertama
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 5. Popular This Week Grid (Elevated Cards + Dashed Top Border) --}}
            @if (! empty($popularProducts))
                <section class="mt-14 border-t border-dashed border-[#E4E4E7] pt-10 dark:border-white/12">
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick('Paling Banyak Dicari', 'Most Searched')">Paling Banyak Dicari</p>
                            <h2 class="mt-0.5 text-xl font-bold tracking-[-0.02em] text-[#141414] dark:text-[#F4F4F1] sm:text-2xl" x-text="$store.prefs.pick('Populer Minggu Ini', 'Popular This Week')">Populer Minggu Ini</h2>
                        </div>
                        <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#52525B] underline underline-offset-4 hover:text-[#141414] dark:text-slate-400 dark:hover:text-white" x-text="$store.prefs.pick('Lihat Semua', 'View All')">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
                        @foreach ($popularProducts as $pop)
                            <a
                                href="{{ $pop['detail_url'] }}"
                                class="group flex flex-col rounded-[24px] border-[1.5px] border-[#C9DFDC] bg-[#F1F7F6] p-[3.5px] shadow-[0_12px_30px_-12px_rgba(14,138,128,0.14)] transition-all duration-300 hover:-translate-y-1 hover:border-[#0E8A80]/65 hover:bg-[#E2F3F0] hover:shadow-[0_20px_40px_-12px_rgba(14,138,128,0.22)] dark:border-[#2DD4BF]/20 dark:bg-[#18262E] dark:hover:border-[#2DD4BF]/55 dark:hover:bg-[#1D313B] sm:rounded-[26px] sm:p-[4px]"
                            >
                                <div class="relative flex w-full flex-1 flex-col overflow-hidden rounded-[20.5px] bg-white dark:bg-[#131E24] sm:rounded-[22px]">
                                    <div class="pointer-events-none relative aspect-[10/9] w-full shrink-0 overflow-hidden bg-[#EAF3F1] dark:bg-[#0F1B20] sm:aspect-square">
                                        <img
                                            src="{{ $pop['card_image'] ?: $pop['image'] }}"
                                            alt="{{ $pop['name'] }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-105"
                                        >
                                        <div
                                            class="absolute inset-0"
                                            style="background: linear-gradient(212deg, rgba(14,84,80,0.62) 0%, rgba(14,84,80,0.20) 38%, rgba(14,84,80,0) 66%);"
                                            aria-hidden="true"
                                        ></div>
                                        <div
                                            class="absolute inset-x-0 bottom-0 h-8"
                                            style="background: linear-gradient(to top, rgba(14,138,128,0.12) 0%, rgba(14,138,128,0) 100%);"
                                            aria-hidden="true"
                                        ></div>

                                        {{-- Top-Right Exposed Meta Label --}}
                                        <div class="absolute right-2 top-2 z-20 max-w-[58%] text-right sm:right-2.5 sm:top-2.5">
                                            <p class="truncate text-[9.5px] font-semibold leading-tight tracking-tight text-white drop-shadow-[0_1px_4px_rgba(17,36,40,0.65)] sm:text-[10.5px]">
                                                {{ $pop['brand'] ?? 'Yudindo' }}
                                            </p>
                                            <p class="mt-0.5 inline-flex items-center justify-end gap-0.5 text-[9px] font-medium leading-tight text-white/95 drop-shadow-[0_1px_4px_rgba(17,36,40,0.65)] sm:text-[9.5px]">
                                                <svg class="h-2.5 w-2.5 fill-current text-amber-400" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                                </svg>
                                                <span class="tabular-nums">{{ number_format((float) ($pop['rating'] ?? 5.0), 1) }}</span>
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Low-Profile Sculpted Folder-Tab Sheet --}}
                                    <div class="relative z-20 -mt-[17px] flex flex-1 flex-col sm:-mt-[20px]">
                                        <svg
                                            viewBox="0 0 320 34"
                                            preserveAspectRatio="none"
                                            class="-mb-px block h-[17px] w-full shrink-0 [filter:drop-shadow(0_-4px_8px_rgba(17,36,40,0.12))] dark:[filter:drop-shadow(0_-4px_10px_rgba(0,0,0,0.45))] sm:h-[20px]"
                                            aria-hidden="true"
                                        >
                                            <path
                                                d="M0,12 C0,4 5,1 14,1 L120,1 C132,1 139,4 147,12 L155,20 C161,26 168,28 180,28 L306,28 C314,28 320,30 320,34 L320,34 L0,34 Z"
                                                class="fill-white dark:fill-[#131E24]"
                                            />
                                            <path
                                                d="M0,12 C0,4 5,1 14,1 L120,1 C132,1 139,4 147,12 L155,20 C161,26 168,28 180,28 L306,28 C314,28 320,30 320,34"
                                                fill="none"
                                                class="stroke-[#112428]/14 dark:stroke-[#2DD4BF]/25"
                                                stroke-width="1.2"
                                                vector-effect="non-scaling-stroke"
                                            />
                                        </svg>

                                        <div class="flex flex-1 flex-col bg-white px-3 pb-3 pt-0.5 dark:bg-[#131E24] sm:px-4 sm:pb-4">
                                            <div class="-mt-[13px] mb-1.5 max-w-[44%] sm:-mt-[16px]">
                                                <span class="block truncate text-[9px] font-bold tracking-tight text-[#0E8A80] dark:text-[#2DD4BF] sm:text-[10.5px]">
                                                    {{ $pop['category_label'] ?? ($pop['brand'] ?? 'Yudindo') }}
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-1.5">
                                                <h3 class="min-w-0 flex-1 truncate font-heading text-[12.5px] font-bold leading-snug text-[#112428] dark:text-[#F4F4F1] sm:text-[15px]">
                                                    {{ $pop['name'] }}
                                                </h3>
                                                @if (! empty($pop['service_badge']))
                                                    <span class="inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-[#0E8A80] text-white">
                                                        <svg class="h-2.5 w-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M20 6 9 17l-5-5" />
                                                        </svg>
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="mt-0.5 line-clamp-1 text-[10px] text-[#5C6F73] dark:text-slate-400 sm:text-xs">
                                                {{ $pop['highlight'] ?? ($pop['brand'] ?? 'Yudindo Elektrik') }}
                                            </p>

                                            @php
                                                $popStock = max(0, (int) ($pop['stock'] ?? 12));
                                            @endphp
                                            <p
                                                x-data="{
                                                    fallbackStock: {{ $popStock }},
                                                    sku: @js($pop['sku'] ?? ''),
                                                    slug: @js($pop['slug'] ?? ''),
                                                    get liveStock() {
                                                        return $store.stocks.for({ sku: this.sku, slug: this.slug }, this.fallbackStock);
                                                    },
                                                }"
                                                class="mt-1.5 text-[10px] font-medium tabular-nums sm:text-[11px]"
                                                :class="liveStock <= 0 ? 'text-rose-600 dark:text-rose-400 font-semibold' : (liveStock <= 5 ? 'text-amber-600 dark:text-amber-400 font-semibold' : 'text-[#5C6F73] dark:text-slate-400')"
                                                x-text="liveStock <= 0
                                                    ? $store.prefs.pick('Stok habis', 'Out of stock')
                                                    : (liveStock <= 5
                                                        ? $store.prefs.pick(`Sisa ${liveStock} unit`, `Only ${liveStock} left`)
                                                        : $store.prefs.pick(`Stok ${liveStock}`, `${liveStock} in stock`))"
                                            >{{ $popStock > 0 ? "Stok {$popStock}" : 'Stok habis' }}</p>

                                            <div class="mt-auto flex items-end justify-between gap-2 pt-3">
                                                <div class="min-w-0 flex-1">
                                                    @if (! empty($pop['original_price']) && (int) $pop['original_price'] > (int) ($pop['price'] ?? 0))
                                                        <p class="whitespace-nowrap text-[9.5px] text-[#5C6F73]/75 line-through tabular-nums dark:text-slate-400/75 sm:text-[10.5px]">
                                                            Rp {{ number_format((int) $pop['original_price'], 0, ',', '.') }}
                                                        </p>
                                                    @endif
                                                    <p class="whitespace-nowrap text-[13px] font-extrabold leading-tight tabular-nums text-[#112428] dark:text-[#F4F4F1] sm:text-base">
                                                        Rp {{ number_format((int) ($pop['price'] ?? 0), 0, ',', '.') }}
                                                    </p>
                                                </div>
                                                <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center gap-0.5 rounded-full bg-[#112428] text-[11px] font-bold text-white shadow-sm transition-colors group-hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:group-hover:bg-[#14B8A6] sm:h-auto sm:w-auto sm:px-3.5 sm:py-1.5">
                                                    <span class="hidden sm:inline" x-text="$store.prefs.pick('Lihat', 'View')">Lihat</span>
                                                    <span aria-hidden="true">+</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- Toast --}}
        <div
            x-cloak
            x-show="toast !== ''"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 translate-y-3 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-3 scale-95"
            class="fixed bottom-20 left-5 z-[990] flex items-center gap-2 rounded-full bg-[#141414] px-4 py-2.5 text-xs font-semibold text-white shadow-xl"
            role="status"
            aria-live="polite"
        >
            <span class="flex h-4 w-4 items-center justify-center rounded-full bg-[#0E8A80] text-[10px] text-white">&#10003;</span>
            <span x-text="toast"></span>
        </div>

        {{-- Slide-Over Cart Drawer on Product Detail Page --}}
        <div
            x-cloak
            x-show="cartDrawerOpen"
            class="fixed inset-0 z-[1000] flex justify-end"
            role="dialog"
            aria-modal="true"
            aria-labelledby="detail-cart-drawer-title"
        >
            <div
                x-show="cartDrawerOpen"
                x-transition.opacity.duration.200ms
                @click="cartDrawerOpen = false"
                class="fixed inset-0 bg-[#141414]/50 backdrop-blur-xs"
            ></div>

            <div
                x-show="cartDrawerOpen"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                data-lenis-prevent
                class="relative z-10 flex h-full w-full max-w-md flex-col bg-white shadow-2xl dark:bg-[#0B1215]"
            >
                <div class="flex items-center justify-between border-b border-dashed border-[#E4E4E7] px-6 py-5 dark:border-white/12">
                    <div>
                        <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#71717A] dark:text-slate-400" x-text="$store.prefs.pick('Keranjang Belanja', 'Shopping Cart')">Keranjang Belanja</p>
                        <h2 id="detail-cart-drawer-title" class="mt-0.5 text-lg font-bold tracking-[-0.02em] text-[#141414] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Ringkasan Daftar Pesanan', 'Order Summary')">
                            Ringkasan Daftar Pesanan
                        </h2>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            x-show="cart.length > 0"
                            @click="clearCart()"
                            class="cursor-pointer rounded-lg border border-red-200 bg-red-50 px-3 py-1 text-[11px] font-semibold text-red-600 transition-colors hover:bg-red-100 dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-300 dark:hover:bg-rose-500/25"
                            x-text="$store.prefs.pick('Hapus Semua', 'Clear All')"
                        >
                            Hapus Semua
                        </button>
                        <button
                            type="button"
                            @click="cartDrawerOpen = false"
                            aria-label="Tutup keranjang"
                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-[#E4E4E7] text-[#141414] transition-colors hover:bg-[#F5F5F5] dark:border-white/15 dark:text-[#F4F4F1] dark:hover:bg-white/10"
                        >&times;</button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto px-6 py-5">
                    <template x-if="cart.length === 0">
                        <p class="py-12 text-center text-xs text-[#71717A] dark:text-slate-400" x-text="$store.prefs.pick('Keranjang belanja Anda masih kosong.', 'Your shopping cart is empty.')">
                            Keranjang belanja Anda masih kosong.
                        </p>
                    </template>

                    <div x-show="cart.length > 0" class="mb-3 flex items-center justify-between border-b border-dashed border-[#E4E4E7] pb-2.5 dark:border-white/12">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-[#141414] dark:text-[#F4F4F1]">
                            <input
                                type="checkbox"
                                :checked="allCartSelected"
                                @change="toggleAllCart($event.target.checked)"
                                class="h-4 w-4 cursor-pointer rounded border-[#D4D4D8] accent-[#0E8A80] dark:border-white/20"
                            >
                            <span x-text="$store.prefs.pick('Pilih Semua', 'Select All')">Pilih Semua</span>
                        </label>
                        <span class="font-mono text-[11px] text-[#71717A] dark:text-slate-400" x-text="`${selectedCartItems.length}/${cart.length} ${$store.prefs.pick('dipilih', 'selected')}`"></span>
                    </div>

                    <div class="space-y-3">
                        <template x-for="(item, index) in cart" :key="item.sku + '-' + index">
                            <div
                                :class="item.selected !== false ? 'border-[#0E8A80] bg-[#FAFAFA] dark:border-[#2DD4BF]/60 dark:bg-[#131E24]' : 'border-[#E4E4E7] bg-white opacity-75 dark:border-white/12 dark:bg-[#131E24]/50'"
                                class="flex items-start justify-between gap-2.5 rounded-xl border border-dashed p-3.5 transition-colors"
                            >
                                <input
                                    type="checkbox"
                                    :checked="item.selected !== false"
                                    @change="item.selected = $event.target.checked"
                                    aria-label="Pilih produk untuk checkout"
                                    class="mt-1 h-4 w-4 shrink-0 cursor-pointer rounded border-[#D4D4D8] accent-[#0E8A80] dark:border-white/20"
                                >
                                <a
                                    :href="window.yudindoCart ? window.yudindoCart.detailUrlFor(item) : '/belanja'"
                                    class="group flex min-w-0 flex-1 items-start gap-3"
                                    title="Lihat detail produk"
                                >
                                    <template x-if="item.image">
                                        <img
                                            :src="item.image"
                                            :alt="item.name"
                                            class="h-12 w-12 shrink-0 rounded-lg border border-[#E4E4E7] bg-white object-cover dark:border-white/12 dark:bg-[#0B1215]"
                                        >
                                    </template>
                                    <div class="min-w-0 flex-1">
                                        <p class="line-clamp-1 text-xs font-semibold text-[#141414] transition-colors group-hover:text-[#0E8A80] group-hover:underline dark:text-[#F4F4F1] dark:group-hover:text-[#2DD4BF]" x-text="item.name"></p>
                                        <p class="mt-0.5 text-xs font-bold text-[#141414] dark:text-[#F4F4F1]" x-text="formatRupiah(item.price)"></p>
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            <template x-if="item.withInstallation">
                                                <span class="inline-block rounded bg-white px-2 py-0.5 text-[10px] font-medium text-[#71717A] dark:bg-white/10 dark:text-slate-300" x-text="$store.prefs.pick('+ Jasa Instalasi Rapi', '+ Neat Installation')">
                                                    + Jasa Instalasi Rapi
                                                </span>
                                            </template>
                                            <span class="text-[10px] font-medium text-[#71717A] transition-colors group-hover:text-[#0E8A80] dark:text-slate-400 dark:group-hover:text-[#2DD4BF]" x-text="$store.prefs.pick('Lihat detail →', 'View details →')">Lihat detail &rarr;</span>
                                        </div>
                                    </div>
                                </a>

                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="updateCartQty(index, -1)"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-[#E4E4E7] bg-white text-xs font-bold text-[#141414] hover:bg-[#F5F5F5] dark:border-white/15 dark:bg-[#0B1215] dark:text-[#F4F4F1] dark:hover:bg-white/10"
                                    >&minus;</button>
                                    <span class="w-5 text-center text-xs font-bold tabular-nums dark:text-[#F4F4F1]" x-text="item.qty"></span>
                                    <button
                                        type="button"
                                        @click="updateCartQty(index, 1)"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-[#E4E4E7] bg-white text-xs font-bold text-[#141414] hover:bg-[#F5F5F5] dark:border-white/15 dark:bg-[#0B1215] dark:text-[#F4F4F1] dark:hover:bg-white/10"
                                    >+</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="space-y-2.5 border-t border-dashed border-[#E4E4E7] bg-[#FAFAFA] px-6 py-5 dark:border-white/12 dark:bg-[#131E24]">
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="font-medium text-[#71717A] dark:text-slate-400">
                            <span x-text="$store.prefs.pick('Total Dipilih', 'Selected Total')">Total Dipilih</span> (<span x-text="selectedCartCount">0</span>)
                        </span>
                        <span class="text-base font-bold tabular-nums text-[#141414] dark:text-[#F4F4F1]" x-text="formatRupiah(selectedCartPrice)"></span>
                    </div>

                    <button
                        type="button"
                        @click="checkoutCartWithMidtrans()"
                        :disabled="selectedCartItems.length === 0"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-[#141414] px-5 py-3.5 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80] disabled:cursor-not-allowed disabled:opacity-40 dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]"
                    >
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                            <path d="M3 6h18" />
                            <path d="M16 10a4 4 0 0 1-8 0" />
                        </svg>
                        <span x-text="selectedCartCount > 0 ? `Checkout (${selectedCartCount})` : 'Checkout'">Checkout</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Fullscreen Studio Photo Lightbox & Zoom Modal --}}
        <div
            x-cloak
            x-show="lightboxOpen"
            x-transition.opacity.duration.200ms
            @click.self="closeLightbox()"
            role="dialog"
            aria-modal="true"
            aria-label="Pratinjau foto produk"
            class="fixed inset-0 z-[1050] flex items-center justify-center bg-[#091519]/92 p-4 backdrop-blur-md sm:p-8"
        >
            <div class="relative flex max-h-[92vh] w-full max-w-4xl flex-col items-center">
                <div class="mb-3 flex w-full items-center justify-between gap-4 text-white">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold">{{ $product['name'] }}</p>
                        <p class="font-mono text-[11px] text-white/65">SKU: {{ $product['sku'] }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="lightboxZoomed = ! lightboxZoomed"
                            class="cursor-pointer rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-white/20"
                            x-text="lightboxZoomed ? $store.prefs.pick('Perkecil (1x)', 'Reset (1x)') : $store.prefs.pick('Perbesar (1.75x)', 'Zoom (1.75x)')"
                        >Perbesar (1.75x)</button>
                        <button
                            type="button"
                            @click="closeLightbox()"
                            aria-label="Tutup pratinjau foto"
                            class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-white/10 text-lg text-white transition-colors hover:bg-white/20"
                        >&times;</button>
                    </div>
                </div>

                <div class="flex max-h-[80vh] w-full items-center justify-center overflow-auto rounded-2xl bg-[#112428]/50 p-2">
                    <img
                        src="{{ $mainImage }}"
                        alt="{{ $product['name'] }}"
                        @click="lightboxZoomed = ! lightboxZoomed"
                        :class="lightboxZoomed ? 'scale-[1.75] cursor-zoom-out' : 'scale-100 cursor-zoom-in'"
                        class="max-h-[76vh] w-auto rounded-xl object-contain transition-transform duration-300 ease-out"
                    >
                </div>
            </div>
        </div>

        <x-midtrans-checkout-modal :whatsapp="$whatsapp" />
    </div>
@endsection

@push('scripts')
<script>
    const registerProductDetailPage = () => {
        Alpine.data('productDetailPage', ({ product, reviews = [], whatsapp = '6282115668611', model3dUrl = null }) => ({
            product,
            reviews,
            whatsapp,
            model3dUrl,
            mediaTab: 'photo',
            model3dMounted: false,
            lightboxOpen: false,
            lightboxZoomed: false,
            selectedVariantIndex: product.default_variant_index ?? 0,
            qty: 1,
            withInstallation: false,
            specsModalOpen: false,
            wishlisted: false,
            cart: [],
            cartDrawerOpen: false,
            justAdded: false,
            toast: '',
            toastTimer: null,
            showReviewForm: false,
            reviewTab: 'all',
            selectedRatings: [],
            reviewVotes: {},
            reviewForm: { customer: '', rating: 5, comment: '' },
            reviewSubmitting: false,
            reviewError: '',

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
                        this.wishlisted = savedWishlist.includes(this.product.sku) || savedWishlist.includes(this.product.id);
                    }
                } catch {
                    this.wishlisted = false;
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
                            // Ignore storage errors.
                        }
                    }

                    window.dispatchEvent(new CustomEvent('shop:cart-updated', {
                        detail: { count: this.totalCartItems },
                    }));
                }, { deep: true });
            },

            relatedTargetScroll: null,
            relatedRafId: null,

            slideRelated(direction) {
                const track = this.$refs.relatedTrack;
                if (! track) {
                    return;
                }
                if (this.relatedRafId) {
                    window.cancelAnimationFrame(this.relatedRafId);
                    this.relatedRafId = null;
                    this.relatedTargetScroll = null;
                }
                const step = Math.max(260, Math.round(track.clientWidth * 0.72));
                track.scrollBy({ left: direction * step, behavior: 'smooth' });
            },

            get liveStock() {
                return Alpine.store('stocks')?.for(this.product, this.product?.stock ?? 12) ?? Math.max(0, Number(this.product?.stock ?? 12) || 0);
            },

            get maxStockQty() {
                return this.liveStock > 0 ? Math.min(99, this.liveStock) : 1;
            },

            onRelatedWheel(event) {
                const track = this.$refs.relatedTrack;
                if (! track) {
                    return;
                }
                const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
                if (maxScroll <= 3) {
                    return;
                }
                const delta = Math.abs(event.deltaY) >= Math.abs(event.deltaX) ? event.deltaY : event.deltaX;
                const atStart = track.scrollLeft <= 3 && delta < 0;
                const atEnd = track.scrollLeft >= maxScroll - 3 && delta > 0;
                if (atStart || atEnd) {
                    if (this.relatedRafId) {
                        window.cancelAnimationFrame(this.relatedRafId);
                        this.relatedRafId = null;
                    }
                    this.relatedTargetScroll = null;

                    return;
                }
                event.preventDefault();
                event.stopPropagation();

                const currentTarget = this.relatedTargetScroll ?? track.scrollLeft;
                const nextTarget = Math.max(0, Math.min(maxScroll, currentTarget + delta * 1.35));
                this.relatedTargetScroll = nextTarget;

                if (! this.relatedRafId) {
                    const animate = () => {
                        const t = this.$refs.relatedTrack;
                        if (! t || this.relatedTargetScroll === null) {
                            this.relatedRafId = null;
                            return;
                        }
                        const diff = this.relatedTargetScroll - t.scrollLeft;
                        if (Math.abs(diff) < 0.8) {
                            t.scrollLeft = this.relatedTargetScroll;
                            this.relatedTargetScroll = null;
                            this.relatedRafId = null;
                            return;
                        }
                        t.scrollLeft += diff * 0.16;
                        this.relatedRafId = window.requestAnimationFrame(animate);
                    };
                    this.relatedRafId = window.requestAnimationFrame(animate);
                }
            },

            toggleWishlist() {
                let list = [];
                try {
                    list = JSON.parse(window.localStorage.getItem('yudindo_wishlist') || '[]');
                    if (! Array.isArray(list)) {
                        list = [];
                    }
                } catch {
                    list = [];
                }

                if (this.wishlisted) {
                    list = list.filter((id) => id !== this.product.sku && id !== this.product.id);
                    this.wishlisted = false;
                    this.showToast('Dihapus dari wishlist');
                } else {
                    list.push(this.product.sku);
                    this.wishlisted = true;
                    this.showToast('Disimpan ke wishlist');
                }

                try {
                    window.localStorage.setItem('yudindo_wishlist', JSON.stringify(list));
                } catch {
                    // Ignore storage errors.
                }
            },

            async shareProduct() {
                const url = window.location.href;
                if (navigator.share) {
                    try {
                        await navigator.share({ title: this.product.name, url });
                        return;
                    } catch {
                        // User cancelled share dialog.
                    }
                }

                try {
                    await navigator.clipboard.writeText(url);
                    this.showToast('Link produk disalin ke clipboard');
                } catch {
                    this.showToast('Salin URL dari address bar browser');
                }
            },

            get activeVariant() {
                const variants = Array.isArray(this.product?.variants) ? this.product.variants : [];
                return variants[this.selectedVariantIndex] ?? null;
            },

            get currentPrice() {
                return Number(this.activeVariant?.price ?? this.product?.price ?? 0);
            },

            get currentOriginalPrice() {
                const orig = this.activeVariant?.original_price ?? this.product?.original_price ?? null;
                return orig ? Number(orig) : null;
            },

            get totalPrice() {
                return this.currentPrice * Math.max(1, Number(this.qty) || 1);
            },

            get totalOriginalPrice() {
                if (! this.currentOriginalPrice) {
                    return null;
                }
                return this.currentOriginalPrice * Math.max(1, Number(this.qty) || 1);
            },

            get discountText() {
                if (this.currentOriginalPrice && this.currentOriginalPrice > this.currentPrice) {
                    const pct = Math.round(((this.currentOriginalPrice - this.currentPrice) / this.currentOriginalPrice) * 100);
                    return `HEMAT ${pct}%`;
                }
                return this.product?.discount_label || '';
            },

            get averageRating() {
                if (! this.reviews.length) {
                    return Number(this.product?.rating ?? 5.0).toFixed(1);
                }
                const sum = this.reviews.reduce((acc, item) => acc + (Number(item.rating) || 5), 0);
                return (sum / this.reviews.length).toFixed(1);
            },

            ratingCount(tier) {
                return this.reviews.filter((rev) => Math.round(Number(rev.rating) || 5) === tier).length;
            },

            ratingPercent(tier) {
                if (! this.reviews.length) {
                    return tier === 5 ? 100 : 0;
                }
                return Math.round((this.ratingCount(tier) / this.reviews.length) * 100);
            },

            get filteredReviews() {
                return this.reviews.filter((rev) => {
                    const rating = Math.round(Number(rev.rating) || 5);
                    if (this.selectedRatings.length > 0 && ! this.selectedRatings.includes(rating)) {
                        return false;
                    }
                    if (this.reviewTab === 'five' && rating !== 5) {
                        return false;
                    }
                    if (this.reviewTab === 'described' && String(rev.comment || '').trim().length < 10) {
                        return false;
                    }
                    return true;
                });
            },

            voteReview(id, dir) {
                this.reviewVotes[id] = this.reviewVotes[id] === dir ? null : dir;
            },

            get totalCartItems() {
                return this.cart.reduce((sum, item) => sum + (Number(item.qty) || 0), 0);
            },

            get totalCartPrice() {
                return this.cart.reduce((sum, item) => sum + ((Number(item.price) || 0) * (Number(item.qty) || 0)), 0);
            },

            formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value) || 0);
            },

            showToast(message) {
                this.toast = message;
                window.clearTimeout(this.toastTimer);
                this.toastTimer = window.setTimeout(() => {
                    this.toast = '';
                }, 2400);
            },

            currentOrderItem() {
                const variantLabel = this.activeVariant?.label ?? null;
                const itemName = variantLabel ? `${this.product.name} (${variantLabel})` : this.product.name;

                return {
                    id: this.product.id,
                    sku: this.product.sku,
                    slug: this.product.slug || null,
                    detail_url: this.product.detail_url || window.location.href,
                    name: itemName,
                    variant: variantLabel,
                    image: this.product.card_image || this.product.image || null,
                    price: this.currentPrice,
                    qty: Math.max(1, Number(this.qty) || 1),
                    withInstallation: Boolean(this.withInstallation),
                };
            },

            openLightbox() {
                this.lightboxZoomed = false;
                this.lightboxOpen = true;
            },

            closeLightbox() {
                this.lightboxOpen = false;
                this.lightboxZoomed = false;
            },

            switchMediaTab(tab) {
                this.mediaTab = tab === '3d' && this.model3dUrl ? '3d' : 'photo';
                if (this.mediaTab === '3d') {
                    this.model3dMounted = true;
                    if (! customElements.get('model-viewer') && ! document.querySelector('script[data-yudindo-mv]')) {
                        const script = document.createElement('script');
                        script.type = 'module';
                        script.src = 'https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js';
                        script.dataset.yudindoMv = '1';
                        document.head.appendChild(script);
                    }
                }
            },

            restockWhatsappUrl() {
                const name = this.product?.name || 'Produk Yudindo';
                const sku = this.product?.sku ? ` (${this.product.sku})` : '';
                const text = `Halo Yudindo Elektrik (Pedungan, Denpasar Selatan), saya melihat stok ${name}${sku} sedang habis di website. Kapan kira-kira tersedia kembali atau apakah ada rekomendasi tipe pengganti?`;

                return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(text)}`;
            },

            buyNowWithMidtrans() {
                if (this.liveStock <= 0) {
                    return;
                }
                try {
                    window.sessionStorage.setItem('yudindo_checkout_items', JSON.stringify([this.currentOrderItem()]));
                } catch {
                    // Ignore storage restrictions.
                }
                window.location.href = '{{ route('checkout.index') }}';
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

            checkoutCartWithMidtrans() {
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
                window.location.href = '{{ route('checkout.index') }}';
            },

            addCurrentToCart() {
                if (this.liveStock <= 0) {
                    return;
                }
                const item = this.currentOrderItem();
                const existing = this.cart.find(
                    (entry) => entry.sku === item.sku
                        && Boolean(entry.withInstallation) === item.withInstallation
                        && (entry.variant ?? null) === item.variant
                );

                if (existing) {
                    existing.qty += item.qty;
                } else {
                    this.cart.push(item);
                }

                this.justAdded = true;
                window.setTimeout(() => {
                    this.justAdded = false;
                }, 1300);

                this.showToast(`${this.product.name} ditambahkan ke keranjang`);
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
                if (this.cart.length === 0) {
                    return;
                }
                if (! window.confirm('Kosongkan semua produk di keranjang belanja Anda?')) {
                    return;
                }
                this.cart = [];
            },

            directWhatsappUrl() {
                const item = this.currentOrderItem();
                const installText = item.withInstallation ? ' + jasa instalasi rapi' : '';
                const text = `Halo Yudindo Elektrik (Pedungan, Denpasar Selatan), saya ingin memesan ${item.name} x${item.qty} (${this.formatRupiah(item.price * item.qty)})${installText}. Apakah unit tersedia?`;
                return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(text)}`;
            },

            checkoutWhatsappUrl() {
                const lines = this.cart.map((item, idx) => {
                    const install = item.withInstallation ? ' [+ Jasa Instalasi Rapi]' : '';
                    return `${idx + 1}. ${item.name} x${item.qty} (${this.formatRupiah(item.price * item.qty)})${install}`;
                });
                const text = `Halo Yudindo Elektrik (Jl. Pulau Belitung, Pedungan, Denpasar Selatan), saya ingin memesan:\n${lines.join('\n')}\nEstimasi Total: ${this.formatRupiah(this.totalCartPrice)}`;
                return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(text)}`;
            },

            postWhatsappOrder(items, total, source) {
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
                }).catch(() => {});
            },

            recordDirectWhatsappOrder() {
                const item = this.currentOrderItem();
                this.postWhatsappOrder([item], item.price * item.qty, 'product_detail_wa');
                this.showToast('Pesanan dicatat untuk ACC admin & membuka WhatsApp');
            },

            recordCartWhatsappCheckout() {
                if (this.cart.length === 0) {
                    return;
                }
                this.postWhatsappOrder(this.cart, this.totalCartPrice, 'product_detail_cart_wa');
                this.showToast('Pesanan dicatat untuk ACC admin & membuka WhatsApp');
            },

            askAiAdvisor() {
                const item = this.currentOrderItem();
                const message = `Saya sedang melihat ${item.name} (${item.sku}) seharga ${this.formatRupiah(item.price)}. Bisa jelaskan spesifikasi dan kecocokannya untuk kebutuhan saya?`;
                window.dispatchEvent(new CustomEvent('advisor:ask', { detail: { message } }));
            },

            async submitReview() {
                if (this.reviewSubmitting) {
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
                            product_id: this.product.id,
                            product: this.product.name,
                            customer,
                            rating: Number(this.reviewForm.rating) || 5,
                            comment,
                        }),
                    });

                    if (! response.ok) {
                        const err = await response.json().catch(() => ({}));
                        this.reviewError = err.message || 'Gagal mengirim komentar.';
                        return;
                    }

                    const data = await response.json();
                    if (data.review) {
                        this.reviews.unshift(data.review);
                    }
                    this.reviewForm = { customer: '', rating: 5, comment: '' };
                    this.showReviewForm = false;
                    this.showToast('Ulasan berhasil dikirim & tercatat di admin');
                } catch {
                    this.reviewError = 'Koneksi bermasalah. Silakan coba lagi.';
                } finally {
                    this.reviewSubmitting = false;
                }
            },
        }));
    };

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        registerProductDetailPage();
    } else {
        document.addEventListener('alpine:init', registerProductDetailPage);
    }
</script>
@endpush
