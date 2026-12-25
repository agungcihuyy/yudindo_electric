@props([])

@php
    $whatsapp = config('yudindo.brand.whatsapp', '6282115668611');
@endphp

<template x-teleport="body">
    <div
        x-cloak
        x-show="selected !== null"
        x-transition.opacity.duration.250ms
        class="fixed inset-0 z-[999] flex items-center justify-center p-4 sm:p-8"
        role="dialog"
        aria-modal="true"
        aria-labelledby="product-drawer-title"
        @keydown.escape.window="close()"
    >
        <div class="fixed inset-0 bg-[#112428]/55 backdrop-blur-xs" @click="close()" aria-hidden="true"></div>

        <div
            x-show="selected !== null"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            data-lenis-prevent
            @wheel.stop
            @touchmove.stop
            class="relative z-10 max-h-[90vh] w-full max-w-3xl overflow-y-auto overscroll-contain rounded-[28px] bg-white dark:bg-[#131E24] shadow-2xl"
        >
            <button
                type="button"
                class="absolute right-4 top-4 z-20 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 dark:border-white/10 bg-white dark:bg-[#131E24] text-[#112428] dark:text-[#F4F4F1] transition-colors hover:bg-[#F4F4F1] dark:hover:bg-white/10"
                aria-label="Tutup detail produk"
                @click="close()"
            >
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18"></path>
                </svg>
            </button>

            <template x-if="selected !== null">
                <div class="grid md:grid-cols-2">
                    <div class="relative min-h-[260px] overflow-hidden bg-[#F4F4F1] dark:bg-[#112428] md:min-h-full">
                        <img
                            :src="selected.detail_image || selected.image"
                            :srcset="selected.detail_srcset"
                            sizes="(min-width: 768px) 50vw, 100vw"
                            :alt="selected.name"
                            class="h-full w-full object-cover object-center"
                            decoding="async"
                        >
                    </div>

                    <div class="flex flex-col justify-between p-6 sm:p-8">
                        <div>
                            <span
                                class="inline-block rounded-full bg-[#F4F4F1] dark:bg-[#112428] px-3 py-1 text-[10px] font-semibold uppercase text-[#112428] dark:text-[#F4F4F1]"
                                x-text="selected.category_label"
                            ></span>

                            <h2
                                id="product-drawer-title"
                                class="mt-3 text-xl font-semibold tracking-[-0.025em] text-[#112428] dark:text-[#F4F4F1]"
                                x-text="selected.name"
                            ></h2>

                            <div class="mt-1 flex items-baseline gap-2.5">
                                <p class="text-lg font-bold tabular-nums tracking-[-0.02em] text-[#0E8A80]" x-text="formatPrice(detailPrice)"></p>
                                <p
                                    x-cloak
                                    x-show="detailOriginalPrice && detailOriginalPrice > detailPrice"
                                    class="text-xs text-[#94A3B8] line-through tabular-nums"
                                    x-text="formatPrice(detailOriginalPrice)"
                                ></p>
                            </div>

                            <p class="mt-3 text-xs leading-relaxed text-[#5C6F73]" x-text="selected.description"></p>

                            {{-- Pilihan Jenis / Varian (Watt, PK, Ukuran, dll.) --}}
                            <div
                                x-show="Array.isArray(selected.variants) && selected.variants.length > 0"
                                class="mt-4 border-t border-[#112428]/10 pt-3"
                            >
                                <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.14em] text-[#5C6F73]" x-text="$store.prefs.t('drawer.selectVariant')">
                                    Pilih Jenis / Varian
                                </p>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <template x-for="(variant, vIdx) in (selected.variants || [])" :key="variant.label">
                                        <button
                                            type="button"
                                            @click="selectedVariantIndex = vIdx"
                                            :aria-pressed="selectedVariantIndex === vIdx ? 'true' : 'false'"
                                            :class="selectedVariantIndex === vIdx
                                                ? 'border-[#0E8A80] bg-[#E6F4F2] text-[#0E8A80] font-bold shadow-2xs'
                                                : 'border-[#112428]/12 bg-[#F8F8F6] text-[#112428] hover:border-[#0E8A80]/50'"
                                            class="cursor-pointer rounded-full border px-3 py-1.5 font-mono text-[11px] transition-colors"
                                            x-text="variant.label"
                                        ></button>
                                    </template>
                                </div>
                            </div>

                            <template x-if="selected.specs && selected.specs.length > 0">
                                <dl class="mt-4 space-y-1.5 border-t border-[#112428]/10 dark:border-white/10 pt-3 text-xs">
                                    <template x-for="spec in selected.specs" :key="spec">
                                        <div class="flex items-start justify-between gap-3">
                                            <dt class="text-[#5C6F73] dark:text-slate-400" x-text="spec.includes(':') ? spec.split(':')[0] : $store.prefs.t('drawer.specFallback')"></dt>
                                            <dd class="text-right font-semibold text-[#112428] dark:text-[#F4F4F1]" x-text="spec.includes(':') ? spec.split(':').slice(1).join(':').trim() : spec"></dd>
                                        </div>
                                    </template>
                                </dl>
                            </template>

                            <label class="mt-4 flex cursor-pointer items-center gap-2 rounded-xl border border-[#112428]/10 dark:border-white/10 bg-[#F8F8F6] dark:bg-[#0B1215] px-3 py-2.5 text-xs">
                                <input type="checkbox" x-model="withInstallation" class="h-3.5 w-3.5 accent-[#0E8A80]">
                                <span class="font-medium text-[#112428] dark:text-[#F4F4F1]" x-text="$store.prefs.t('drawer.addInstallation')">Tambahkan jasa instalasi rapi teknisi Yudindo</span>
                            </label>
                        </div>

                        <div class="mt-6 space-y-2">
                            <div class="grid grid-cols-2 gap-2">
                                <button
                                    type="button"
                                    @click="addToCart(selected, true, activeDetailVariant)"
                                    class="cursor-pointer rounded-full border border-[#112428]/15 dark:border-white/15 bg-white dark:bg-[#131E24] px-4 py-2.5 text-xs font-semibold text-[#112428] dark:text-[#F4F4F1] transition-colors hover:bg-[#F4F4F1] dark:hover:bg-white/10"
                                    x-text="$store.prefs.t('drawer.addToCartBtn')"
                                >
                                    + Keranjang
                                </button>
                                <a
                                    :href="directWhatsappUrl(selected, '{{ $whatsapp }}')"
                                    @click="recordDirectWhatsappOrder(selected)"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center justify-center rounded-full bg-[#112428] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                                    x-text="$store.prefs.t('drawer.orderWhatsapp')"
                                >
                                    Pesan WhatsApp
                                </a>
                            </div>
                            <button
                                type="button"
                                @click="askProduct(selected)"
                                class="w-full cursor-pointer rounded-full bg-[#E6F4F2] dark:bg-white/5 px-4 py-2.5 text-xs font-semibold text-[#0E8A80] transition-colors hover:bg-[#E2F1EC]"
                                x-text="$store.prefs.t('drawer.askAiBtn')"
                            >
                                Tanya Spesifikasi &amp; Rekomendasi via AI Advisor
                            </button>
                        </div>
                    </div>

                    {{-- Bagian Ulasan & Komentar Produk (Homepage Modal) --}}
                    <div class="border-t border-[#112428]/10 bg-[#F8F8F6] px-6 py-5 sm:px-8 md:col-span-2 dark:border-white/10 dark:bg-[#112428]">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0E8A80]" x-text="$store.prefs.t('drawer.reviewsEyebrow')">Ulasan Pembeli</p>
                                <h4 class="mt-0.5 text-sm font-bold text-[#112428] dark:text-[#F4F4F1]">
                                    <span x-text="$store.prefs.t('drawer.reviewsTitle')">Komentar &amp; Rating Produk</span>
                                    <span class="ml-1 rounded-full bg-[#0E8A80]/12 px-2 py-0.5 font-mono text-[10px] font-bold text-[#0E8A80]" x-text="selectedProductReviews.length"></span>
                                </h4>
                            </div>
                        </div>

                        <div class="mt-3.5 space-y-2.5" x-show="selectedProductReviews.length > 0">
                            <template x-for="rev in selectedProductReviews" :key="'home-rev-' + rev.id">
                                <div class="rounded-2xl border border-[#112428]/10 bg-white px-4 py-3 shadow-2xs dark:border-white/10 dark:bg-[#131E24]">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="rev.customer"></span>
                                            <span class="flex items-center gap-0.5 text-amber-400" aria-hidden="true">
                                                <template x-for="s in 5" :key="'hrs-' + rev.id + '-' + s">
                                                    <svg viewBox="0 0 20 20" class="h-3 w-3" :class="s <= rev.rating ? 'text-amber-400' : 'text-[#112428]/15'" fill="currentColor">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                    </svg>
                                                </template>
                                            </span>
                                        </div>
                                        <span class="text-[10px] text-[#5C6F73] dark:text-slate-400" x-text="rev.date || 'Baru saja'"></span>
                                    </div>
                                    <p class="mt-1.5 text-xs leading-relaxed text-[#5C6F73] dark:text-slate-300" x-text="rev.comment"></p>
                                </div>
                            </template>
                        </div>

                        <p x-show="selectedProductReviews.length === 0" class="mt-3 rounded-xl border border-dashed border-[#112428]/15 bg-white/70 px-4 py-3 text-center text-xs text-[#5C6F73] dark:border-white/15 dark:bg-white/5 dark:text-slate-400" x-text="$store.prefs.t('drawer.noReviews')">
                            Belum ada komentar untuk produk ini. Jadilah yang pertama memberikan ulasan!
                        </p>

                        <form @submit.prevent="submitProductReview()" class="mt-4 rounded-2xl border border-[#112428]/12 bg-white p-4 dark:border-white/10 dark:bg-[#131E24]">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="$store.prefs.t('drawer.writeReview')">Tulis Komentar Anda</span>
                                <div class="flex items-center gap-1" role="radiogroup" aria-label="Pilih rating bintang">
                                    <template x-for="star in 5" :key="'home-star-' + star">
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
                                    <span class="ml-1 font-mono text-[11px] font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="reviewForm.rating + '.0'"></span>
                                </div>
                            </div>

                            <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                                <div class="sm:col-span-1">
                                    <label for="home-review-name" class="sr-only">Nama Anda</label>
                                    <input
                                        id="home-review-name"
                                        type="text"
                                        x-model="reviewForm.customer"
                                        required
                                        maxlength="100"
                                        :placeholder="$store.prefs.t('drawer.namePlaceholder')"
                                        placeholder="Nama Anda"
                                        class="w-full rounded-xl border border-[#112428]/16 bg-[#F8F8F6] px-3 py-2 text-xs text-[#112428] placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:bg-white focus:outline-none dark:border-white/15 dark:bg-[#112428] dark:text-[#F4F4F1]"
                                    >
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="home-review-comment" class="sr-only">Komentar produk</label>
                                    <input
                                        id="home-review-comment"
                                        type="text"
                                        x-model="reviewForm.comment"
                                        required
                                        maxlength="600"
                                        :placeholder="$store.prefs.t('drawer.commentPlaceholder')"
                                        placeholder="Tulis pengalaman atau pertanyaan Anda tentang produk ini..."
                                        class="w-full rounded-xl border border-[#112428]/16 bg-[#F8F8F6] px-3 py-2 text-xs text-[#112428] placeholder:text-[#5C6F73] focus:border-[#0E8A80] focus:bg-white focus:outline-none dark:border-white/15 dark:bg-[#112428] dark:text-[#F4F4F1]"
                                    >
                                </div>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                                <p x-show="reviewError !== ''" x-text="reviewError" class="text-[11px] font-semibold text-rose-600"></p>
                                <p x-show="reviewError === ''" class="text-[10.5px] text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('drawer.reviewNote')">Komentar akan tampil dan tercatat langsung di dashboard admin.</p>
                                <button
                                    type="submit"
                                    :disabled="reviewSubmitting"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-[#0E8A80] px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-[#112428] disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    <span x-show="!reviewSubmitting" x-text="$store.prefs.t('drawer.submitReview')">Kirim Komentar</span>
                                    <span x-cloak x-show="reviewSubmitting" x-text="$store.prefs.t('drawer.submittingReview')">Mengirim...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>

{{-- Toast Notifikasi Tambah Keranjang --}}
<template x-teleport="body">
    <div
        x-cloak
        x-show="cartToast !== ''"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-95"
        class="fixed bottom-20 left-5 z-[1000] flex items-center gap-2 rounded-full bg-[#112428] px-4 py-2.5 text-xs font-semibold text-white shadow-xl sm:bottom-22 sm:left-6"
        role="status"
        aria-live="polite"
    >
        <span class="flex h-4 w-4 items-center justify-center rounded-full bg-[#0E8A80] text-[10px] text-white">&#10003;</span>
        <span x-text="cartToast"></span>
    </div>
</template>

{{-- Floating Cart Drawer (Slide-Over Keranjang Pesanan Homepage) --}}
<template x-teleport="body">
    <div
        x-cloak
        x-show="cartDrawerOpen"
        class="fixed inset-0 z-[1000] flex justify-end"
        role="dialog"
        aria-modal="true"
        aria-labelledby="home-cart-drawer-title"
    >
        <div
            x-show="cartDrawerOpen"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="cartDrawerOpen = false"
            class="fixed inset-0 bg-[#112428]/50 backdrop-blur-xs"
        ></div>

        <div
            x-show="cartDrawerOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-250"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            data-lenis-prevent
            class="relative z-10 flex h-full w-full max-w-md flex-col bg-white dark:bg-[#131E24] shadow-2xl"
        >
            <div class="flex items-center justify-between border-b border-[#112428]/10 dark:border-white/10 px-6 py-5">
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#0E8A80]" x-text="$store.prefs.t('drawer.cartEyebrow')">Keranjang Belanja</p>
                    <h2 id="home-cart-drawer-title" class="mt-0.5 text-lg font-semibold tracking-[-0.02em] text-[#112428] dark:text-[#F4F4F1]" x-text="$store.prefs.t('drawer.cartTitle')">
                        Ringkasan Daftar Pesanan
                    </h2>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        x-show="cart.length > 0"
                        @click="clearCart()"
                        class="cursor-pointer rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[11px] font-semibold text-red-600 transition-colors hover:bg-red-100"
                        x-text="$store.prefs.t('drawer.clearAll')"
                    >
                        Hapus Semua
                    </button>

                    <button
                        type="button"
                        @click="cartDrawerOpen = false"
                        :aria-label="$store.prefs.t('drawer.closeCart')"
                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 dark:border-white/10 text-[#112428] dark:text-[#F4F4F1] transition-colors hover:bg-[#F4F4F1] dark:hover:bg-white/10"
                    >
                        &times;
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-5">
                <template x-if="cart.length === 0">
                    <p class="py-12 text-center text-xs text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('drawer.emptyCart')">
                        Keranjang belanja Anda masih kosong. Pilih produk dari katalog untuk mulai memesan.
                    </p>
                </template>

                <div x-show="cart.length > 0" class="mb-3 flex items-center justify-between border-b border-[#112428]/10 pb-2.5">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-[#112428] dark:text-[#F4F4F1]">
                        <input
                            type="checkbox"
                            :checked="allCartSelected"
                            @change="toggleAllCart($event.target.checked)"
                            class="h-4 w-4 cursor-pointer rounded border-[#112428]/25 accent-[#0E8A80]"
                        >
                        <span>Pilih Semua</span>
                    </label>
                    <span class="font-mono text-[11px] text-[#5C6F73]" x-text="`${selectedCartItems.length}/${cart.length} dipilih`"></span>
                </div>

                <div class="space-y-4">
                    <template x-for="(item, index) in cart" :key="item.sku + '-' + index">
                        <div
                            :class="item.selected !== false ? 'border-[#0E8A80]/40 bg-[#F8F8F6] dark:bg-[#0B1215]' : 'border-[#112428]/10 bg-white/70 opacity-75 dark:bg-[#0B1215]/50'"
                            class="flex items-start justify-between gap-2.5 rounded-2xl border p-3.5 transition-colors"
                        >
                            <input
                                type="checkbox"
                                :checked="item.selected !== false"
                                @change="item.selected = $event.target.checked"
                                aria-label="Pilih produk untuk checkout"
                                class="mt-1 h-4 w-4 shrink-0 cursor-pointer rounded border-[#112428]/25 accent-[#0E8A80]"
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
                                        class="h-12 w-12 shrink-0 rounded-xl border border-[#112428]/10 bg-white object-cover"
                                    >
                                </template>
                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-1 text-xs font-semibold text-[#112428] transition-colors group-hover:text-[#0E8A80] group-hover:underline dark:text-[#F4F4F1]" x-text="item.name"></p>
                                    <p class="mt-0.5 text-[11px] font-semibold text-[#0E8A80]" x-text="formatPrice(item.price)"></p>
                                    <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                        <template x-if="item.withInstallation">
                                            <span class="inline-block rounded-full bg-white dark:bg-[#131E24] px-2 py-0.5 text-[10px] font-medium text-[#5C6F73] dark:text-slate-400" x-text="$store.prefs.t('drawer.installationTag')">
                                                + Jasa Instalasi Rapi
                                            </span>
                                        </template>
                                        <span class="text-[10px] font-medium text-[#5C6F73] transition-colors group-hover:text-[#0E8A80]">Lihat detail &rarr;</span>
                                    </div>
                                </div>
                            </a>

                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    @click="updateCartQty(index, -1)"
                                    class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 dark:border-white/15 bg-white dark:bg-[#131E24] text-xs font-bold text-[#112428] dark:text-[#F4F4F1] hover:bg-[#F4F4F1] dark:hover:bg-white/10"
                                >
                                    &minus;
                                </button>
                                <span class="w-5 text-center text-xs font-bold tabular-nums" x-text="item.qty"></span>
                                <button
                                    type="button"
                                    @click="updateCartQty(index, 1)"
                                    class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 dark:border-white/15 bg-white dark:bg-[#131E24] text-xs font-bold text-[#112428] dark:text-[#F4F4F1] hover:bg-[#F4F4F1] dark:hover:bg-white/10"
                                >
                                    +
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="space-y-2.5 border-t border-[#112428]/10 dark:border-white/10 bg-[#F8F8F6] dark:bg-[#0B1215] px-6 py-5">
                <div class="mb-2 flex items-center justify-between text-sm">
                    <span class="font-medium text-[#5C6F73] dark:text-slate-400">
                        Total Dipilih (<span x-text="selectedCartCount">0</span>)
                    </span>
                    <span class="text-base font-bold tabular-nums tracking-[-0.02em] text-[#112428] dark:text-[#F4F4F1]" x-text="formatPrice(selectedCartPrice)"></span>
                </div>

                <button
                    type="button"
                    @click="checkoutMidtrans()"
                    :disabled="selectedCartItems.length === 0"
                    class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#0E8A80] px-5 py-3.5 text-xs font-bold text-white shadow-xs transition-colors hover:bg-[#112428] disabled:cursor-not-allowed disabled:opacity-40"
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
</template>
