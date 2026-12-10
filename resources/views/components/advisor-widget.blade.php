@props([])

<div x-data="advisorChat()" @advisor:ask.window="askFromHero($event.detail.message)" @advisor:open.window="open = true" @open-advisor.window="open = true" class="fixed bottom-5 right-5 z-[60] sm:bottom-6 sm:right-6">
    <div
        x-cloak
        x-show="open"
        x-transition.opacity.duration.250ms
        class="advisor-panel absolute bottom-[64px] right-0 flex h-[min(74vh,560px)] w-[min(calc(100vw-2.5rem),380px)] flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white shadow-[0_24px_70px_-35px_rgba(15,23,42,0.45)] dark:border-white/10 dark:bg-[#131E24] dark:shadow-[0_24px_70px_-35px_rgba(0,0,0,0.6)]"
        role="dialog"
        aria-modal="false"
        aria-labelledby="advisor-title"
    >
        <div class="flex items-start justify-between gap-4 border-b border-[#E2E8F0] px-5 py-4 dark:border-white/10">
            <div>
                <p class="eyebrow">Yudindo AI Tech Advisor</p>
                <h2 id="advisor-title" class="mt-1 text-[15px] font-semibold tracking-[-0.03em] text-[#0F172A] dark:text-[#F1F5F9]">Konsultasi produk</h2>
            </div>
            <span class="mt-1 flex items-center gap-1.5 font-mono text-[8px] uppercase tracking-[0.14em] text-[#2563EB]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#2563EB]" aria-hidden="true"></span>
                Online
            </span>
        </div>

        <div x-ref="messages" data-lenis-prevent class="flex-1 space-y-4 overflow-y-auto px-4 py-5" aria-live="polite">
            <template x-for="(entry, index) in messages" :key="index">
                <div :class="entry.role === 'user' ? 'flex justify-end' : 'flex items-start gap-2.5'">
                    <template x-if="entry.role !== 'user'">
                        <div class="w-8 h-8 rounded-xl bg-[#112428] text-[#2DD4BF] flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 4V2" />
                                <rect x="4" y="6" width="16" height="13" rx="4" />
                                <circle cx="9.5" cy="12" r="1" fill="currentColor" stroke="none" />
                                <circle cx="14.5" cy="12" r="1" fill="currentColor" stroke="none" />
                                <path d="M9.5 15.5h5" />
                            </svg>
                        </div>
                    </template>

                    <div :class="entry.role === 'user' ? 'max-w-[82%]' : 'min-w-0 max-w-[82%]'">
                        <div
                            class="whitespace-pre-line"
                            :class="entry.role === 'user'
                                ? 'bg-[#112428] text-white rounded-2xl px-4 py-2.5 text-xs sm:text-[13px] leading-relaxed dark:bg-[#0E8A80]'
                                : 'bg-[#EFF3F1] text-[#112428] rounded-2xl px-4 py-3 text-xs sm:text-[13px] leading-relaxed shadow-2xs dark:bg-white/10 dark:text-[#F1F5F9]'"
                            x-text="entry.text"
                        ></div>

                        <template x-if="entry.products && entry.products.length > 0">
                            <ul class="mt-3 space-y-0">
                                <template x-for="product in entry.products" :key="product.sku">
                                    <li class="flex items-center justify-between gap-3 border-b border-[#E2E8F0] py-2.5 dark:border-white/10">
                                        <span class="min-w-0">
                                            <span class="block truncate text-[11px] font-semibold text-[#0F172A] dark:text-[#F1F5F9]" x-text="product.name"></span>
                                            <span class="mt-0.5 block font-mono text-[9px] uppercase tracking-[0.1em] text-[#64748B] dark:text-slate-400" x-text="product.category"></span>
                                        </span>
                                        <span class="shrink-0 text-[11px] font-semibold text-[#0F172A] dark:text-[#F1F5F9]" x-text="formatPrice(product.price)"></span>
                                    </li>
                                </template>
                            </ul>
                        </template>
                    </div>
                </div>
            </template>

            <template x-if="isTyping">
                <div class="flex items-start gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#112428] text-[#2DD4BF] flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 4V2" />
                            <rect x="4" y="6" width="16" height="13" rx="4" />
                            <circle cx="9.5" cy="12" r="1" fill="currentColor" stroke="none" />
                            <circle cx="14.5" cy="12" r="1" fill="currentColor" stroke="none" />
                            <path d="M9.5 15.5h5" />
                        </svg>
                    </div>
                    <div class="flex items-center gap-1.5 rounded-2xl bg-[#EFF3F1] px-4 py-3.5 shadow-2xs dark:bg-white/10">
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#112428]/45 dark:bg-white/45" style="animation-delay: 0ms" aria-hidden="true"></span>
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#112428]/45 dark:bg-white/45" style="animation-delay: 120ms" aria-hidden="true"></span>
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#112428]/45 dark:bg-white/45" style="animation-delay: 240ms" aria-hidden="true"></span>
                        <span class="sr-only">Advisor sedang mengetik</span>
                    </div>
                </div>
            </template>
        </div>

        <div x-show="suggestions.length > 0 && !isTyping" data-lenis-prevent class="border-t border-[#112428]/[0.08] bg-white px-2.5 py-2.5 dark:border-white/10 dark:bg-[#131E24]">
            <div class="flex items-center gap-1.5">
                <button
                    type="button"
                    @click="scrollSuggestions(-1)"
                    class="flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#112428]/[0.10] bg-[#F8FAFC] text-[#112428]/70 transition hover:bg-[#E7ECE8] hover:text-[#112428] dark:border-white/10 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white"
                    aria-label="Geser saran pertanyaan ke kiri"
                >
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                </button>

                <div
                    x-ref="suggestionTrack"
                    @wheel.prevent="wheelSuggestions($event)"
                    @mousedown="startSuggestionDrag($event)"
                    @mousemove="moveSuggestionDrag($event)"
                    @mouseup="endSuggestionDrag()"
                    @mouseleave="endSuggestionDrag()"
                    class="no-scrollbar flex flex-1 touch-pan-x select-none items-center gap-2 overflow-x-auto cursor-grab active:cursor-grabbing"
                >
                    <template x-for="(item, index) in suggestions" :key="index">
                        <button
                            type="button"
                            @click="handleSuggestionClick(item)"
                            x-text="item"
                            class="shrink-0 cursor-pointer whitespace-nowrap rounded-full border border-[#112428]/[0.10] bg-[#E7ECE8] px-3.5 py-1.5 text-[11px] font-semibold text-[#112428] transition-colors hover:bg-[#DCE5DF] dark:border-white/10 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-white/10 sm:text-xs"
                        ></button>
                    </template>
                </div>

                <button
                    type="button"
                    @click="scrollSuggestions(1)"
                    class="flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#112428]/[0.10] bg-[#F8FAFC] text-[#112428]/70 transition hover:bg-[#E7ECE8] hover:text-[#112428] dark:border-white/10 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white"
                    aria-label="Geser saran pertanyaan ke kanan"
                >
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>
        </div>

        <form class="border-t border-[#E2E8F0] bg-white p-4 dark:border-white/10 dark:bg-[#131E24]" @submit.prevent="send()">
            <label for="advisor-message" class="sr-only">Pesan untuk advisor</label>
            <div class="flex items-end gap-2 border-b border-[#E2E8F0] transition focus-within:border-[#0F172A] dark:border-white/10 dark:focus-within:border-white/30">
                <textarea
                    id="advisor-message"
                    x-model="message"
                    rows="1"
                    maxlength="500"
                    placeholder="Tanya produk, lama pesan, atau garansi…"
                    class="max-h-28 min-h-[38px] flex-1 resize-none bg-transparent px-2 py-2 text-[12.5px] leading-5 text-[#0F172A] outline-none placeholder:text-[#64748B] dark:placeholder:text-slate-500"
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
            <p class="mt-2 font-mono text-[8px] uppercase tracking-[0.14em] text-[#64748B] dark:text-slate-500">Yudindo AI Advisor · Jawaban tidak seperti AI live</p>
        </form>
    </div>

    <button
        type="button"
        class="flex h-12 items-center gap-3 rounded-full bg-[#18181B] pl-4 pr-3 text-white transition hover:bg-[#2563EB] dark:bg-[#0E8A80] dark:hover:bg-[#0F766E]"
        @click="toggle()"
        :aria-expanded="open.toString()"
        aria-controls="advisor-message"
        aria-label="Buka Yudindo AI Advisor"
    >
        <span class="flex flex-col items-start leading-none">
            <span class="text-[11px] font-semibold tracking-[-0.01em]">Tanya Advisor</span>
            <span class="mt-1 font-mono text-[8px] uppercase tracking-[0.16em] text-white/60">Yudindo · AI</span>
        </span>
        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10" aria-hidden="true">
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9 9 0 0 1-3.9-.9L3 21l1.9-4.6A8.4 8.4 0 0 1 12 3.1a8.4 8.4 0 0 1 9 8.4Z" />
            </svg>
        </span>
    </button>
</div>
