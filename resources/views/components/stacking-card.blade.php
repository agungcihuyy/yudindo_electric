@props(['pillar', 'index'])

<article data-stack-card class="stack-card" style="--stack-index: {{ $index }}">
    <div data-stack-face class="stack-card__face grid min-h-[62vh] overflow-hidden rounded-[28px] border border-[#E2E8F0] bg-white shadow-[0_24px_70px_-45px_rgba(15,23,42,0.45)] lg:min-h-[70vh] lg:grid-cols-2">
        <div data-reveal class="order-2 flex flex-col justify-between p-8 sm:p-10 lg:order-1 lg:p-12">
            <div>
                <p class="eyebrow">{{ $pillar->eyebrow }}</p>
                <h3 class="mt-5 max-w-lg text-[clamp(28px,3.6vw,48px)] font-semibold leading-[1.05] tracking-[-0.045em] text-[#0F172A]">{{ $pillar->title }}</h3>
                <p class="mt-5 max-w-md text-[14px] leading-7 text-[#64748B]">{{ $pillar->description }}</p>
            </div>

            <ul class="mt-10 grid gap-2.5 border-t border-[#E2E8F0] pt-5 sm:grid-cols-3 lg:mt-14">
                @foreach ($pillar->specs ?? [] as $spec)
                    <li class="flex items-start gap-2 text-[11px] leading-5 text-[#64748B]">
                        <span class="font-mono text-[10px] text-[#94A3B8]" aria-hidden="true">—</span>
                        <span>{{ $spec }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div x-data="scrollParallax()" data-parallax-range="14" class="order-1 min-h-[240px] overflow-hidden bg-[#F1F5F9] lg:order-2 lg:min-h-full">
            <img
                src="{{ $pillar->image }}"
                alt="{{ $pillar->image_alt ?? $pillar->title }}"
                width="1200"
                height="1500"
                data-parallax-image
                class="h-full w-full object-cover"
                loading="lazy"
            >
        </div>
    </div>
</article>
