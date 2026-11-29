@props(['pillar', 'index'])

<article data-stack-card class="stack-card" style="--stack-index: {{ $index }}">
    <div data-stack-face class="stack-card__face grid min-h-[62vh] overflow-hidden rounded-md border border-[#E5E5E5] bg-white lg:min-h-[70vh] lg:grid-cols-2">
        <div class="order-2 flex flex-col justify-between p-8 sm:p-10 lg:order-1 lg:p-12">
            <div>
                <p class="eyebrow">{{ $pillar->eyebrow }}</p>
                <h3 class="mt-5 max-w-lg text-[clamp(30px,3.8vw,52px)] font-medium leading-[1.02] tracking-[-0.045em] text-[#171717]">{{ $pillar->title }}</h3>
                <p class="mt-5 max-w-md text-[14px] leading-7 text-[#737373]">{{ $pillar->description }}</p>
            </div>

            <ul class="mt-10 grid gap-2.5 border-t border-[#E5E5E5] pt-5 sm:grid-cols-3 lg:mt-14">
                @foreach ($pillar->specs ?? [] as $spec)
                    <li class="flex items-start gap-2 text-[11px] leading-5 text-[#737373]">
                        <span class="font-mono text-[10px] text-[#9A7B5C]" aria-hidden="true">—</span>
                        <span>{{ $spec }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="order-1 min-h-[240px] overflow-hidden bg-[#F5F5F5] lg:order-2 lg:min-h-full">
            <img
                src="{{ $pillar->image }}"
                alt="{{ $pillar->image_alt ?? $pillar->title }}"
                width="1200"
                height="1500"
                class="h-full w-full object-cover"
                loading="lazy"
            >
        </div>
    </div>
</article>
