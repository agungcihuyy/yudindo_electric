<section id="nilai" class="relative bg-[#171717] pb-32 pt-24 text-white lg:pb-40 lg:pt-32">
    <x-curved-divider fill="#FAFAF8" position="bottom" />

    <div class="container-editorial">
        <div class="grid gap-8 lg:grid-cols-[0.85fr_1.15fr] lg:items-end">
            <div>
                <p class="font-mono text-[9px] uppercase tracking-[0.24em] text-[#A3A3A3]">Komitmen AETHER</p>
                <h2 class="display-section mt-5 text-white">Kepercayaan dibangun dari detail kecil.</h2>
            </div>
            <p class="max-w-xl text-[14px] leading-7 text-[#D4D4D4] lg:justify-self-end">
                Sejak 2018, kami hanya bekerja dengan produk yang bisa kami pertanggungjawabkan. Garansi resmi, ketersediaan suku cadang, dan tim yang paham perangkat yang mereka jual adalah bagian dari definition of done kami.
            </p>
        </div>

        <div class="mt-16 grid gap-x-10 gap-y-10 border-t border-white/15 pt-10 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#C6A17D]">01 / Resmi</p>
                <h3 class="mt-4 text-[17px] font-medium tracking-[-0.03em] text-white">Authorized Dealer</h3>
                <p class="mt-3 text-[13px] leading-6 text-[#A3A3A3]">Status mitra resmi untuk setiap merek yang kami jual. Produk baru, segel utuh, dan garansi terbaca di sistem pabrikan.</p>
            </div>
            <div>
                <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#C6A17D]">02 / Garansi</p>
                <h3 class="mt-4 text-[17px] font-medium tracking-[-0.03em] text-white">Garansi Resmi 2 Tahun</h3>
                <p class="mt-3 text-[13px] leading-6 text-[#A3A3A3]">Kami bantu klaim garansi tanpa bertele-tele, mulai dari registrasi perangkat sampai koordinasi dengan service center.</p>
            </div>
            <div>
                <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#C6A17D]">03 / Servis</p>
                <h3 class="mt-4 text-[17px] font-medium tracking-[-0.03em] text-white">Tim Servis Terlatih</h3>
                <p class="mt-3 text-[13px] leading-6 text-[#A3A3A3]">Diagnosa awal di gerai, estimasi perbaikan transparan, dan alternatif pinjaman untuk perangkat kerja kritikal.</p>
            </div>
            <div>
                <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#C6A17D]">04 / Keberlanjutan</p>
                <h3 class="mt-4 text-[17px] font-medium tracking-[-0.03em] text-white">Trade-in Terkurasi</h3>
                <p class="mt-3 text-[13px] leading-6 text-[#A3A3A3]">Perangkat lama diperiksa, dihitung nilai sisa pakainya, lalu diberi rumah baru yang tepat.</p>
            </div>
        </div>

        <div class="mt-16 flex flex-wrap items-center gap-x-10 gap-y-5 border-t border-white/10 pt-8">
            <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#767676]">Mitra resmi</p>
            @foreach ($brands as $brand)
                <span class="text-[13px] font-medium tracking-[-0.02em] text-[#D4D4D4]">{{ $brand }}</span>
            @endforeach
        </div>
    </div>
</section>
