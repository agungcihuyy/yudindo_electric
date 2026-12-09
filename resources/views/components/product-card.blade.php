@props([
    'detailAction' => 'openDetail(product)',
    'wishlistKey' => 'product.id',
    'imageSrc' => 'product.image',
    'imageSrcset' => null,
    'formatFn' => 'formatRupiah',
    'ctaAction' => 'addToOrder(product, false, activeVariant)',
    'ctaLabel' => 'Keranjang',
    'addedCheck' => 'addedProductId === product.id',
])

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
                return `HEMAT ${pct}%`;
            }
            return product.discount_label || '';
        },
    }"
    class="group bg-white rounded-[18px] sm:rounded-[24px] border border-[#112428]/[0.08] p-2 sm:p-3.5 shadow-[0_4px_20px_rgba(17,36,40,0.04)] hover:shadow-[0_14px_32px_rgba(17,36,40,0.09)] flex flex-col justify-between transition-all duration-300"
>
    <div>
        {{-- Bagian 1 — Kotak Foto Produk Membulat --}}
        <div
            @click="{{ $detailAction }}"
            class="relative aspect-square rounded-[13px] sm:rounded-[18px] bg-[#E3E7E6] overflow-hidden cursor-pointer"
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
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 will-change-transform"
            >

            {{-- Badge Diskon Gelap di Pojok Kiri Atas --}}
            <span
                x-cloak
                x-show="discountText !== ''"
                x-text="discountText"
                class="absolute top-2 left-2 sm:top-3 sm:left-3 z-10 bg-[#112428] text-white font-mono text-[8px] sm:text-[10px] font-bold tracking-[0.12em] uppercase px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full"
            ></span>

            {{-- Tombol Wishlist Bulat di Pojok Kanan Atas --}}
            <button
                type="button"
                @click.stop="toggleWishlist({{ $wishlistKey }})"
                :aria-pressed="isWishlisted({{ $wishlistKey }}) ? 'true' : 'false'"
                :aria-label="(isWishlisted({{ $wishlistKey }}) ? 'Hapus dari wishlist ' : 'Simpan ke wishlist ') + product.name"
                class="absolute top-2 right-2 sm:top-3 sm:right-3 z-10 w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-white/95 hover:bg-white shadow-xs flex items-center justify-center text-[#112428] transition-colors cursor-pointer"
            >
                <svg
                    class="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-colors duration-200"
                    viewBox="0 0 24 24"
                    :fill="isWishlisted({{ $wishlistKey }}) ? '#0E8A80' : 'none'"
                    :stroke="isWishlisted({{ $wishlistKey }}) ? '#0E8A80' : 'currentColor'"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                </svg>
            </button>

            {{-- Badge Layanan Putih di Pojok Kiri Bawah --}}
            <span
                x-cloak
                x-show="product.service_badge"
                class="absolute bottom-2 left-2 sm:bottom-3 sm:left-3 z-10 bg-white/95 backdrop-blur-xs text-[#0E8A80] text-[9px] sm:text-[11px] font-semibold px-2 py-0.5 sm:px-3 sm:py-1 rounded-full shadow-2xs inline-flex items-center gap-1 max-w-[85%] truncate"
            >
                <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
                <span class="truncate" x-text="product.service_badge"></span>
            </span>
        </div>

        {{-- Bagian 2 — Kategori, Rating, Judul, Spesifikasi & Pilihan Varian --}}
        <div class="pt-2.5 sm:pt-3.5 px-0.5 sm:px-1 flex-1 flex flex-col">
            <div class="flex items-center justify-between gap-1">
                <span
                    class="font-mono text-[8.5px] sm:text-[10px] font-bold tracking-[0.13em] uppercase text-[#0E8A80] truncate"
                    x-text="product.category_label"
                ></span>

                <div class="flex items-center gap-0.5 text-[9.5px] sm:text-xs shrink-0">
                    <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-amber-400 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2.5l2.93 5.94 6.56.95-4.74 4.62 1.12 6.53L12 17.45l-5.87 3.09 1.12-6.53L2.51 9.39l6.56-.95L12 2.5z" />
                    </svg>
                    <span class="font-bold text-[#112428]" x-text="Number(product.rating || 4.8).toFixed(1)"></span>
                    <span class="text-[#5C6F73]" x-text="'(' + (product.reviews_count || 24) + ')'"></span>
                </div>
            </div>

            <h3
                @click="{{ $detailAction }}"
                class="mt-1 text-xs sm:text-[15px] lg:text-base font-bold text-[#112428] leading-snug line-clamp-1 group-hover:text-[#0E8A80] transition-colors cursor-pointer"
                x-text="product.name"
            ></h3>

            <p
                class="mt-0.5 text-[10px] sm:text-xs text-[#5C6F73] line-clamp-1"
                x-text="product.highlight || product.description"
            ></p>

            {{-- Pill Pilihan Varian / Kapasitas Interaktif --}}
            <div
                x-show="Array.isArray(product.variants) && product.variants.length > 0"
                class="mt-2 sm:mt-2.5 flex flex-wrap items-center gap-1 sm:gap-1.5"
            >
                <template x-for="(variant, vIdx) in (product.variants || [])" :key="variant.label">
                    <button
                        type="button"
                        @click.stop="selectedVariantIdx = vIdx"
                        :class="selectedVariantIdx === vIdx
                            ? 'bg-[#E6F4F2] border border-[#0E8A80] text-[#0E8A80] font-bold'
                            : 'bg-[#F4F5F4] border border-transparent text-[#5C6F73] hover:text-[#112428]'"
                        class="font-mono text-[8.5px] sm:text-[10.5px] px-1.5 py-0.5 sm:px-2.5 sm:py-1 rounded-full transition-colors cursor-pointer"
                        x-text="variant.label"
                    ></button>
                </template>
            </div>
        </div>
    </div>

    {{-- Bagian 3 — Baris Harga Coret + Harga Promo & Tombol Pill Keranjang --}}
    <div class="mt-2.5 pt-2 sm:mt-3.5 sm:pt-3 border-t border-[#112428]/[0.08] flex items-center justify-between gap-1.5">
        <div class="min-w-0">
            <span
                x-cloak
                x-show="currentOriginalPrice && currentOriginalPrice > currentPrice"
                class="block text-[9px] sm:text-[11px] text-[#8C9B9E] line-through tabular-nums truncate"
                x-text="{{ $formatFn }}(currentOriginalPrice)"
            ></span>
            <span
                class="block text-[12.5px] sm:text-base lg:text-[17px] font-extrabold text-[#112428] tabular-nums leading-tight truncate"
                x-text="{{ $formatFn }}(currentPrice)"
            ></span>
        </div>

        <button
            type="button"
            @click.stop="{{ $ctaAction }}"
            class="shrink-0 inline-flex items-center justify-center gap-1 sm:gap-1.5 rounded-full bg-[#112428] hover:bg-[#0E8A80] text-white text-[10px] sm:text-xs font-semibold px-2.5 py-1.5 sm:px-4 sm:py-2.5 transition-colors cursor-pointer"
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
                <span x-show="!({{ $addedCheck }})">{{ $ctaLabel }}</span>
                <span x-cloak x-show="{{ $addedCheck }}" class="inline-flex items-center gap-0.5">
                    Ditambah <span aria-hidden="true">&#10003;</span>
                </span>
            @else
                <span>{{ $ctaLabel }}</span>
            @endif
        </button>
    </div>
</article>
