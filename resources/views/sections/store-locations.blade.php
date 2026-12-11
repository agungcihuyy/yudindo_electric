@php
    $contact = config('yudindo.brand', []);
@endphp

<section id="gerai" x-data="scrollReveal()" data-reveal-group class="bg-[#FAFAFA] py-24 transition-colors duration-300 dark:bg-[#0B1215] lg:py-28">
    <div class="container-editorial">
        <div class="grid gap-8 lg:grid-cols-[1fr_0.8fr] lg:items-end">
            <div>
                <p data-reveal class="eyebrow">Kunjungi kami</p>
                <div data-reveal-mask class="mt-5 pb-2">
                    <h2 class="display-section max-w-2xl text-[#0F172A] dark:text-[#F1F5F9]">Tiga gerai, satu standar pelayanan.</h2>
                </div>
            </div>
            <p data-reveal class="max-w-md text-[14px] leading-7 text-[#64748B] dark:text-slate-400 lg:justify-self-end">
                Yudindo Elektrik berawal dari sebuah toko perangkat rumah tangga di Jakarta pada {{ $contact['founded'] ?? '1996' }}. Kami tumbuh perlahan, membuka gerai di kota lain agar lebih banyak keluarga bisa berkonsultasi langsung sebelum membeli.
            </p>
        </div>

        <div id="kontak" class="mt-14 grid gap-x-10 gap-y-12 border-t border-[#E2E8F0] dark:border-white/10 pt-10 md:grid-cols-3">
            @foreach ($locations as $location)
                <article data-reveal class="md:border-l md:border-[#E2E8F0] dark:border-white/10 md:pl-9 md:first:border-l-0 md:first:pl-0">
                    <div>
                        <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#64748B] dark:text-slate-400">{{ $loop->iteration }} / Gerai</p>
                        <h3 class="mt-4 text-[19px] font-semibold tracking-[-0.04em] text-[#0F172A] dark:text-[#F1F5F9]">{{ $location->name }}</h3>
                        <p class="mt-4 text-[13px] leading-6 text-[#64748B] dark:text-slate-400">{{ $location->address }}<br>{{ $location->city }}</p>
                    </div>

                    <dl class="mt-8 space-y-3 border-t border-[#E2E8F0] dark:border-white/10 pt-5 text-[12px]">
                        <div class="flex justify-between gap-4">
                            <dt class="text-[#64748B] dark:text-slate-400">Jam buka</dt>
                            <dd class="text-right font-medium text-[#475569]">{{ $location->opening_hours }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-[#64748B] dark:text-slate-400">Telepon</dt>
                            <dd class="font-medium text-[#475569]"><a href="tel:{{ Str::replace([' ', '-'], '', $location->phone) }}" class="transition hover:text-[#2563EB]">{{ $location->phone }}</a></dd>
                        </div>
                    </dl>

                    <a href="{{ $location->maps_url }}" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] dark:border-white/10 px-4 py-2 text-[11px] font-semibold text-[#0F172A] dark:text-[#F1F5F9] transition hover:border-[#18181B]">
                        Buka di Google Maps <span aria-hidden="true">↗</span>
                    </a>
                </article>
            @endforeach
        </div>

        <div id="b2b" class="mt-24 grid gap-14 border-t border-[#E2E8F0] dark:border-white/10 pt-16 lg:grid-cols-[0.85fr_1.15fr] lg:gap-24">
            <div data-reveal>
                <p class="eyebrow">Kemitraan &amp; B2B</p>
                <h2 class="display-section mt-5 max-w-lg text-[#0F172A] dark:text-[#F1F5F9]">Membangun ruang kerja bersama.</h2>
                <p class="mt-6 max-w-md text-[14px] leading-7 text-[#64748B] dark:text-slate-400">
                    Kami melayani permintaan pengadaan, konsultasi workspace, dan kemitraan merek. Ceritakan kebutuhan Anda — tim kami akan merespons dalam satu hari kerja.
                </p>

                <div class="mt-9 space-y-4 border-t border-[#E2E8F0] dark:border-white/10 pt-6 text-[13px]">
                    <p class="flex items-center gap-3 text-[#64748B] dark:text-slate-400"><span class="font-mono text-[9px] uppercase tracking-[0.16em] text-[#94A3B8]">Email</span> {{ $contact['email'] ?? 'hello@yudindoelektrik.co.id' }}</p>
                    <p class="flex items-center gap-3 text-[#64748B] dark:text-slate-400"><span class="font-mono text-[9px] uppercase tracking-[0.16em] text-[#94A3B8]">WhatsApp</span> {{ $contact['whatsapp_display'] ?? '082115668611' }}</p>
                    <a href="https://wa.me/{{ $contact['whatsapp'] ?? '6282115668611' }}?text=Halo%20Yudindo%20Elektrik%2C%20saya%20ingin%20mendiskusikan%20kerja%20sama%20B2B." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-[#18181B] px-5 py-2.5 text-[11px] font-semibold text-white transition hover:bg-[#2563EB]">
                        Chat tim B2B <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            <div data-reveal>
                @if (session('inquiry_status'))
                    <div role="status" class="mb-8 border-l-2 border-[#2563EB] pl-4 text-[13px] font-semibold text-[#0F172A] dark:text-[#F1F5F9]">
                        {{ session('inquiry_status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('inquiries.store') }}" class="grid gap-7 sm:grid-cols-2">
                    @csrf

                    <div>
                        <label for="inquiry-name" class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#64748B] dark:text-slate-400">Nama lengkap *</label>
                        <input id="inquiry-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="120" class="mt-2 w-full border-b border-[#E2E8F0] dark:border-white/10 bg-transparent px-0 py-2.5 text-[13px] text-[#0F172A] dark:text-[#F1F5F9] outline-none transition placeholder:text-[#64748B] dark:placeholder:text-slate-400 focus:border-[#0F172A] @error('name') border-red-500 @enderror">
                        @error('name') <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="inquiry-company" class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#64748B] dark:text-slate-400">Perusahaan</label>
                        <input id="inquiry-company" name="company" type="text" value="{{ old('company') }}" autocomplete="organization" maxlength="160" class="mt-2 w-full border-b border-[#E2E8F0] dark:border-white/10 bg-transparent px-0 py-2.5 text-[13px] text-[#0F172A] dark:text-[#F1F5F9] outline-none transition placeholder:text-[#64748B] dark:placeholder:text-slate-400 focus:border-[#0F172A] @error('company') border-red-500 @enderror">
                        @error('company') <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="inquiry-email" class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#64748B] dark:text-slate-400">Email kerja *</label>
                        <input id="inquiry-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="190" class="mt-2 w-full border-b border-[#E2E8F0] dark:border-white/10 bg-transparent px-0 py-2.5 text-[13px] text-[#0F172A] dark:text-[#F1F5F9] outline-none transition placeholder:text-[#64748B] dark:placeholder:text-slate-400 focus:border-[#0F172A] @error('email') border-red-500 @enderror">
                        @error('email') <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="inquiry-phone" class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#64748B] dark:text-slate-400">Telepon</label>
                        <input id="inquiry-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="30" class="mt-2 w-full border-b border-[#E2E8F0] dark:border-white/10 bg-transparent px-0 py-2.5 text-[13px] text-[#0F172A] dark:text-[#F1F5F9] outline-none transition placeholder:text-[#64748B] dark:placeholder:text-slate-400 focus:border-[#0F172A] @error('phone') border-red-500 @enderror">
                        @error('phone') <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="inquiry-message" class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#64748B] dark:text-slate-400">Ceritakan kebutuhan Anda *</label>
                        <textarea id="inquiry-message" name="message" rows="4" required minlength="20" maxlength="2000" class="mt-2 w-full resize-none border-b border-[#E2E8F0] dark:border-white/10 bg-transparent px-0 py-2.5 text-[13px] leading-6 text-[#0F172A] dark:text-[#F1F5F9] outline-none transition placeholder:text-[#64748B] dark:placeholder:text-slate-400 focus:border-[#0F172A] @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-5 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
                        <p class="font-mono text-[9px] uppercase tracking-[0.14em] text-[#64748B] dark:text-slate-400">* Wajib diisi</p>
                        <button type="submit" class="inline-flex items-center justify-center gap-3 rounded-full bg-[#18181B] px-6 py-3.5 text-[12px] font-semibold text-white transition hover:bg-[#2563EB]">
                            Kirim pertanyaan <span aria-hidden="true">↗</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
