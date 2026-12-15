@props([
    'variant' => 'default',
    'detailAction' => 'openDetail(product)',
    'wishlistKey' => 'product.id',
    'imageSrc' => 'product.image',
    'imageSrcset' => null,
    'formatFn' => 'formatRupiah',
    'ctaAction' => 'addToOrder(product, false, activeVariant)',
    'ctaLabel' => 'Keranjang',
    'addedCheck' => 'addedProductId === product.id',
    'softShadow' => false,
    'compact' => false,
])

@php
    $cardSurfaceClasses = $softShadow
        ? 'border-[#112428]/10 ring-1 ring-[#112428]/[0.03] shadow-[0_2px_10px_-2px_rgba(17,36,40,0.04),0_12px_30px_-10px_rgba(17,36,40,0.06)] hover:border-[#0E8A80]/45 hover:ring-[#0E8A80]/12 hover:shadow-[0_12px_26px_-8px_rgba(17,36,40,0.08),0_22px_44px_-16px_rgba(14,138,128,0.10)]'
        : 'border-[#112428]/18 ring-1 ring-[#112428]/[0.05] shadow-[0_12px_30px_rgba(17,36,40,0.09)] hover:border-[#0E8A80]/60 hover:ring-[#0E8A80]/20 hover:shadow-[0_22px_44px_rgba(17,36,40,0.16)]';
    $cardPaddingClasses = $compact
        ? 'rounded-[18px] p-2 sm:rounded-[20px] sm:p-2.5'
        : 'rounded-[18px] p-2 sm:rounded-[24px] sm:p-3.5';
    $imageBoxClasses = $compact
        ? 'aspect-[4/3] rounded-[12px] sm:rounded-[14px]'
        : 'aspect-square rounded-[13px] sm:rounded-[18px]';
    $bodyPaddingClasses = $compact
        ? 'pt-2 sm:pt-2.5 px-0.5'
        : 'pt-2.5 sm:pt-3.5 px-0.5 sm:px-1';
    $footerClasses = $compact
        ? 'mt-2 pt-2 sm:mt-2.5 sm:pt-2.5'
        : 'mt-2.5 pt-2 sm:mt-3.5 sm:pt-3';
    $ctaButtonClasses = $compact
        ? 'px-2.5 py-1.5 text-[10px] sm:gap-1.5 sm:px-3 sm:py-1.5 sm:text-[11px]'
        : 'px-2.5 py-1.5 text-[10px] sm:gap-1.5 sm:px-4 sm:py-2.5 sm:text-xs';
@endphp

@if ($variant === 'minimal')
<article
    x-data="{
        selectedVariantIdx: product.default_variant_index ?? 0,
        get activeVariant() {
            const variants = Array.isArray(product.variants) ? product.variants : [];
            return variants[this.selectedVariantIdx] ?? null;
        },
        get currentPrice() {
            return this.activeVariant?.price ?? product.price;
        },
    }"
    class="group flex h-full flex-col justify-between bg-transparent [contain:layout_style]"
