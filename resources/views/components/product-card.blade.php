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
        get liveStock() {
            return Alpine.store('stocks')?.for(product, product.stock ?? 12) ?? Math.max(0, Number(product.stock ?? 12) || 0);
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

            <div class="mt-1 text-[10px] font-medium tabular-nums">
                <span
                    :class="liveStock <= 0 ? 'text-rose-600 dark:text-rose-400 font-semibold' : (liveStock <= 5 ? 'text-amber-600 dark:text-amber-400 font-semibold' : 'text-[#64748B] dark:text-slate-400')"
                    x-text="liveStock <= 0
                        ? $store.prefs.pick('Stok habis', 'Out of stock')
                        : (liveStock <= 5
                            ? $store.prefs.pick(`Sisa ${liveStock} unit`, `Only ${liveStock} left`)
                            : $store.prefs.pick(`Stok ${liveStock}`, `${liveStock} in stock`))"
                ></span>
            </div>
        </div>
    </div>

    {{-- Two Side-by-Side Pill Buttons: Add to Cart + Buy Now --}}
    <div class="mt-3 flex items-center gap-1.5 sm:gap-2">
        <button
            type="button"
            @click="{{ $ctaAction }}"
            :disabled="liveStock <= 0"
            class="flex-1 cursor-pointer truncate rounded-full border border-[#112428]/20 bg-white px-2.5 py-1.5 text-center text-[10.5px] font-semibold text-[#112428] transition-colors hover:border-[#112428] hover:bg-[#F8FAFC] active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-40 dark:border-white/20 dark:bg-transparent dark:text-[#F4F4F1] dark:hover:border-white sm:py-2 sm:text-[11.5px]"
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
        get liveStock() {
            return Alpine.store('stocks')?.for(product, product.stock ?? 12) ?? Math.max(0, Number(product.stock ?? 12) || 0);
        },
    }"
    class="group relative mx-auto flex h-full w-full flex-col rounded-[24px] border-[1.5px] border-[#C9DFDC] bg-[#F1F7F6] p-[3.5px] shadow-[0_12px_30px_-12px_rgba(14,138,128,0.14)] transition-[transform,border-color,background-color,box-shadow] duration-300 ease-out hover:-translate-y-1 hover:border-[#0E8A80]/65 hover:bg-[#E2F3F0] hover:shadow-[0_20px_40px_-12px_rgba(14,138,128,0.22)] dark:border-[#2DD4BF]/20 dark:bg-[#18262E] dark:shadow-[0_12px_28px_-12px_rgba(0,0,0,0.35)] dark:hover:border-[#2DD4BF]/55 dark:hover:bg-[#1D313B] sm:rounded-[28px] sm:p-[4.5px] [contain:layout_style]"
