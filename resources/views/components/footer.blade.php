<footer class="border-t border-[#E5E5E5] bg-[#FAFAF8]">
    <div class="container-editorial py-14">
        <div class="grid gap-10 lg:grid-cols-[1.3fr_0.7fr_0.7fr_1fr]">
            <div>
                <a href="{{ route('home') }}" class="text-[21px] font-medium tracking-[-0.05em] text-[#171717]">AETHER<span class="text-[#9A7B5C]">.</span></a>
                <p class="mt-4 max-w-xs text-[13px] leading-6 text-[#737373]">Elektronik kurasi untuk hidup yang lebih tenang, terhubung, dan terasa premium.</p>
                <p class="mt-6 font-mono text-[9px] uppercase tracking-[0.18em] text-[#767676]">Jakarta · Bandung · Surabaya</p>
            </div>

            <div>
                <p class="eyebrow">Jelajahi</p>
                <ul class="mt-4 space-y-2.5 text-[13px] text-[#737373]">
                    <li><a href="#tentang" class="transition hover:text-[#171717]">Tentang AETHER</a></li>
                    <li><a href="#koleksi" class="transition hover:text-[#171717]">Koleksi</a></li>
                    <li><a href="#produk" class="transition hover:text-[#171717]">Produk</a></li>
                    <li><a href="#gerai" class="transition hover:text-[#171717]">Gerai</a></li>
                </ul>
            </div>

            <div>
                <p class="eyebrow">Bantuan</p>
                <ul class="mt-4 space-y-2.5 text-[13px] text-[#737373]">
                    <li><a href="#b2b" class="transition hover:text-[#171717]">Pertanyaan B2B</a></li>
                    <li><a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="transition hover:text-[#171717]">WhatsApp</a></li>
                    <li><a href="mailto:hello@aether.id" class="transition hover:text-[#171717]">hello@aether.id</a></li>
                </ul>
            </div>

            <div>
                <p class="eyebrow">Kunjungi</p>
                <p class="mt-4 text-[13px] leading-6 text-[#737373]">AETHER Flagship Jakarta<br>Jl. Senopati No. 88<br>Kebayoran Baru, Jakarta Selatan</p>
                <a href="https://maps.google.com/?q=Senopati+Jakarta" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 border-b border-[#171717] pb-1 text-[12px] font-medium text-[#171717] transition hover:border-[#9A7B5C]">Buka Google Maps <span aria-hidden="true">↗</span></a>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-4 border-t border-[#E5E5E5] pt-6 font-mono text-[9px] uppercase tracking-[0.18em] text-[#767676] sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} AETHER Electronics. Seluruh hak cipta dilindungi.</p>
            <div class="flex gap-5">
                <a href="#main" class="transition hover:text-[#171717]">Kebijakan Privasi</a>
                <a href="#main" class="transition hover:text-[#171717]">Syarat Layanan</a>
            </div>
        </div>
    </div>
</footer>