>
    <div>
        {{-- Minimalist Rounded Light-Gray Image Box with Top-Right Category Pill --}}
        <div
            @click="{{ $detailAction }}"
            class="relative aspect-square cursor-pointer overflow-hidden rounded-[18px] bg-[#F3F4F6] ring-1 ring-inset ring-[#112428]/[0.04] transition-shadow duration-300 group-hover:shadow-[0_12px_28px_-12px_rgba(17,36,40,0.16)] dark:bg-[#131E24] dark:ring-white/[0.06]"
        >
            <img
                :src="{{ $imageSrc }}"
                @if ($imageSrcset)
                    :srcset="{{ $imageSrcset }}"
                    sizes="(min-width: 1024px) 24vw, (min-width: 768px) 32vw, 48vw"
                @endif
                :alt="product.name"
                loading="lazy"
                decoding="async"
                x-on:error="$event.target.src = 'https://placehold.co/400x400/F3F4F6/112428?text=Yudindo'"
                class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-105"
            >

            <span
                x-show="product.category_label"
                x-text="product.category_label"
                class="absolute right-2.5 top-2.5 z-10 max-w-[78%] truncate rounded-full bg-white/95 px-2.5 py-0.5 text-[9.5px] font-semibold tracking-wide text-[#112428] shadow-2xs dark:bg-[#0D262D]/95 dark:text-[#F4F4F1] sm:text-[10px]"
            ></span>
        </div>

        {{-- Title + Rating & Price Row --}}
        <div class="pt-3">
            <h3
                @click="{{ $detailAction }}"
                class="line-clamp-1 cursor-pointer text-[13px] font-bold tracking-tight text-[#112428] transition-colors group-hover:text-[#0E8A80] dark:text-[#F4F4F1] sm:text-[14.5px]"
                x-text="product.name"
            ></h3>

            <div class="mt-1 flex items-center justify-between gap-2">
                <div class="flex min-w-0 items-center gap-1 text-[10.5px] sm:text-[11.5px]">
                    <svg class="h-3.5 w-3.5 shrink-0 fill-current text-amber-400" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                    </svg>
                    <span class="font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="Number(product.rating ?? 5.0).toFixed(1)"></span>
                    <span class="truncate text-[#64748B] dark:text-slate-400" x-text="'(' + (product.reviews_count ?? 0) + ')'"></span>
                </div>

                <span
                    class="shrink-0 text-[13px] font-extrabold tabular-nums tracking-tight text-[#112428] dark:text-[#F4F4F1] sm:text-[15px]"
                    x-text="{{ $formatFn }}(currentPrice)"
                ></span>
            </div>
        </div>
    </div>

    {{-- Two Side-by-Side Pill Buttons: Add to Cart + Buy Now --}}
    <div class="mt-3 flex items-center gap-1.5 sm:gap-2">
        <button
            type="button"
            @click="{{ $ctaAction }}"
            class="flex-1 cursor-pointer truncate rounded-full border border-[#112428]/20 bg-white px-2.5 py-1.5 text-center text-[10.5px] font-semibold text-[#112428] transition-colors hover:border-[#112428] hover:bg-[#F8FAFC] active:scale-[0.98] dark:border-white/20 dark:bg-transparent dark:text-[#F4F4F1] dark:hover:border-white sm:py-2 sm:text-[11.5px]"
        >
            <span x-show="!({{ $addedCheck }})" x-text="$store.prefs.lang === 'en' ? 'Add to Cart' : 'Keranjang'">Keranjang</span>
            <span x-cloak x-show="{{ $addedCheck }}" class="text-[#0E8A80]">✓ Ditambah</span>
        </button>

        <button
            type="button"
            @click="{{ $detailAction }}"
            class="flex-1 cursor-pointer truncate rounded-full bg-[#112428] px-2.5 py-1.5 text-center text-[10.5px] font-semibold text-white transition-colors hover:bg-[#0E8A80] active:scale-[0.98] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] sm:py-2 sm:text-[11.5px]"
            x-text="$store.prefs.lang === 'en' ? 'Buy Now' : 'Beli Sekarang'"
        >
            Beli Sekarang
        </button>
    </div>
</article>
@else
<article
    x-data="{
        selectedVariantIdx: product.default_variant_index ?? 0,
        get activeVariant() {
            const variants = Array.isArray(product.variants) ? product.variants : [];
            return variants[this.selectedVariantIdx] ?? null;
        },
        get currentPrice() {
            return this.activeVariant?.price ?? product.price;
        },
        get currentOriginalPrice() {
            return this.activeVariant?.original_price ?? product.original_price ?? null;
        },
        get discountText() {
            if (this.currentOriginalPrice && this.currentOriginalPrice > this.currentPrice) {
                const pct = Math.round(((this.currentOriginalPrice - this.currentPrice) / this.currentOriginalPrice) * 100);
                return `${$store.prefs.t('catalog.savePrefix')} ${pct}%`;
            }
            return product.discount_label || '';
        },
    }"
    class="group flex h-full flex-col justify-between border bg-white dark:bg-[#131E24] dark:border-white/10 dark:ring-white/[0.06] dark:shadow-[0_12px_30px_-10px_rgba(0,0,0,0.45)] dark:hover:border-[#2DD4BF]/45 [contain:layout_style] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:-translate-y-1 {{ $cardPaddingClasses }} {{ $cardSurfaceClasses }}"
