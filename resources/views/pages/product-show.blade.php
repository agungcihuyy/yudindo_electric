@extends('layouts.app')

@section('title', ($product['name'] ?? 'Detail Produk').' — Yudindo Elektrik')
@section('meta_description', $product['highlight'] ?: ($product['description'] ?: 'Detail spesifikasi, harga, garansi resmi, dan pembayaran online Midtrans di Yudindo Elektrik.'))

@section('content')
    <div
        x-data="productDetailPage({
            product: @js($product),
            reviews: @js($productReviews),
            whatsapp: @js($whatsapp),
        })"
        @keydown.escape.window="cartDrawerOpen = false"
        @shop:open-cart.window="cartDrawerOpen = true"
        @shop:cart-cleared.window="cart = []"
        class="bg-[#F8F8F6] pb-20 pt-24 text-[#112428] sm:pt-28"
    >
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-[#5C6F73]">
                <a href="{{ route('home') }}" class="transition-colors hover:text-[#0E8A80]" x-text="$store.prefs.t('nav.home')">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('shop.index') }}" class="transition-colors hover:text-[#0E8A80]" x-text="$store.prefs.t('nav.shop')">Belanja</a>
                <span aria-hidden="true">/</span>
                <span class="font-medium text-[#5C6F73]">{{ $product['category_label'] }}</span>
                <span aria-hidden="true">/</span>
                <span class="line-clamp-1 font-semibold text-[#112428]">{{ $product['name'] }}</span>
            </nav>

            {{-- Main 2-Column Product Showcase --}}
            <section class="grid grid-cols-1 gap-8 rounded-[30px] border border-[#112428]/10 bg-white p-5 shadow-[0_18px_45px_-22px_rgba(17,36,40,0.12)] sm:p-8 lg:grid-cols-12 lg:gap-10">
                {{-- Left Column: Product Photo & Highlights --}}
                <div class="lg:col-span-6">
                    <div class="relative aspect-square overflow-hidden rounded-[24px] bg-[#F1F5F4] ring-1 ring-inset ring-[#112428]/[0.06]">
                        <img
                            src="{{ $product['card_image_lg'] ?: $product['image'] }}"
                            @if (! empty($product['card_srcset']))
                                srcset="{{ $product['card_srcset'] }}"
                                sizes="(min-width: 1024px) 46vw, 94vw"
                            @endif
                            alt="{{ $product['name'] }}"
                            class="h-full w-full object-cover object-center"
                            loading="eager"
                            decoding="async"
                            x-on:error="$event.target.src = 'https://placehold.co/800x800/E3E7E6/112428?text=Yudindo+Elektrik'"
                        >

                        <span
                            x-cloak
                            x-show="discountText !== ''"
                            x-text="discountText"
                            class="absolute left-4 top-4 rounded-full bg-[#112428] px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-white shadow-xs"
                        ></span>

                        @if (! empty($product['service_badge']))
                            <span class="absolute bottom-4 left-4 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-semibold text-[#0E8A80] shadow-xs">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                                <span>{{ $product['service_badge'] }}</span>
                            </span>
                        @endif
                    </div>

                    {{-- Trust Pillars --}}
                    <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                        <div class="rounded-2xl border border-[#112428]/8 bg-[#F8F8F6] px-3 py-2.5 text-center">
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.12em] text-[#0E8A80]">100% Asli</p>
                            <p class="mt-0.5 text-[11px] font-medium text-[#5C6F73]">Garansi Resmi</p>
                        </div>
                        <div class="rounded-2xl border border-[#112428]/8 bg-[#F8F8F6] px-3 py-2.5 text-center">
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.12em] text-[#0E8A80]">Midtrans</p>
                            <p class="mt-0.5 text-[11px] font-medium text-[#5C6F73]">QRIS / VA / Kartu</p>
                        </div>
                        <div class="rounded-2xl border border-[#112428]/8 bg-[#F8F8F6] px-3 py-2.5 text-center">
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.12em] text-[#0E8A80]">Ready Stok</p>
                            <p class="mt-0.5 text-[11px] font-medium text-[#5C6F73]">Gerai Pedungan</p>
                        </div>
                        <div class="rounded-2xl border border-[#112428]/8 bg-[#F8F8F6] px-3 py-2.5 text-center">
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.12em] text-[#0E8A80]">Teknisi</p>
                            <p class="mt-0.5 text-[11px] font-medium text-[#5C6F73]">Opsi Instalasi</p>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Details, Variant Picker, Quantity & Checkout Actions --}}
                <div class="flex flex-col justify-between lg:col-span-6">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-[#E6F4F2] px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-[#0E8A80]">
                                    {{ $product['category_label'] }}
                                </span>
                                <span class="rounded-full border border-[#112428]/12 bg-[#F8F8F6] px-3 py-1 font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-[#5C6F73]">
                                    {{ $product['brand'] }}
                                </span>
                                <span class="font-mono text-[11px] text-[#5C6F73]">SKU: {{ $product['sku'] }}</span>
                            </div>

                            <div class="flex items-center gap-1 text-xs">
                                <svg class="h-4 w-4 fill-current text-amber-400" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                                </svg>
                                <span class="font-bold text-[#112428]" x-text="averageRating"></span>
                                <span class="text-[#5C6F73]" x-text="'(' + reviews.length + ' ulasan)'"></span>
                            </div>
                        </div>

                        <h1 class="mt-4 text-2xl font-extrabold leading-tight tracking-[-0.03em] text-[#112428] sm:text-3xl lg:text-[34px]">
                            {{ $product['name'] }}
                        </h1>

                        {{-- Price Block --}}
                        <div class="mt-4 flex flex-wrap items-baseline gap-3 rounded-2xl border border-[#112428]/8 bg-[#F8F8F6] px-4 py-3.5">
                            <span class="text-2xl font-extrabold tabular-nums tracking-[-0.02em] text-[#0E8A80] sm:text-3xl" x-text="formatRupiah(currentPrice)"></span>
                            <span
                                x-cloak
                                x-show="currentOriginalPrice && currentOriginalPrice > currentPrice"
                                class="text-sm font-medium text-[#94A3B8] line-through tabular-nums"
                                x-text="formatRupiah(currentOriginalPrice)"
                            ></span>
                            <span
                                x-cloak
                                x-show="discountText !== ''"
                                x-text="discountText"
                                class="rounded-full bg-[#112428] px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase tracking-[0.12em] text-white"
                            ></span>
                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-[#5C6F73]">
                            {{ $product['description'] ?: $product['highlight'] }}
                        </p>

                        {{-- Interactive Variant Selector --}}
                        <div x-show="Array.isArray(product.variants) && product.variants.length > 0" class="mt-5 border-t border-[#112428]/10 pt-5">
                            <p class="font-mono text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#5C6F73]" x-text="$store.prefs.t('drawer.selectVariant')">
                                Pilih Jenis / Varian
                            </p>
                            <div class="mt-2.5 flex flex-wrap gap-2">
                                <template x-for="(variant, vIdx) in (product.variants || [])" :key="variant.label">
                                    <button
                                        type="button"
                                        @click="selectedVariantIndex = vIdx"
                                        :aria-pressed="selectedVariantIndex === vIdx ? 'true' : 'false'"
                                        :class="selectedVariantIndex === vIdx
                                            ? 'border-[#0E8A80] bg-[#E6F4F2] text-[#0E8A80] font-bold shadow-2xs'
                                            : 'border-[#112428]/14 bg-[#F8F8F6] text-[#112428] hover:border-[#0E8A80]/60'"
                                        class="cursor-pointer rounded-full border px-4 py-2 font-mono text-xs transition-colors"
                                    >
                                        <span x-text="variant.label"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- Quantity & Subtotal --}}
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-[#112428]/10 pt-5">
                            <div>
                                <p class="font-mono text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#5C6F73]">Jumlah Unit</p>
                                <div class="mt-2 inline-flex items-center gap-2 rounded-full border border-[#112428]/15 bg-[#F8F8F6] p-1">
                                    <button
                                        type="button"
                                        @click="qty = Math.max(1, qty - 1)"
                                        aria-label="Kurangi jumlah"
                                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white text-sm font-bold text-[#112428] shadow-2xs transition-colors hover:bg-[#112428] hover:text-white"
                                    >&minus;</button>
                                    <span class="min-w-8 text-center text-sm font-extrabold tabular-nums text-[#112428]" x-text="qty"></span>
                                    <button
                                        type="button"
                                        @click="qty = Math.min(99, qty + 1)"
                                        aria-label="Tambah jumlah"
                                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white text-sm font-bold text-[#112428] shadow-2xs transition-colors hover:bg-[#112428] hover:text-white"
                                    >+</button>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="font-mono text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#5C6F73]">Subtotal</p>
                                <p class="mt-1 text-xl font-extrabold tabular-nums text-[#112428]" x-text="formatRupiah(subtotalPrice)"></p>
                            </div>
                        </div>

                        {{-- Installation Service Checkbox --}}
                        <label class="mt-5 flex cursor-pointer items-center gap-2.5 rounded-2xl border border-[#112428]/10 bg-[#F8F8F6] px-4 py-3 text-xs transition-colors hover:border-[#0E8A80]/40">
                            <input type="checkbox" x-model="withInstallation" class="h-4 w-4 accent-[#0E8A80]">
                            <span class="font-medium text-[#112428]" x-text="$store.prefs.t('drawer.addInstallation')">Tambahkan jasa instalasi rapi teknisi Yudindo</span>
                        </label>
                    </div>

                    {{-- Primary Action Buttons --}}
                    <div class="mt-6 space-y-2.5">
                        <button
                            type="button"
                            @click="buyNowWithMidtrans()"
                            class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#0E8A80] px-6 py-3.5 text-sm font-bold text-white shadow-[0_10px_24px_rgba(14,138,128,0.28)] transition-colors hover:bg-[#112428]"
                        >
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                            <span x-text="$store.prefs.lang === 'en' ? 'Pay Now via Midtrans (QRIS / VA / Card)' : 'Bayar Sekarang via Midtrans (QRIS / VA / Kartu)'">
                                Bayar Sekarang via Midtrans (QRIS / VA / Kartu)
                            </span>
                        </button>

                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                            <button
                                type="button"
                                @click="addCurrentToCart()"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full border border-[#112428]/18 bg-white px-5 py-3 text-xs font-bold text-[#112428] transition-colors hover:border-[#0E8A80] hover:bg-[#E6F4F2]/50 hover:text-[#0E8A80]"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="8" cy="21" r="1" />
                                    <circle cx="19" cy="21" r="1" />
                                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                                </svg>
                                <span x-show="!justAdded" x-text="$store.prefs.t('drawer.addToCartBtn')">+ Keranjang</span>
                                <span x-cloak x-show="justAdded" class="text-[#0E8A80]">✓ Ditambahkan ke Keranjang</span>
                            </button>

                            <a
                                :href="directWhatsappUrl()"
                                @click="recordDirectWhatsappOrder()"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-[#112428] px-5 py-3 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80]"
                            >
                                <span x-text="$store.prefs.t('drawer.orderWhatsapp')">Pesan WhatsApp</span>
                                <span aria-hidden="true">&#8599;</span>
                            </a>
                        </div>

                        <button
                            type="button"
                            @click="askAiAdvisor()"
                            class="w-full cursor-pointer rounded-full bg-[#E6F4F2] px-5 py-3 text-xs font-semibold text-[#0E8A80] transition-colors hover:bg-[#D7EEEA]"
                            x-text="$store.prefs.t('drawer.askAiBtn')"
                        >
                            Tanya Spesifikasi &amp; Rekomendasi via AI Advisor
                        </button>
                    </div>
                </div>
            </section>

            {{-- Specifications & Warranty Section --}}
            <section class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="rounded-[26px] border border-[#112428]/10 bg-white p-6 shadow-2xs sm:p-7 lg:col-span-7">
                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Spesifikasi Teknis</p>
                    <h2 class="mt-1 text-lg font-extrabold tracking-tight text-[#112428]">Detail &amp; Kelengkapan Unit</h2>

                    @if (! empty($product['specs']) && is_array($product['specs']))
                        <dl class="mt-4 divide-y divide-[#112428]/8 text-xs sm:text-sm">
                            @foreach ($product['specs'] as $specKey => $specVal)
                                <div class="flex flex-col justify-between gap-1 py-3 sm:flex-row sm:items-center sm:gap-4">
                                    <dt class="font-medium text-[#5C6F73]">
                                        {{ is_int($specKey) ? 'Spesifikasi '.($specKey + 1) : $specKey }}
                                    </dt>
                                    <dd class="font-semibold text-[#112428] sm:text-right">{{ $specVal }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @else
                        <p class="mt-4 text-xs text-[#5C6F73]">Hubungi tim Yudindo Elektrik atau AI Advisor untuk rincian teknis lengkap produk ini.</p>
                    @endif
                </div>

                <div class="flex flex-col justify-between rounded-[26px] border border-[#112428]/10 bg-white p-6 shadow-2xs sm:p-7 lg:col-span-5">
                    <div>
                        <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Garansi &amp; Layanan Gerai</p>
                        <h2 class="mt-1 text-lg font-extrabold tracking-tight text-[#112428]">Jaminan Yudindo Elektrik</h2>

                        <ul class="mt-4 space-y-3 text-xs leading-relaxed text-[#5C6F73] sm:text-sm">
                            <li class="flex items-start gap-2.5">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E6F4F2] text-[10px] font-bold text-[#0E8A80]">&#10003;</span>
                                <span><strong class="text-[#112428]">Garansi:</strong> {{ $product['warranty'] ?? 'Garansi Resmi Pabrikan & Layanan Yudindo Elektrik' }}</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E6F4F2] text-[10px] font-bold text-[#0E8A80]">&#10003;</span>
                                <span><strong class="text-[#112428]">Ketersediaan:</strong> {{ $product['stock_note'] ?? 'Tersedia di gerai Pedungan, Denpasar Selatan.' }}</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E6F4F2] text-[10px] font-bold text-[#0E8A80]">&#10003;</span>
                                <span><strong class="text-[#112428]">Pembayaran Online:</strong> Didukung Midtrans Snap (QRIS, e-Wallet, Transfer Virtual Account, &amp; Kartu Kredit/Debit).</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E6F4F2] text-[10px] font-bold text-[#0E8A80]">&#10003;</span>
                                <span><strong class="text-[#112428]">Jam Operasional:</strong> Senin–Rabu &amp; Jumat–Minggu, 16.00–23.00 WITA (Kamis Tutup).</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-5 border-t border-[#112428]/10 pt-4">
                        <a
                            href="{{ route('shop.index') }}"
                            class="inline-flex items-center gap-2 text-xs font-bold text-[#0E8A80] transition-colors hover:text-[#112428]"
                        >
                            <span>&larr;</span>
                            <span>Kembali ke Semua Koleksi Belanja</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- Product Reviews & Comment Form --}}
            <section id="ulasan-produk" class="mt-8 rounded-[26px] border border-[#112428]/10 bg-white p-6 shadow-2xs sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]" x-text="$store.prefs.t('drawer.reviewsEyebrow')">Ulasan Pembeli</p>
                        <h2 class="mt-1 text-lg font-extrabold tracking-tight text-[#112428]">
                            <span x-text="$store.prefs.t('drawer.reviewsTitle')">Komentar &amp; Rating Produk</span>
                            <span class="ml-1.5 rounded-full bg-[#0E8A80]/12 px-2.5 py-0.5 font-mono text-xs font-bold text-[#0E8A80]" x-text="reviews.length"></span>
                        </h2>
                    </div>
                </div>

                <div class="mt-5 space-y-3" x-show="reviews.length > 0">
                    <template x-for="rev in reviews" :key="'detail-rev-' + rev.id">
                        <div class="rounded-2xl border border-[#112428]/10 bg-[#F8F8F6] px-4 py-3.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-[#112428]" x-text="rev.customer"></span>
                                    <span class="flex items-center gap-0.5 text-amber-400" aria-hidden="true">
                                        <template x-for="s in 5" :key="'drs-' + rev.id + '-' + s">
                                            <svg viewBox="0 0 20 20" class="h-3.5 w-3.5" :class="s <= rev.rating ? 'text-amber-400' : 'text-[#112428]/15'" fill="currentColor">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                            </svg>
                                        </template>
                                    </span>
                                </div>
                                <span class="text-[11px] text-[#5C6F73]" x-text="rev.date || 'Baru saja'"></span>
                            </div>
                            <p class="mt-2 text-xs leading-relaxed text-[#5C6F73]" x-text="rev.comment"></p>
                        </div>
                    </template>
                </div>

                <p x-show="reviews.length === 0" class="mt-4 rounded-2xl border border-dashed border-[#112428]/15 bg-[#F8F8F6] px-4 py-5 text-center text-xs text-[#5C6F73]" x-text="$store.prefs.t('drawer.noReviews')">
                    Belum ada komentar untuk produk ini. Jadilah yang pertama memberikan ulasan!
                </p>

                <form @submit.prevent="submitReview()" class="mt-5 rounded-2xl border border-[#112428]/12 bg-[#F8F8F6] p-4 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#112428]" x-text="$store.prefs.t('drawer.writeReview')">Tulis Komentar Anda</span>
                        <div class="flex items-center gap-1" role="radiogroup" aria-label="Pilih rating bintang">
                            <template x-for="star in 5" :key="'detail-star-' + star">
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
                                class="w-full rounded-xl border border-[#112428]/16 bg-white px-3.5 py-2.5 text-xs text-[#112428] placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:outline-none"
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
                                placeholder="Tulis pengalaman atau pertanyaan Anda tentang produk ini..."
                                class="w-full rounded-xl border border-[#112428]/16 bg-white px-3.5 py-2.5 text-xs text-[#112428] placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <p x-show="reviewError !== ''" x-text="reviewError" class="text-xs font-semibold text-rose-600"></p>
                        <p x-show="reviewError === ''" class="text-[11px] text-[#5C6F73]">Komentar akan tampil dan tercatat langsung di dashboard admin.</p>
                        <button
                            type="submit"
                            :disabled="reviewSubmitting"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-[#0E8A80] px-5 py-2 text-xs font-bold text-white transition-colors hover:bg-[#112428] disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <span x-show="!reviewSubmitting">Kirim Komentar</span>
                            <span x-cloak x-show="reviewSubmitting">Mengirim...</span>
                        </button>
                    </div>
                </form>
            </section>

            {{-- Related Products --}}
            @if (! empty($relatedProducts))
                <section class="mt-12">
                    <div class="mb-6 flex items-end justify-between gap-4">
                        <div>
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]">Produk Terkait</p>
                            <h2 class="mt-1 text-2xl font-extrabold tracking-[-0.03em] text-[#112428]">
                                Pilihan Lainnya di <span class="font-serif font-normal italic text-[#0E8A80]">Yudindo Elektrik</span>
                            </h2>
                        </div>
                        <a href="{{ route('shop.index') }}" class="text-xs font-bold text-[#0E8A80] hover:underline">Lihat Semua &rarr;</a>
                    </div>

                    <div
                        x-data="{ related: @js($relatedProducts) }"
                        class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4"
                    >
                        <template x-for="product in related" :key="'rel-' + product.slug">
                            <x-product-card
                                :soft-shadow="true"
                                :compact="true"
                                imageSrc="product.card_image || product.image"
                                imageSrcset="product.card_srcset"
                                formatFn="formatRupiah"
                                ctaAction="addRelatedToCart(product, activeVariant)"
                                addedCheck="addedRelatedSlug === product.slug"
                            />
                        </template>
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
            class="fixed bottom-20 left-5 z-[990] flex items-center gap-2 rounded-full bg-[#112428] px-4 py-2.5 text-xs font-semibold text-white shadow-xl"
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
                class="fixed inset-0 bg-[#112428]/50 backdrop-blur-xs"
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
                <div class="flex items-center justify-between border-b border-[#112428]/10 px-6 py-5">
                    <div>
                        <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#0E8A80]">Keranjang Belanja</p>
                        <h2 id="detail-cart-drawer-title" class="mt-0.5 text-lg font-semibold tracking-[-0.02em] text-[#112428]">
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
                            @click="cartDrawerOpen = false"
                            aria-label="Tutup keranjang"
                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 text-[#112428] transition-colors hover:bg-[#F4F4F1]"
                        >&times;</button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto px-6 py-5">
                    <template x-if="cart.length === 0">
                        <p class="py-12 text-center text-xs text-[#5C6F73]">
                            Keranjang belanja Anda masih kosong.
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
                                        @click="updateCartQty(index, -1)"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 bg-white text-xs font-bold text-[#112428] hover:bg-[#F4F4F1]"
                                    >&minus;</button>
                                    <span class="w-5 text-center text-xs font-bold tabular-nums" x-text="item.qty"></span>
                                    <button
                                        type="button"
                                        @click="updateCartQty(index, 1)"
                                        class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 bg-white text-xs font-bold text-[#112428] hover:bg-[#F4F4F1]"
                                    >+</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="space-y-2.5 border-t border-[#112428]/10 bg-[#F8F8F6] px-6 py-5">
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="font-medium text-[#5C6F73]">Estimasi Total</span>
                        <span class="text-base font-bold tabular-nums text-[#112428]" x-text="formatRupiah(totalCartPrice)"></span>
                    </div>

                    <button
                        type="button"
                        @click="checkoutCartWithMidtrans()"
                        :disabled="cart.length === 0"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#0E8A80] px-5 py-3 text-xs font-bold text-white transition-colors hover:bg-[#112428] disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        <span>Bayar Online via Midtrans</span>
                    </button>

                    <a
                        :href="cart.length > 0 ? checkoutWhatsappUrl() : '#'"
                        @click="recordCartWhatsappCheckout()"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[#112428] px-5 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                        :class="cart.length === 0 ? 'pointer-events-none opacity-40' : ''"
                    >
                        <span>Checkout via WhatsApp Admin</span> <span aria-hidden="true">&#8599;</span>
                    </a>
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
            cart: [],
            cartDrawerOpen: false,
            justAdded: false,
            addedRelatedSlug: null,
            toast: '',
            toastTimer: null,
            reviewForm: { customer: '', rating: 5, comment: '' },
            reviewSubmitting: false,
            reviewError: '',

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
                    detail: { count: this.totalCartItems },
                }));

                this.$watch('cart', (value) => {
                    try {
                        window.localStorage.setItem('yudindo_cart', JSON.stringify(value));
                    } catch {
                        // Ignore storage errors.
                    }

                    window.dispatchEvent(new CustomEvent('shop:cart-updated', {
                        detail: { count: this.totalCartItems },
                    }));
                }, { deep: true });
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

            get subtotalPrice() {
                return this.currentPrice * Math.max(1, Number(this.qty) || 1);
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
                    name: itemName,
                    variant: variantLabel,
                    price: this.currentPrice,
                    qty: Math.max(1, Number(this.qty) || 1),
                    withInstallation: Boolean(this.withInstallation),
                };
            },

            buyNowWithMidtrans() {
                window.dispatchEvent(new CustomEvent('midtrans:open-checkout', {
                    detail: {
                        items: [this.currentOrderItem()],
                        source: 'product_detail_midtrans',
                        clearCartOnSuccess: false,
                    },
                }));
            },

            checkoutCartWithMidtrans() {
                if (this.cart.length === 0) {
                    return;
                }
                this.cartDrawerOpen = false;
                window.dispatchEvent(new CustomEvent('midtrans:open-checkout', {
                    detail: {
                        items: this.cart,
                        source: 'product_detail_cart_midtrans',
                        clearCartOnSuccess: true,
                    },
                }));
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

            addRelatedToCart(product, variant = null) {
                const variantLabel = variant?.label ?? null;
                const unitPrice = Number(variant?.price ?? product.price);
                const itemName = variantLabel ? `${product.name} (${variantLabel})` : product.name;

                const existing = this.cart.find(
                    (entry) => entry.sku === product.sku
                        && ! entry.withInstallation
                        && (entry.variant ?? null) === variantLabel
                );

                if (existing) {
                    existing.qty += 1;
                } else {
                    this.cart.push({
                        id: product.id,
                        sku: product.sku,
                        name: itemName,
                        variant: variantLabel,
                        price: unitPrice,
                        qty: 1,
                        withInstallation: false,
                    });
                }

                this.addedRelatedSlug = product.slug;
                window.setTimeout(() => {
                    this.addedRelatedSlug = null;
                }, 900);

                this.showToast(`${product.name} ditambahkan ke keranjang`);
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
                    this.showToast('Komentar berhasil dikirim & tercatat di admin');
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
