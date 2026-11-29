<section id="koleksi" class="relative bg-[#F8FAFC] py-24 lg:py-28">
    <div class="container-editorial">
        <div class="grid gap-8 pb-14 lg:grid-cols-[0.8fr_1.2fr] lg:items-end lg:pb-20">
            <div>
                <p class="eyebrow">Koleksi terkurasi</p>
                <h2 class="display-section mt-5 max-w-xl text-[#0F172A]">Empat pilar elektronik untuk setiap ruang.</h2>
            </div>
            <p class="max-w-xl text-[14px] leading-7 text-[#64748B] lg:justify-self-end">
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