>
    <div class="flex flex-1 flex-col">
        {{-- Bagian 1 — Kotak Foto Produk Membulat --}}
        <div
            @click="{{ $detailAction }}"
            class="relative cursor-pointer overflow-hidden bg-[#E2E8F0] dark:bg-[#0D1A20] ring-1 ring-inset ring-[#112428]/[0.06] dark:ring-white/[0.06] {{ $imageBoxClasses }}"
        >
            <img
                :src="{{ $imageSrc }}"
                @if ($imageSrcset)
                    :srcset="{{ $imageSrcset }}"
                    sizes="(min-width: 1024px) 24vw, (min-width: 768px) 32vw, 48vw"
                @endif
                :alt="product.name"
                loading="lazy"
                decoding="async"
                x-on:error="$event.target.src = 'https://placehold.co/400x400/E3E7E6/112428?text=Yudindo+Elektrik'"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 ease-out"
            >

            {{-- Badge Diskon Gelap di Pojok Kiri Atas --}}
            <span
                x-cloak
                x-show="discountText !== ''"
                x-text="discountText"
                class="absolute top-2 left-2 sm:top-3 sm:left-3 z-10 bg-[#112428] dark:bg-[#0E8A80] text-white font-mono text-[8px] sm:text-[10px] font-bold tracking-[0.12em] uppercase px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full"
            ></span>

            {{-- Badge Layanan Putih di Pojok Kiri Bawah --}}
            <span
                x-cloak
                x-show="product.service_badge"
                class="absolute bottom-2 left-2 z-10 inline-flex max-w-[85%] items-center gap-1 truncate rounded-full bg-white/95 px-2 py-0.5 text-[9px] font-semibold text-[#0E8A80] shadow-2xs dark:bg-[#0D262D]/95 dark:text-[#2DD4BF] sm:bottom-3 sm:left-3 sm:px-3 sm:py-1 sm:text-[11px]"
            >
                <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
                <span class="truncate" x-text="product.service_badge"></span>
            </span>
        </div>

        {{-- Bagian 2 — Kategori, Rating, Judul, Spesifikasi & Pilihan Varian --}}
        <div class="{{ $bodyPaddingClasses }} flex-1 flex flex-col">
            <div class="flex items-center justify-between gap-1">
                <span
                    class="font-mono text-[8.5px] sm:text-[10px] font-bold tracking-[0.13em] uppercase text-[#0E8A80] truncate"
                    x-text="product.category_label"
                ></span>

                <div class="flex items-center gap-0.5 text-[9.5px] sm:text-xs shrink-0">
                    <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-amber-400 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                    </svg>
                    <span class="font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="Number(product.rating ?? 5.0).toFixed(1)"></span>
                    <span class="text-[#5C6F73] dark:text-slate-400" x-text="'(' + (product.reviews_count ?? 0) + ')'"></span>
                </div>
            </div>

            <h3
                @click="{{ $detailAction }}"
                class="mt-1 line-clamp-1 cursor-pointer text-xs font-bold leading-snug text-[#112428] transition-colors group-hover:text-[#0E8A80] dark:text-[#F4F4F1] sm:text-[15px] lg:text-base"
                x-text="product.name"
            ></h3>

            <p
                class="mt-0.5 line-clamp-1 text-[10px] text-[#5C6F73] dark:text-slate-400 sm:text-xs"
                x-text="product.highlight || product.description"
            ></p>

            {{-- Pill Pilihan Varian / Kapasitas Interaktif (tinggi seragam 1 baris untuk semua kartu) --}}
            <div
                class="{{ $compact ? 'mt-1.5 h-[24px] sm:h-[26px]' : 'mt-2 h-[24px] sm:mt-2.5 sm:h-[30px]' }} flex flex-nowrap items-center gap-1 overflow-x-auto sm:gap-1.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
            >
                <template x-for="(variant, vIdx) in (product.variants || [])" :key="variant.label">
                    <button
                        type="button"
                        @click.stop="selectedVariantIdx = vIdx"
                        :class="selectedVariantIdx === vIdx
                            ? 'bg-[#E6F4F2] border border-[#0E8A80] text-[#0E8A80] font-bold dark:bg-[#0E8A80]/20 dark:text-[#2DD4BF]'
                            : 'bg-[#F4F4F1] border border-transparent text-[#5C6F73] hover:text-[#112428] dark:bg-white/5 dark:text-slate-400 dark:hover:text-white'"
                        class="shrink-0 whitespace-nowrap font-mono text-[8.5px] sm:text-[10.5px] px-1.5 py-0.5 sm:px-2.5 sm:py-1 rounded-full transition-colors cursor-pointer"
                        x-text="variant.label"
                    ></button>
                </template>
            </div>
        </div>
    </div>

    {{-- Bagian 3 — Baris Harga Coret + Harga Promo & Tombol Pill Keranjang --}}
    <div class="flex items-center justify-between gap-1.5 border-t border-[#112428]/12 dark:border-white/10 {{ $footerClasses }}">
        <div class="flex min-h-[30px] min-w-0 flex-col justify-center sm:min-h-[38px]">
            <span
                x-cloak
                x-show="currentOriginalPrice && currentOriginalPrice > currentPrice"
                class="block truncate text-[9px] text-[#94A3B8] line-through tabular-nums dark:text-slate-500 sm:text-[11px]"
                x-text="{{ $formatFn }}(currentOriginalPrice)"
            ></span>
            <span
                class="block truncate text-[12.5px] font-extrabold leading-tight tabular-nums text-[#112428] dark:text-[#F4F4F1] sm:text-base lg:text-[17px]"
                x-text="{{ $formatFn }}(currentPrice)"
            ></span>
        </div>

        <button
            type="button"
            @click.stop="{{ $ctaAction }}"
            class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-1 rounded-full bg-[#112428] font-semibold text-white transition-colors hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#0F766E] {{ $ctaButtonClasses }}"
            @if ($addedCheck)
                :class="{{ $addedCheck }} ? '!bg-[#0E8A80]' : ''"
            @endif
        >
            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="8" cy="21" r="1" />
                <circle cx="19" cy="21" r="1" />
                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
            </svg>
            @if ($addedCheck)
                <span x-show="!({{ $addedCheck }})" x-text="$store.prefs.t('catalog.addToCart')">{{ $ctaLabel }}</span>
                <span x-cloak x-show="{{ $addedCheck }}" class="inline-flex items-center gap-0.5">
                    <span x-text="$store.prefs.t('catalog.added')">Ditambah</span> <span aria-hidden="true">&#10003;</span>
                </span>
            @else
                <span x-text="$store.prefs.t('catalog.addToCart')">{{ $ctaLabel }}</span>
            @endif
        </button>
    </div>
</article>
@endif
