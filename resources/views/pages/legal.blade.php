@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', $metaDescription)
@section('og_image', asset('images/yudindo-logo.png'))

@section('content')
    <div class="yudindo-dot-canvas min-h-screen bg-[#F8F8F6] pb-24 pt-28 text-[#112428] transition-colors duration-300 dark:bg-[#0B1215] dark:text-[#F4F4F1] sm:pt-32">
        <div class="mx-auto max-w-4xl px-5 sm:px-8">
            {{-- Legal Document Switcher Pills --}}
            <nav aria-label="Dokumen kebijakan" class="flex flex-wrap items-center gap-2 pb-7">
                <a
                    href="{{ route('legal.privacy') }}"
                    class="rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors {{ $activeDoc === 'privacy' ? 'border-[#112428] bg-[#112428] text-white dark:border-[#0E8A80] dark:bg-[#0E8A80]' : 'border-[#112428]/15 bg-white/80 text-[#5C6F73] hover:border-[#0E8A80] hover:text-[#112428] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300 dark:hover:border-[#2DD4BF]' }}"
                    x-text="$store.prefs.pick('Kebijakan Privasi', 'Privacy Policy')"
                >Kebijakan Privasi</a>
                <a
                    href="{{ route('legal.terms') }}"
                    class="rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors {{ $activeDoc === 'terms' ? 'border-[#112428] bg-[#112428] text-white dark:border-[#0E8A80] dark:bg-[#0E8A80]' : 'border-[#112428]/15 bg-white/80 text-[#5C6F73] hover:border-[#0E8A80] hover:text-[#112428] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300 dark:hover:border-[#2DD4BF]' }}"
                    x-text="$store.prefs.pick('Syarat & Ketentuan', 'Terms & Conditions')"
                >Syarat &amp; Ketentuan</a>
                <a
                    href="{{ route('legal.warranty') }}"
                    class="rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors {{ $activeDoc === 'warranty' ? 'border-[#112428] bg-[#112428] text-white dark:border-[#0E8A80] dark:bg-[#0E8A80]' : 'border-[#112428]/15 bg-white/80 text-[#5C6F73] hover:border-[#0E8A80] hover:text-[#112428] dark:border-white/15 dark:bg-[#131E24] dark:text-slate-300 dark:hover:border-[#2DD4BF]' }}"
                    x-text="$store.prefs.pick('Garansi & Pengembalian', 'Warranty & Returns')"
                >Garansi &amp; Pengembalian</a>
            </nav>

            {{-- Editorial Header --}}
            <header class="border-b border-[#112428]/12 pb-8 dark:border-white/12">
                <p
                    class="font-mono text-[11px] font-bold uppercase tracking-[0.2em] text-[#0E8A80] dark:text-[#2DD4BF]"
                    x-text="$store.prefs.pick(@js($eyebrowId), @js($eyebrowEn))"
                >{{ $eyebrowId }}</p>

                <h1 class="mt-2 font-heading text-3xl font-extrabold tracking-[-0.025em] text-[#112428] dark:text-[#F4F4F1] sm:text-5xl">
                    <span x-text="$store.prefs.pick(@js($headingId), @js($headingEn))">{{ $headingId }}</span>
                    <span class="font-serif font-normal italic text-[#0E8A80] dark:text-[#2DD4BF]" x-text="$store.prefs.pick(@js($headingAccentId), @js($headingAccentEn))">{{ $headingAccentId }}</span>
                </h1>

                <p
                    class="mt-4 max-w-2xl text-sm leading-relaxed text-[#5C6F73] dark:text-slate-300 sm:text-[15px]"
                    x-text="$store.prefs.pick(@js($introId), @js($introEn))"
                >{{ $introId }}</p>

                <p class="mt-4 font-mono text-[11px] text-[#7B9094] dark:text-slate-500">
                    <span x-text="$store.prefs.pick('Diperbarui terakhir:', 'Last updated:')">Diperbarui terakhir:</span>
                    {{ now()->format('d F Y') }} &bull; Yudindo Elektrik, Pedungan, Denpasar Selatan
                </p>
            </header>

            {{-- Numbered Policy Clauses (Cardless Editorial List) --}}
            <div class="divide-y divide-[#112428]/10 dark:divide-white/10">
                @foreach ($sections as $section)
                    <section class="grid grid-cols-1 gap-3 py-8 sm:grid-cols-12 sm:gap-8">
                        <div class="sm:col-span-4">
                            <span class="font-mono text-xs font-bold tracking-[0.16em] text-[#0E8A80] dark:text-[#2DD4BF]">{{ $section['num'] }}</span>
                            <h2
                                class="mt-1 font-heading text-base font-bold leading-snug text-[#112428] dark:text-[#F4F4F1] sm:text-lg"
                                x-text="$store.prefs.pick(@js($section['title_id']), @js($section['title_en']))"
                            >{{ $section['title_id'] }}</h2>
                        </div>
                        <div class="sm:col-span-8">
                            <p
                                class="text-sm leading-relaxed text-[#52696D] dark:text-slate-300 sm:text-[15px]"
                                x-text="$store.prefs.pick(@js($section['body_id']), @js($section['body_en']))"
                            >{{ $section['body_id'] }}</p>
                        </div>
                    </section>
                @endforeach
            </div>

            {{-- Bottom Help & Navigation Strip --}}
            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-[#112428]/12 pt-8 dark:border-white/12">
                <div class="text-xs text-[#5C6F73] dark:text-slate-400">
                    <p class="font-bold text-[#112428] dark:text-[#F4F4F1]" x-text="$store.prefs.pick('Ada pertanyaan tentang kebijakan ini?', 'Questions about this policy?')">Ada pertanyaan tentang kebijakan ini?</p>
                    <p class="mt-0.5">Jl. Pulau Belitung, Pedungan, Denpasar Selatan &bull; WhatsApp {{ $whatsappDisplay }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('shop.index') }}"
                        class="inline-flex items-center rounded-full border border-[#112428]/18 px-5 py-2.5 text-xs font-semibold text-[#112428] transition-colors hover:border-[#0E8A80] hover:text-[#0E8A80] dark:border-white/15 dark:text-[#F4F4F1] dark:hover:border-[#2DD4BF]"
                        x-text="$store.prefs.pick('Kembali ke Katalog', 'Back to Catalog')"
                    >Kembali ke Katalog</a>
                    <a
                        href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo Yudindo Elektrik, saya ingin bertanya mengenai kebijakan toko / garansi.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#112428] px-5 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#0E8A80] dark:bg-[#0E8A80] dark:hover:bg-[#14B8A6]"
                    >
                        <span x-text="$store.prefs.pick('Hubungi WhatsApp', 'Contact WhatsApp')">Hubungi WhatsApp</span>
                        <span aria-hidden="true">&nearr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
