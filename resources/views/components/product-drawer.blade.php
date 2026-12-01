@props([])

@php
    $whatsapp = config('yudindo.brand.whatsapp', '6281234567890');
@endphp

<div
    x-cloak
    x-show="selected !== null"
    x-transition.opacity.duration.250ms
    class="fixed inset-0 z-[70] flex justify-end"
    role="dialog"
    aria-modal="true"
    aria-labelledby="product-drawer-title"
    @keydown.escape.window="close()"
>
    <div class="absolute inset-0 bg-[#0F172A]/40 backdrop-blur-[2px]" @click="close()" aria-hidden="true"></div>

    <div
        x-show="selected !== null"
        x-transition:enter="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-500"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-300"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        data-lenis-prevent
        class="drawer-panel relative flex h-full w-full max-w-[480px] flex-col overflow-y-auto border-l border-[#E2E8F0] bg-white"
    >
        <div class="flex items-center justify-between border-b border-[#E2E8F0] px-7 py-5">
            <p class="eyebrow">Detail produk</p>
            <button
                type="button"
                class="flex h-9 w-9 items-center justify-center rounded-full text-[#64748B] transition hover:bg-[#F1F5F9] hover:text-[#0F172A]"
                @click="close()"
                aria-label="Tutup detail produk"
            >
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <template x-if="selected !== null">
            <div class="flex flex-1 flex-col">
                <div class="aspect-[4/3] overflow-hidden bg-[#F1F5F9]">
                    <img :src="selected.image" :alt="selected.name" width="900" height="675" class="h-full w-full object-cover">
                </div>

                <div class="flex flex-1 flex-col p-7 sm:p-9">
                    <p class="font-mono text-[9px] uppercase tracking-[0.16em] text-[#64748B]">
                        <span x-text="selected.category_label"></span> <span aria-hidden="true">/</span> <span x-text="selected.brand"></span>
                    </p>
                    <h2 id="product-drawer-title" class="mt-3 text-[26px] font-semibold leading-[1.1] tracking-[-0.045em] text-[#0F172A]" x-text="selected.name"></h2>

                    <div class="mt-6 flex items-center justify-between gap-4 border-y border-[#E2E8F0] py-4">
                        <p class="text-[18px] font-semibold tracking-[-0.04em] text-[#0F172A]" x-text="formatPrice(selected.price)"></p>
                        <span
                            class="font-mono text-[9px] uppercase tracking-[0.12em]"
                            :class="selected.stock_status === 'in_stock' ? 'text-[#047857]' : 'text-[#B45309]'"
                        >
                            <span class="mr-1.5 inline-block h-1.5 w-1.5 rounded-full bg-current align-middle" aria-hidden="true"></span><span x-text="stockLabel(selected.stock_status)"></span>
                        </span>
                    </div>

                    <p class="mt-6 text-[14px] leading-7 text-[#64748B]" x-text="selected.description"></p>

                    <template x-if="selected.specs && selected.specs.length > 0">
                        <div class="mt-8">
                            <p class="eyebrow">Spesifikasi</p>
                            <dl class="mt-4 divide-y divide-[#E2E8F0] border-y border-[#E2E8F0]">
                                <template x-for="spec in selected.specs" :key="spec">
                                    <div class="flex items-start gap-3 py-3">
                                        <span class="font-mono text-[10px] text-[#94A3B8]" aria-hidden="true">—</span>
                                        <dd class="text-[13px] leading-6 text-[#475569]" x-text="spec"></dd>
                                    </div>
                                </template>
                            </dl>
                        </div>
                    </template>

                    <p class="mt-6 text-[11px] leading-5 text-[#64748B]" x-text="selected.stock_note"></p>

                    <div class="mt-auto pt-10">
                        <a
                            :href="'https://wa.me/{{ $whatsapp }}?text=' + encodeURIComponent('Halo Yudindo Elektrik, saya tertarik dengan ' + selected.name + ' (' + selected.sku + ').')"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex w-full items-center justify-center gap-3 rounded-full bg-[#18181B] px-6 py-3.5 text-[12px] font-semibold text-white transition hover:bg-[#2563EB]"
                        >
                            Tanyakan via WhatsApp
                            <span aria-hidden="true">↗</span>
                        </a>
                        <p class="mt-3 text-center font-mono text-[9px] uppercase tracking-[0.14em] text-[#64748B]">
                            SKU <span x-text="selected.sku"></span> · Garansi resmi
                        </p>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>
