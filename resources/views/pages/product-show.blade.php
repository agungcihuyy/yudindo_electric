@extends('layouts.app')

@section('title', ($product['name'] ?? 'Detail Produk').' — Yudindo Elektrik')
@section('meta_description', $product['highlight'] ?: ($product['description'] ?: 'Detail spesifikasi, harga, garansi resmi, dan pembayaran online Midtrans di Yudindo Elektrik.'))

@section('content')
    @php
        $mainImage = $product['card_image_lg'] ?: $product['image'];
    @endphp

    <div
        x-data="productDetailPage({
            product: @js($product),
            reviews: @js($productReviews),
            whatsapp: @js($whatsapp),
        })"
        @keydown.escape.window="cartDrawerOpen = false; specsModalOpen = false"
        @shop:open-cart.window="cartDrawerOpen = true"
        @shop:cart-cleared.window="cart = []"
        class="bg-white pb-20 pt-24 text-[#141414] sm:pt-28"
    >
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            {{-- 1. Breadcrumb Bar (Figma Style with Dashed Divider) --}}
            <nav aria-label="Breadcrumb" class="border-t border-dashed border-[#E4E4E7] py-4 text-xs text-[#71717A]">
                <ol class="flex flex-wrap items-center gap-2">
                    <li>
                        <a href="{{ route('home') }}" class="transition-colors hover:text-[#141414]" x-text="$store.prefs.t('nav.home')">Beranda</a>
                    </li>
                    <li aria-hidden="true" class="text-[#A1A1AA]">&rsaquo;</li>
                    <li>
                        <a href="{{ route('shop.index') }}" class="transition-colors hover:text-[#141414]" x-text="$store.prefs.t('nav.shop')">Belanja</a>
                    </li>
                    <li aria-hidden="true" class="text-[#A1A1AA]">&rsaquo;</li>
                    <li class="text-[#71717A]">{{ $product['category_label'] }}</li>
                    <li aria-hidden="true" class="text-[#A1A1AA]">&rsaquo;</li>
                    <li class="line-clamp-1 font-semibold text-[#141414]">{{ $product['name'] }}</li>
                </ol>
            </nav>

            {{-- 2. Main Product Hero (2-Column Desktop ~45% Gallery / ~55% Info, Aligned Bottom) --}}
            <section class="grid grid-cols-1 gap-8 pt-2 lg:grid-cols-12 lg:items-stretch lg:gap-12">
                {{-- Left Column (~45%): Clean Main Studio Photo Aligned with CTAs --}}
                <div class="flex lg:col-span-5">
                    <div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-[#F5F5F5] ring-1 ring-inset ring-black/[0.04] lg:aspect-auto lg:h-full lg:min-h-[460px]">
                        <img
                            src="{{ $mainImage }}"
                            @if (! empty($product['card_srcset']))
                                srcset="{{ $product['card_srcset'] }}"
                                sizes="(min-width: 1024px) 42vw, 94vw"
                            @endif
                            alt="{{ $product['name'] }}"
                            class="h-full w-full object-cover object-center"
                            loading="eager"
                            decoding="async"
                            x-on:error="$event.target.src = 'https://placehold.co/800x900/F5F5F5/141414?text=Yudindo+Elektrik'"
                        >

                        <span
                            x-cloak
                            x-show="discountText !== ''"
                            x-text="discountText"
                            class="absolute left-4 top-4 rounded-full bg-[#141414] px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-[0.12em] text-white shadow-xs"
                        ></span>

                        {{-- Share Floating Button --}}
                        <div class="absolute right-4 top-4 flex flex-col gap-2">
                            <button
                                type="button"
                                @click="shareProduct()"
                                title="Bagikan produk"
                                aria-label="Bagikan produk"
                                class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-white/95 text-[#141414] shadow-sm backdrop-blur-xs transition-colors hover:bg-[#141414] hover:text-white"
                            >
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                                    <polyline points="16 6 12 2 8 6" />
                                    <line x1="12" y1="2" x2="12" y2="15" />
                                </svg>
                            </button>
                        </div>

                        @if (! empty($product['service_badge']))
                            <span class="absolute bottom-4 left-4 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-semibold text-[#0E8A80] shadow-xs">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                                <span>{{ $product['service_badge'] }}</span>
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Right Column (~55%): Brand, H1, Price & Sold/Rating, Inline Description, Variants, CTAs --}}
                <div class="flex flex-col justify-between lg:col-span-7">
                    <div>
                    <p class="text-xs font-medium text-[#71717A]">
                        {{ $product['brand'] }} <span class="mx-1.5 text-[#D4D4D8]">&bull;</span> <span class="font-mono text-[11px]">SKU: {{ $product['sku'] }}</span>
                    </p>

                    <h1 class="mt-1.5 text-2xl font-bold leading-snug tracking-[-0.025em] text-[#141414] sm:text-[32px]">
                        {{ $product['name'] }}
                    </h1>

                    {{-- Price & Social Proof Row (Dynamic Total Price Updating with Quantity) --}}
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="flex items-baseline gap-3">
                                <span
                                    x-cloak
                                    x-show="totalOriginalPrice && totalOriginalPrice > totalPrice"
                                    class="text-base font-medium text-[#A1A1AA] line-through tabular-nums"
                                    x-text="formatRupiah(totalOriginalPrice)"
                                ></span>
                                <span class="text-2xl font-bold tabular-nums tracking-[-0.02em] text-[#141414] sm:text-[28px]" x-text="formatRupiah(totalPrice)"></span>
                            </div>
                            <p
                                x-cloak
                                x-show="qty > 1"
                                class="mt-0.5 text-xs font-medium text-[#71717A] tabular-nums"
                                x-text="`${formatRupiah(currentPrice)} / unit × ${qty} unit`"
                            ></p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 text-xs text-[#52525B]">
                            <span class="font-medium">{{ $product['badge'] ?? 'Ready Stok' }}</span>
                            <span aria-hidden="true" class="text-[#D4D4D8]">&bull;</span>
                            @php
                                $availableStock = max(0, (int) ($product['stock'] ?? 12));
                            @endphp
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold tabular-nums {{ $availableStock === 0 ? 'bg-rose-50 text-rose-600' : ($availableStock <= 5 ? 'bg-amber-50 text-amber-700' : 'bg-[#E6F4F2] text-[#0E8A80]') }}"
                            >
                                <span class="h-1.5 w-1.5 rounded-full {{ $availableStock === 0 ? 'bg-rose-500' : ($availableStock <= 5 ? 'bg-amber-500' : 'bg-[#0E8A80]') }}" aria-hidden="true"></span>
                                {{ $availableStock > 0 ? "Stok: {$availableStock} unit" : 'Stok Habis' }}
                            </span>
                            <span aria-hidden="true" class="text-[#D4D4D8]">&bull;</span>
                            <span class="inline-flex items-center gap-1 font-bold text-[#141414]">
                                <svg class="h-4 w-4 fill-current text-[#F59E0B]" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                </svg>
                                <span x-text="averageRating"></span>
                            </span>
                        </div>
                    </div>

                    {{-- Dashed Divider --}}
                    <hr class="my-5 border-t border-dashed border-[#E4E4E7]">

                    {{-- Inline Description Block (with See More... toggle, matching Figma) --}}
                    <div>
                        <h2 class="text-sm font-bold text-[#141414]">Deskripsi:</h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#52525B]" :class="descriptionExpanded ? '' : 'line-clamp-3'">
                            {{ $product['description'] ?: $product['highlight'] }}
                            @if (! empty($product['warranty']))
                                — {{ $product['warranty'] }}. {{ $product['stock_note'] ?? 'Tersedia di gerai Pedungan, Denpasar Selatan.' }}
                            @endif
                        </p>
                        <button
                            type="button"
                            @click="descriptionExpanded = ! descriptionExpanded"
                            class="mt-1.5 cursor-pointer text-xs font-bold text-[#141414] underline underline-offset-4 hover:text-[#0E8A80]"
                            x-text="descriptionExpanded ? 'Tutup Deskripsi' : 'Lihat Selengkapnya...'"
                        >
                            Lihat Selengkapnya...
                        </button>
                    </div>

                    {{-- Expandable Technical Specs Summary --}}
                    @if (! empty($product['specs']) && is_array($product['specs']))
                        <div class="mt-5 rounded-xl border border-dashed border-[#E4E4E7] bg-[#FAFAFA] p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#141414]">Detail &amp; Kelengkapan Unit</span>
                                <span class="text-[11px] font-medium text-[#0E8A80]">{{ $product['service_badge'] ?? 'Garansi Resmi' }}</span>
                            </div>
                            <dl class="mt-3 grid grid-cols-1 gap-x-6 gap-y-2 text-xs sm:grid-cols-2">
                                @foreach ($product['specs'] as $specKey => $specVal)
                                    <div class="flex items-start justify-between gap-2 border-b border-dashed border-[#E4E4E7]/80 pb-1.5">
                                        <dt class="text-[#71717A]">{{ is_int($specKey) ? 'Spesifikasi '.($specKey + 1) : $specKey }}</dt>
                                        <dd class="text-right font-semibold text-[#141414]">{{ $specVal }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endif

                    {{-- Variant / Capacity Selector (Figma Pill/Rounded-Rect Style) --}}
                    <div x-show="Array.isArray(product.variants) && product.variants.length > 0" class="mt-6">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#71717A]">
                                Varian: <strong class="text-[#141414]" x-text="activeVariant?.label || 'Standard'"></strong>
                            </span>
                            <button
                                type="button"
                                @click="specsModalOpen = ! specsModalOpen"
                                class="cursor-pointer font-medium text-[#71717A] underline underline-offset-4 hover:text-[#141414]"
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
                                        ? 'border-[#141414] bg-[#F5F5F5] font-bold text-[#141414] ring-1 ring-[#141414]'
                                        : 'border-[#E4E4E7] bg-white font-medium text-[#52525B] hover:border-[#141414]'"
                                    class="min-w-[68px] cursor-pointer rounded-lg border px-4 py-2 text-xs transition-all"
                                    x-text="variant.label"
                                ></button>
                            </template>
                        </div>
                    </div>

                    {{-- Quantity + Stock + Installation Row --}}
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="text-xs text-[#71717A]">Jumlah:</span>
                            <div class="inline-flex items-center rounded-lg border border-[#E4E4E7] bg-white">
                                <button
                                    type="button"
                                    @click="qty = Math.max(1, qty - 1)"
                                    :disabled="qty <= 1"
                                    aria-label="Kurangi jumlah"
                                    class="flex h-8 w-8 cursor-pointer items-center justify-center text-sm font-semibold text-[#141414] hover:bg-[#F5F5F5] disabled:cursor-not-allowed disabled:opacity-40"
                                >&minus;</button>
                                <span class="min-w-8 text-center text-xs font-bold tabular-nums text-[#141414]" x-text="qty"></span>
                                <button
                                    type="button"
                                    @click="qty = Math.min(maxStockQty, qty + 1)"
                                    :disabled="qty >= maxStockQty"
                                    aria-label="Tambah jumlah"
                                    class="flex h-8 w-8 cursor-pointer items-center justify-center text-sm font-semibold text-[#141414] hover:bg-[#F5F5F5] disabled:cursor-not-allowed disabled:opacity-40"
                                >+</button>
                            </div>
                            <span class="text-xs font-medium tabular-nums {{ $availableStock === 0 ? 'text-rose-600' : ($availableStock <= 5 ? 'text-amber-600' : 'text-[#52525B]') }}">
                                {{ $availableStock > 0 ? "Tersedia {$availableStock} unit" : 'Stok sementara habis' }}
                            </span>
                        </div>

                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-[#52525B]">
                            <input type="checkbox" x-model="withInstallation" class="h-4 w-4 rounded border-[#D4D4D8] accent-[#141414]">
                            <span>+ Jasa instalasi rapi teknisi Yudindo</span>
                        </label>
                    </div>
                    </div>

                    {{-- Bottom-Aligned Primary CTAs & Secondary Links (Flush with Product Photo Bottom) --}}
                    <div>
                    {{-- Side-by-Side Primary CTAs (Exact Figma Solid Black + White Outlined Pair) --}}
                    <div class="mt-7 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <button
                            type="button"
                            @click="addCurrentToCart()"
                            class="flex h-12 cursor-pointer items-center justify-center gap-2 rounded-lg bg-[#141414] px-6 text-sm font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                        >
                            <span x-show="!justAdded">+ Keranjang</span>
                            <span x-cloak x-show="justAdded">&#10003; Ditambahkan ke Keranjang</span>
                        </button>

                        <button
                            type="button"
                            @click="buyNowWithMidtrans()"
                            class="flex h-12 cursor-pointer items-center justify-center gap-2 rounded-lg border border-[#141414] bg-white px-6 text-sm font-semibold text-[#141414] transition-colors hover:bg-[#141414] hover:text-white"
                        >
                            <span>Bayar Sekarang via Midtrans</span>
                        </button>
                    </div>

                    {{-- Secondary Links Below CTAs (Matching Figma "Delivery T&C" Footer Line) --}}
                    <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-[#71717A]">
                        <a
                            :href="directWhatsappUrl()"
                            @click="recordDirectWhatsappOrder()"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-medium underline underline-offset-4 transition-colors hover:text-[#141414]"
                        >
                            Pesan WhatsApp &#8599;
                        </a>

                        <button
                            type="button"
                            @click="askAiAdvisor()"
                            class="cursor-pointer font-medium underline underline-offset-4 transition-colors hover:text-[#0E8A80]"
                        >
                            Tanya AI Advisor
                        </button>

                        <button
                            type="button"
                            @click="specsModalOpen = ! specsModalOpen"
                            class="cursor-pointer font-medium underline underline-offset-4 transition-colors hover:text-[#141414]"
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
                        class="mt-4 rounded-xl border border-dashed border-[#D4D4D8] bg-[#FAFAFA] p-4 text-xs leading-relaxed text-[#52525B]"
                    >
                        <p class="font-bold text-[#141414]">Ketentuan Pengiriman &amp; Garansi Yudindo Elektrik</p>
                        <ul class="mt-2 list-disc space-y-1 pl-4">
                            <li><strong>Garansi:</strong> {{ $product['warranty'] ?? 'Garansi Resmi Pabrikan & Layanan Yudindo Elektrik' }}.</li>
                            <li><strong>Pengiriman:</strong> Same-day area Denpasar &amp; pengiriman nasional. Gerai Pedungan buka Senin–Rabu &amp; Jumat–Minggu, 16.00–23.00 WITA (Kamis tutup).</li>
                            <li><strong>Pembayaran:</strong> Aman &amp; terverifikasi via Midtrans (QRIS, GoPay, Virtual Account BCA/BRI/BNI/Mandiri, Kartu Kredit/Debit).</li>
                        </ul>
                    </div>
                </div>
            </section>

            {{-- 3. Related Product Carousel (Horizontally Scrollable + Prev/Next Buttons + Elevated Cards) --}}
            @if (! empty($relatedProducts))
                <section class="mt-14 border-t border-dashed border-[#E4E4E7] pt-10">
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Rekomendasi Serupa</p>
                            <h2 class="mt-0.5 text-xl font-bold tracking-[-0.02em] text-[#141414] sm:text-2xl">Produk Terkait</h2>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    @click="slideRelated(-1)"
                                    aria-label="Geser produk terkait ke kiri"
                                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#E4E4E7] bg-white text-[#141414] shadow-2xs transition-colors hover:border-[#141414] hover:bg-[#141414] hover:text-white"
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
                                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#E4E4E7] bg-white text-[#141414] shadow-2xs transition-colors hover:border-[#141414] hover:bg-[#141414] hover:text-white"
                                >
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </button>
                            </div>

                            <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#52525B] underline underline-offset-4 hover:text-[#141414]">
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
                                                    <span>Lihat</span>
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
            <section id="ulasan-produk" class="mt-14 border-t border-dashed border-[#E4E4E7] pt-10">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-bold tracking-[-0.02em] text-[#141414] sm:text-2xl">Ulasan Produk</h2>
                    <button
                        type="button"
                        @click="showReviewForm = ! showReviewForm"
                        class="cursor-pointer rounded-lg border border-[#141414] bg-white px-4 py-2 text-xs font-semibold text-[#141414] transition-colors hover:bg-[#141414] hover:text-white"
                    >
                        <span x-text="showReviewForm ? 'Tutup Form Ulasan' : '+ Tulis Ulasan'">+ Tulis Ulasan</span>
                    </button>
                </div>

                {{-- Review Summary Card (Dashed Border) --}}
                <div class="grid grid-cols-1 items-center gap-6 rounded-xl border border-dashed border-[#D4D4D8] p-6 lg:grid-cols-12">
                    {{-- Left: Circular Orange Rating Gauge + Stars --}}
                    <div class="flex items-center gap-5 lg:col-span-5">
                        <div class="relative flex h-20 w-20 shrink-0 items-center justify-center">
                            <svg class="h-20 w-20 -rotate-90" viewBox="0 0 80 80" aria-hidden="true">
                                <circle cx="40" cy="40" r="34" fill="none" stroke="#F4F4F5" stroke-width="5" />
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
                            <span class="absolute text-lg font-bold tabular-nums text-[#141414]" x-text="averageRating"></span>
                        </div>

                        <div>
                            <div class="flex items-center gap-0.5 text-[#F59E0B]" aria-hidden="true">
                                <template x-for="s in 5" :key="'sum-star-' + s">
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                    </svg>
                                </template>
                            </div>
                            <p class="mt-1 text-xs text-[#71717A]">
                                dari <strong class="text-[#141414]" x-text="reviews.length"></strong> ulasan terverifikasi
                            </p>
                        </div>
                    </div>

                    {{-- Right: 5-Tier Rating Breakdown Bar Chart --}}
                    <div class="space-y-2 lg:col-span-7">
                        <template x-for="tier in [5, 4, 3, 2, 1]" :key="'tier-' + tier">
                            <div class="flex items-center gap-3 text-xs">
                                <span class="flex w-11 shrink-0 items-center gap-1 font-semibold tabular-nums text-[#141414]">
                                    <span x-text="tier + '.0'"></span>
                                    <svg class="h-3.5 w-3.5 fill-current text-[#F59E0B]" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                    </svg>
                                </span>
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-[#F4F4F5]">
                                    <div
                                        class="h-full rounded-full bg-[#141414] transition-all duration-300"
                                        :style="`width: ${ratingPercent(tier)}%`"
                                    ></div>
                                </div>
                                <span class="w-8 shrink-0 text-right font-semibold tabular-nums text-[#141414]" x-text="ratingCount(tier)"></span>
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
                    class="mt-6 rounded-xl border border-dashed border-[#D4D4D8] bg-[#FAFAFA] p-5"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-sm font-bold text-[#141414]">Tulis Ulasan &amp; Rating Anda</span>
                        <div class="flex items-center gap-1" role="radiogroup" aria-label="Pilih rating bintang">
                            <template x-for="star in 5" :key="'detail-star-' + star">
                                <button
                                    type="button"
                                    @click="reviewForm.rating = star"
                                    :aria-label="'Beri rating ' + star + ' bintang'"
                                    class="cursor-pointer p-0.5 transition-transform hover:scale-110"
                                >
                                    <svg viewBox="0 0 20 20" class="h-5 w-5" :class="star <= reviewForm.rating ? 'text-[#F59E0B]' : 'text-[#D4D4D8]'" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                    </svg>
                                </button>
                            </template>
                            <span class="ml-1 font-mono text-xs font-bold text-[#141414]" x-text="reviewForm.rating + '.0'"></span>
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
                                placeholder="Nama Anda"
                                class="w-full rounded-lg border border-[#E4E4E7] bg-white px-3.5 py-2.5 text-xs text-[#141414] placeholder:text-[#A1A1AA] focus:border-[#141414] focus:outline-none"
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
                                placeholder="Tulis pengalaman Anda tentang produk ini..."
                                class="w-full rounded-lg border border-[#E4E4E7] bg-white px-3.5 py-2.5 text-xs text-[#141414] placeholder:text-[#A1A1AA] focus:border-[#141414] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <p x-show="reviewError !== ''" x-text="reviewError" class="text-xs font-semibold text-rose-600"></p>
                        <p x-show="reviewError === ''" class="text-[11px] text-[#71717A]">Ulasan langsung tampil dan tercatat di dashboard admin.</p>
                        <button
                            type="submit"
                            :disabled="reviewSubmitting"
                            class="cursor-pointer rounded-lg bg-[#141414] px-5 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80] disabled:opacity-50"
                        >
                            <span x-show="!reviewSubmitting">Kirim Ulasan</span>
                            <span x-cloak x-show="reviewSubmitting">Mengirim...</span>
                        </button>
                    </div>
                </form>

                {{-- Two-Column Reviews Body (25% Filter Sidebar + 75% Review List) --}}
                <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">
                    {{-- Left Sidebar: Reviews Filter (Dashed Border) --}}
                    <aside class="lg:col-span-3">
                        <div class="rounded-xl border border-dashed border-[#D4D4D8] p-5">
                            <div class="flex items-center justify-between border-b border-dashed border-[#E4E4E7] pb-3">
                                <h3 class="text-sm font-bold text-[#141414]">Filter Ulasan</h3>
                                <button
                                    type="button"
                                    x-cloak
                                    x-show="selectedRatings.length > 0"
                                    @click="selectedRatings = []"
                                    class="cursor-pointer text-[11px] font-semibold text-[#0E8A80] hover:underline"
                                >Reset</button>
                            </div>

                            <div class="mt-4">
                                <p class="text-xs font-bold text-[#141414]">Rating</p>
                                <div class="mt-2.5 space-y-2">
                                    <template x-for="star in [5, 4, 3, 2, 1]" :key="'flt-star-' + star">
                                        <label class="flex cursor-pointer items-center gap-2.5 text-xs text-[#52525B]">
                                            <input
                                                type="checkbox"
                                                :value="star"
                                                x-model.number="selectedRatings"
                                                class="h-4 w-4 rounded border-[#D4D4D8] accent-[#141414]"
                                            >
                                            <svg class="h-3.5 w-3.5 fill-current text-[#F59E0B]" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                            </svg>
                                            <span class="font-medium text-[#141414]" x-text="star"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>

                            <div class="mt-5 border-t border-dashed border-[#E4E4E7] pt-4">
                                <p class="text-xs font-bold text-[#141414]">Topik Ulasan</p>
                                <div class="mt-2.5 space-y-2">
                                    @foreach (['Kualitas Produk', 'Pelayanan Toko', 'Harga Produk', 'Pengiriman', 'Sesuai Deskripsi'] as $topic)
                                        <label class="flex cursor-pointer items-center gap-2.5 text-xs text-[#52525B]">
                                            <input type="checkbox" class="h-4 w-4 rounded border-[#D4D4D8] accent-[#141414]">
                                            <span>{{ $topic }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </aside>

                    {{-- Right Main Column: Review Lists --}}
                    <div class="lg:col-span-9">
                        <h3 class="text-sm font-bold text-[#141414]">Daftar Ulasan</h3>

                        {{-- Filter Pill Tabs --}}
                        <div class="mt-3 flex flex-wrap gap-2">
                            <button
                                type="button"
                                @click="reviewTab = 'all'"
                                :class="reviewTab === 'all' ? 'border-[#141414] bg-[#F5F5F5] font-semibold text-[#141414]' : 'border-[#E4E4E7] bg-white text-[#52525B] hover:border-[#141414]'"
                                class="cursor-pointer rounded-lg border px-3.5 py-1.5 text-xs transition-colors"
                            >Semua Ulasan</button>
                            <button
                                type="button"
                                @click="reviewTab = 'five'"
                                :class="reviewTab === 'five' ? 'border-[#141414] bg-[#F5F5F5] font-semibold text-[#141414]' : 'border-[#E4E4E7] bg-white text-[#52525B] hover:border-[#141414]'"
                                class="cursor-pointer rounded-lg border px-3.5 py-1.5 text-xs transition-colors"
                            >Bintang 5</button>
                            <button
                                type="button"
                                @click="reviewTab = 'described'"
                                :class="reviewTab === 'described' ? 'border-[#141414] bg-[#F5F5F5] font-semibold text-[#141414]' : 'border-[#E4E4E7] bg-white text-[#52525B] hover:border-[#141414]'"
                                class="cursor-pointer rounded-lg border px-3.5 py-1.5 text-xs transition-colors"
                            >Dengan Deskripsi</button>
                        </div>

                        {{-- Review Items --}}
                        <div class="mt-5 divide-y divide-dashed divide-[#E4E4E7]" x-show="filteredReviews.length > 0">
                            <template x-for="rev in filteredReviews" :key="'figma-rev-' + rev.id">
                                <article class="py-5 first:pt-2">
                                    <div class="flex items-center gap-0.5 text-[#F59E0B]" aria-hidden="true">
                                        <template x-for="s in 5" :key="'frs-' + rev.id + '-' + s">
                                            <svg class="h-4 w-4" :class="s <= rev.rating ? 'fill-current text-[#F59E0B]' : 'fill-current text-[#E4E4E7]'" viewBox="0 0 24 24">
                                                <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                            </svg>
                                        </template>
                                    </div>

                                    <p class="mt-2.5 text-sm font-semibold text-[#141414]" x-text="rev.comment"></p>
                                    <p class="mt-1 text-[11px] text-[#A1A1AA]" x-text="rev.date || 'Baru saja'"></p>

                                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex items-center gap-2.5">
                                            <span
                                                class="flex h-7 w-7 items-center justify-center rounded-full bg-[#141414] text-[10px] font-bold uppercase text-white"
                                                x-text="String(rev.customer || 'P').slice(0, 2)"
                                            ></span>
                                            <span class="text-xs font-semibold text-[#141414]" x-text="rev.customer"></span>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="voteReview(rev.id, 'up')"
                                                :class="reviewVotes[rev.id] === 'up' ? 'border-[#141414] bg-[#141414] text-white' : 'border-[#E4E4E7] bg-white text-[#52525B] hover:border-[#141414]'"
                                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[11px] font-medium transition-colors"
                                            >
                                                <span>&#128077;</span>
                                                <span class="tabular-nums" x-text="reviewVotes[rev.id] === 'up' ? 1 : 0"></span>
                                            </button>
                                            <button
                                                type="button"
                                                @click="voteReview(rev.id, 'down')"
                                                :class="reviewVotes[rev.id] === 'down' ? 'border-[#141414] bg-[#141414] text-white' : 'border-[#E4E4E7] bg-white text-[#52525B] hover:border-[#141414]'"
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

                        <div x-show="filteredReviews.length === 0" class="mt-5 rounded-xl border border-dashed border-[#D4D4D8] bg-[#FAFAFA] px-5 py-10 text-center">
                            <p class="text-xs font-medium text-[#71717A]">
                                Belum ada ulasan untuk filter ini. Jadilah yang pertama memberikan ulasan!
                            </p>
                            <button
                                type="button"
                                @click="showReviewForm = true"
                                class="mt-3 cursor-pointer rounded-lg bg-[#141414] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0E8A80]"
                            >
                                Tulis Ulasan Pertama
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 5. Popular This Week Grid (Elevated Cards + Dashed Top Border) --}}
            @if (! empty($popularProducts))
                <section class="mt-14 border-t border-dashed border-[#E4E4E7] pt-10">
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Paling Banyak Dicari</p>
                            <h2 class="mt-0.5 text-xl font-bold tracking-[-0.02em] text-[#141414] sm:text-2xl">Populer Minggu Ini</h2>
                        </div>
                        <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#52525B] underline underline-offset-4 hover:text-[#141414]">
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
                                                    <span class="hidden sm:inline">Lihat</span>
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
                class="relative z-10 flex h-full w-full max-w-md flex-col bg-white shadow-2xl"
            >
                <div class="flex items-center justify-between border-b border-dashed border-[#E4E4E7] px-6 py-5">
                    <div>
                        <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#71717A]">Keranjang Belanja</p>
                        <h2 id="detail-cart-drawer-title" class="mt-0.5 text-lg font-bold tracking-[-0.02em] text-[#141414]">
                            Ringkasan Daftar Pesanan
                        </h2>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            x-show="cart.length > 0"
                            @click="clearCart()"
                            class="cursor-pointer rounded-lg border border-red-200 bg-red-50 px-3 py-1 text-[11px] font-semibold text-red-600 transition-colors hover:bg-red-100"
                        >
                            Hapus Semua
                        </button>
                        <button
                            type="button"
                            @click="cartDrawerOpen = false"
                            aria-label="Tutup keranjang"
                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-[#E4E4E7] text-[#141414] transition-colors hover:bg-[#F5F5F5]"
                        >&times;</button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto px-6 py-5">
                    <template x-if="cart.length === 0">
                        <p class="py-12 text-center text-xs text-[#71717A]">
                            Keranjang belanja Anda masih kosong.
                        </p>
                    </template>

                    <div x-show="cart.length > 0" class="mb-3 flex items-center justify-between border-b border-dashed border-[#E4E4E7] pb-2.5">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-[#141414]">
                            <input
                                type="checkbox"
                                :checked="allCartSelected"
                                @change="toggleAllCart($event.target.checked)"
                                class="h-4 w-4 cursor-pointer rounded border-[#D4D4D8] accent-[#0E8A80]"
                            >
                            <span>Pilih Semua</span>
                        </label>
                        <span class="font-mono text-[11px] text-[#71717A]" x-text="`${selectedCartItems.length}/${cart.length} dipilih`"></span>
                    </div>

                    <div class="space-y-3">
                        <template x-for="(item, index) in cart" :key="item.sku + '-' + index">
                            <div
                                :class="item.selected !== false ? 'border-[#0E8A80] bg-[#FAFAFA]' : 'border-[#E4E4E7] bg-white opacity-75'"
                                class="flex items-start justify-between gap-2.5 rounded-xl border border-dashed p-3.5 transition-colors"
                            >
                                <input
                                    type="checkbox"
                                    :checked="item.selected !== false"
                                    @change="item.selected = $event.target.checked"
                                    aria-label="Pilih produk untuk checkout"
                                    class="mt-1 h-4 w-4 shrink-0 cursor-pointer rounded border-[#D4D4D8] accent-[#0E8A80]"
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
                                            class="h-12 w-12 shrink-0 rounded-lg border border-[#E4E4E7] bg-white object-cover"
                                        >
                                    </template>
                                    <div class="min-w-0 flex-1">
                                        <p class="line-clamp-1 text-xs font-semibold text-[#141414] transition-colors group-hover:text-[#0E8A80] group-hover:underline" x-text="item.name"></p>
                                        <p class="mt-0.5 text-xs font-bold text-[#141414]" x-text="formatRupiah(item.price)"></p>
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            <template x-if="item.withInstallation">
                                                <span class="inline-block rounded bg-white px-2 py-0.5 text-[10px] font-medium text-[#71717A]">
                                                    + Jasa Instalasi Rapi
                                                </span>
                                            </template>
                                            <span class="text-[10px] font-medium text-[#71717A] transition-colors group-hover:text-[#0E8A80]">Lihat detail &rarr;</span>
                                        </div>
                                    </div>
                                </a>

                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="updateCartQty(index, -1)"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-[#E4E4E7] bg-white text-xs font-bold text-[#141414] hover:bg-[#F5F5F5]"
                                    >&minus;</button>
                                    <span class="w-5 text-center text-xs font-bold tabular-nums" x-text="item.qty"></span>
                                    <button
                                        type="button"
                                        @click="updateCartQty(index, 1)"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-[#E4E4E7] bg-white text-xs font-bold text-[#141414] hover:bg-[#F5F5F5]"
                                    >+</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="space-y-2.5 border-t border-dashed border-[#E4E4E7] bg-[#FAFAFA] px-6 py-5">
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="font-medium text-[#71717A]">
                            Total Dipilih (<span x-text="selectedCartCount">0</span>)
                        </span>
                        <span class="text-base font-bold tabular-nums text-[#141414]" x-text="formatRupiah(selectedCartPrice)"></span>
                    </div>

                    <button
                        type="button"
                        @click="checkoutCartWithMidtrans()"
                        :disabled="selectedCartItems.length === 0"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-[#141414] px-5 py-3.5 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80] disabled:cursor-not-allowed disabled:opacity-40"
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

        <x-midtrans-checkout-modal :whatsapp="$whatsapp" />
    </div>
@endsection

@push('scripts')
<script>
    const registerProductDetailPage = () => {
        Alpine.data('productDetailPage', ({ product, reviews = [], whatsapp = '6282115668611' }) => ({
            product,
            reviews,
            whatsapp,
            selectedVariantIndex: product.default_variant_index ?? 0,
            qty: 1,
            withInstallation: false,
            descriptionExpanded: false,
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

            get maxStockQty() {
                const stock = Number(this.product?.stock ?? 0);

                return stock > 0 ? Math.min(99, stock) : 99;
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

            buyNowWithMidtrans() {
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
