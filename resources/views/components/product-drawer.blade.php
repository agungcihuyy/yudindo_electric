@props([])

@php
    $whatsapp = config('yudindo.brand.whatsapp', '6281234567890');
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
            class="relative z-10 max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-[28px] bg-white shadow-2xl"
        >
            <button
                type="button"
                class="absolute right-4 top-4 z-20 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#112428]/10 bg-white text-[#112428] transition-colors hover:bg-[#F4F4F1]"
                aria-label="Tutup detail produk"
                @click="close()"
            >
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18"></path>
                </svg>
            </button>

            <template x-if="selected !== null">
                <div class="grid md:grid-cols-2">
                    <div class="relative min-h-[260px] overflow-hidden bg-[#F4F4F1] md:min-h-full">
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
                                class="inline-block rounded-full bg-[#F4F4F1] px-3 py-1 text-[10px] font-semibold uppercase text-[#112428]"
                                x-text="selected.category_label"
                            ></span>

                            <h2
                                id="product-drawer-title"
                                class="mt-3 text-xl font-semibold tracking-[-0.025em] text-[#112428]"
                                x-text="selected.name"
                            ></h2>

                            <p class="mt-1 text-lg font-bold tabular-nums tracking-[-0.02em] text-[#0E8A80]" x-text="formatPrice(selected.price)"></p>

                            <p class="mt-3 text-xs leading-relaxed text-[#5C6F73]" x-text="selected.description"></p>

                            <template x-if="selected.specs && selected.specs.length > 0">
                                <dl class="mt-4 space-y-1.5 border-t border-[#112428]/10 pt-3 text-xs">
                                    <template x-for="spec in selected.specs" :key="spec">
                                        <div class="flex items-start justify-between gap-3">
                                            <dt class="text-[#5C6F73]" x-text="spec.includes(':') ? spec.split(':')[0] : 'Spesifikasi'"></dt>
                                            <dd class="text-right font-semibold text-[#112428]" x-text="spec.includes(':') ? spec.split(':').slice(1).join(':').trim() : spec"></dd>
                                        </div>
                                    </template>
                                </dl>
                            </template>

                            <label class="mt-4 flex cursor-pointer items-center gap-2 rounded-xl border border-[#112428]/10 bg-[#F8F8F6] px-3 py-2.5 text-xs">
                                <input type="checkbox" x-model="withInstallation" class="h-3.5 w-3.5 accent-[#0E8A80]">
                                <span class="font-medium text-[#112428]">Tambahkan jasa instalasi rapi teknisi Yudindo</span>
                            </label>
                        </div>

                        <div class="mt-6 space-y-2">
                            <div class="grid grid-cols-2 gap-2">
                                <button
                                    type="button"
                                    @click="addToCart(selected)"
                                    class="cursor-pointer rounded-full border border-[#112428]/15 bg-white px-4 py-2.5 text-xs font-semibold text-[#112428] transition-colors hover:bg-[#F4F4F1]"
                                >
                                    + Keranjang
                                </button>
                                <a
                                    :href="directWhatsappUrl(selected, '{{ $whatsapp }}')"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center justify-center rounded-full bg-[#112428] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                                >
                                    Pesan WhatsApp
                                </a>
                            </div>
                            <button
                                type="button"
                                @click="askAiToNegotiate(selected); close()"
                                class="w-full cursor-pointer rounded-full bg-[#EFF3F1] px-4 py-2.5 text-xs font-semibold text-[#0E8A80] transition-colors hover:bg-[#E2F1EC]"
                            >
                                Tanya Spesifikasi / Nego Diskon 20% via AI Advisor
                            </button>
                        </div>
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
            class="relative z-10 flex h-full w-full max-w-md flex-col bg-white shadow-2xl"
        >
            <div class="flex items-center justify-between border-b border-[#112428]/10 px-6 py-5">
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#0E8A80]">Keranjang Belanja</p>
                    <h2 id="home-cart-drawer-title" class="mt-0.5 text-lg font-semibold tracking-[-0.02em] text-[#112428]">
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
                    >
                        &times;
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-5">
                <template x-if="cart.length === 0">
                    <p class="py-12 text-center text-xs text-[#5C6F73]">
                        Keranjang belanja Anda masih kosong. Pilih produk dari katalog untuk mulai memesan.
                    </p>
                </template>

                <div class="space-y-4">
                    <template x-for="(item, index) in cart" :key="item.sku + '-' + index">
                        <div class="flex items-start justify-between gap-3 rounded-2xl border border-[#112428]/8 bg-[#F8F8F6] p-3.5">
                            <div class="min-w-0 flex-1">
                                <p class="line-clamp-1 text-xs font-semibold text-[#112428]" x-text="item.name"></p>
                                <p class="mt-0.5 text-[11px] font-semibold text-[#0E8A80]" x-text="formatPrice(item.price)"></p>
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
                                >
                                    &minus;
                                </button>
                                <span class="w-5 text-center text-xs font-bold tabular-nums" x-text="item.qty"></span>
                                <button
                                    type="button"
                                    @click="updateCartQty(index, 1)"
                                    class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-[#112428]/15 bg-white text-xs font-bold text-[#112428] hover:bg-[#F4F4F1]"
                                >
                                    +
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="border-t border-[#112428]/10 bg-[#F8F8F6] px-6 py-5">
                <div class="mb-4 flex items-center justify-between text-sm">
                    <span class="font-medium text-[#5C6F73]">Estimasi Total</span>
                    <span class="text-base font-bold tabular-nums tracking-[-0.02em] text-[#112428]" x-text="formatPrice(totalCartPrice)"></span>
                </div>

                <a
                    :href="cart.length > 0 ? checkoutWhatsappUrl('{{ $whatsapp }}') : '#'"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex w-full items-center justify-center gap-2 rounded-full bg-[#112428] px-5 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#0E8A80]"
                    :class="cart.length === 0 ? 'pointer-events-none opacity-40' : ''"
                >
                    Checkout via WhatsApp Admin <span aria-hidden="true">&#8599;</span>
                </a>
            </div>
        </div>
    </div>
</template>
