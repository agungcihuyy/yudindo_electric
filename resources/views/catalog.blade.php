@extends('layouts.app')

@section('title', 'Katalog & Pencarian Produk — PT Yudindo Elektrik')

@section('content')
<section x-data="scrollReveal()" data-reveal-group class="w-full border-b border-[#e6e9ee] bg-white px-5 py-14 sm:px-8 lg:px-14 lg:py-16">
    {{-- Section Tag --}}
    <div data-reveal class="mb-6 flex items-center gap-4 text-[11px] font-extrabold uppercase tracking-[0.18em] text-[#5b6470]">
        <span class="text-[#0065c2]">02 / 06</span>
        <span class="h-0.5 w-8 bg-[#0065c2]"></span>
        <span>Katalog &amp; Pencarian Produk</span>
    </div>

    {{-- Main Header --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-8 border-b border-[#e6e9ee]">
        <div>
            <div data-reveal-mask class="pb-2">
                <h1 class="display-giant text-[#0c1b2e] uppercase leading-[0.88] tracking-[-0.03em]">
                    PRODUCT<br>CATALOG
                </h1>
            </div>
            <p data-reveal class="mt-5 max-w-xl text-[13px] leading-[1.9] text-[#5b6470] sm:text-[14px]">
                Pencarian interaktif untuk delapan lini produk kelistrikan bersertifikat SNI. Cek spesifikasi teknis, merek prinsipal, dan ketersediaan stok secara langsung.
            </p>
        </div>

        <a data-reveal href="https://wa.me/6281234567890?text=Halo%20Yudindo%20Elektrik%2C%20saya%20ingin%20meminta%20pricelist%20lengkap." target="_blank" rel="noopener noreferrer" class="inline-flex w-fit items-center justify-center gap-3 rounded-full bg-[#0065c2] px-7 py-3.5 text-[12px] font-bold text-white transition hover:bg-[#0049a0]">
            <span>Minta Pricelist</span>
            <span>→</span>
        </a>
    </div>

    {{-- ===== SEARCH & FILTER CONTROLS (INTERAKTIF) ===== --}}
    <div data-reveal class="mt-8 rounded-3xl border border-[#dfe4ea] bg-[#faf7f0] p-5 sm:p-7">
        <div class="grid gap-4 lg:grid-cols-12 items-center">
            {{-- Search Input with Glass / Clean Styling --}}
            <div class="lg:col-span-7 relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#202020]/40">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                </div>
                <input type="text"
                       id="product-search"
                       placeholder="Cari produk (misal: Kabel, MCB, ACB, LVMDP, Schneider, ABB, 001)..."
                       class="w-full rounded-full border border-[#e6e9ee] bg-white pl-11 pr-10 py-3 text-[13px] text-[#202020] focus:border-[#0065c2] focus:bg-white focus:outline-none transition font-sans">
                <button id="clear-search" class="hidden absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#202020]/40 hover:text-[#202020]">
                    ✕
                </button>
            </div>

            {{-- Category Filter Pills --}}
            <div class="lg:col-span-5 flex flex-wrap gap-2 text-[11px] font-bold uppercase tracking-wider">
                <button type="button" class="category-btn is-active rounded-full border border-[#0065c2] bg-[#0065c2] px-4 py-2 text-white transition" data-category="all">
                    Semua (8)
                </button>
                <button type="button" class="category-btn rounded-full px-4 py-2 border border-[#e6e9ee] bg-white text-[#202020] hover:border-[#0065c2] transition" data-category="kabel">
                    Kabel
                </button>
                <button type="button" class="category-btn rounded-full px-4 py-2 border border-[#e6e9ee] bg-white text-[#202020] hover:border-[#0065c2] transition" data-category="breaker">
                    Breakers
                </button>
                <button type="button" class="category-btn rounded-full px-4 py-2 border border-[#e6e9ee] bg-white text-[#202020] hover:border-[#0065c2] transition" data-category="panel">
                    Panel
                </button>
                <button type="button" class="category-btn rounded-full px-4 py-2 border border-[#e6e9ee] bg-white text-[#202020] hover:border-[#0065c2] transition" data-category="lighting">
                    Lighting
                </button>
            </div>
        </div>

        {{-- Live Counter Bar --}}
        <div class="mt-5 pt-4 border-t border-[#e6e9ee] flex items-center justify-between text-[11px] font-sans uppercase tracking-wider text-[#5b6470]">
            <span id="results-count">Menampilkan 8 dari 8 produk</span>
            <span class="text-[#0065c2] font-bold">100% Produk Original Berstandar SNI / IEC</span>
        </div>
    </div>

    {{-- ===== 8 PRODUCTS GRID (LIVE FILTERABLE) ===== --}}
    <div id="products-grid" class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @php
            $catalogItems = [
                [
                    'id' => '001',
                    'category' => 'kabel',
                    'category_label' => 'KABEL & WIRING',
                    'name' => 'KABEL LISTRIK NYM & NYY',
                    'brand' => 'Kabelindo • Supreme • Jembo',
                    'standard' => 'SNI 04-6629.4 / LMK',
                    'short_desc' => 'Kabel tembaga murni 99.9% berisolasi ganda PVC untuk instalasi daya gedung dan kabel tanah bertegangan 0.6/1 kV.',
                    'specs' => [
                        'Material Konduktor' => 'Tembaga Murni Cu-ETP1 99.9%',
                        'Insulasi' => 'Double PVC Kompon Tahan Panas 70°C',
                        'Tegangan Pengenal' => '300/500V (NYM) & 0.6/1kV (NYY)',
                        'Aplikasi Rekomendasi' => 'Distribusi Daya Gedung, Pabrik, Kabel Tray',
                    ],
                    'warranty' => 'Garansi Pabrik Resmi 1 Tahun',
                    'stock' => 'Ready Stock 50+ Drum',
                    'img' => 'https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'id' => '002',
                    'category' => 'breaker',
                    'category_label' => 'CIRCUIT BREAKER',
                    'name' => 'MINIATURE CIRCUIT BREAKER (MCB)',
                    'brand' => 'Schneider Electric Acti9 / ABB',
                    'standard' => 'IEC/EN 60898-1 / SNI',
                    'short_desc' => 'Pengaman hubung singkat dan arus beban berlebih berkecepatan respon trip milidetik untuk instalasi komersial dan residensial.',
                    'specs' => [
                        'Kapasitas Arus' => '1A s.d. 63A (1P, 2P, 3P, 4P)',
                        'Breaking Capacity' => '4.5 kA, 6 kA, hingga 10 kA',
                        'Kurva Trip' => 'Tipe B, C, dan D',
                        'Aplikasi Rekomendasi' => 'Panel Distribusi Sekunder, Sub-Panel Lantai',
                    ],
                    'warranty' => 'Garansi Resmi Prinsipal 18 Bulan',
                    'stock' => 'Ready Stock 2000+ Unit',
                    'img' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'id' => '003',
                    'category' => 'breaker',
                    'category_label' => 'CIRCUIT BREAKER',
                    'name' => 'MOULDED CASE BREAKER (MCCB)',
                    'brand' => 'ABB Formula / Schneider Compact NSX',
                    'standard' => 'IEC 60947-2 / SNI',
                    'short_desc' => 'Pemutus sirkuit kotak cetak kapasitas daya menengah untuk melindungi motor industri dan panel distribusi utama.',
                    'specs' => [
                        'Kapasitas Arus' => '16A hingga 1600A (3P / 4P)',
                        'Breaking Capacity' => '25 kA, 36 kA, 50 kA, hingga 70 kA',
                        'Trip Unit' => 'Termal-Magnetik & Elektronik (TMD/Ekip)',
                        'Aplikasi Rekomendasi' => 'Incomer Substation, Feeder Motor Pabrik',
                    ],
                    'warranty' => 'Garansi Resmi 24 Bulan',
                    'stock' => 'Ready Stock 150+ Unit',
                    'img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'id' => '004',
                    'category' => 'breaker',
                    'category_label' => 'CIRCUIT BREAKER',
                    'name' => 'AIR CIRCUIT BREAKER (ACB)',
                    'brand' => 'Schneider Masterpact NW/MTZ / ABB Emax',
                    'standard' => 'IEC 60947-2 / K3',
                    'short_desc' => 'Pemutus sirkuit udara daya besar berkecepatan tinggi dengan pengontrol digital mikroprosesor untuk gardu trafo utama.',
                    'specs' => [
                        'Kapasitas Arus' => '800A hingga 6300A',
                        'Breaking Capacity' => '50 kA hingga 150 kA pada 415V AC',
                        'Tipe Pemasangan' => 'Fixed atau Draw-out (Withdrawable)',
                        'Aplikasi Rekomendasi' => 'Gardu Trafo Induk, Gardu Distribusi 20kV-380V',
                    ],
                    'warranty' => 'Garansi Resmi 3 Tahun',
                    'stock' => 'Ready Stock 20+ Unit',
                    'img' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'id' => '005',
                    'category' => 'panel',
                    'category_label' => 'PANEL & OTOMASI',
                    'name' => 'PANEL DISTRIBUSI LVMDP CUSTOM',
                    'brand' => 'Fabrikasi Yudindo Workshop',
                    'standard' => 'PUIL 2020 / SPLN',
                    'short_desc' => 'Perakitan panel tegangan rendah kustom berbusbar tembaga elektro-tin 99.9% dan box pelat baja powder-coating IP55/65.',
                    'specs' => [
                        'Kapasitas Busbar' => '1000A s.d. 4000A Busbar Tembaga Murni',
                        'Enclosure' => 'Plat Baja SPCC 2.0mm Powder Coating RAL 7032',
                        'Fitur Monitoring' => 'Digital Power Metering (V, A, Hz, PF, kWh)',
                        'Aplikasi Rekomendasi' => 'Gedung Bertingkat, Pabrik Manufaktur, Rumah Sakit',
                    ],
                    'warranty' => 'Garansi Perakitan 12 Bulan',
                    'stock' => 'Kustom Perakitan 5-10 Hari',
                    'img' => 'https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'id' => '006',
                    'category' => 'panel',
                    'category_label' => 'PANEL & OTOMASI',
                    'name' => 'PANEL OTOMATIS ATS - AMF GENSET',
                    'brand' => 'Controller DeepSea / SmartGen',
                    'standard' => 'Standar Otomasi PLN',
                    'short_desc' => 'Sistem pemindah daya otomatis dari suplai PLN ke genset darurat dalam hitungan detik saat terjadi pemadaman listrik.',
                    'specs' => [
                        'Kapasitas Transfer' => '20 kVA s.d. 2000 kVA (Motorized Breaker)',
                        'Waktu Deteksi' => '0.5 - 3 Detik (Dapat Diprogram)',
                        'Sistem Proteksi' => 'Under/Over Voltage, Reverse Power, Phase Loss',
                        'Aplikasi Rekomendasi' => 'Data Center, Rumah Sakit, Pabrik, Bandara',
                    ],
                    'warranty' => 'Garansi Sistem 12 Bulan',
                    'stock' => 'Ready Stock 10+ Unit',
                    'img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'id' => '007',
                    'category' => 'lighting',
                    'category_label' => 'EFISIENSI DAYA',
                    'name' => 'PANEL KAPASITOR BANK (COS PHI)',
                    'brand' => 'Epcos TDK / Schneider VarPlus',
                    'standard' => 'IEC 61921',
                    'short_desc' => 'Panel pengoreksi faktor daya untuk mengeliminasi denda daya reaktif kVARh dari PLN dan meningkatkan efisiensi trafo.',
                    'specs' => [
                        'Kapasitas KVAR' => '50 kVAR s.d. 800 kVAR (Multi-Step Regulator)',
                        'Tipe Kapasitor' => 'Gas-Impregnated Tahan Ledakan',
                        'Reaktor Harmonik' => 'Detuned Reactor 7% atau 14% (Opsional)',
                        'Aplikasi Rekomendasi' => 'Pabrik Beban Induktif, Bengkel Las, Mall',
                    ],
                    'warranty' => 'Garansi Kapasitor 2 Tahun',
                    'stock' => 'Ready Stock & Kustom',
                    'img' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80',
                ],
                [
                    'id' => '008',
                    'category' => 'lighting',
                    'category_label' => 'LIGHTING',
                    'name' => 'LAMPU LED HIGH-BAY INDUSTRI',
                    'brand' => 'Philips CoreLine / Osram',
                    'standard' => 'IP65 IK08 SNI',
                    'short_desc' => 'Penerangan plafon tinggi pergudangan dan area perakitan dengan efisiensi energi 60% lebih hemat dibanding lampu konvensional.',
                    'specs' => [
                        'Daya Lampu' => '100W, 150W, dan 200W',
                        'Luminous Efficacy' => '140 Lumen/Watt',
                        'Color Temperature' => '4000K (Neutral) & 6500K (Cool Daylight)',
                        'Aplikasi Rekomendasi' => 'Gudang Logistik, Hanggar, Pabrik Kimia/Otomotif',
                    ],
                    'warranty' => 'Garansi Resmi 3 Tahun',
                    'stock' => 'Ready Stock 500+ Unit',
                    'img' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=600&q=80',
                ],
            ];
        @endphp

        @foreach ($catalogItems as $item)
            <div data-reveal style="--reveal-delay: {{ ($loop->index % 4) * 90 }}ms">
                <div class="product-card flex h-full flex-col justify-between overflow-hidden rounded-2xl border border-[#e6e9ee] bg-white transition duration-200 hover:border-[#0065c2]"
                 data-id="{{ $item['id'] }}"
                 data-category="{{ $item['category'] }}"
                 data-name="{{ strtolower($item['name']) }}"
                 data-brand="{{ strtolower($item['brand']) }}"
                 data-standard="{{ strtolower($item['standard']) }}"
                 data-json="{{ json_encode($item) }}">

                <div class="p-5">
                    {{-- Product Image --}}
                    <div class="relative -mx-5 -mt-5 mb-4 h-[210px] overflow-hidden bg-[#0c1b2e]">
                        <img src="{{ $item['img'] }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover transition duration-500 hover:scale-105">
                        <span class="absolute left-3 top-3 rounded-full border border-[#e6e9ee] bg-white px-3 py-1 text-[9px] font-extrabold uppercase tracking-[0.1em] text-[#0065c2]">
                            {{ $item['category_label'] }}
                        </span>
                    </div>

                    {{-- Code & Standard --}}
                    <div class="mt-4 flex items-center justify-between text-[11px] font-sans">
                        <span class="font-bold text-[#0065c2]">{{ $item['id'] }}</span>
                        <span class="text-[#202020]/50">{{ $item['standard'] }}</span>
                    </div>

                    {{-- Title & Brand --}}
                    <h3 class="mt-2 font-semibold text-[15px] sm:text-[16px] uppercase tracking-tight text-[#202020] leading-snug">
                        {{ $item['name'] }}
                    </h3>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#202020]/50 mt-1">
                        {{ $item['brand'] }}
                    </p>

                    <p class="mt-3 text-[12.5px] leading-[20px] text-[#202020]/75">
                        {{ $item['short_desc'] }}
                    </p>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-5 flex items-center justify-between gap-2 border-t border-[#e6e9ee] px-5 pb-5 pt-4">
                    <button type="button" class="view-spec-btn text-[11px] font-sans font-bold uppercase tracking-wider text-[#202020] hover:text-[#0065c2] underline transition">
                        SPESIFIKASI →
                    </button>

                    <a href="https://wa.me/6281234567890?text=Halo%20Yudindo%20Elektrik%2C%20saya%20tertarik%20dengan%20produk%20{{ urlencode($item['id'] . ' - ' . $item['name']) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 rounded-full bg-[#0065c2] px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-white transition hover:bg-[#0049a0]">
                        <span>RFQ</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
            </div>
        @endforeach
    </div>

    {{-- Empty State (Jika Pencarian Tidak Menemukan Hasil) --}}
    <div id="no-results" class="mt-12 hidden rounded-3xl border border-[#e6e9ee] bg-white p-12 text-center">
        <span class="text-4xl block mb-3">🔍</span>
        <h3 class="font-semibold text-[20px] uppercase tracking-tight text-[#202020]">Produk Tidak Ditemukan</h3>
        <p class="mt-2 text-[14px] text-[#202020]/60 max-w-md mx-auto">
            Tidak ada produk yang cocok dengan kata kunci pencarian Anda. Coba kata kunci lain atau hubungi tim sales kami.
        </p>
        <button id="reset-filter-btn" class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#0065c2] px-6 py-2.5 text-[11px] font-bold uppercase tracking-wider text-white transition hover:bg-[#0049a0]">
            Reset Pencarian
        </button>
    </div>
</section>

{{-- ===== INTERACTIVE TECHNICAL SPECIFICATION MODAL ===== --}}
<div id="spec-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-[#0c1b2e]/60 p-4 transition-all duration-300 sm:p-6">
    <div data-lenis-prevent class="relative max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-3xl border border-[#e6e9ee] bg-white p-6 sm:p-8">
        {{-- Close button --}}
        <button id="close-modal-btn" class="absolute top-5 right-5 flex h-8 w-8 items-center justify-center rounded-full border border-[#0c1b2e]/20 text-[#202020] hover:bg-[#0c1b2e] hover:text-white transition">
            ✕
        </button>

        {{-- Modal Content --}}
        <div id="modal-content">
            {{-- Injected dynamically by JS --}}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var searchInput = document.getElementById('product-search');
        var clearBtn = document.getElementById('clear-search');
        var categoryBtns = document.querySelectorAll('.category-btn');
        var cards = document.querySelectorAll('.product-card');
        var countDisplay = document.getElementById('results-count');
        var noResults = document.getElementById('no-results');
        var resetBtn = document.getElementById('reset-filter-btn');

        var currentCategory = 'all';
        var currentQuery = '';

        function filterProducts() {
            var visibleCount = 0;

            cards.forEach(function (card) {
                var category = card.dataset.category;
                var name = card.dataset.name;
                var brand = card.dataset.brand;
                var id = card.dataset.id;
                var standard = card.dataset.standard;

                var matchesCat = (currentCategory === 'all' || category === currentCategory);
                var matchesQuery = (currentQuery === '' ||
                    name.indexOf(currentQuery) !== -1 ||
                    brand.indexOf(currentQuery) !== -1 ||
                    id.indexOf(currentQuery) !== -1 ||
                    standard.indexOf(currentQuery) !== -1);

                var wrapper = card.closest('[data-reveal]');

                if (matchesCat && matchesQuery) {
                    card.classList.remove('hidden');
                    wrapper?.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                    wrapper?.classList.add('hidden');
                }
            });

            if (countDisplay) {
                countDisplay.textContent = 'Menampilkan ' + visibleCount + ' dari ' + cards.length + ' produk';
            }

            if (noResults) {
                noResults.classList.toggle('hidden', visibleCount > 0);
            }
        }

        // Search Input Event
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                currentQuery = searchInput.value.trim().toLowerCase();
                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', currentQuery === '');
                }
                filterProducts();
            });
        }

        // Clear Search Event
        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                currentQuery = '';
                clearBtn.classList.add('hidden');
                filterProducts();
                searchInput.focus();
            });
        }

        // Category Buttons Event
        categoryBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                categoryBtns.forEach(function (b) {
                    b.classList.remove('is-active', 'bg-[#0065c2]', 'text-white');
                    b.classList.add('bg-white', 'text-[#202020]');
                });
                btn.classList.add('is-active', 'bg-[#0065c2]', 'text-white');
                btn.classList.remove('bg-white', 'text-[#202020]');

                currentCategory = btn.dataset.category;
                filterProducts();
            });
        });

        // Reset Filter Event
        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                if (searchInput) { searchInput.value = ''; }
                currentQuery = '';
                currentCategory = 'all';
                categoryBtns.forEach(function (b, idx) {
                    b.classList.toggle('bg-[#0065c2]', idx === 0);
                    b.classList.toggle('text-white', idx === 0);
                    b.classList.toggle('bg-white', idx !== 0);
                    b.classList.toggle('text-[#202020]', idx !== 0);
                });
                filterProducts();
            });
        }

        // Modal Logic
        var modal = document.getElementById('spec-modal');
        var modalContent = document.getElementById('modal-content');
        var closeModalBtn = document.getElementById('close-modal-btn');

        function openModal(data) {
            var specsHtml = '';
            for (var key in data.specs) {
                specsHtml += '<div class="flex items-center justify-between border-b border-[#e6e9ee] py-2.5">' +
                    '<span class="text-[#202020]/50">' + key + '</span>' +
                    '<span class="font-bold text-[#202020] text-right">' + data.specs[key] + '</span>' +
                    '</div>';
            }

            modalContent.innerHTML =
                '<div class="flex items-center gap-3 font-sans text-[11px] text-[#0065c2] font-bold mb-2">' +
                '<span>KODE ' + data.id + '</span> • <span>' + data.standard + '</span>' +
                '</div>' +
                '<h2 class="display-sub text-[24px] sm:text-[30px] font-semibold text-[#202020] uppercase tracking-tight">' + data.name + '</h2>' +
                '<p class="text-[12px] font-sans font-bold uppercase tracking-wider text-[#202020]/60 mt-1">' + data.brand + '</p>' +
                '<p class="mt-4 text-[13.5px] leading-[24px] text-[#202020]/80">' + data.short_desc + '</p>' +

                '<div class="mt-6 border-t border-[#0c1b2e]/15 pt-4">' +
                '<h4 class="font-sans text-[11px] font-bold uppercase tracking-[2px] text-[#202020] mb-3">DATA SHEET SPESIFIKASI</h4>' +
                '<div class="space-y-1 font-sans text-[11.5px] uppercase">' + specsHtml + '</div>' +
                '</div>' +

                '<div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-[#0c1b2e]/15 pt-4">' +
                '<span class="text-[11px] font-sans text-[#0065c2] font-bold">✓ ' + data.warranty + '</span>' +
                '<a href="https://wa.me/6281234567890?text=Halo%20PT%20Yudindo%20Elektrik%2C%20saya%20ingin%20meminta%20penawaran%20harga%20resmi%20untuk%20' + encodeURIComponent(data.id + ' ' + data.name) + '" target="_blank" class="inline-flex items-center gap-2 rounded-full bg-[#0065c2] px-6 py-3 text-[11px] font-bold uppercase tracking-wider text-white transition hover:bg-[#0049a0]">' +
                '<span>PESAN LEWAT WHATSAPP</span> <span>→</span>' +
                '</a>' +
                '</div>';

            modal.classList.remove('hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        document.querySelectorAll('.view-spec-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var card = btn.closest('.product-card');
                if (card && card.dataset.json) {
                    try {
                        var data = JSON.parse(card.dataset.json);
                        openModal(data);
                    } catch (e) {
                        console.error('Error parsing product JSON', e);
                    }
                }
            });
        });

        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', closeModal);
        }
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) { closeModal(); }
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    })();
</script>
@endpush
