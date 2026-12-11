<?php

namespace App\Http\Controllers;

use App\Services\ProductReviewStore;
use Illuminate\Contracts\View\View;

class ShopController extends Controller
{
    public function __construct(public ProductReviewStore $reviewStore) {}

    /**
     * Display the Yudindo Elektrik shopping catalog page.
     */
    public function index(): View
    {
        $products = array_map(function (array $product): array {
            return $this->enrichProductForCard($product);
        }, self::catalogItems());

        return view('pages.shop', [
            'products' => $products,
            'recommendations' => $this->homepageRecommendations($products),
            'categories' => $this->categories(),
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
            'productReviews' => $this->reviewStore->approved(),
        ]);
    }

    /**
     * Build the recommendation list starting with the curated homepage products
     * (using optimized WebP thumbnails to avoid decoding multi-megapixel originals)
     * plus top-rated shop items so every carousel page (2/3/4 cols) is evenly filled.
     *
     * @param  array<int, array<string, mixed>>  $shopProducts
     * @return array<int, array<string, mixed>>
     */
    private function homepageRecommendations(array $shopProducts = []): array
    {
        $homeItems = collect(config('yudindo.products', []))
            ->sortBy('sort_order')
            ->values()
            ->map(function (array $product, int $index): array {
                $rawImage = (string) ($product['image'] ?? '');
                $fallbackImage = preg_match('#^https?://#i', $rawImage) === 1 ? $rawImage : asset($rawImage);
                $cardImage = $fallbackImage;
                $cardSrcset = null;

                if (preg_match('#^https?://#i', $rawImage) !== 1 && $rawImage !== '') {
                    $directory = pathinfo($rawImage, PATHINFO_DIRNAME);
                    $basename = pathinfo($rawImage, PATHINFO_FILENAME);
                    $variants = [];

                    foreach ([480, 960] as $width) {
                        $relative = $directory.'/optimized/'.$basename.'-'.$width.'.webp';

                        if (is_file(public_path($relative))) {
                            $variants[$width] = asset($relative);
                        }
                    }

                    if ($variants !== []) {
                        $cardImage = $variants[480] ?? reset($variants);
                        $cardSrcset = collect($variants)
                            ->map(fn (string $url, int $width): string => $url.' '.$width.'w')
                            ->implode(', ');
                    }
                }

                $specsMap = [];
                foreach ((array) ($product['specs'] ?? []) as $specIndex => $spec) {
                    $specText = (string) $spec;
                    if (str_contains($specText, ':')) {
                        [$label, $value] = array_map('trim', explode(':', $specText, 2));
                        $specsMap[$label] = $value;
                    } else {
                        $specsMap['Keunggulan '.($specIndex + 1)] = $specText;
                    }
                }

                return [
                    'id' => 1001 + $index,
                    'sku' => $product['sku'] ?? ('HOME-'.($index + 1)),
                    'name' => $product['name'] ?? '',
                    'slug' => $product['slug'] ?? '',
                    'brand' => $product['brand'] ?? 'Yudindo',
                    'category' => $product['category'] ?? 'pendingin',
                    'category_label' => strtoupper((string) ($product['category_label'] ?? 'PRODUK')),
                    'price' => (int) ($product['price'] ?? 0),
                    'original_price' => isset($product['original_price']) ? (int) $product['original_price'] : null,
                    'discount_label' => $product['discount_label'] ?? '',
                    'service_badge' => $product['service_badge'] ?? 'Garansi Resmi',
                    'rating' => 5.0,
                    'reviews_count' => 0,
                    'variants' => array_values((array) ($product['variants'] ?? [])),
                    'default_variant_index' => (int) ($product['default_variant_index'] ?? 0),
                    'highlight' => $product['highlight'] ?? ($product['description'] ?? ''),
                    'description' => $product['description'] ?? '',
                    'specs' => $specsMap,
                    'warranty' => 'Garansi Resmi Pabrikan & Layanan Yudindo Elektrik',
                    'badge' => $product['tag'] ?? 'READY STOK',
                    'ready_pedungan' => true,
                    'negotiable' => false,
                    'popularity' => 100 - $index,
                    'is_new' => true,
                    'image' => $fallbackImage,
                    'card_image' => $cardImage,
                    'card_srcset' => $cardSrcset,
                    'tags' => array_values(array_filter([
                        $product['highlight'] ?? null,
                        $product['category_label'] ?? null,
                        $product['tag'] ?? null,
                    ])),
                ];
            })
            ->all();

        $extraItems = collect($shopProducts)
            ->sortByDesc('popularity')
            ->take(6)
            ->map(function (array $product): array {
                $product['card_image'] = $product['image'] ?? '';
                $product['card_srcset'] = null;

                return $product;
            })
            ->values()
            ->all();

        return array_merge($homeItems, $extraItems);
    }

