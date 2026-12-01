@props([])

<div x-data="advisorChat()" @advisor:ask.window="askFromHero($event.detail.message)" class="fixed bottom-5 right-5 z-[60] sm:bottom-6 sm:right-6">
    <div
        x-cloak
        x-show="open"
        x-transition.opacity.duration.250ms
        class="advisor-panel absolute bottom-[64px] right-0 flex h-[min(72vh,540px)] w-[min(calc(100vw-2.5rem),380px)] flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white shadow-[0_24px_70px_-35px_rgba(15,23,42,0.45)]"
        role="dialog"
        aria-modal="false"
        aria-labelledby="advisor-title"
    >
        <div class="flex items-start justify-between gap-4 border-b border-[#E2E8F0] px-5 py-4">
            <div>
                <p class="eyebrow">Yudindo AI Tech Advisor</p>
                <h2 id="advisor-title" class="mt-1 text-[15px] font-semibold tracking-[-0.03em] text-[#0F172A]">Konsultasi produk</h2>
            </div>
            <span class="mt-1 flex items-center gap-1.5 font-mono text-[8px] uppercase tracking-[0.14em] text-[#2563EB]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#2563EB]" aria-hidden="true"></span>
                Online
            </span>
        </div>

        <div x-ref="messages" data-lenis-prevent class="flex-1 space-y-4 overflow-y-auto px-5 py-5" aria-live="polite">
            <template x-for="(entry, index) in messages" :key="index">
                <div :class="entry.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div class="max-w-[85%]">
                        <div
                            class="rounded-2xl px-4 py-3 text-[12.5px] leading-6"
                            :class="entry.role === 'user'
                                ? 'bg-[#18181B] text-white'
                                : 'border border-[#E2E8F0] bg-[#F8FAFC] text-[#475569]'"
                            x-text="entry.text"
                        ></div>

                        <template x-if="entry.products && entry.products.length > 0">
                            <ul class="mt-3 space-y-0">
                                <template x-for="product in entry.products" :key="product.sku">
                                    <li class="flex items-center justify-between gap-3 border-b border-[#E2E8F0] py-2.5">
                                        <span class="min-w-0">
                                            <span class="block truncate text-[11px] font-semibold text-[#0F172A]" x-text="product.name"></span>
                                            <span class="mt-0.5 block font-mono text-[9px] uppercase tracking-[0.1em] text-[#64748B]" x-text="product.category"></span>
                                        </span>
                                        <span class="shrink-0 text-[11px] font-semibold text-[#0F172A]" x-text="formatPrice(product.price)"></span>
                                    </li>
                                </template>
                            </ul>
                        </template>
                    </div>
                </div>
            </template>

            <template x-if="loading">
                <div class="flex justify-start">
                    <div class="flex items-center gap-1.5 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-4 py-3.5">
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#94A3B8]" style="animation-delay: 0ms" aria-hidden="true"></span>
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#94A3B8]" style="animation-delay: 120ms" aria-hidden="true"></span>
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#94A3B8]" style="animation-delay: 240ms" aria-hidden="true"></span>
                        <span class="sr-only">Advisor sedang mengetik</span>
                    </div>
                </div>
            </template>
        </div>

        <form class="border-t border-[#E2E8F0] p-4" @submit.prevent="send()">
            <label for="advisor-message" class="sr-only">Pesan untuk advisor</label>
            <div class="flex items-end gap-2 border-b border-[#E2E8F0] transition focus-within:border-[#0F172A]">
                <textarea
                    id="advisor-message"
                    x-model="message"
                    rows="1"
                    maxlength="1000"
                    placeholder="Contoh: AC 1 PK hemat listrik untuk kamar 4x4…"
                    class="max-h-28 min-h-[38px] flex-1 resize-none bg-transparent px-2 py-2 text-[12.5px] leading-5 text-[#0F172A] outline-none placeholder:text-[#64748B]"
                    @keydown.enter.prevent="if (! $event.shiftKey) send()"
                ></textarea>
                <button
                    type="submit"
                    class="mb-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#18181B] text-white transition hover:bg-[#2563EB] disabled:cursor-not-allowed disabled:opacity-40"
                    :disabled="! canSend"
                    aria-label="Kirim pesan"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
            </div>
            <p class="mt-2 font-mono text-[8px] uppercase tracking-[0.14em] text-[#64748B]">Ditenagai Gemini · Rekomendasi dari katalog Yudindo</p>
        </form>
    </div>

    <button
        type="button"
        class="flex h-12 items-center gap-3 rounded-full bg-[#18181B] pl-4 pr-3 text-white transition hover:bg-[#2563EB]"
        @click="toggle()"
        :aria-expanded="open.toString()"
        aria-controls="advisor-message"
        aria-label="Buka Yudindo AI Tech Advisor"
    >
        <span class="flex flex-col items-start leading-none">
            <span class="text-[11px] font-semibold tracking-[-0.01em]">Tanya Advisor</span>
            <span class="mt-1 font-mono text-[8px] uppercase tracking-[0.16em] text-white/60">Yudindo · Gemini</span>
        </span>
        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10" aria-hidden="true">
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9 9 0 0 1-3.9-.9L3 21l1.9-4.6A8.4 8.4 0 0 1 12 3.1a8.4 8.4 0 0 1 9 8.4Z" />
            </svg>
        </span>
    </button>
</div>
