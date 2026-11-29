@props([])

<div x-data="advisorChat()" class="fixed bottom-5 right-5 z-[60] sm:bottom-6 sm:right-6">
    <div
        x-cloak
        x-show="open"
        x-transition.opacity.duration.250ms
        class="advisor-panel absolute bottom-[64px] right-0 flex h-[min(72vh,540px)] w-[min(calc(100vw-2.5rem),380px)] flex-col overflow-hidden rounded-md border border-[#E5E5E5] bg-[#FAFAF8] shadow-[0_20px_60px_-30px_rgba(23,23,23,0.35)]"
        role="dialog"
        aria-modal="false"
        aria-labelledby="advisor-title"
    >
        <div class="flex items-start justify-between gap-4 border-b border-[#E5E5E5] px-5 py-4">
            <div>
                <p class="eyebrow">AETHER Advisor</p>
                <h2 id="advisor-title" class="mt-1 text-[15px] font-medium tracking-[-0.03em] text-[#171717]">Konsultasi produk</h2>
            </div>
            <span class="mt-1 flex items-center gap-1.5 font-mono text-[8px] uppercase tracking-[0.14em] text-[#047857]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#047857]" aria-hidden="true"></span>
                Online
            </span>
        </div>

        <div x-ref="messages" class="flex-1 space-y-4 overflow-y-auto px-5 py-5" aria-live="polite">
            <template x-for="(entry, index) in messages" :key="index">
                <div :class="entry.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div class="max-w-[85%]">
                        <div
                            class="rounded-md px-4 py-3 text-[12.5px] leading-6"
                            :class="entry.role === 'user'
                                ? 'bg-[#171717] text-white'
                                : 'border border-[#E5E5E5] bg-white text-[#404040]'"
                            x-text="entry.text"
                        ></div>

                        <template x-if="entry.products && entry.products.length > 0">
                            <ul class="mt-3 space-y-0">
                                <template x-for="product in entry.products" :key="product.sku">
                                    <li class="flex items-center justify-between gap-3 border-b border-[#E5E5E5] py-2.5">
                                        <span class="min-w-0">
                                            <span class="block truncate text-[11px] font-medium text-[#171717]" x-text="product.name"></span>
                                            <span class="mt-0.5 block font-mono text-[9px] uppercase tracking-[0.1em] text-[#767676]" x-text="product.category"></span>
                                        </span>
                                        <span class="shrink-0 text-[11px] font-medium text-[#171717]" x-text="formatPrice(product.price)"></span>
                                    </li>
                                </template>
                            </ul>
                        </template>
                    </div>
                </div>
            </template>

            <template x-if="loading">
                <div class="flex justify-start">
                    <div class="flex items-center gap-1.5 border border-[#E5E5E5] bg-white px-4 py-3.5">
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#767676]" style="animation-delay: 0ms" aria-hidden="true"></span>
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#767676]" style="animation-delay: 120ms" aria-hidden="true"></span>
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#767676]" style="animation-delay: 240ms" aria-hidden="true"></span>
                        <span class="sr-only">Advisor sedang mengetik</span>
                    </div>
                </div>
            </template>
        </div>

        <form class="border-t border-[#E5E5E5] p-4" @submit.prevent="send()">
            <label for="advisor-message" class="sr-only">Pesan untuk advisor</label>
            <div class="flex items-end gap-2 border-b border-[#E5E5E5] transition focus-within:border-[#171717]">
                <textarea
                    id="advisor-message"
                    x-model="message"
                    rows="1"
                    maxlength="1000"
                    placeholder="Contoh: headphone ANC di bawah 4 juta…"
                    class="max-h-28 min-h-[38px] flex-1 resize-none bg-transparent px-2 py-2 text-[12.5px] leading-5 text-[#171717] outline-none placeholder:text-[#767676]"
                    @keydown.enter.prevent="if (! $event.shiftKey) send()"
                ></textarea>
                <button
                    type="submit"
                    class="mb-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-[#171717] text-white transition disabled:cursor-not-allowed disabled:opacity-40"
                    :disabled="! canSend"
                    aria-label="Kirim pesan"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
            </div>
            <p class="mt-2 font-mono text-[8px] uppercase tracking-[0.14em] text-[#767676]">Ditenagai Gemini · Rekomendasi dari katalog aktif</p>
        </form>
    </div>

    <button
        type="button"
        class="flex h-12 items-center gap-3 rounded-md bg-[#171717] pl-4 pr-3 text-white transition hover:bg-[#7A5C3E]"
        @click="toggle()"
        :aria-expanded="open.toString()"
        aria-controls="advisor-message"
        aria-label="Buka AETHER Advisor"
    >
        <span class="flex flex-col items-start leading-none">
            <span class="text-[11px] font-medium tracking-[-0.01em]">Tanya Advisor</span>
            <span class="mt-1 font-mono text-[8px] uppercase tracking-[0.16em] text-white/60">AI · Gemini</span>
        </span>
        <span class="flex h-8 w-8 items-center justify-center rounded-md bg-white/10" aria-hidden="true">
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9 9 0 0 1-3.9-.9L3 21l1.9-4.6A8.4 8.4 0 0 1 12 3.1a8.4 8.4 0 0 1 9 8.4Z" />
            </svg>
        </span>
    </button>
</div>