    /**
     * Enrich catalog products with discount, service badge, and interactive variant pricing.
     *
     * @param  array<string, mixed>  $product
     * @return array<string, mixed>
     */
    private function enrichProductForCard(array $product): array
    {
        $tags = array_values(array_filter([
            $product['wattage'] ?? null,
            $product['category_label'] ?? null,
        ]));

        $product['tags'] = array_slice($tags, 0, 3);

        $basePrice = (int) ($product['price'] ?? 0);
        $discountPercent = ! empty($product['negotiable']) ? 15 : 10;
        $baseOriginalPrice = (int) (ceil(($basePrice / (1 - ($discountPercent / 100))) / 10000) * 10000);

        $product['discount_percent'] = $discountPercent;
        $product['discount_label'] = "HEMAT {$discountPercent}%";
        $product['original_price'] = $baseOriginalPrice;

        $serviceBadges = [
            'ac-inverter' => 'Gratis Pasang',
            'smart-tv' => 'Siap Kirim',
            'kulkas-pendingin' => 'Garansi Resmi',
            'mesin-cuci' => 'Gratis Pasang',
            'air-purifier-kipas' => 'Siap Kirim',
            'home-audio' => 'Garansi Resmi',
            'aksesoris-listrik' => 'Siap Kirim',
        ];
        $product['service_badge'] = $serviceBadges[$product['category'] ?? ''] ?? 'Garansi Resmi';

        $variantPresets = [
            'ac-inverter' => [
                ['label' => '0.5 PK', 'multiplier' => 0.82],
                ['label' => '1 PK', 'multiplier' => 1.0],
                ['label' => '1.5 PK', 'multiplier' => 1.24],
            ],
            'smart-tv' => [
                ['label' => '43"', 'multiplier' => 0.78],
                ['label' => '55"', 'multiplier' => 1.0],
                ['label' => '65"', 'multiplier' => 1.32],
            ],
            'kulkas-pendingin' => [
                ['label' => '180L', 'multiplier' => 0.85],
                ['label' => '220L', 'multiplier' => 1.0],
                ['label' => '260L', 'multiplier' => 1.18],
            ],
            'mesin-cuci' => [
                ['label' => '8 kg', 'multiplier' => 0.92],
                ['label' => '9 kg', 'multiplier' => 1.0],
                ['label' => '10.5 kg', 'multiplier' => 1.16],
            ],
            'air-purifier-kipas' => [
                ['label' => 'Standard', 'multiplier' => 1.0],
                ['label' => 'Pro Filter', 'multiplier' => 1.18],
            ],
            'home-audio' => [
                ['label' => '2.1ch', 'multiplier' => 1.0],
                ['label' => '3.1ch', 'multiplier' => 1.25],
            ],
            'aksesoris-listrik' => [
                ['label' => '1 Unit', 'multiplier' => 1.0],
                ['label' => 'Paket 2x', 'multiplier' => 1.9],
            ],
        ];

        $presets = $variantPresets[$product['category'] ?? ''] ?? [
            ['label' => 'Standard', 'multiplier' => 1.0],
        ];

        $defaultIndex = 0;
        $variants = [];

        foreach ($presets as $idx => $preset) {
            if ($preset['multiplier'] === 1.0) {
                $defaultIndex = $idx;
                $variantPrice = $basePrice;
            } else {
                $variantPrice = (int) (round(($basePrice * $preset['multiplier']) / 10000) * 10000);
            }

            $variantOriginal = (int) (ceil(($variantPrice / (1 - ($discountPercent / 100))) / 10000) * 10000);

            $variants[] = [
                'label' => $preset['label'],
                'price' => $variantPrice,
                'original_price' => $variantOriginal,
            ];
        }

        $product['rating'] = 5.0;
        $product['reviews_count'] = 0;
        $product['variants'] = $variants;
        $product['default_variant_index'] = $defaultIndex;

        return $product;
    }

