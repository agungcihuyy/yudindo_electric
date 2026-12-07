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
        <div class="absolute inset-0 bg-[#09191F]/80 backdrop-blur-sm" @click="close()" aria-hidden="true"></div>

        <div
            x-show="selected !== null"
            x-transition:enter="transition duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
            x-transition:enter-start="translate-y-4 scale-[0.98] opacity-0"
            x-transition:enter-end="translate-y-0 scale-100 opacity-100"
            x-transition:leave="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
            x-transition:leave-start="translate-y-0 scale-100 opacity-100"
            x-transition:leave-end="translate-y-3 scale-[0.98] opacity-0"
            data-lenis-prevent
            class="relative max-h-[90vh] w-full max-w-5xl overflow-y-auto rounded-3xl bg-[#F8F8F6] shadow-[0_40px_120px_-40px_rgba(0,0,0,0.9)]"
        >
            <button
                type="button"
                class="absolute right-4 top-4 z-20 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-[#112428]/90 text-white transition hover:bg-[#0E8A80]"
                aria-label="Tutup detail produk"
                @click="close()"
            >
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18"></path>
                </svg>
            </button>

            <template x-if="selected !== null">
                <div class="grid lg:grid-cols-2">
                    <div class="relative flex min-h-[280px] items-center justify-center overflow-hidden bg-[#E6E8E6] lg:min-h-[540px]">
                        <img
                            :src="selected.detail_image || selected.image"
                            :srcset="selected.detail_srcset"
                            sizes="(min-width: 1024px) 50vw, 100vw"
                            :alt="selected.name"
                            class="absolute inset-0 h-full w-full object-cover object-center"
                            decoding="async"
                        >
                    </div>

                    <div class="flex flex-col p-6 sm:p-9">
                        <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#5C6F73]">
                            <span x-text="selected.category_label"></span>
                            <span aria-hidden="true"> / </span>
                            <span x-text="selected.brand"></span>
                        </p>

                        <h2
                            id="product-drawer-title"
                            class="mt-2 text-2xl font-bold tracking-tight text-[#112428] sm:text-3xl"
                            x-text="selected.name"
                        ></h2>

                        <p class="mt-2 text-base font-semibold tabular-nums text-[#112428] sm:text-lg" x-text="formatPrice(selected.price)"></p>

                        <p class="mt-4 text-[13px] leading-6 text-[#5C6F73] sm:text-sm" x-text="selected.description"></p>

                        <template x-if="selected.specs && selected.specs.length > 0">
                            <div class="mt-6">
                                <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#5C6F73]">Spesifikasi</p>

                                <dl class="mt-3 grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-2">
                                    <template x-for="spec in selected.specs" :key="spec">
                                        <div class="flex items-start gap-2 border-t border-[#112428]/10 pt-3">
                                            <span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-[#0E8A80]" aria-hidden="true"></span>
                                            <dd class="text-[13px] leading-5 text-[#112428]" x-text="spec"></dd>
                                        </div>
                                    </template>
                                </dl>
                            </div>
                        </template>

                        <p class="mt-6 text-[11px] leading-5 text-[#5C6F73]" x-text="selected.stock_note"></p>

                        <div class="mt-auto flex flex-col gap-3 pt-8 sm:flex-row">
                            <a
                                :href="'https://wa.me/{{ $whatsapp }}?text=' + encodeURIComponent('Halo Yudindo Elektrik, saya tertarik dengan ' + selected.name + ' (' + selected.sku + '). Harga: ' + formatPrice(selected.price) + '.')"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex-1 rounded-full bg-[#112428] px-6 py-3 text-center text-[12px] font-semibold text-white transition hover:bg-[#0E8A80]"
                            >
                                Tanyakan via WhatsApp
                            </a>

                            <button
                                type="button"
                                class="flex-1 cursor-pointer rounded-full border border-[#0E8A80]/30 bg-white px-6 py-3 text-center text-[12px] font-semibold text-[#0E8A80] transition hover:bg-[#0E8A80] hover:text-white"
                                @click="askProduct(selected)"
                            >
                                Tanya Gemini AI
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>
