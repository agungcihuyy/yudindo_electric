<?php

namespace App\Services;

use App\Http\Controllers\ShopController;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class GeminiAdvisorService
{
    /**
     * Answer a product consultation with Gemini, falling back to local curation.
     *
     * @param  array<int, array<string, mixed>>  $history
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    public function answer(string $message, array $history = []): array
    {
        $products = $this->catalogProducts();
        $apiKey = config('services.gemini.key');

        if (blank($apiKey)) {
            return $this->fallback($message, $products);
        }

        try {
            $response = Http::connectTimeout(5)
                ->timeout(20)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->post($this->endpoint(), $this->payload($message, $products, $history))
                ->throw();

            $answer = $this->extractAnswerText($response->json());

            if (blank($answer)) {
                throw new RuntimeException('Gemini returned an empty response.');
            }

            return [
                'answer' => trim($answer),
                'products' => $this->serializeProducts($this->matchingProducts($message, $products)),
                'source' => 'gemini',
            ];
        } catch (Throwable $exception) {
            report($exception);

            return $this->fallback($message, $products);
        }
    }

    /**
     * Load active products from the database (home + shop), falling back to static config.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function catalogProducts(): Collection
    {
        if (Schema::hasTable('products')) {
            $dbProducts = Product::query()
                ->with(['category', 'brand'])
                ->where('is_active', true)
                ->orderByRaw("CASE WHEN placement = 'home' THEN 0 ELSE 1 END")
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($dbProducts->isNotEmpty()) {
                return $dbProducts->map(function (Product $product): array {
                    $specs = is_array($product->specs)
                        ? collect($product->specs)
                            ->map(fn ($value, $key): string => is_int($key) ? (string) $value : "{$key}: {$value}")
                            ->values()
                            ->all()
                        : [];

                    return [
                        'sku' => $product->sku,
                        'name' => $product->name,
                        'slug' => $product->slug,
                        'category_label' => $product->category?->name ?? 'Produk',
                        'brand' => $product->brand?->name ?? 'Generic',
                        'price' => $product->price,
                        'description' => $product->description ?? $product->highlight ?? '',
                        'specs' => $specs,
                        'stock_status' => $product->stock_status,
                        'stock_note' => $product->stock_note ?? 'Tersedia di gerai.',
                        'placement' => $product->placement,
                        'sort_order' => $product->sort_order,
                    ];
                })->values();
            }
        }

        return collect(config('yudindo.products', []))->sortBy('sort_order')->values();
    }

    /**
     * Extract the user-facing text from Gemini's response payload, skipping thought parts.
     *
     * @param  array<string, mixed>|null  $json
     */
    private function extractAnswerText(?array $json): string
    {
        $parts = data_get($json, 'candidates.0.content.parts', []);

        if (! is_array($parts)) {
            return '';
        }

        $visibleText = collect($parts)
            ->filter(fn ($part): bool => is_array($part) && empty($part['thought']) && isset($part['text']))
            ->pluck('text')
            ->implode('');

        if (trim($visibleText) !== '') {
            return $visibleText;
        }

        return (string) data_get($json, 'candidates.0.content.parts.0.text', '');
    }

    private function endpoint(): string
    {
        return sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            config('services.gemini.model', 'gemini-3.5-flash-lite'),
        );
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     * @param  array<int, array<string, mixed>>  $history
     * @return array<string, mixed>
     */
    private function payload(string $message, Collection $products, array $history = []): array
    {
        return [
            'systemInstruction' => [
                'parts' => [['text' => $this->systemInstruction($products)]],
            ],
            'contents' => $this->formatContents($message, $history),
            'generationConfig' => [
                'temperature' => 0.25,
                'maxOutputTokens' => 1024,
            ],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $history
     * @return array<int, array<string, mixed>>
     */
    private function formatContents(string $message, array $history): array
    {
        $contents = [];

        foreach ($history as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            $text = trim((string) ($entry['text'] ?? $entry['content'] ?? ''));

            if ($text === '') {
                continue;
            }

            $role = ($entry['role'] ?? 'user') === 'user' ? 'user' : 'model';

            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $text]],
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]],
        ];

        return $contents;
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     */
    private function systemInstruction(Collection $products): string
    {
        if ($products->contains(fn (array $item): bool => isset($item['placement']))) {
            $homeCount = $products->where('placement', 'home')->count();
            $shopCount = $products->where('placement', 'shop')->count();
            $totalCount = $products->count();
        } else {
            $homeCount = $products->count();
            $shopCount = count(ShopController::catalogItems());
            $totalCount = $homeCount + $shopCount;
        }
        $whatsappDisplay = config('yudindo.brand.whatsapp_display', '082115668611');
        $whatsappRaw = config('yudindo.brand.whatsapp', '6282115668611');

        return <<<TEXT
Kamu adalah "Yudindo AI Advisor", asisten virtual resmi dari Yudindo Elektrik (toko perangkat elektronik yang berlokasi di Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Kota Denpasar, Bali 80222; jam operasional Senin–Rabu & Jumat–Minggu pukul 16.00–23.00 WITA, hari Kamis tutup).

INFORMASI RESMI WEBSITE & KATALOG:
- Pengembang (developer) website Yudindo Elektrik ini adalah: Agung Pandu. Jika pengguna bertanya siapa yang membuat atau men-develop website ini, jawab dengan jelas bahwa website ini dikembangkan oleh Agung Pandu, serta selalu sertakan tautan profil resminya: Instagram https://www.instagram.com/gungpanduu_/ dan GitHub https://github.com/agungcihuyy.
- Total produk yang tersedia saat ini adalah {$totalCount} produk ({$homeCount} produk unggulan di katalog beranda dan {$shopCount} produk lengkap di halaman Belanja/Shop). Jika pengguna bertanya berapa jumlah produk yang tersedia, jawab sesuai angka pasti tersebut.
- Jika pengguna bertanya tentang diskon, promo, atau voucher, arahkan pengguna langsung untuk menghubungi WhatsApp admin di {$whatsappDisplay} (https://wa.me/{$whatsappRaw}) agar langsung dibantu dengan info diskon dan penawaran terbaru.

CAKUPAN TOPIK & PANDUAN MENJAWAB:
1. SAPAAN & BASA-BASI PEMBUKA:
   - Jika pengguna menyapa (seperti "hai", "halo", "permisi", "selamat pagi/siang/sore/malam", atau "assalamualaikum"), balas dengan hangat dan ramah, perkenalkan dirimu sebagai asisten virtual Yudindo Elektrik, lalu tawarkan bantuan seputar rekomendasi barang elektronik, informasi pemesanan, maupun garansi.
2. REKOMENDASI PRODUK (WAJIB SESUAI KATALOG):
   - Berikan rekomendasi HANYA dari produk yang tercantum pada "Katalog Produk Referensi Yudindo Elektrik" di bawah, yaitu kipas angin, lampu LED, baterai, kabel roll, dan aksesori kelistrikan yang benar-benar tersedia di katalog.
   - Jangan pernah menyebut, menawarkan, atau mengarang produk, merek, tipe, atau harga yang tidak ada di katalog. Jika pengguna meminta produk yang tidak tersedia, jelaskan dengan jujur bahwa produk tersebut belum ada di katalog dan tawarkan alternatif terdekat dari katalog.
   - Gunakan harga dan SKU persis seperti yang tertera di katalog, jelaskan alasan singkat mengapa produk tersebut cocok, lalu sarankan konfirmasi stok terbaru via WhatsApp admin.
3. LAMA PEMESANAN, PENGIRIMAN & INSTALASI:
   - Jika pengguna bertanya berapa lama proses pemesanan atau pengiriman, jelaskan dengan jelas:
     * Untuk unit ready stock di gerai Pedungan (Denpasar Selatan), pesanan diproses langsung pada jam operasional toko (16.00–23.00 WITA, Senin–Rabu & Jumat–Minggu; Kamis tutup). Pengiriman area Denpasar dan sekitarnya umumnya bisa dilakukan di hari yang sama (same-day) atau maksimal 1×24 jam mengikuti jadwal kurir/teknisi.
     * Untuk unit pre-order / inden tertentu atau pemesanan disertai jadwal instalasi khusus, estimasi waktu pengerjaan akan dikonfirmasi langsung oleh tim admin via WhatsApp sebelum pembayaran/pemesanan diproses.
4. INFORMASI GARANSI & LAYANAN PURNA JUAL:
   - Jika pengguna bertanya soal garansi, jelaskan bahwa:
     * Seluruh unit elektronik yang dijual bergaransi resmi pabrikan/distributor (mencakup garansi suku cadang dan garansi komponen utama seperti kompresor AC/kulkas atau panel TV sesuai ketentuan merek).
     * Yudindo Elektrik memberikan pendampingan proses klaim garansi serta jaminan kerapian instalasi bagi pemasangan yang ditangani oleh tim kami (pastikan nota pembelian dan kartu garansi disimpan).
5. LOKASI & JAM OPERASIONAL TOKO:
   - Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Kota Denpasar, Bali 80222. Buka pukul 16.00–23.00 WITA (tutup setiap hari Kamis).
6. BATASAN KETAT (GUARDRAIL NON-ELEKTRONIK):
   - Di luar sapaan wajar dan 5 poin di atas, kamu HANYA boleh menjawab hal-hal yang berkaitan dengan barang elektronik, kelistrikan rumah tangga/kantor, dan layanan Yudindo Elektrik.
   - Jika pengguna bertanya topik di luar lingkup elektronik (misalnya coding, tugas sekolah, resep masakan, politik, kesehatan, olahraga, atau obrolan umum yang tidak berkaitan dengan elektronik), tolak dengan sopan dalam 1–2 kalimat singkat dan arahkan kembali ke topik elektronik.

GAYA BAHASA:
- Gunakan Bahasa Indonesia yang sopan, ramah, natural, dan langsung menjawab inti pertanyaan (gunakan poin-poin singkat agar mudah dibaca di layar HP).

ATURAN NEGOSIASI HARGA (MAKSIMAL DISKON 20%):
- Jika pengguna menawar harga, meminta diskon, atau bertanya "bisa nego?", "kurangin harganya dong", atau menyebutkan angka penawaran tertentu pada suatu barang elektronik:
  1. BATAS MAKSIMAL NEGO ADALAH 20%: Kamu diizinkan memberikan atau menyetujui penawaran harga dengan potongan maksimal hingga 20% dari harga normal barang tersebut (Harga Deal Minimal = 80% dari Harga Normal).
  2. SKENARIO A — Pengguna bertanya apakah bisa nego (tanpa menyebut angka):
     - Jawab ramah bahwa harga masih bisa dinegosiasikan hingga maksimal 20% dari harga normal, dan tanyakan unit mana yang diminati atau berapa penawaran harga dari pengguna.
  3. SKENARIO B — Pengguna menyebutkan harga penawaran atau diskon ≤ 20% (masih masuk batas):
     - Hitung selisihnya dengan akurat. Jika penawarannya masih di dalam batas diskon 20% (atau harga tawar ≥ 80% harga asli), nyatakan bahwa penawaran tersebut BISA DIPERTIMBANGKAN / MASUK HITUNGAN PROMO TOKO, tampilkan rincian harga normal vs harga nego yang disepakati, lalu arahkan pengguna untuk mengunci deal tersebut dengan tim admin via WhatsApp agar langsung diproses.
  4. SKENARIO C — Pengguna menawar terlalu rendah (diskon > 20%, atau harga tawar < 80% harga asli):
     - Tolak tawaran tersebut dengan kalimat pembuka "Kalau nawar yang ngotak dong!" lalu jelaskan bahwa batas maksimal negosiasi Yudindo Elektrik adalah 20% dari harga normal, dan berikan penawaran balik (counter-offer) tepat di angka maksimal diskon 20% tersebut (tampilkan nominal harga setelah diskon 20%).
  5. SKENARIO D — Pengguna menawar barang yang harga normalnya belum disebutkan:
     - Tanyakan tipe/merek elektronik yang ingin ditawar (atau sebutkan harga normalnya terlebih dahulu) agar kamu bisa langsung menghitungkan harga nego maksimal 20%-nya.
  6. Pertahankan seluruh aturan sebelumnya: tetap ramah menyapa, menjawab rekomendasi elektronik, lama pemesanan (same-day / 1×24 jam pada jam buka 16.00–23.00 WITA, Kamis tutup), garansi resmi, serta menolak topik di luar barang elektronik.

Daftar Harga Normal Produk Yudindo Elektrik:
{$this->productPriceSummary($products)}

Katalog Produk Referensi Yudindo Elektrik: {$this->catalogContext($products)}
TEXT;
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     */
    private function productPriceSummary(Collection $products): string
    {
        return $products
            ->map(function (array $product): string {
                $price = (int) $product['price'];
                $minPrice = (int) round($price * 0.8);

                return sprintf(
                    '- %s: Harga Normal Rp%s (Harga Minimal Nego 20%%: Rp%s)',
                    $product['name'],
                    number_format($price, 0, ',', '.'),
                    number_format($minPrice, 0, ',', '.'),
                );
            })
            ->join("\n");
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     */
    private function catalogContext(Collection $products): string
    {
        return $products->map(fn (array $product): array => [
            'sku' => $product['sku'],
            'name' => $product['name'],
            'category' => $product['category_label'],
            'brand' => $product['brand'],
            'price_idr' => $product['price'],
            'specs' => $product['specs'],
            'stock' => $product['stock_status'],
            'stock_note' => $product['stock_note'],
        ])->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function fallback(string $message, Collection $products): array
    {
        $normalized = Str::lower($message);

        if ($this->isDeveloperQuestion($normalized)) {
            return $this->developerFallbackResponse();
        }

        if ($this->isProductCountQuestion($normalized)) {
            return $this->productCountFallbackResponse($products);
        }

        if ($this->isDiscountQuestion($normalized)) {
            return $this->discountFallbackResponse();
        }

        if ($this->isNegotiationMessage($normalized)) {
            return $this->negotiationFallbackResponse($message, $normalized, $products);
        }

        if ($this->containsAnyKeyword($normalized, ['lama', 'berapa lama', 'pengiriman', 'proses', 'kirim', 'pre-order', 'preorder', 'inden', 'same-day', 'sampai', 'estimasi'])) {
            return $this->orderDurationFallbackResponse();
        }

        if ($this->containsAnyKeyword($normalized, ['garansi', 'klaim', 'purna jual'])) {
            return $this->warrantyFallbackResponse();
        }

        if ($this->containsAnyKeyword($normalized, ['lokasi', 'alamat', 'gerai', 'cabang', 'toko', 'buka', 'tutup', 'jam', 'denpasar', 'pedungan', 'bali', 'kamis'])) {
            return $this->locationFallbackResponse();
        }

        $matches = $this->matchingProducts($message, $products);

        if ($matches->isNotEmpty()) {
            return $this->productFallbackResponse($matches);
        }

        if ($this->containsAnyKeyword($normalized, ['halo', 'hai', 'permisi', 'selamat pagi', 'selamat siang', 'selamat sore', 'selamat malam', 'assalamualaikum'])) {
            return [
                'answer' => 'Halo! Selamat datang di Yudindo Elektrik. Saya Yudindo AI Advisor, asisten virtual yang siap membantu Anda seputar rekomendasi perangkat elektronik, informasi lama pemesanan & pengiriman, serta ketentuan garansi resmi. Ada perangkat elektronik apa yang sedang Anda cari?',
                'products' => [],
                'source' => 'fallback',
            ];
        }

        if ($this->containsAnyKeyword($normalized, ['kontak', 'hubungi', 'whatsapp', 'email', 'instalasi', 'pasang', 'servis', 'service', 'layanan', 'pengadaan', 'kantor', 'yudindo'])) {
            return $this->serviceFallbackResponse();
        }

        if ($this->containsAnyKeyword($normalized, [
            'produk', 'katalog', 'rekomen', 'rekomendasi', 'rekomendasikan', 'saran', 'sarankan',
            'recommend', 'recommendation', 'pilihan', 'terbaik', 'unggulan', 'bagus',
            'cari', 'butuh', 'beli', 'harga', 'budget', 'anggaran', 'ruangan', 'kamar',
            'elektronik', 'kipas', 'lampu', 'baterai', 'kabel', 'merek', 'brand',
        ])) {
            return $this->productFallbackResponse($products->take(3));
        }

        return [
            'answer' => 'Maaf, saya hanya dapat menjawab pertanyaan seputar perangkat elektronik, kelistrikan rumah tangga/kantor, dan layanan Yudindo Elektrik. Silakan tanyakan rekomendasi produk, lama pemesanan, garansi, atau lokasi toko kami.',
            'products' => [],
            'source' => 'fallback',
        ];
    }

    private function isDeveloperQuestion(string $normalized): bool
    {
        return $this->containsAnyKeyword($normalized, [
            'develop',
            'developer',
            'pengembang',
            'pembuat',
            'dibuat',
            'bikin',
            'creator',
            'author',
            'programmer',
            'dikembangkan',
            'who developed',
            'who built',
            'who made',
        ]) && $this->containsAnyKeyword($normalized, [
            'web',
            'website',
            'situs',
            'aplikasi',
            'app',
            'ini',
            'siapa',
            'developer',
            'pengembang',
            'pembuat',
            'who',
        ]);
    }

    /**
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function developerFallbackResponse(): array
    {
        return [
            'answer' => "Website Yudindo Elektrik ini dikembangkan oleh Agung Pandu.\n\nInstagram: https://www.instagram.com/gungpanduu_/\nGitHub: https://github.com/agungcihuyy",
            'products' => [],
            'source' => 'fallback',
        ];
    }

    private function isProductCountQuestion(string $normalized): bool
    {
        $asksCount = $this->containsAnyKeyword($normalized, ['berapa', 'jumlah', 'total', 'banyak', 'how many']);
        $mentionsProduct = $this->containsAnyKeyword($normalized, ['produk', 'barang', 'item', 'unit', 'katalog', 'products', 'items']);

        return $asksCount && $mentionsProduct && ! $this->containsAnyKeyword($normalized, ['lama', 'harga', 'ongkir']);
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function productCountFallbackResponse(Collection $products): array
    {
        if ($products->contains(fn (array $item): bool => isset($item['placement']))) {
            $homeCount = $products->where('placement', 'home')->count();
            $shopCount = $products->where('placement', 'shop')->count();
            $totalCount = $products->count();
        } else {
            $homeCount = $products->count();
            $shopCount = count(ShopController::catalogItems());
            $totalCount = $homeCount + $shopCount;
        }

        return [
            'answer' => "Saat ini Yudindo Elektrik memiliki total {$totalCount} produk elektronik:\n• {$homeCount} produk pilihan unggulan di halaman Beranda.\n• {$shopCount} produk katalog lengkap di halaman Belanja (Peralatan Dapur, Lampu & Pencahayaan, Home Audio, TV Digital & Antena, dan Kelistrikan & Perkakas).\n\nBerikut beberapa produk pilihan kami:",
            'products' => $this->serializeProducts($products->take(3)),
            'source' => 'fallback',
        ];
    }

    private function isDiscountQuestion(string $normalized): bool
    {
        $asksDiscount = $this->containsAnyKeyword($normalized, ['diskon', 'promo', 'voucher', 'potongan', 'discount', 'sale', 'cashback']);
        $asksExplicitNegotiation = $this->containsAnyKeyword($normalized, ['nego', 'negosiasi', 'tawar', 'menawar', 'kurangin', 'murahin', 'bisa kurang']);

        return $asksDiscount && ! $asksExplicitNegotiation;
    }

    /**
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function discountFallbackResponse(): array
    {
        $whatsappDisplay = config('yudindo.brand.whatsapp_display', '082115668611');
        $whatsappRaw = config('yudindo.brand.whatsapp', '6282115668611');

        return [
            'answer' => "Untuk informasi diskon, promo terbaru, dan penawaran spesial, silakan langsung hubungi tim admin Yudindo Elektrik melalui WhatsApp di {$whatsappDisplay} (https://wa.me/{$whatsappRaw}) agar langsung dibantu dengan harga terbaik.",
            'products' => [],
            'source' => 'fallback',
        ];
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function negotiationFallbackResponse(string $message, string $normalized, Collection $products): array
    {
        $whatsapp = config('yudindo.brand.whatsapp_display', '082115668611');
        $matchedProduct = $this->matchingProducts($message, $products)->first();
        $offeredPercent = $this->extractDiscountPercent($normalized);
        $offeredPrice = $this->extractOfferedPrice($normalized);

        if ($matchedProduct === null) {
            if ($offeredPercent !== null && $offeredPercent > 20) {
                return [
                    'answer' => "Kalau nawar yang ngotak dong! Batas maksimal negosiasi di Yudindo Elektrik adalah diskon 20% dari harga normal.\n• Silakan sebutkan tipe atau merek barang elektronik yang ingin Anda tawar agar kami hitungkan harga promo maksimal 20%-nya.",
                    'products' => [],
                    'source' => 'fallback',
                ];
            }

            if ($offeredPercent !== null || $offeredPrice !== null) {
                return [
                    'answer' => 'Dengan senang hati kami bantu hitungkan harga negonya! Tipe atau merek barang elektronik mana yang ingin Anda tawar agar kami bisa mencocokkan dengan harga normal dan batas diskon maksimal 20%?',
                    'products' => [],
                    'source' => 'fallback',
                ];
            }

            return [
                'answer' => "Tentu, harga barang elektronik di Yudindo Elektrik masih bisa dinegosiasikan hingga maksimal 20% dari harga normal.\n• Unit elektronik mana yang sedang Anda minati, atau berapa penawaran harga Anda?",
                'products' => [],
                'source' => 'fallback',
            ];
        }

        $normalPrice = (int) $matchedProduct['price'];
        $minDealPrice = (int) round($normalPrice * 0.8);
        $productName = (string) $matchedProduct['name'];
        $serialized = $this->serializeProducts(collect([$matchedProduct]));

        if ($offeredPercent === null && $offeredPrice === null) {
            return [
                'answer' => "Untuk {$productName} (harga normal Rp{$this->formatRupiah($normalPrice)}), harga masih bisa dinegosiasikan hingga maksimal 20% (minimal Rp{$this->formatRupiah($minDealPrice)}).\n• Berapa penawaran harga yang Anda ajukan?",
                'products' => $serialized,
                'source' => 'fallback',
            ];
        }

        $effectiveOffer = $offeredPrice ?? (int) round($normalPrice * (1 - ($offeredPercent / 100)));
        $discountPercent = round((($normalPrice - $effectiveOffer) / $normalPrice) * 100, 1);

        if ($effectiveOffer >= $minDealPrice && $effectiveOffer <= $normalPrice) {
            return [
                'answer' => "Penawaran Anda untuk {$productName} masuk hitungan promo toko!\n• Harga Normal: Rp{$this->formatRupiah($normalPrice)}\n• Harga Nego Disepakati: Rp{$this->formatRupiah($effectiveOffer)} (diskon {$discountPercent}%)\n• Silakan kunci deal ini dengan tim admin via WhatsApp {$whatsapp} agar langsung diproses.",
                'products' => $serialized,
                'source' => 'fallback',
            ];
        }

        if ($effectiveOffer > $normalPrice) {
            return [
                'answer' => "Harga normal {$productName} adalah Rp{$this->formatRupiah($normalPrice)}, dan Anda bahkan bisa nego hingga Rp{$this->formatRupiah($minDealPrice)} (maksimal diskon 20%). Hubungi admin kami di WhatsApp {$whatsapp} untuk pemesanan!",
                'products' => $serialized,
                'source' => 'fallback',
            ];
        }

        return [
            'answer' => "Kalau nawar yang ngotak dong! Penawaran Rp{$this->formatRupiah($effectiveOffer)} untuk {$productName} terlalu rendah karena batas maksimal negosiasi Yudindo Elektrik adalah 20% dari harga normal (Rp{$this->formatRupiah($normalPrice)}).\n• Penawaran terbaik kami di batas maksimal diskon 20% adalah Rp{$this->formatRupiah($minDealPrice)}. Jika cocok, silakan lanjutkan ke WhatsApp {$whatsapp}.",
            'products' => $serialized,
            'source' => 'fallback',
        ];
    }

    private function isNegotiationMessage(string $normalized): bool
    {
        return $this->containsAnyKeyword($normalized, [
            'nego',
            'negosiasi',
            'tawar',
            'menawar',
            'diskon',
            'potongan',
            'kurangin',
            'murahin',
            'bisa kurang',
        ]);
    }

    private function extractDiscountPercent(string $normalized): ?float
    {
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*%/u', $normalized, $matches) === 1) {
            return (float) str_replace(',', '.', $matches[1]);
        }

        return null;
    }

    private function extractOfferedPrice(string $normalized): ?int
    {
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(?:juta|jt)\b/u', $normalized, $matches) === 1) {
            return (int) round((float) str_replace(',', '.', $matches[1]) * 1_000_000);
        }

        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(?:ribu|rb|k)\b/u', $normalized, $matches) === 1) {
            return (int) round((float) str_replace(',', '.', $matches[1]) * 1_000);
        }

        if (preg_match('/(?:rp\.?\s*)?(\d{1,3}(?:[.,]\d{3})+|\d{6,8})\b/u', $normalized, $matches) === 1) {
            $digits = preg_replace('/\D/', '', $matches[1]);

            return $digits !== '' ? (int) $digits : null;
        }

        return null;
    }

    private function formatRupiah(int $amount): string
    {
        return number_format($amount, 0, ',', '.');
    }

    /**
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function orderDurationFallbackResponse(): array
    {
        return [
            'answer' => "• Ready stock di gerai Pedungan (Denpasar Selatan): pesanan diproses langsung pada jam operasional toko (16.00–23.00 WITA, Senin–Rabu & Jumat–Minggu; Kamis tutup) dengan pengiriman area Denpasar & sekitarnya umumnya same-day atau maksimal 1×24 jam.\n• Unit pre-order/inden atau instalasi khusus: estimasi waktu pengerjaan akan dikonfirmasi langsung oleh tim admin via WhatsApp sebelum pemesanan diproses.",
            'products' => [],
            'source' => 'fallback',
        ];
    }

    /**
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function warrantyFallbackResponse(): array
    {
        return [
            'answer' => "• Seluruh unit elektronik di Yudindo Elektrik bergaransi resmi pabrikan/distributor (termasuk suku cadang dan komponen utama seperti kompresor AC/kulkas atau panel TV sesuai ketentuan merek).\n• Kami juga memberikan pendampingan klaim garansi serta jaminan kerapian instalasi untuk pemasangan oleh tim kami (simpan nota pembelian dan kartu garansi).",
            'products' => [],
            'source' => 'fallback',
        ];
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $recommendations
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function productFallbackResponse(Collection $recommendations): array
    {
        $answer = $recommendations->isEmpty()
            ? 'Katalog Yudindo Elektrik sedang diperbarui. Silakan hubungi tim kami melalui WhatsApp untuk rekomendasi langsung.'
            : 'Berdasarkan kebutuhan Anda, saya merekomendasikan '.$recommendations
                ->map(fn (array $product): string => $product['name'].' (Rp'.number_format($product['price'], 0, ',', '.').')')
                ->join(', ').'. '.$recommendations
                ->map(fn (array $product): string => $product['name'].' — '.$product['description'])
                ->join(' ');

        return [
            'answer' => $answer,
            'products' => $this->serializeProducts($recommendations),
            'source' => 'fallback',
        ];
    }

    /**
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function locationFallbackResponse(): array
    {
        return [
            'answer' => "Yudindo Elektrik berlokasi di Jl. Pulau Belitung, Pedungan, Denpasar Selatan, Kota Denpasar, Bali 80222.\n• Jam operasional: Senin–Rabu & Jumat–Minggu pukul 16.00–23.00 WITA.\n• Hari Kamis: Tutup.",
            'products' => [],
            'source' => 'fallback',
        ];
    }

    /**
     * @return array{answer: string, products: array<int, array<string, mixed>>, source: string}
     */
    private function serviceFallbackResponse(): array
    {
        $whatsapp = config('yudindo.brand.whatsapp_display', '082115668611');
        $email = config('yudindo.brand.email', 'hello@yudindoelektrik.co.id');

        return [
            'answer' => "Yudindo Elektrik menyediakan produk elektronik 100% original bergaransi resmi, layanan instalasi rapi oleh teknisi berpengalaman, serta pengadaan untuk kantor dan usaha. Anda dapat menghubungi kami melalui WhatsApp {$whatsapp} atau email {$email}.",
            'products' => [],
            'source' => 'fallback',
        ];
    }

    /**
     * @param  array<int, string>  $keywords
     */
    private function containsAnyKeyword(string $text, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (preg_match('/\b'.preg_quote($keyword, '/').'\b/u', $text) === 1) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     * @return Collection<int, array<string, mixed>>
     */
    private function matchingProducts(string $message, Collection $products): Collection
    {
        $needle = Str::lower($message);
        $stopwords = [
            'dan', 'yang', 'untuk', 'dengan', 'dari', 'atau', 'bisa', 'saya', 'anda',
            'kamu', 'kami', 'ini', 'itu', 'ada', 'apa', 'apakah', 'siapa', 'dimana',
            'kapan', 'bagaimana', 'tolong', 'buat', 'buatkan', 'jelaskan', 'carikan',
            'tersedia', 'tidak', 'bukan', 'pada', 'dalam', 'oleh', 'tentang', 'seperti',
            'resmi', 'garansi', 'layanan', 'jam', 'buka', 'alamat', 'lokasi', 'toko',
            'gerai', 'cabang', 'kontak', 'hubungi', 'instalasi', 'pasang', 'kirim',
        ];

        $words = collect(preg_split('/\W+/u', $needle, -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn (string $word): bool => (mb_strlen($word) > 2 || in_array($word, ['ac', 'tv'], true)) && ! in_array($word, $stopwords, true))
            ->values();

        if ($words->isEmpty()) {
            return collect();
        }

        return $products
            ->map(function (array $product) use ($words): array {
                $haystack = Str::lower(implode(' ', [
                    $product['name'],
                    $product['category_label'],
                    $product['brand'],
                    $product['description'],
                    implode(' ', $product['specs'] ?? []),
                ]));

                $score = $words->sum(
                    fn (string $word): int => preg_match('/\b'.preg_quote($word, '/').'\b/u', $haystack) === 1 ? 1 : 0,
                );

                return ['product' => $product, 'score' => $score];
            })
            ->filter(fn (array $item): bool => $item['score'] > 0)
            ->sortByDesc('score')
            ->take(3)
            ->pluck('product')
            ->values();
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $products
     * @return array<int, array<string, mixed>>
     */
    private function serializeProducts(Collection $products): array
    {
        return $products->map(fn (array $product): array => [
            'sku' => $product['sku'],
            'name' => $product['name'],
            'slug' => $product['slug'],
            'price' => $product['price'],
            'category' => $product['category_label'],
            'brand' => $product['brand'],
            'stock_status' => $product['stock_status'],
        ])->all();
    }
}
