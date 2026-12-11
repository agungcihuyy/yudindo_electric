@php
    $prompts = $hero['prompts'] ?? [];
    $floatingCards = $hero['cards'] ?? [];
@endphp

<section id="tentang" class="relative overflow-hidden bg-[#FAFAFA] pt-[72px] transition-colors duration-300 dark:bg-[#0B1215]">
    <div class="pointer-events-none absolute left-1/2 top-[42%] h-[560px] w-[900px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[radial-gradient(circle,rgba(219,234,254,0.55),transparent_65%)]" aria-hidden="true"></div>

    @foreach ($floatingCards as $index => $card)
        <figure
            @class([
                'pointer-events-none absolute hidden w-[124px] rounded-2xl border border-white bg-white dark:bg-[#131E24]/80 p-2 shadow-[0_20px_50px_-28px_rgba(17,36,40,0.35)] backdrop-blur-sm sm:w-[148px]',
                'md:block' => $index % 2 === 0,
                'lg:block' => $index % 2 === 1,
                'left-[2%] top-[18%]' => $index === 0,
                'left-[6%] bottom-[14%]' => $index === 1,
                'right-[3%] top-[16%]' => $index === 2,
                'right-[6%] bottom-[13%]' => $index === 3,
            ])
            style="transform: rotate({{ $card['rotate'] ?? 0 }}deg);"
            aria-hidden="true"
        >
            <img
                src="{{ $card['image'] }}"
                alt=""
                width="600"
                height="450"
                class="aspect-[4/3] w-full rounded-xl object-cover"
                loading="eager"
            >
            <figcaption class="pt-2 text-center font-mono text-[7px] uppercase tracking-[0.12em] text-[#64748B] dark:text-slate-400">
                {{ $card['caption'] }}
            </figcaption>
        </figure>
    @endforeach

    <div class="container-editorial relative z-10 flex min-h-[calc(100svh-72px)] flex-col items-center justify-center pb-40 pt-20 text-center">
        <p class="eyebrow">Yudindo Elektrik · Sejak {{ $brand['founded'] ?? '1996' }}</p>

        <h1 class="display-hero mt-8 max-w-4xl text-[#112428] dark:text-[#F4F4F1]">
            Solusi <span class="hero-accent">lengkap</span> elektronik untuk hunian &amp; kerja modern.
        </h1>

        <p class="mt-6 max-w-xl text-[14px] leading-7 text-[#64748B] dark:text-slate-400 sm:text-[15px]">
            Dari pendingin ruangan hingga perangkat kerja, kami bantu Anda memilih yang tepat — dengan garansi resmi, instalasi rapi, dan pendampingan setelah pembelian.
        </p>

        <div x-data="heroSearch(@js($prompts))" class="mt-10 w-full max-w-2xl">
            <form @submit.prevent="submit('catalog')" class="flex items-center gap-2 rounded-full border border-[#E2E8F0] dark:border-white/10 bg-white dark:bg-[#131E24] p-2 shadow-[0_20px_50px_-32px_rgba(17,36,40,0.4)]">
                <label for="hero-search" class="sr-only">Cari perangkat elektronik</label>
                <span class="pointer-events-none pl-3 text-[#64748B] dark:text-slate-400" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                </span>
                <input
                    id="hero-search"
                    type="search"
                    x-model="query"
                    :placeholder="placeholder"
                    class="min-w-0 flex-1 bg-transparent px-1 py-2 text-[13px] text-[#112428] dark:text-[#F4F4F1] outline-none placeholder:text-[#64748B] dark:placeholder:text-slate-400"
                >
                <button type="submit" class="shrink-0 rounded-full bg-[#18181B] px-5 py-2.5 text-[11px] font-semibold text-white transition hover:bg-[#0E8A80]">
                    Cari
                </button>
                <button type="button" @click="submit('ai')" class="hidden shrink-0 items-center gap-1.5 rounded-full border border-[#E2E8F0] dark:border-white/10 px-4 py-2.5 text-[11px] font-semibold text-[#112428] dark:text-[#F4F4F1] transition hover:border-[#18181B] sm:inline-flex">
                    Tanya AI
                    <span aria-hidden="true">✦</span>
                </button>
                <button type="button" @click="submit('ai')" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#E2E8F0] dark:border-white/10 text-[#18181B] sm:hidden" aria-label="Tanya AI">
                    <span aria-hidden="true">✦</span>
                </button>
            </form>

            <p class="mt-3 font-mono text-[9px] uppercase tracking-[0.14em] text-[#64748B] dark:text-slate-400">
                Coba: {{ implode(' · ', $prompts) }}
            </p>
        </div>
    </div>

    <x-curved-divider fill="#F8F8F6" position="bottom" />
</section>
