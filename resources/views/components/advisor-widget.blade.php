@props([])

@php
    $whatsapp = config('yudindo.brand.whatsapp', '6282115668611');
@endphp

<div
    x-data="advisorChat('{{ $whatsapp }}')"
    @advisor:ask.window="askFromHero($event.detail.message)"
    @advisor:open.window="open = true"
    @open-advisor.window="open = true"
    @keydown.escape.window="if (open) open = false"
    class="fixed right-5 z-[60] sm:right-6 {{ request()->routeIs('checkout.index') ? 'bottom-24 lg:bottom-6' : 'bottom-5 sm:bottom-6' }}"
>
    {{-- Chat Panel --}}
    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
        x-transition:enter-start="opacity-0 translate-y-4 scale-[0.96]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition duration-200 ease-in"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-[0.96]"
        class="advisor-panel absolute bottom-[64px] right-0 flex h-[min(76vh,580px)] w-[min(calc(100vw-2rem),400px)] origin-bottom-right flex-col overflow-hidden rounded-[24px] border border-[#112428]/12 bg-white shadow-[0_28px_80px_-24px_rgba(9,25,31,0.42)] dark:border-white/12 dark:bg-[#131E24] dark:shadow-[0_28px_80px_-24px_rgba(0,0,0,0.7)]"
        role="dialog"
        aria-modal="false"
        aria-labelledby="advisor-title"
    >
        {{-- Editorial Obsidian Petrol Header --}}
        <div class="relative overflow-hidden bg-gradient-to-br from-[#112428] via-[#09191F] to-[#0D262D] px-5 py-4 text-white">
            <div aria-hidden="true" class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-[radial-gradient(circle,rgba(45,212,191,0.22)_0%,transparent_70%)]"></div>

            <div class="relative z-10 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-[#2DD4BF]/25 bg-[#0E8A80]/20 text-[#2DD4BF]">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 4V2" />
                            <rect x="4" y="6" width="16" height="13" rx="4" />
                            <circle cx="9.5" cy="12" r="1" fill="currentColor" stroke="none" />
                            <circle cx="14.5" cy="12" r="1" fill="currentColor" stroke="none" />
                            <path d="M9.5 15.5h5" />
                        </svg>
                        <span class="absolute -bottom-0.5 -right-0.5 flex h-2.5 w-2.5">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#2DD4BF] opacity-75"></span>
                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-[#2DD4BF] ring-2 ring-[#09191F]"></span>
                        </span>
                    </div>

                    <div class="min-w-0">
                        <p class="truncate font-mono text-[9px] uppercase tracking-[0.18em] text-[#2DD4BF]">Yudindo AI Tech Advisor</p>
                        <h2 id="advisor-title" class="truncate text-sm font-bold tracking-[-0.02em] text-white" x-text="$store.prefs.t('advisor.title')">Konsultasi produk</h2>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-1.5">
                    <button
                        type="button"
                        @click="resetChat()"
                        x-show="messages.length > 1"
                        x-cloak
                        :title="$store.prefs.isEn ? 'Reset conversation' : 'Mulai ulang percakapan'"
                        :aria-label="$store.prefs.isEn ? 'Reset conversation' : 'Mulai ulang percakapan'"
                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-white/15 bg-white/5 text-white/75 transition-colors hover:border-[#2DD4BF]/50 hover:bg-white/10 hover:text-white"
                    >
                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                            <path d="M3 3v5h5" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        @click="open = false"
                        :aria-label="$store.prefs.isEn ? 'Close advisor' : 'Tutup advisor'"
                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-white/15 bg-white/5 text-white/75 transition-colors hover:border-white/30 hover:bg-white/10 hover:text-white"
                    >
                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Messages Feed --}}
        <div x-ref="messages" data-lenis-prevent class="flex-1 space-y-4 overflow-y-auto bg-[#F8F8F6] px-4 py-4 dark:bg-[#0B1215]" aria-live="polite">
            <template x-for="(entry, index) in messages" :key="index">
                <div :class="entry.role === 'user' ? 'flex justify-end' : 'flex items-start gap-2.5'">
                    <template x-if="entry.role !== 'user'">
                        <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-[#112428] text-[#2DD4BF] shadow-2xs" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 4V2" />
                                <rect x="4" y="6" width="16" height="13" rx="4" />
                                <circle cx="9.5" cy="12" r="1" fill="currentColor" stroke="none" />
                                <circle cx="14.5" cy="12" r="1" fill="currentColor" stroke="none" />
                                <path d="M9.5 15.5h5" />
                            </svg>
                        </div>
                    </template>

                    <div :class="entry.role === 'user' ? 'max-w-[84%]' : 'min-w-0 max-w-[84%]'">
                        <div
                            class="whitespace-pre-line break-words text-xs leading-relaxed sm:text-[13px]"
                            :class="entry.role === 'user'
                                ? 'rounded-2xl rounded-br-md bg-[#112428] px-4 py-2.5 text-white shadow-xs dark:bg-[#0E8A80]'
                                : 'rounded-2xl rounded-tl-md border border-[#112428]/[0.07] bg-white px-4 py-3 text-[#112428] shadow-[0_4px_14px_-6px_rgba(17,36,40,0.08)] dark:border-white/10 dark:bg-[#131E24] dark:text-[#F4F4F1]'"
                            x-html="formatMessageHtml(entry.isGreeting ? greetingText() : entry.text, entry.role)"
                        ></div>

                        {{-- Interactive Recommended Product Cards --}}
                        <template x-if="entry.products && entry.products.length > 0">
                            <ul class="mt-2.5 space-y-2">
                                <template x-for="product in entry.products" :key="product.sku">
                                    <li class="flex items-center justify-between gap-2.5 rounded-xl border border-[#112428]/10 bg-white px-3 py-2.5 shadow-2xs transition-colors hover:border-[#0E8A80]/45 dark:border-white/10 dark:bg-[#131E24]">
                                        <a
                                            :href="product.slug ? ('/produk/' + product.slug) : '{{ route('shop.index') }}'"
                                            class="min-w-0 flex-1"
                                        >
                                            <span class="block truncate text-[11.5px] font-bold text-[#112428] transition-colors hover:text-[#0E8A80] dark:text-[#F4F4F1]" x-text="product.name"></span>
                                            <span class="mt-0.5 flex items-center gap-1.5 font-mono text-[9.5px] uppercase tracking-[0.08em] text-[#5C6F73] dark:text-slate-400">
                                                <span x-text="product.category"></span>
                                                <span aria-hidden="true">&bull;</span>
                                                <span class="font-semibold text-[#0E8A80]" x-text="formatPrice(product.price)"></span>
                                            </span>
                                        </a>
                                        <a
                                            :href="productWhatsappUrl(product)"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="shrink-0 rounded-full bg-[#0E8A80]/12 px-2.5 py-1 text-[10px] font-bold text-[#0E8A80] transition-colors hover:bg-[#0E8A80] hover:text-white"
                                            x-text="$store.prefs.isEn ? 'Order ↗' : 'Pesan ↗'"
                                        ></a>
                                    </li>
                                </template>
                            </ul>
                        </template>
                    </div>
                </div>
            </template>

            <template x-if="isTyping">
                <div class="flex items-start gap-2.5">
                    <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-[#112428] text-[#2DD4BF]" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 4V2" />
                            <rect x="4" y="6" width="16" height="13" rx="4" />
                            <circle cx="9.5" cy="12" r="1" fill="currentColor" stroke="none" />
                            <circle cx="14.5" cy="12" r="1" fill="currentColor" stroke="none" />
                            <path d="M9.5 15.5h5" />
                        </svg>
                    </div>
                    <div class="flex items-center gap-1.5 rounded-2xl rounded-tl-md border border-[#112428]/[0.07] bg-white px-4 py-3.5 shadow-2xs dark:border-white/10 dark:bg-[#131E24]">
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#0E8A80]" style="animation-delay: 0ms" aria-hidden="true"></span>
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#0E8A80]/75" style="animation-delay: 120ms" aria-hidden="true"></span>
                        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#0E8A80]/50" style="animation-delay: 240ms" aria-hidden="true"></span>
                        <span class="sr-only" x-text="$store.prefs.t('advisor.typing')">Advisor sedang mengetik</span>
                    </div>
                </div>
            </template>
        </div>

        {{-- Quick Suggestion Chips --}}
        <div x-show="suggestions.length > 0 && !isTyping" data-lenis-prevent class="border-t border-[#112428]/[0.08] bg-white px-2.5 py-2.5 dark:border-white/10 dark:bg-[#131E24]">
            <div class="flex items-center gap-1.5">
                <button
                    type="button"
                    @click="scrollSuggestions(-1)"
                    class="flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#112428]/[0.10] bg-[#F8F8F6] text-[#112428]/70 transition hover:border-[#0E8A80]/40 hover:bg-[#E6F4F2] hover:text-[#0E8A80] dark:border-white/10 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white"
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
                            class="shrink-0 cursor-pointer whitespace-nowrap rounded-full border border-[#0E8A80]/20 bg-[#0E8A80]/[0.07] px-3 py-1.5 text-[11px] font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:bg-[#0E8A80] hover:text-white dark:border-white/10 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-[#0E8A80] dark:hover:text-white"
                        ></button>
                    </template>
                </div>

                <button
                    type="button"
                    @click="scrollSuggestions(1)"
                    class="flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#112428]/[0.10] bg-[#F8F8F6] text-[#112428]/70 transition hover:border-[#0E8A80]/40 hover:bg-[#E6F4F2] hover:text-[#0E8A80] dark:border-white/10 dark:bg-white/5 dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white"
                    aria-label="Geser saran pertanyaan ke kanan"
                >
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Modern Input Composer --}}
        <form class="border-t border-[#112428]/[0.08] bg-white px-4 pb-3.5 pt-3 dark:border-white/10 dark:bg-[#131E24]" @submit.prevent="send()">
            <label for="advisor-message" class="sr-only">Pesan untuk advisor</label>
            <div class="flex items-end gap-2 rounded-2xl border border-[#112428]/14 bg-[#F8F8F6] p-1.5 pl-3 transition-colors focus-within:border-[#0E8A80] focus-within:bg-white dark:border-white/12 dark:bg-[#112428] dark:focus-within:border-[#2DD4BF]">
                <textarea
                    id="advisor-message"
                    x-model="message"
                    rows="1"
                    maxlength="500"
                    :placeholder="$store.prefs.t('advisor.placeholder')"
                    placeholder="Tanya produk, lama pesan, atau garansi…"
                    class="max-h-24 min-h-[34px] flex-1 resize-none bg-transparent py-1.5 text-xs leading-5 text-[#112428] outline-none placeholder:text-[#5C6F73] dark:text-[#F4F4F1] dark:placeholder:text-slate-500"
                    @keydown.enter.prevent="if (! $event.shiftKey) send()"
                ></textarea>
                <button
                    type="submit"
                    class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-[#0E8A80] text-white shadow-xs transition hover:bg-[#112428] disabled:cursor-not-allowed disabled:opacity-35 dark:hover:bg-[#14B8A6]"
                    :disabled="! canSend"
                    aria-label="Kirim pesan"
                >
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
            </div>
            <div class="mt-2 flex items-center justify-between gap-2 px-1">
                <p class="font-mono text-[8.5px] uppercase tracking-[0.12em] text-[#5C6F73] dark:text-slate-500" x-text="$store.prefs.isEn ? 'Powered by Yudindo AI · Official Store' : 'Didukung Yudindo AI · Gerai Resmi'">Didukung Yudindo AI · Gerai Resmi</p>
                <a
                    href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo Yudindo Elektrik, saya ingin berkonsultasi mengenai produk elektronik.') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="font-mono text-[9px] font-semibold uppercase tracking-[0.1em] text-[#0E8A80] transition-colors hover:text-[#112428] dark:hover:text-[#2DD4BF]"
                    x-text="$store.prefs.isEn ? 'Chat WA ↗' : 'Lanjut WA ↗'"
                >Lanjut WA ↗</a>
            </div>
        </form>
    </div>

    {{-- Floating Trigger Button (Icon-only on responsive/mobile, full pill on desktop) --}}
    <button
        type="button"
        class="group flex h-12 w-12 cursor-pointer items-center justify-center rounded-full border border-white/15 bg-[#112428] p-0 text-white shadow-[0_14px_34px_-8px_rgba(9,25,31,0.5)] transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#0E8A80] active:scale-95 dark:bg-[#0E8A80] dark:hover:bg-[#0F766E] md:w-auto md:gap-3 md:pl-4 md:pr-2.5"
        @click="toggle()"
        :aria-expanded="open.toString()"
        aria-controls="advisor-message"
        aria-label="Buka Yudindo AI Advisor"
    >
        <span class="hidden flex-col items-start leading-none md:flex">
            <span class="text-[11.5px] font-semibold tracking-[-0.01em]" x-text="$store.prefs.t('advisor.buttonLabel')">Tanya Advisor</span>
            <span class="mt-1 inline-flex items-center gap-1 font-mono text-[8px] uppercase tracking-[0.16em] text-[#2DD4BF] transition-colors group-hover:text-white/90">
                <span class="h-1.5 w-1.5 rounded-full bg-[#2DD4BF] group-hover:bg-white" aria-hidden="true"></span>
                Yudindo · AI
            </span>
        </span>
        <span class="relative flex h-9 w-9 items-center justify-center rounded-full transition-transform duration-300 group-hover:scale-105 md:h-8 md:w-8 md:bg-white/10" aria-hidden="true">
            <svg x-show="!open" viewBox="0 0 24 24" class="h-5 w-5 md:h-4 md:w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9 9 0 0 1-3.9-.9L3 21l1.9-4.6A8.4 8.4 0 0 1 12 3.1a8.4 8.4 0 0 1 9 8.4Z" />
            </svg>
            <svg x-cloak x-show="open" viewBox="0 0 24 24" class="h-5 w-5 md:h-4 md:w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M6 6l12 12M18 6L6 18" />
            </svg>
        </span>
    </button>
</div>
