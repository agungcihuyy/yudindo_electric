<section id="koleksi" x-data="scrollReveal()" data-reveal-group class="relative bg-[#F8F8F6] py-24 transition-colors duration-300 dark:bg-[#0B1215] lg:py-28">
    <div class="container-editorial">
        <div class="grid gap-8 pb-14 lg:grid-cols-[0.8fr_1.2fr] lg:items-end lg:pb-20">
            <div>
                <p data-reveal class="eyebrow">Koleksi terkurasi</p>
                <div data-reveal-mask class="mt-5 pb-2">
                    <h2 class="display-section max-w-xl text-[#112428] dark:text-[#F4F4F1]">Empat pilar elektronik untuk setiap ruang.</h2>
                </div>
            </div>
            <p data-reveal class="max-w-xl text-[14px] leading-7 text-[#64748B] dark:text-slate-400 lg:justify-self-end">
                Kami tidak menjual segalanya. Setiap kategori dipilih berdasarkan kebutuhan nyata rumah dan kerja, lengkap dengan garansi resmi serta tim yang siap membantu setelah pembelian.
            </p>
        </div>

        <div class="relative">
            @foreach ($pillars as $pillar)
                <x-stacking-card :pillar="$pillar" :index="$loop->index" />
            @endforeach
        </div>
    </div>
</section>
