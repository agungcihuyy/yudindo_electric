@props([
    'variant' => 'default',
    'detailAction' => 'openDetail(product)',
    'detailUrl' => "product.detail_url || ('/produk/' + (product.slug || ''))",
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
        <a
            :href="{{ $detailUrl }}"
            class="relative block aspect-square cursor-pointer overflow-hidden rounded-[18px] bg-[#F3F4F6] ring-1 ring-inset ring-[#112428]/[0.04] transition-shadow duration-300 group-hover:shadow-[0_12px_28px_-12px_rgba(17,36,40,0.16)] dark:bg-[#131E24] dark:ring-white/[0.06]"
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
        </a>

        {{-- Title + Rating & Price Row --}}
        <div class="pt-3">
            <h3 class="line-clamp-1 text-[13px] font-bold tracking-tight text-[#112428] transition-colors group-hover:text-[#0E8A80] dark:text-[#F4F4F1] sm:text-[14.5px]">
                <a :href="{{ $detailUrl }}" class="block truncate" x-text="product.name"></a>
            </h3>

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

        <a
            :href="{{ $detailUrl }}"
            class="flex-1 cursor-pointer truncate rounded-full bg-[#112428] px-2.5 py-1.5 text-center text-[10.5px] font-semibold text-white transition-colors hover:bg-[#0E8A80] active:scale-[0.98] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] sm:py-2 sm:text-[11.5px]"
            x-text="$store.prefs.lang === 'en' ? 'Buy Now' : 'Beli Sekarang'"
        >
            Beli Sekarang
        </a>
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
    class="group relative flex h-full flex-col rounded-[24px] border-[1.5px] border-[#112428]/14 bg-white p-1.5 shadow-[0_14px_34px_-12px_rgba(11,30,34,0.14)] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:-translate-y-1 hover:border-[#0E8A80]/55 hover:shadow-[0_24px_48px_-14px_rgba(11,30,34,0.22)] dark:border-white/15 dark:bg-[#131E24] dark:shadow-[0_16px_38px_-12px_rgba(0,0,0,0.55)] dark:hover:border-[#2DD4BF]/50 sm:rounded-[30px] sm:p-2 [contain:layout_style]"
>
    {{-- Full-Bleed Inner Glass-Fade Card Frame --}}
    <div class="relative flex flex-1 flex-col justify-end overflow-hidden rounded-[19px] bg-[#0B1E22] {{ $compact ? 'aspect-[4/5] min-h-[270px] sm:min-h-[320px]' : 'aspect-[3/4] min-h-[300px] sm:min-h-[410px]' }} sm:rounded-[23px]">
        {{-- Full-Card Clickable Link Backdrop --}}
        <a
            :href="{{ $detailUrl }}"
            :aria-label="'Lihat detail ' + product.name"
            class="absolute inset-0 z-10 cursor-pointer"
        ></a>

        {{-- Full-Bleed Product Image --}}
        <img
            :src="{{ $imageSrc }}"
            @if ($imageSrcset)
                :srcset="{{ $imageSrcset }}"
                sizes="(min-width: 1024px) 24vw, (min-width: 768px) 32vw, 48vw"
            @endif
            :alt="product.name"
            loading="lazy"
            decoding="async"
            x-on:error="$event.target.src = 'https://placehold.co/480x640/112428/F4F4F1?text=Yudindo+Elektrik'"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
        >

        {{-- Top Subtle Vignette for Top Badges --}}
        <div
            class="pointer-events-none absolute inset-x-0 top-0 h-20"
            style="background: linear-gradient(180deg, rgba(11,30,34,0.36) 0%, rgba(11,30,34,0) 100%);"
            aria-hidden="true"
        ></div>

        {{-- Progressive Glass Blur Layer (Matches Reference Right Card) --}}
        <div
            class="pointer-events-none absolute inset-x-0 bottom-0 h-[62%] backdrop-blur-xl"
            style="-webkit-mask-image: linear-gradient(to top, #000 0%, #000 48%, transparent 100%); mask-image: linear-gradient(to top, #000 0%, #000 48%, transparent 100%);"
            aria-hidden="true"
        ></div>

        {{-- Yudindo Deep Teal-Charcoal Gradient Scrim for Guaranteed Contrast --}}
        <div
            class="pointer-events-none absolute inset-x-0 bottom-0 h-[68%]"
            style="background: linear-gradient(to top, rgba(9,25,31,0.95) 0%, rgba(11,36,40,0.82) 44%, rgba(14,54,58,0.32) 74%, rgba(14,54,58,0) 100%);"
            aria-hidden="true"
        ></div>

        {{-- Top Rating Pill (Right) --}}
        <div class="pointer-events-none absolute inset-x-2.5 top-2.5 z-20 flex items-center justify-end gap-2 sm:inset-x-3.5 sm:top-3.5">
            <span class="inline-flex items-center gap-1 rounded-full bg-[#09191F]/65 px-2 py-0.5 text-[10px] font-semibold text-white backdrop-blur-md sm:px-2.5 sm:py-1 sm:text-[11px]">
                <svg class="h-3 w-3 shrink-0 fill-current text-amber-400" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                </svg>
                <span x-text="Number(product.rating ?? 5.0).toFixed(1)"></span>
                <span class="text-white/70" x-text="'(' + (product.reviews_count ?? 0) + ')'"></span>
            </span>
        </div>

        {{-- Bottom Frosted Content Overlay --}}
        <div class="relative z-20 flex flex-col {{ $compact ? 'p-2.5 sm:p-3.5' : 'p-2.5 sm:p-4 lg:p-5' }}">
            {{-- Product Title + Verified Official Warranty Seal --}}
            <div class="flex items-center gap-1.5">
                <h3 class="min-w-0 flex-1 truncate font-heading {{ $compact ? 'text-[12.5px] sm:text-[15px]' : 'text-[13px] sm:text-[17px]' }} font-bold leading-snug tracking-tight text-white">
                    <a :href="{{ $detailUrl }}" class="block truncate transition-colors hover:text-[#5EEAD4]" x-text="product.name"></a>
                </h3>
                <span
                    x-show="product.service_badge"
                    :title="product.service_badge || 'Garansi Resmi'"
                    class="inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-white text-[#0B6E66] shadow-xs sm:h-[18px] sm:w-[18px]"
                >
                    <svg class="h-2.5 w-2.5 sm:h-3 sm:w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </span>
            </div>

            {{-- Concise 1-2 Line Description / Highlight --}}
            <p
                class="mt-1 line-clamp-1 sm:line-clamp-2 {{ $compact ? 'text-[10px] sm:text-[11.5px]' : 'text-[10.5px] sm:text-[12.5px]' }} leading-relaxed text-white/80"
                x-text="product.highlight || product.description || product.category_label"
            ></p>

            {{-- Interactive Variant Pills (Shown cleanly when product has variants) --}}
            <div
                x-show="(product.variants || []).length > 0"
                class="mt-1.5 flex flex-nowrap items-center gap-1 overflow-x-auto sm:mt-2.5 sm:gap-1.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
            >
                <template x-for="(variant, vIdx) in (product.variants || [])" :key="variant.label">
                    <button
                        type="button"
                        @click.stop="selectedVariantIdx = vIdx"
                        :class="selectedVariantIdx === vIdx
                            ? 'bg-white text-[#09191F] font-bold border-white shadow-xs'
                            : 'bg-white/14 text-white/90 border-white/20 hover:bg-white/25'"
                        class="shrink-0 cursor-pointer whitespace-nowrap rounded-full border px-2 py-0.5 font-mono text-[8.5px] backdrop-blur-md transition-colors sm:px-2.5 sm:py-0.5 sm:text-[10px]"
                        x-text="variant.label"
                    ></button>
                </template>
            </div>

            {{-- Bottom Price + White Pill CTA (Icon-Only Cart on Mobile, Full Pill on Desktop) --}}
            <div class="mt-2.5 flex items-end justify-between gap-2 sm:mt-3.5">
                <div class="min-w-0 flex-1">
                    <span
                        x-cloak
                        x-show="currentOriginalPrice && currentOriginalPrice > currentPrice"
                        class="block whitespace-nowrap text-[9.5px] text-white/65 line-through tabular-nums sm:text-[11px]"
                        x-text="{{ $formatFn }}(currentOriginalPrice)"
                    ></span>
                    <span
                        class="block whitespace-nowrap {{ $compact ? 'text-[12.5px] sm:text-[15px]' : 'text-[13px] sm:text-[17px]' }} font-extrabold leading-tight tabular-nums text-white"
                        x-text="{{ $formatFn }}(currentPrice)"
                    ></span>
                </div>

                <button
                    type="button"
                    @click.stop="{{ $ctaAction }}"
                    aria-label="Tambah ke keranjang"
                    class="inline-flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center gap-1 rounded-full bg-white font-bold text-[#09191F] shadow-[0_8px_20px_-6px_rgba(0,0,0,0.45)] transition-all hover:bg-[#0E8A80] hover:text-white active:scale-[0.95] sm:h-auto sm:w-auto {{ $compact ? 'sm:px-3.5 sm:py-2 sm:text-[11.5px]' : 'sm:px-4 sm:py-2 sm:text-xs' }}"
                    @if ($addedCheck)
                        :class="{{ $addedCheck }} ? '!bg-[#0E8A80] !text-white' : ''"
                    @endif
                >
                    @if ($addedCheck)
                        <span x-show="!({{ $addedCheck }})" class="inline-flex items-center justify-center gap-1">
                            <svg class="h-3.5 w-3.5 shrink-0 sm:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                            </svg>
                            <span class="hidden sm:inline" x-text="$store.prefs.t('catalog.addToCart')">{{ $ctaLabel }}</span>
                            <span aria-hidden="true" class="hidden text-sm leading-none sm:inline">+</span>
                        </span>
                        <span x-cloak x-show="{{ $addedCheck }}" class="inline-flex items-center justify-center gap-1">
                            <span class="hidden sm:inline" x-text="$store.prefs.t('catalog.added')">Ditambah</span>
                            <span aria-hidden="true" class="text-xs font-bold leading-none sm:text-sm">&#10003;</span>
                        </span>
                    @else
                        <svg class="h-3.5 w-3.5 shrink-0 sm:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="8" cy="21" r="1" />
                            <circle cx="19" cy="21" r="1" />
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                        </svg>
                        <span class="hidden sm:inline" x-text="$store.prefs.t('catalog.addToCart')">{{ $ctaLabel }}</span>
                        <span aria-hidden="true" class="hidden text-sm leading-none sm:inline">+</span>
                    @endif
                </button>
            </div>
        </div>
    </div>
</article>
@endif
