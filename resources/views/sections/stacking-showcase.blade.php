<section id="koleksi" class="relative bg-[#F5F5F5] pb-32 pt-24 lg:pb-40 lg:pt-32">
    <x-curved-divider fill="#FAFAF8" position="bottom" />

    <div class="container-editorial">
        <div class="grid gap-8 pb-14 lg:grid-cols-[0.8fr_1.2fr] lg:items-end lg:pb-20">
            <div>
                <p class="eyebrow">Koleksi terkurasi</p>
                <h2 class="display-section mt-5 max-w-xl text-[#171717]">Empat pilar pengalaman AETHER.</h2>
            </div>
            <p class="max-w-xl text-[14px] leading-7 text-[#737373] lg:justify-self-end">
                Kami tidak menjual semua hal. Setiap kategori dibangun dari perangkat yang saling melengkapi, dengan dukungan garansi resmi dan tim yang benar-benar memahami produknya.
            </p>
        </div>

        <div class="relative">
            @foreach ($pillars as $pillar)
                <x-stacking-card :pillar="$pillar" :index="$loop->index" />
            @endforeach
        </div>
    </div>
</section>