    /**
     * @return array<int, array{slug: string, label: string}>
     */
    private function categories(): array
    {
        return [
            ['slug' => 'all', 'label' => 'Semua Produk'],
            ['slug' => 'ac-inverter', 'label' => 'AC Inverter'],
            ['slug' => 'smart-tv', 'label' => 'Smart TV 4K'],
            ['slug' => 'kulkas-pendingin', 'label' => 'Kulkas & Pendingin'],
            ['slug' => 'mesin-cuci', 'label' => 'Mesin Cuci'],
            ['slug' => 'air-purifier-kipas', 'label' => 'Air Purifier & Kipas'],
            ['slug' => 'home-audio', 'label' => 'Home Audio'],
            ['slug' => 'aksesoris-listrik', 'label' => 'Aksesoris Listrik'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function catalogItems(): array
    {
        return (new self(app(ProductReviewStore::class)))->catalogProducts();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function catalogProducts(): array
    {
        return [
            [
                'id' => 1,
                'sku' => 'YUD-AC-001',
                'name' => 'Daikin Inverter 1 PK FTKQ25UVM4',
                'brand' => 'Daikin',
                'category' => 'ac-inverter',
                'category_label' => 'AC INVERTER',
                'wattage' => '380 WATT',
                'price' => 5499000,
                'highlight' => 'Hemat listrik low watt untuk kamar tidur hingga 16 m².',
                'description' => 'AC split inverter 1 PK dengan kontrol suhu presisi, mode senyap, dan lapisan pelindung anti-korosi.',
                'specs' => [
                    'Kapasitas Pendinginan' => '1 PK (9.000 BTU/h)',
                    'Konsumsi Daya' => '380 – 920 Watt',
                    'Refrigeran' => 'R32 Ramah Lingkungan',
                    'Rekomendasi Ruang' => '12 – 16 m²',
                ],
                'warranty' => 'Garansi Resmi 3 Tahun Kompresor & 1 Tahun Sparepart',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 98,
                'rating' => 4.9,
                'reviews_count' => 128,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 2,
                'sku' => 'YUD-AC-002',
                'name' => 'Panasonic Nanoe-X Inverter 1.5 PK',
                'brand' => 'Panasonic',
                'category' => 'ac-inverter',
                'category_label' => 'AC INVERTER',
                'wattage' => '540 WATT',
                'price' => 6899000,
                'highlight' => 'Dilengkapi pemurni udara Nanoe-X 24 jam & mode ECO.',
                'description' => 'Pendingin ruangan 1.5 PK bertenaga efisien untuk ruang keluarga atau kamar utama hingga 24 m².',
                'specs' => [
                    'Kapasitas Pendinginan' => '1.5 PK (12.000 BTU/h)',
                    'Konsumsi Daya' => '540 – 1.150 Watt',
                    'Fitur Udara' => 'Nanoe-X Anti-Bakteri & Bau',
                    'Rekomendasi Ruang' => '18 – 24 m²',
                ],
                'warranty' => 'Garansi Resmi 3 Tahun Kompresor & 1 Tahun Jasa',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 91,
                'rating' => 4.8,
                'reviews_count' => 84,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 3,
                'sku' => 'YUD-TV-001',
                'name' => 'Samsung 55" Crystal UHD 4K Smart TV',
                'brand' => 'Samsung',
                'category' => 'smart-tv',
                'category_label' => 'SMART TV 4K',
                'wattage' => '135 WATT',
                'price' => 8499000,
                'highlight' => 'Prosesor Crystal 4K dengan AirSlim design & Tizen OS.',
                'description' => 'Smart TV 55 inci beresolusi 4K UHD dengan warna tajam, HDR10+, dan konektivitas HDMI eARC.',
                'specs' => [
                    'Ukuran Layar' => '55 Inch 4K UHD (3840 × 2160)',
                    'Konsumsi Daya' => '135 Watt (Max)',
                    'Sistem Operasi' => 'Tizen Smart TV',
                    'Port' => '3× HDMI, 2× USB, Wi-Fi 5, Bluetooth',
                ],
                'warranty' => 'Garansi Resmi Samsung Indonesia 2 Tahun Panel & Sparepart',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 95,
                'rating' => 4.9,
                'reviews_count' => 156,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 4,
                'sku' => 'YUD-TV-002',
                'name' => 'LG 55" OLED evo C4 4K Smart TV',
                'brand' => 'LG',
                'category' => 'smart-tv',
                'category_label' => 'SMART TV 4K',
                'wattage' => '155 WATT',
                'price' => 18999000,
                'highlight' => 'Panel OLED self-lit 120Hz dengan Dolby Vision & Atmos.',
                'description' => 'Televisi flagship OLED evo untuk pengalaman sinema rumah dan gaming konsol generasi terbaru.',
                'specs' => [
                    'Ukuran Layar' => '55 Inch OLED 4K 120Hz',
                    'Konsumsi Daya' => '155 Watt (Typical)',
                    'Audio & HDR' => 'Dolby Vision IQ & Dolby Atmos',
                    'Port' => '4× HDMI 2.1, eARC, Wi-Fi 6',
                ],
                'warranty' => 'Garansi Resmi LG Indonesia 2 Tahun',
                'badge' => 'GARANSI RESMI',
                'ready_pedungan' => false,
                'negotiable' => true,
                'popularity' => 88,
                'rating' => 5.0,
                'reviews_count' => 42,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1509281373149-e957c6296406?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 5,
                'sku' => 'YUD-KLK-001',
                'name' => 'LG Kulkas 2 Pintu Smart Inverter 260L',
                'brand' => 'LG',
                'category' => 'kulkas-pendingin',
                'category_label' => 'KULKAS & PENDINGIN',
                'wattage' => '85 WATT',
                'price' => 5299000,
                'highlight' => 'Door Cooling+ menjaga kesegaran merata & hemat daya.',
                'description' => 'Kulkas dua pintu berkapasitas 260 liter dengan kompresor Smart Inverter senyap dan rak tempered glass.',
                'specs' => [
                    'Kapasitas Total' => '260 Liter Nett',
                    'Konsumsi Daya' => '85 Watt',
                    'Teknologi' => 'Smart Inverter & Multi Air Flow',
                    'Dimensi' => '555 × 1635 × 637 mm',
                ],
                'warranty' => 'Garansi Resmi 10 Tahun Kompresor & 1 Tahun Sparepart',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 92,
                'rating' => 4.8,
                'reviews_count' => 112,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1584568694244-14fbdf83bd30?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 6,
                'sku' => 'YUD-KLK-002',
                'name' => 'Sharp Side-by-Side 472L Plasmacluster',
                'brand' => 'Sharp',
                'category' => 'kulkas-pendingin',
                'category_label' => 'KULKAS & PENDINGIN',
                'wattage' => '110 WATT',
                'price' => 9650000,
                'highlight' => 'Kapasitas lega dengan ion Plasmacluster anti-bau.',
                'description' => 'Kulkas side-by-side elegan untuk dapur modern dengan panel kontrol sentuh digital dan pendinginan cepat.',
                'specs' => [
                    'Kapasitas Total' => '472 Liter',
                    'Konsumsi Daya' => '110 Watt',
                    'Fitur Unggulan' => 'Plasmacluster Ion & J-Tech Inverter',
                    'Finishing' => 'Tempered Glass Matte Dark',
                ],
                'warranty' => 'Garansi Resmi 10 Tahun Kompresor',
                'badge' => 'GARANSI RESMI',
                'ready_pedungan' => false,
                'negotiable' => true,
                'popularity' => 84,
                'rating' => 4.9,
                'reviews_count' => 37,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1571175443880-49e1d25b2bc5?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 7,
                'sku' => 'YUD-MC-001',
                'name' => 'Panasonic Mesin Cuci Top Loading 8 kg',
                'brand' => 'Panasonic',
                'category' => 'mesin-cuci',
                'category_label' => 'MESIN CUCI',
                'wattage' => '360 WATT',
                'price' => 4299000,
                'highlight' => 'Motor TD Inverter senyap dengan 12 program pencucian.',
                'description' => 'Mesin cuci bukaan atas 8 kg dengan ActiveFoam System untuk mengangkat noda membandel lebih cepat.',
                'specs' => [
                    'Kapasitas Cuci' => '8 kg',
                    'Konsumsi Daya' => '360 Watt (Cuci)',
                    'Teknologi' => 'TD Inverter & ActiveFoam',
                    'Tutup' => 'Soft-Closing Tempered Glass',
                ],
                'warranty' => 'Garansi Resmi 12 Tahun Motor & 1 Tahun Sparepart',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 89,
                'rating' => 4.8,
                'reviews_count' => 95,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1626806787461-102c1bfaaea1?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 8,
                'sku' => 'YUD-MC-002',
                'name' => 'Samsung EcoBubble Front Loading 9 kg',
                'brand' => 'Samsung',
                'category' => 'mesin-cuci',
                'category_label' => 'MESIN CUCI',
                'wattage' => '450 WATT',
                'price' => 6499000,
                'highlight' => 'Hygiene Steam 99.9% bebas bakteri & Digital Inverter.',
                'description' => 'Mesin cuci front loading 9 kg dengan AI Control yang mempelajari kebiasaan cuci untuk efisiensi air dan listrik.',
                'specs' => [
                    'Kapasitas Cuci' => '9 kg',
                    'Konsumsi Daya' => '450 Watt (Normal Wash)',
                    'Kecepatan Putar' => '1.400 RPM',
                    'Fitur' => 'EcoBubble & Hygiene Steam',
                ],
                'warranty' => 'Garansi Resmi 20 Tahun Motor Digital Inverter',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 93,
                'rating' => 4.9,
                'reviews_count' => 119,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 9,
                'sku' => 'YUD-AIR-001',
                'name' => 'Philips Air Purifier Series 1000i HEPA-13',
                'brand' => 'Philips',
                'category' => 'air-purifier-kipas',
                'category_label' => 'AIR PURIFIER & KIPAS',
                'wattage' => '27 WATT',
                'price' => 2899000,
                'highlight' => 'Menyaring 99.97% partikel halus PM2.5 & alergen hingga 63 m².',
                'description' => 'Pemurni udara pintar dengan sensor kualitas udara real-time AeraSense dan mode tidur ultra-senyap.',
                'specs' => [
                    'Jangkauan Ruang' => 'Hingga 63 m² (CADR 300 m³/jam)',
                    'Konsumsi Daya' => '27 Watt',
                    'Filter' => 'NanoProtect HEPA-13 & Karbon Aktif',
                    'Tingkat Bising' => '15 dB (Mode Tidur)',
                ],
                'warranty' => 'Garansi Resmi Philips 2 Tahun',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 87,
                'rating' => 4.8,
                'reviews_count' => 64,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1585771724684-38269d6639fd?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 10,
                'sku' => 'YUD-AIR-002',
                'name' => 'Kipas Angin Stand 3D Sirkulasi DC',
                'brand' => 'Yudindo Select',
                'category' => 'air-purifier-kipas',
                'category_label' => 'AIR PURIFIER & KIPAS',
                'wattage' => '24 WATT',
                'price' => 899000,
                'highlight' => 'Motor DC hemat daya dengan osilasi 3D vertikal & horizontal.',
                'description' => 'Kipas angin berdiri minimalis dengan remote control, 12 tingkat kecepatan, dan hembusan lembut merata.',
                'specs' => [
                    'Diameter Baling' => '16 Inch (40 cm)',
                    'Konsumsi Daya' => '24 Watt Motor DC',
                    'Osilasi' => '3D Horizontal 90° & Vertikal 80°',
                    'Kontrol' => 'Panel Sentuh & Remote IR',
                ],
                'warranty' => 'Garansi Resmi 2 Tahun Motor',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 94,
                'rating' => 4.9,
                'reviews_count' => 210,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 11,
                'sku' => 'YUD-AUD-001',
                'name' => 'Sony Soundbar 2.1ch HT-S350 + Subwoofer',
                'brand' => 'Sony',
                'category' => 'home-audio',
                'category_label' => 'HOME AUDIO',
                'wattage' => '320 WATT',
                'price' => 3299000,
                'highlight' => 'Subwoofer nirkabel bertenaga untuk suara TV lebih sinematik.',
                'description' => 'Sistem soundbar 2.1 kanal dengan teknologi S-Force PRO Front Surround dan koneksi mudah via HDMI ARC atau Bluetooth.',
                'specs' => [
                    'Total Output' => '320W S-Master Digital Amp',
                    'Subwoofer' => 'Wireless 16 cm Bass Reflex',
                    'Konektivitas' => 'HDMI ARC, Optical, Bluetooth 5.0',
                    'Mode Suara' => 'Cinema, Music, Game, News',
                ],
                'warranty' => 'Garansi Resmi Sony Indonesia 1 Tahun',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 86,
                'rating' => 4.8,
                'reviews_count' => 53,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 12,
                'sku' => 'YUD-ELC-001',
                'name' => 'Schneider Stop Kontak & Surge Protector 6-Way',
                'brand' => 'Schneider Electric',
                'category' => 'aksesoris-listrik',
                'category_label' => 'AKSESORIS LISTRIK',
                'wattage' => '2500 WATT',
                'price' => 349000,
                'highlight' => 'Pelindung lonjakan arus bersertifikat SNI untuk TV & PC.',
                'description' => 'Stop kontak 6 lubang dengan saklar indikator individu, child shutter safety, dan kabel tembaga murni 2 meter.',
                'specs' => [
                    'Kapasitas Maksimal' => '2.500 Watt / 10A 250V',
                    'Proteksi' => 'Surge Protection + Child Shutter',
                    'Panjang Kabel' => '2 Meter Tembaga Murni',
                    'Standar' => 'SNI & IEC Certified',
                ],
                'warranty' => 'Garansi Resmi Schneider 2 Tahun',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 90,
                'rating' => 4.9,
                'reviews_count' => 174,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 13,
                'sku' => 'YUD-AC-003',
                'name' => 'LG DualCool Eco Inverter 0.5 PK',
                'brand' => 'LG',
                'category' => 'ac-inverter',
                'category_label' => 'AC INVERTER',
                'wattage' => '215 WATT',
                'price' => 4199000,
                'highlight' => 'Watt Control 4 pilihan daya mulai 215W, ideal untuk kamar kos & studio.',
                'description' => 'AC 0.5 PK dengan kompresor Dual Inverter hemat energi, pendinginan cepat, dan auto cleaning.',
                'specs' => [
                    'Kapasitas Pendinginan' => '0.5 PK (5.000 BTU/h)',
                    'Konsumsi Daya' => '215 – 495 Watt',
                    'Refrigeran' => 'R32 Ramah Lingkungan',
                    'Rekomendasi Ruang' => '8 – 12 m²',
                ],
                'warranty' => 'Garansi Resmi LG 10 Tahun Kompresor',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 94,
                'rating' => 4.9,
                'reviews_count' => 142,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 14,
                'sku' => 'YUD-TV-003',
                'name' => 'TCL 43" QLED 4K Google TV C655',
                'brand' => 'TCL',
                'category' => 'smart-tv',
                'category_label' => 'SMART TV 4K',
                'wattage' => '110 WATT',
                'price' => 4999000,
                'highlight' => 'Layar QLED warna cerah dengan Google TV & Dolby Atmos.',
                'description' => 'Smart TV 43 inci berpanel QLED 4K dengan prosesor AiPQ Pro dan kontrol suara hands-free.',
                'specs' => [
                    'Ukuran Layar' => '43 Inch QLED 4K UHD',
                    'Konsumsi Daya' => '110 Watt',
                    'Sistem Operasi' => 'Google TV (Android 12)',
                    'Port' => '3× HDMI 2.1, USB 3.0, Wi-Fi Dual Band',
                ],
                'warranty' => 'Garansi Resmi TCL 3 Tahun Panel',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 89,
                'rating' => 4.8,
                'reviews_count' => 76,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 15,
                'sku' => 'YUD-KLK-003',
                'name' => 'Aqua Showcase Pendingin Minuman 180L',
                'brand' => 'Aqua',
                'category' => 'kulkas-pendingin',
                'category_label' => 'KULKAS & PENDINGIN',
                'wattage' => '165 WATT',
                'price' => 3699000,
                'highlight' => 'Kaca anti-embun Low-E untuk usaha minuman, kafe, & pantry.',
                'description' => 'Showcase cooler 180 liter dengan pencahayaan LED interior terang, rak kuat adjustable, dan pendinginan cepat.',
                'specs' => [
                    'Kapasitas Total' => '180 Liter',
                    'Konsumsi Daya' => '165 Watt',
                    'Jumlah Rak' => '4 Rak Kawat Kuat',
                    'Fitur Kaca' => 'Double Layer Anti-Fog',
                ],
                'warranty' => 'Garansi Resmi Aqua 5 Tahun Kompresor',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 85,
                'rating' => 4.8,
                'reviews_count' => 49,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1584568694244-14fbdf83bd30?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 16,
                'sku' => 'YUD-MC-003',
                'name' => 'Sharp Mesin Cuci 2 Tabung 9 kg ES-T95CR',
                'brand' => 'Sharp',
                'category' => 'mesin-cuci',
                'category_label' => 'MESIN CUCI',
                'wattage' => '255 WATT',
                'price' => 2149000,
                'highlight' => 'Super Aquamagic filter air & bodi plastik anti-karat.',
                'description' => 'Mesin cuci twin tub 9 kg tangguh dengan pulsator besar dan konsumsi listrik rendah untuk pemakaian harian.',
                'specs' => [
                    'Kapasitas Cuci' => '9 kg',
                    'Konsumsi Daya' => '255 Watt (Cuci) / 105 Watt (Peras)',
                    'Filter' => 'Super Aquamagic Anti-Karat',
                    'Garansi Motor' => '5 Tahun Resmi',
                ],
                'warranty' => 'Garansi Resmi Sharp 5 Tahun Motor',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 91,
                'rating' => 4.9,
                'reviews_count' => 163,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1626806787461-102c1bfaaea1?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 17,
                'sku' => 'YUD-AUD-002',
                'name' => 'JBL PartyBox Encore Essential Bluetooth',
                'brand' => 'JBL',
                'category' => 'home-audio',
                'category_label' => 'HOME AUDIO',
                'wattage' => '100 WATT',
                'price' => 4299000,
                'highlight' => 'Bass bertenaga 100W dengan lampu dinamis & tahan cipratan IPX4.',
                'description' => 'Speaker portabel bertenaga untuk acara keluarga, ruang santai, atau kafe dengan baterai tahan hingga 6 jam.',
                'specs' => [
                    'Output Daya' => '100W RMS JBL Original Pro Sound',
                    'Baterai' => 'Hingga 6 Jam Pemutaran',
                    'Ketahanan' => 'IPX4 Splashproof',
                    'Input' => 'Bluetooth 5.1, USB, Aux-In, Mic Input',
                ],
                'warranty' => 'Garansi Resmi IMS Indonesia 1 Tahun',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 88,
                'rating' => 4.9,
                'reviews_count' => 67,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 18,
                'sku' => 'YUD-ELC-002',
                'name' => 'Matsuyama Stabilizer AVR 1000VA Digital',
                'brand' => 'Matsuyama',
                'category' => 'aksesoris-listrik',
                'category_label' => 'AKSESORIS LISTRIK',
                'wattage' => '1000 VA',
                'price' => 1150000,
                'highlight' => 'Menjaga tegangan listrik stabil untuk kulkas, TV, & komputer.',
                'description' => 'Automatic Voltage Regulator dengan layar digital voltase, proteksi over-voltage, dan servo motor presisi.',
                'specs' => [
                    'Kapasitas' => '1000 VA / ~800 Watt',
                    'Rentang Input' => '140V – 240V AC',
                    'Output' => '220V ± 2% Presisi Servo',
                    'Proteksi' => 'Auto Cut-Off & MCB Breaker',
                ],
                'warranty' => 'Garansi Resmi Matsuyama 5 Tahun',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 83,
                'rating' => 4.8,
                'reviews_count' => 58,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 19,
                'sku' => 'YUD-AC-004',
                'name' => 'Gree Inverter F1S 1 PK Fast Cooling',
                'brand' => 'Gree',
                'category' => 'ac-inverter',
                'category_label' => 'AC INVERTER',
                'wattage' => '350 WATT',
                'price' => 4899000,
                'highlight' => 'Teknologi G-Boost Inverter dingin cepat dalam 2 menit & hemat daya.',
                'description' => 'AC Inverter 1 PK dengan lapisan Golden Fin anti-karat pada evaporator dan kondensor.',
                'specs' => [
                    'Kapasitas Pendinginan' => '1 PK (9.000 BTU/h)',
                    'Konsumsi Daya' => '350 – 880 Watt',
                    'Refrigeran' => 'R32 Ramah Lingkungan',
                    'Garansi' => '10 Tahun Kompresor',
                ],
                'warranty' => 'Garansi Resmi Gree 10 Tahun Kompresor & 5 Tahun Sparepart',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 92,
                'rating' => 4.9,
                'reviews_count' => 104,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1631545806609-2b9f3a3b1451?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 20,
                'sku' => 'YUD-TV-004',
                'name' => 'Sony Bravia 50" 4K HDR Google TV X75K',
                'brand' => 'Sony',
                'category' => 'smart-tv',
                'category_label' => 'SMART TV 4K',
                'wattage' => '125 WATT',
                'price' => 7999000,
                'highlight' => 'Prosesor 4K X1 dengan X-Protection PRO tahan debu & petir.',
                'description' => 'Smart TV 50 inci dengan kualitas gambar natural khas Sony Bravia dan dukungan Google Assistant.',
                'specs' => [
                    'Ukuran Layar' => '50 Inch 4K HDR',
                    'Konsumsi Daya' => '125 Watt',
                    'Sistem Operasi' => 'Google TV',
                    'Port' => '4× HDMI, 2× USB, Bluetooth 5.0',
                ],
                'warranty' => 'Garansi Resmi Sony Indonesia 1 Tahun',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 90,
                'rating' => 4.9,
                'reviews_count' => 88,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1509281373149-e957c6296406?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 21,
                'sku' => 'YUD-KLK-004',
                'name' => 'Samsung Kulkas 2 Pintu Digital Inverter 300L',
                'brand' => 'Samsung',
                'category' => 'kulkas-pendingin',
                'category_label' => 'KULKAS & PENDINGIN',
                'wattage' => '95 WATT',
                'price' => 6199000,
                'highlight' => 'SpaceMax interior lebih lega & Optimal Fresh+ menjaga kesegaran.',
                'description' => 'Kulkas 2 pintu berdesain flat modern dengan kompartemen daging/ikan tanpa beku berlebih.',
                'specs' => [
                    'Kapasitas Total' => '300 Liter',
                    'Konsumsi Daya' => '95 Watt Digital Inverter',
                    'Fitur' => 'Optimal Fresh+ & Deodorizer',
                    'Garansi Kompresor' => '20 Tahun Resmi',
                ],
                'warranty' => 'Garansi Resmi Samsung 20 Tahun Kompresor',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 91,
                'rating' => 4.9,
                'reviews_count' => 97,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1571175443880-49e1d25b2bc5?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 22,
                'sku' => 'YUD-MC-004',
                'name' => 'LG Front Loading AI DD 8.5 kg Steam',
                'brand' => 'LG',
                'category' => 'mesin-cuci',
                'category_label' => 'MESIN CUCI',
                'wattage' => '420 WATT',
                'price' => 6799000,
                'highlight' => 'Sensor AI DD mendeteksi kelembutan kain & mengurangi kerusakan 18%.',
                'description' => 'Mesin cuci bukaan depan 8.5 kg dengan motor Direct Drive senyap tanpa belt dan fitur uap higienis.',
                'specs' => [
                    'Kapasitas Cuci' => '8.5 kg',
                    'Konsumsi Daya' => '420 Watt (Cuci Dingin)',
                    'Kecepatan Putar' => '1.200 RPM',
                    'Fitur' => 'AI Direct Drive & Steam+',
                ],
                'warranty' => 'Garansi Resmi LG 10 Tahun Motor',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 93,
                'rating' => 4.9,
                'reviews_count' => 115,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 23,
                'sku' => 'YUD-AIR-003',
                'name' => 'Sharp Air Purifier Plasmacluster FP-J40Y',
                'brand' => 'Sharp',
                'category' => 'air-purifier-kipas',
                'category_label' => 'AIR PURIFIER & KIPAS',
                'wattage' => '23 WATT',
                'price' => 2199000,
                'highlight' => 'Plasmacluster High Density 7000 + HEPA Filter untuk kamar 30 m².',
                'description' => 'Pemurni udara hemat listrik dengan mode Haze untuk menyaring debu halus, asap, dan bau tak sedap.',
                'specs' => [
                    'Jangkauan Ruang' => 'Hingga 30 m²',
                    'Konsumsi Daya' => '23 Watt (Max)',
                    'Filter' => 'HEPA + Deodorizing Filter',
                    'Ion' => 'Plasmacluster 7.000 ions/cm³',
                ],
                'warranty' => 'Garansi Resmi Sharp 1 Tahun',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 88,
                'rating' => 4.8,
                'reviews_count' => 73,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1585771724684-38269d6639fd?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 24,
                'sku' => 'YUD-AIR-004',
                'name' => 'Kipas Angin Dinding Remote Cosmos 16-WFO',
                'brand' => 'Cosmos',
                'category' => 'air-purifier-kipas',
                'category_label' => 'AIR PURIFIER & KIPAS',
                'wattage' => '46 WATT',
                'price' => 459000,
                'highlight' => 'Baling-baling SuperSpread angin menyebar merata dengan remote.',
                'description' => 'Kipas angin dinding 16 inci praktis untuk ruang tamu, warung, atau kamar tidur dengan timer otomatis.',
                'specs' => [
                    'Ukuran Baling' => '16 Inch (40 cm)',
                    'Konsumsi Daya' => '46 Watt',
                    'Kontrol' => 'Remote Control & 3 Kecepatan',
                    'Fitur' => 'Thermofuse Pengaman Panas',
                ],
                'warranty' => 'Garansi Resmi Cosmos 5 Tahun Motor',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 89,
                'rating' => 4.8,
                'reviews_count' => 134,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 25,
                'sku' => 'YUD-AUD-003',
                'name' => 'Samsung Soundbar HW-C450 2.1ch Dolby Digital',
                'brand' => 'Samsung',
                'category' => 'home-audio',
                'category_label' => 'HOME AUDIO',
                'wattage' => '300 WATT',
                'price' => 2499000,
                'highlight' => 'Bass Boost & Adaptive Sound Lite untuk film dan musik ruang keluarga.',
                'description' => 'Soundbar 2.1 kanal dengan subwoofer nirkabel 6.5 inci dan konektivitas Bluetooth TV Connection.',
                'specs' => [
                    'Total Output' => '300W (3 Speakers + Wireless Sub)',
                    'Audio' => 'Dolby Digital 2.1ch & DTS Virtual:X',
                    'Konektivitas' => 'Optical, Bluetooth, USB',
                    'Mode' => 'Game Mode, Bass Boost, Night Mode',
                ],
                'warranty' => 'Garansi Resmi Samsung 1 Tahun',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 87,
                'rating' => 4.8,
                'reviews_count' => 61,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 26,
                'sku' => 'YUD-ELC-003',
                'name' => 'Philips Lampu LED Smart WiZ 9W RGBW (Isi 2)',
                'brand' => 'Philips',
                'category' => 'aksesoris-listrik',
                'category_label' => 'AKSESORIS LISTRIK',
                'wattage' => '9 WATT',
                'price' => 269000,
                'highlight' => '16 juta warna & pengaturan jadwal via Wi-Fi tanpa hub tambahan.',
                'description' => 'Paket 2 lampu pintar LED E27 yang bisa dikontrol dari smartphone, Google Home, atau Alexa.',
                'specs' => [
                    'Daya & Fitting' => '9 Watt / Fitting E27',
                    'Kecerahan' => '806 Lumens (2200K–6500K + RGB)',
                    'Konektivitas' => 'Wi-Fi 2.4 GHz & Bluetooth',
                    'Umur Lampu' => 'Hingga 15.000 Jam',
                ],
                'warranty' => 'Garansi Resmi Signify Philips 2 Tahun',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 91,
                'rating' => 4.9,
                'reviews_count' => 182,
                'is_new' => true,
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 27,
                'sku' => 'YUD-AC-005',
                'name' => 'Sharp Inverter J-Tech 1 PK AH-X10ZY',
                'brand' => 'Sharp',
                'category' => 'ac-inverter',
                'category_label' => 'AC INVERTER',
                'wattage' => '410 WATT',
                'price' => 4650000,
                'highlight' => 'Hemat energi hingga 65% dengan Garuda Wing Airflow jangkauan jauh.',
                'description' => 'AC inverter 1 PK dengan mode ECO dan Super Jetstream untuk pendinginan cepat dan nyaman.',
                'specs' => [
                    'Kapasitas Pendinginan' => '1 PK (9.000 BTU/h)',
                    'Konsumsi Daya' => '410 – 900 Watt',
                    'Refrigeran' => 'R32',
                    'Garansi' => '10 Tahun Kompresor',
                ],
                'warranty' => 'Garansi Resmi Sharp 10 Tahun Kompresor',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 90,
                'rating' => 4.8,
                'reviews_count' => 92,
                'is_new' => false,
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=900&q=80',
            ],
        ];
    }
}