>
    {{-- Sculpted Folder-Tab Inner Canvas (Dedicated Photo Stage + Low-Profile Folder Sheet) --}}
    <div class="relative flex flex-1 flex-col overflow-hidden rounded-[20.5px] bg-white dark:bg-[#131E24] sm:rounded-[23.5px]">
        {{-- Full-Card Clickable Link Backdrop --}}
        <a
            :href="{{ $detailUrl }}"
            :aria-label="'Lihat detail ' + product.name"
            class="absolute inset-0 z-10 cursor-pointer"
        ></a>

        {{-- Top Exposed Product Photo Stage (Dedicated height — product stays fully visible) --}}
        <div class="pointer-events-none relative w-full shrink-0 overflow-hidden bg-[#EAF3F1] dark:bg-[#0F1B20] {{ $compact ? 'aspect-[10/9] sm:aspect-[1/0.95]' : 'aspect-[1/0.96] sm:aspect-square' }}">
            <img
                :src="{{ $imageSrc }}"
                @if ($imageSrcset)
                    :srcset="{{ $imageSrcset }}"
                    sizes="(min-width: 1024px) 26vw, (min-width: 768px) 34vw, 48vw"
                @endif
                :alt="product.name"
                loading="lazy"
                decoding="async"
                x-on:error="$event.target.src = 'https://placehold.co/480x480/EAF3F1/112428?text=Yudindo+Elektrik'"
                class="h-full w-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-105"
            >

            {{-- Soft Top-Right Yudindo Teal Scrim for Brand/Rating Contrast --}}
            <div
                class="absolute inset-0"
                style="background: linear-gradient(212deg, rgba(14,84,80,0.62) 0%, rgba(14,84,80,0.20) 38%, rgba(14,84,80,0) 66%);"
                aria-hidden="true"
            ></div>

            {{-- Subtle Bottom Edge Wash Right Behind the Folder Tab Curve --}}
            <div
                class="absolute inset-x-0 bottom-0 h-8"
                style="background: linear-gradient(to top, rgba(14,138,128,0.12) 0%, rgba(14,138,128,0) 100%);"
                aria-hidden="true"
            ></div>

            {{-- Top-Right Exposed Meta Label --}}
            <div class="absolute right-2.5 top-2.5 z-20 max-w-[58%] text-right sm:right-3.5 sm:top-3">
                <p
                    class="truncate text-[10.5px] font-semibold leading-tight tracking-tight text-white drop-shadow-[0_1px_4px_rgba(17,36,40,0.65)] sm:text-[12.5px]"
                    x-text="product.brand || 'Yudindo'"
                ></p>
                <p class="mt-0.5 inline-flex items-center justify-end gap-0.5 text-[9.5px] font-medium leading-tight text-white/95 drop-shadow-[0_1px_4px_rgba(17,36,40,0.65)] sm:text-[11px]">
                    <svg class="h-2.5 w-2.5 shrink-0 fill-current text-amber-400 sm:h-3 sm:w-3" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                    </svg>
                    <span class="tabular-nums" x-text="Number(product.rating ?? 5.0).toFixed(1)"></span>
                    <span class="hidden text-white/80 sm:inline" x-text="'(' + (product.reviews_count ?? 0) + ')'"></span>
                </p>
            </div>
        </div>

        {{-- Low-Profile Sculpted Folder-Tab Sheet (Only the slim 20-26px notch tucks into photo bottom) --}}
        <div class="relative z-20 -mt-[20px] flex flex-1 flex-col sm:-mt-[25px]">
            {{-- Slim SVG Folder-Tab Silhouette Cap --}}
            <svg
                viewBox="0 0 320 34"
                preserveAspectRatio="none"
                class="-mb-px block h-[20px] w-full shrink-0 [filter:drop-shadow(0_-4px_8px_rgba(17,36,40,0.12))] dark:[filter:drop-shadow(0_-4px_10px_rgba(0,0,0,0.45))] sm:h-[26px]"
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

            {{-- Compact Folder Body Surface --}}
            <div class="flex flex-1 flex-col bg-white dark:bg-[#131E24] {{ $compact ? 'px-3 pb-3 pt-0.5 sm:px-4 sm:pb-4' : 'px-3 pb-3 pt-0.5 sm:px-4.5 sm:pb-4.5' }}">
                {{-- Raised Left Tab Label (Seated inside the slim left folder ear) --}}
                <div class="-mt-[14px] mb-1.5 flex max-w-[44%] items-center gap-1 sm:-mt-[19px] sm:mb-2">
                    <span
                        class="truncate text-[9.5px] font-bold tracking-tight text-[#0E8A80] dark:text-[#2DD4BF] sm:text-[11px]"
                        x-text="product.category_label || product.brand || 'Yudindo'"
                    ></span>
                </div>

                {{-- Product Title + Verified Warranty Seal --}}
                <div class="flex items-center gap-1.5">
                    <h3 class="min-w-0 flex-1 truncate font-heading {{ $compact ? 'text-[12.5px] sm:text-[14.5px]' : 'text-[13px] sm:text-[16px]' }} font-bold leading-snug tracking-tight text-[#112428] dark:text-[#F4F4F1]">
                        <a :href="{{ $detailUrl }}" class="block truncate transition-colors hover:text-[#0E8A80] dark:hover:text-[#2DD4BF]" x-text="product.name"></a>
                    </h3>
                    <span
                        x-show="product.service_badge"
                        :title="product.service_badge || 'Garansi Resmi'"
                        class="inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-[#0E8A80] text-white"
                    >
                        <svg class="h-2.5 w-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                    </span>
                </div>

                {{-- Muted 1-Line Subtitle --}}
                <p
                    class="mt-1 line-clamp-1 {{ $compact ? 'text-[10px] sm:text-[11.5px]' : 'text-[10.5px] sm:text-[12.5px]' }} leading-snug text-[#5C6F73] dark:text-slate-400"
                    x-text="product.highlight || product.description || product.category_label"
                ></p>

                {{-- Real-Time Minimalist Stock Indicator --}}
                <p
                    class="mt-1.5 text-[10px] font-medium tabular-nums sm:text-[11px]"
                    :class="liveStock <= 0 ? 'text-rose-600 dark:text-rose-400 font-semibold' : (liveStock <= 5 ? 'text-amber-600 dark:text-amber-400 font-semibold' : 'text-[#5C6F73] dark:text-slate-400')"
                    x-text="liveStock <= 0
                        ? $store.prefs.pick('Stok habis', 'Out of stock')
                        : (liveStock <= 5
                            ? $store.prefs.pick(`Sisa ${liveStock} unit`, `Only ${liveStock} left`)
                            : $store.prefs.pick(`Stok ${liveStock}`, `${liveStock} in stock`))"
                ></p>

                {{-- Interactive Variant Pills (Only when product has variants) --}}
                <div
                    x-show="(product.variants || []).length > 0"
                    class="mt-2 flex flex-nowrap items-center gap-1 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:gap-1.5"
                >
                    <template x-for="(variant, vIdx) in (product.variants || [])" :key="variant.label">
                        <button
                            type="button"
                            @click.stop="selectedVariantIdx = vIdx"
                            :class="selectedVariantIdx === vIdx
                                ? 'bg-[#0E8A80] text-white font-bold border-[#0E8A80]'
                                : 'bg-[#F1F6F5] text-[#112428] border-[#112428]/14 hover:border-[#0E8A80]/50 dark:bg-white/6 dark:text-slate-300 dark:border-white/12 dark:hover:bg-white/14'"
                            class="shrink-0 cursor-pointer whitespace-nowrap rounded-full border px-2 py-0.5 font-mono text-[8.5px] transition-colors sm:px-2.5 sm:text-[10px]"
                            x-text="variant.label"
                        ></button>
                    </template>
                </div>

                {{-- Bottom Row (Price Left, Action Right) --}}
                <div class="mt-auto flex items-end justify-between gap-2 pt-3 sm:pt-3.5">
                    <div class="min-w-0 flex-1">
                        <span
                            x-cloak
                            x-show="currentOriginalPrice && currentOriginalPrice > currentPrice"
                            class="block whitespace-nowrap text-[9.5px] text-[#5C6F73]/75 line-through tabular-nums dark:text-slate-400/75 sm:text-[11px]"
                            x-text="{{ $formatFn }}(currentOriginalPrice)"
                        ></span>
                        <span
                            class="block whitespace-nowrap {{ $compact ? 'text-[13px] sm:text-[15.5px]' : 'text-[13.5px] sm:text-[17.5px]' }} font-extrabold leading-tight tracking-tight tabular-nums text-[#112428] dark:text-[#F4F4F1]"
                            x-text="{{ $formatFn }}(currentPrice)"
                        ></span>
                    </div>

                    <button
                        type="button"
                        @click.stop="{{ $ctaAction }}"
                        :disabled="liveStock <= 0"
                        aria-label="Tambah ke keranjang"
                        class="inline-flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center gap-1 rounded-full bg-[#112428] font-bold text-white shadow-[0_6px_14px_-6px_rgba(17,36,40,0.45)] transition-all hover:bg-[#0E8A80] active:scale-[0.95] disabled:cursor-not-allowed disabled:opacity-40 dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6] sm:h-auto sm:w-auto {{ $compact ? 'sm:px-3.5 sm:py-1.5 sm:text-[11.5px]' : 'sm:px-4 sm:py-2 sm:text-xs' }}"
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
    </div>
</article>
@endif
