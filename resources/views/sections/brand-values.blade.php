@php
    $founded = config('yudindo.brand.founded', '1996');
@endphp

<section id="nilai" x-data="scrollReveal()" data-reveal-group class="border-t border-[#E2E8F0] bg-white py-24 text-[#112428] transition-colors duration-300 dark:border-white/10 dark:bg-[#112428] dark:text-[#F4F4F1] lg:py-28">
    <span id="layanan" class="sr-only" aria-hidden="true"></span>

    <div class="container-editorial">
        <div class="grid gap-8 lg:grid-cols-[0.85fr_1.15fr] lg:items-end">
            <div>
                <p data-reveal class="eyebrow">Komitmen Yudindo</p>
                <div data-reveal-mask class="mt-5 pb-2">
                    <h2 class="display-section text-[#112428] dark:text-[#F4F4F1]">Kepercayaan dibangun dari detail kecil.</h2>
                </div>
            </div>
            <p data-reveal class="max-w-xl text-[14px] leading-7 text-[#64748B] dark:text-slate-400 lg:justify-self-end">
                Sejak {{ $founded }}, kami hanya bekerja dengan produk yang bisa kami pertanggungjawabkan. Garansi resmi, ketersediaan suku cadang, dan tim yang memahami perangkat yang mereka jual adalah bagian dari standar layanan kami.
            </p>
        </div>

        <div class="mt-16 grid gap-x-10 gap-y-10 border-t border-[#E2E8F0] dark:border-white/10 pt-10 sm:grid-cols-2 lg:grid-cols-4">
            <div data-reveal>
                <p class="eyebrow">01 / Resmi</p>
                <h3 class="mt-4 text-[17px] font-semibold tracking-[-0.03em] text-[#112428] dark:text-[#F4F4F1]">Produk 100% Original</h3>
                <p class="mt-3 text-[13px] leading-6 text-[#64748B] dark:text-slate-400">Barang baru, segel utuh, dan garansi terbaca di sistem pabrikan. Tanpa alternatif abu-abu.</p>
            </div>
            <div data-reveal>
                <p class="eyebrow">02 / Garansi</p>
                <h3 class="mt-4 text-[17px] font-semibold tracking-[-0.03em] text-[#112428] dark:text-[#F4F4F1]">Garansi Resmi Pabrik</h3>
                <p class="mt-3 text-[13px] leading-6 text-[#64748B] dark:text-slate-400">Masa garansi mengikuti ketentuan pabrikan. Kami bantu klaim tanpa bertele-tele, dari registrasi perangkat hingga koordinasi service center.</p>
            </div>
            <div data-reveal>
                <p class="eyebrow">03 / Instalasi</p>
                <h3 class="mt-4 text-[17px] font-semibold tracking-[-0.03em] text-[#112428] dark:text-[#F4F4F1]">Instalasi Rapi</h3>
                <p class="mt-3 text-[13px] leading-6 text-[#64748B] dark:text-slate-400">AC, TV, dan perangkat rumah lainnya dipasang tim berpengalaman dengan estimasi biaya yang transparan.</p>
            </div>
            <div data-reveal>
                <p class="eyebrow">04 / Servis</p>
                <h3 class="mt-4 text-[17px] font-semibold tracking-[-0.03em] text-[#112428] dark:text-[#F4F4F1]">Dukungan Teknisi</h3>
                <p class="mt-3 text-[13px] leading-6 text-[#64748B] dark:text-slate-400">Diagnosa awal di gerai, estimasi perbaikan jelas, dan pendampingan selama masa garansi berlaku.</p>
            </div>
        </div>

        <div data-reveal class="mt-16 flex flex-wrap items-center gap-x-10 gap-y-5 border-t border-[#E2E8F0] dark:border-white/10 pt-8">
            <p class="eyebrow">Mitra resmi</p>
            @foreach ($brands as $brand)
                <span class="text-[13px] font-semibold tracking-[-0.02em] text-[#2F4B58]">{{ $brand }}</span>
            @endforeach
        </div>
    </div>
</section>
