<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\MidtransService;
use App\Services\ProductReviewStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function __construct(
        public ProductReviewStore $reviewStore,
        public MidtransService $midtrans,
    ) {}

    /**
     * Return real-time product stock counts keyed by SKU and slug for storefront polling.
     */
    public function stocks(): JsonResponse
    {
        $stocks = [];

        if (Schema::hasTable('products')) {
            $rows = Product::query()
                ->where('is_active', true)
                ->get(['sku', 'slug', 'stock']);

            foreach ($rows as $row) {
                $qty = max(0, (int) $row->stock);
                if (is_string($row->sku) && $row->sku !== '') {
                    $stocks[$row->sku] = $qty;
                }
                if (is_string($row->slug) && $row->slug !== '') {
                    $stocks[$row->slug] = $qty;
                }
            }
        }

        if ($stocks === []) {
            foreach (array_merge(self::staticCatalogItems(), self::staticPromoItems()) as $item) {
                $qty = max(0, (int) ($item['stock'] ?? 12));
                $sku = (string) ($item['sku'] ?? '');
                $slug = (string) ($item['slug'] ?? Str::slug((string) ($item['name'] ?? '')));
                if ($sku !== '') {
                    $stocks[$sku] = $qty;
                }
                if ($slug !== '') {
                    $stocks[$slug] = $qty;
                }
            }
        }

        return response()
            ->json([
                'stocks' => $stocks,
                'updated_at' => now()->toIso8601String(),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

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
            'midtransClientKey' => $this->midtrans->clientKey(),
            'midtransSnapUrl' => $this->midtrans->snapScriptUrl(),
            'midtransConfigured' => $this->midtrans->isConfigured(),
        ]);
    }

    /**
     * Display a dedicated detail page for a single clicked product.
     */
    public function show(string $slug): View
    {
        $allProducts = $this->allEnrichedProducts();
        $product = collect($allProducts)->first(
            fn (array $item): bool => (string) ($item['slug'] ?? '') === $slug
                || Str::lower((string) ($item['sku'] ?? '')) === Str::lower($slug)
        );

        if ($product === null) {
            $promoProducts = array_map(
                fn (array $item): array => $this->enrichProductForCard($item),
                self::promoItems(),
            );

            $product = collect($promoProducts)->first(
                fn (array $item): bool => (string) ($item['slug'] ?? '') === $slug
                    || Str::lower((string) ($item['sku'] ?? '')) === Str::lower($slug)
            );
        }

        if ($product === null) {
            abort(404);
        }

        $productReviews = array_values(array_filter(
            $this->reviewStore->approved(),
            fn (array $review): bool => (
                isset($product['id']) && isset($review['product_id']) && (int) $review['product_id'] === (int) $product['id']
            ) || Str::lower((string) ($review['product'] ?? '')) === Str::lower((string) ($product['name'] ?? '')),
        ));

        $sameCategory = collect($allProducts)
            ->filter(fn (array $item): bool => ($item['slug'] ?? '') !== ($product['slug'] ?? '')
                && ($item['category'] ?? '') === ($product['category'] ?? ''))
            ->values();

        $otherPopular = collect($allProducts)
            ->filter(fn (array $item): bool => ($item['slug'] ?? '') !== ($product['slug'] ?? '')
                && ! $sameCategory->contains(fn (array $cat): bool => ($cat['slug'] ?? '') === ($item['slug'] ?? '')))
            ->sortByDesc('popularity')
            ->values();

        $relatedProducts = $sameCategory->merge($otherPopular)->take(10)->values()->all();

        $popularProducts = collect($allProducts)
            ->filter(fn (array $item): bool => ($item['slug'] ?? '') !== ($product['slug'] ?? ''))
            ->sortByDesc('popularity')
            ->take(4)
            ->values()
            ->all();

        return view('pages.product-show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'popularProducts' => $popularProducts,
            'productReviews' => $productReviews,
            'whatsapp' => config('yudindo.brand.whatsapp', '6282115668611'),
            'midtransClientKey' => $this->midtrans->clientKey(),
            'midtransSnapUrl' => $this->midtrans->snapScriptUrl(),
            'midtransConfigured' => $this->midtrans->isConfigured(),
        ]);
    }

    /**
     * Return all enriched products across both shop catalog and curated homepage items.
     *
     * @return array<int, array<string, mixed>>
     */
    private function allEnrichedProducts(): array
    {
        $shopProducts = array_map(
            fn (array $product): array => $this->enrichProductForCard($product),
            self::catalogItems(),
        );

        $rawHomeProducts = self::homeProductsFromDatabase();
        if ($rawHomeProducts === []) {
            $rawHomeProducts = (array) config('yudindo.products', []);
        }

        $homeProducts = collect($rawHomeProducts)
            ->sortBy('sort_order')
            ->values()
            ->map(fn (array $product, int $index): array => $this->normalizeHomeProduct($product, $index))
            ->all();

        $merged = [];
        $seenSlugs = [];

        foreach (array_merge($homeProducts, $shopProducts) as $item) {
            $slug = (string) ($item['slug'] ?? '');
            if ($slug === '' || isset($seenSlugs[$slug])) {
                continue;
            }

            $seenSlugs[$slug] = true;
            $merged[] = $item;
        }

        return $merged;
    }

    /**
     * Normalize a homepage product into the shared enriched card/detail shape.
     *
     * @param  array<string, mixed>  $product
     * @return array<string, mixed>
     */
    private function normalizeHomeProduct(array $product, int $index): array
    {
        $images = $this->resolveOptimizedImage((string) ($product['image'] ?? ''));
        $slug = (string) ($product['slug'] ?? Str::slug((string) ($product['name'] ?? ('produk-'.$index))));

        $specsMap = [];
        foreach ((array) ($product['specs'] ?? []) as $specKey => $spec) {
            if (! is_int($specKey)) {
                $specsMap[(string) $specKey] = (string) $spec;

                continue;
            }

            $specText = (string) $spec;
            if (str_contains($specText, ':')) {
                [$label, $value] = array_map('trim', explode(':', $specText, 2));
                $specsMap[$label] = $value;
            } else {
                $specsMap['Keunggulan '.($specKey + 1)] = $specText;
            }
        }

        $basePrice = (int) ($product['price'] ?? 0);
        $baseOriginalPrice = isset($product['original_price']) ? (int) $product['original_price'] : null;
        $variants = array_values((array) ($product['variants'] ?? []));

        if ($variants === []) {
            $variants = [
                [
                    'label' => 'Standard',
                    'price' => $basePrice,
                    'original_price' => $baseOriginalPrice,
                ],
            ];
        }

        return [
            'id' => (int) ($product['id'] ?? (1001 + $index)),
            'sku' => $product['sku'] ?? ('HOME-'.($index + 1)),
            'name' => $product['name'] ?? '',
            'slug' => $slug,
            'detail_url' => route('products.show', ['slug' => $slug]),
            'brand' => $product['brand'] ?? 'Yudindo',
            'category' => $product['category'] ?? 'pendingin',
            'category_label' => strtoupper((string) ($product['category_label'] ?? 'PRODUK')),
            'price' => $basePrice,
            'original_price' => $baseOriginalPrice,
            'discount_label' => $product['discount_label'] ?? '',
            'service_badge' => $product['service_badge'] ?? 'Garansi Resmi',
            'rating' => 5.0,
            'reviews_count' => 0,
            'variants' => $variants,
            'default_variant_index' => (int) ($product['default_variant_index'] ?? 0),
            'highlight' => $product['highlight'] ?? ($product['description'] ?? ''),
            'description' => $product['description'] ?? '',
            'specs' => $specsMap,
            'warranty' => $product['warranty'] ?? 'Garansi Resmi Pabrikan & Layanan Yudindo Elektrik',
            'badge' => $product['tag'] ?? ($product['badge'] ?? 'READY STOK'),
            'stock' => max(0, (int) ($product['stock'] ?? 12)),
            'stock_status' => $product['stock_status'] ?? 'in_stock',
            'stock_note' => $product['stock_note'] ?? 'Tersedia di gerai Pedungan, Denpasar Selatan.',
            'ready_pedungan' => true,
            'negotiable' => false,
            'popularity' => 100 - $index,
            'is_new' => true,
            'image' => $images['fallback'],
            'card_image' => $images['card_image'],
            'card_image_lg' => $images['card_image_lg'],
            'card_srcset' => $images['card_srcset'],
            'tags' => array_values(array_filter([
                $product['highlight'] ?? null,
                $product['category_label'] ?? null,
                $product['tag'] ?? null,
            ])),
        ];
    }

    /**
     * Resolve optimized responsive WebP image variants when available so product cards
     * and modals never decode multi-megapixel original camera JPEGs on the main thread.
     *
     * @return array{fallback: string, card_image: string, card_image_lg: string, card_srcset: ?string}
     */
    private function resolveOptimizedImage(string $rawImage): array
    {
        $isExternal = preg_match('#^https?://#i', $rawImage) === 1;
        $isRootRelative = str_starts_with($rawImage, '/');
        $fallback = ($rawImage === '' || $isExternal || $isRootRelative) ? $rawImage : asset($rawImage);
        $cardImage = $fallback;
        $cardImageLg = $fallback;
        $cardSrcset = null;

        if (! $isExternal && ! $isRootRelative && $rawImage !== '') {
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
                $cardImageLg = $variants[960] ?? end($variants);
                $cardSrcset = collect($variants)
                    ->map(fn (string $url, int $width): string => $url.' '.$width.'w')
                    ->implode(', ');
            }
        }

        return [
            'fallback' => $fallback,
            'card_image' => $cardImage,
            'card_image_lg' => $cardImageLg,
            'card_srcset' => $cardSrcset,
        ];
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
        $rawHomeProducts = self::homeProductsFromDatabase();
        if ($rawHomeProducts === []) {
            $rawHomeProducts = (array) config('yudindo.products', []);
        }

        $homeItems = collect($rawHomeProducts)
            ->sortBy('sort_order')
            ->values()
            ->map(fn (array $product, int $index): array => $this->normalizeHomeProduct($product, $index))
            ->all();

        $extraItems = collect($shopProducts)
            ->sortByDesc('popularity')
            ->take(6)
            ->map(function (array $product): array {
                $product['card_image'] = $product['card_image'] ?? ($product['image'] ?? '');
                $product['card_image_lg'] = $product['card_image_lg'] ?? ($product['image'] ?? '');
                $product['card_srcset'] = $product['card_srcset'] ?? null;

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
        $slug = (string) ($product['slug'] ?? Str::slug((string) ($product['name'] ?? ($product['sku'] ?? 'produk'))));
        $product['slug'] = $slug;
        $product['detail_url'] = route('products.show', ['slug' => $slug]);

        $images = $this->resolveOptimizedImage((string) ($product['image'] ?? ''));
        $product['image'] = $images['fallback'];
        $product['card_image'] = $images['card_image'];
        $product['card_image_lg'] = $images['card_image_lg'];
        $product['card_srcset'] = $images['card_srcset'];

        $tags = array_values(array_filter([
            $product['wattage'] ?? null,
            $product['category_label'] ?? null,
        ]));

        $product['tags'] = array_slice($tags, 0, 3);

        $basePrice = (int) ($product['price'] ?? 0);
        $discountPercent = ! empty($product['negotiable']) ? 15 : 10;
        $roundStep = $basePrice >= 200000 ? 5000 : 1000;
        $baseOriginalPrice = (int) (ceil(($basePrice / (1 - ($discountPercent / 100))) / $roundStep) * $roundStep);

        $product['discount_percent'] = $discountPercent;
        $product['discount_label'] = "HEMAT {$discountPercent}%";
        $product['original_price'] = $baseOriginalPrice;

        $serviceBadges = [
            'peralatan-dapur' => 'Garansi Resmi',
            'lampu-pencahayaan' => 'Garansi Resmi',
            'tv-digital' => 'Siap Kirim',
            'home-audio' => 'Siap Kirim',
            'aksesoris-listrik' => 'Siap Kirim',
            'pendingin' => 'Garansi Resmi',
        ];
        $product['service_badge'] = $product['service_badge']
            ?? ($serviceBadges[$product['category'] ?? ''] ?? 'Garansi Resmi');
        $product['stock'] = max(0, (int) ($product['stock'] ?? 12));
        $product['stock_status'] = $product['stock_status'] ?? ($product['stock'] > 0 ? 'in_stock' : 'out_of_stock');

        if (! empty($product['variants']) && is_array($product['variants'])) {
            $variants = array_map(function (array $variant) use ($discountPercent): array {
                $variantPrice = (int) ($variant['price'] ?? 0);
                $step = $variantPrice >= 200000 ? 5000 : 1000;
                $variantOriginal = isset($variant['original_price'])
                    ? (int) $variant['original_price']
                    : (int) (ceil(($variantPrice / (1 - ($discountPercent / 100))) / $step) * $step);

                return [
                    'label' => (string) ($variant['label'] ?? 'Standard'),
                    'price' => $variantPrice,
                    'original_price' => $variantOriginal,
                ];
            }, $product['variants']);

            $defaultIndex = (int) ($product['default_variant_index'] ?? 0);
        } else {
            $variants = [
                [
                    'label' => 'Standard',
                    'price' => $basePrice,
                    'original_price' => $baseOriginalPrice,
                ],
            ];
            $defaultIndex = 0;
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
            ['slug' => 'peralatan-dapur', 'label' => 'Peralatan Dapur'],
            ['slug' => 'lampu-pencahayaan', 'label' => 'Lampu & Pencahayaan'],
            ['slug' => 'home-audio', 'label' => 'Home Audio'],
            ['slug' => 'tv-digital', 'label' => 'TV Digital & Antena'],
            ['slug' => 'aksesoris-listrik', 'label' => 'Kelistrikan & Perkakas'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function catalogItems(): array
    {
        if (Schema::hasTable('products')) {
            $dbProducts = Product::query()
                ->with(['category', 'brand', 'primaryImage', 'variants'])
                ->where('placement', 'shop')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($dbProducts->isNotEmpty()) {
                return $dbProducts->map(fn (Product $product): array => self::mapProductModelToArray($product))->all();
            }
        }

        return self::staticCatalogItems();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function staticCatalogItems(): array
    {
        return (new self(app(ProductReviewStore::class), app(MidtransService::class)))->catalogProducts();
    }

    /**
     * Promo-only products stored in the database for AI Advisor and dedicated promo checkout/detail pages,
     * excluded from the public /belanja shop catalog grid.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function promoItems(): array
    {
        if (Schema::hasTable('products')) {
            $dbProducts = Product::query()
                ->with(['category', 'brand', 'primaryImage', 'variants'])
                ->where('placement', 'promo')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($dbProducts->isNotEmpty()) {
                return $dbProducts->map(fn (Product $product): array => self::mapProductModelToArray($product))->all();
            }
        }

        return self::staticPromoItems();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function staticPromoItems(): array
    {
        return [
            [
                'id' => 19,
                'sku' => 'YUD-FAN-019',
                'name' => 'Krisbow Industrial Fan',
                'slug' => 'krisbow-industrial-fan',
                'brand' => 'Krisbow',
                'category' => 'pendingin',
                'category_label' => 'KIPAS & PENDINGIN',
                'wattage' => '90 WATT',
                'price' => 890000,
                'stock' => 15,
                'highlight' => 'Kipas berdiri industrial 16 inci dengan 3 bilah aluminium, motor tembaga murni 90W, dan kaki pemberat 5-jari kokoh.',
                'description' => 'Krisbow Industrial Fan 16 inch berbahan aluminium dengan daya 90 watt dan tegangan 220 volt. Dilengkapi 3 tingkat kecepatan presisi, osilasi merata, rangka jaring baja rapat, tiang chrome kokoh, serta kaki pemberat 5-jari anti-goyang.',
                'specs' => [
                    'Ukuran Baling-Baling' => '16 Inch (3 Bilah Aluminium)',
                    'Konsumsi Daya' => '90 Watt / 220V (Motor Tembaga Murni)',
                    'Kontrol Kecepatan' => '3 Tingkat Kecepatan + Osilasi 90°',
                    'Rangka & Penahan' => 'Jaring Baja Matte-Black & Kaki Pemberat 5-Jari',
                ],
                'variants' => [
                    ['label' => '16 Inch', 'price' => 890000],
                    ['label' => '18 Inch', 'price' => 1090000],
                    ['label' => '20 Inch', 'price' => 1290000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Resmi Krisbow 1 Tahun',
                'badge' => 'SPECIAL OFFER',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 99,
                'is_new' => true,
                'image' => 'images/belanja/krisbow-industrial-fan.jpg',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function homeProductsFromDatabase(): array
    {
        if (! Schema::hasTable('products')) {
            return [];
        }

        $dbProducts = Product::query()
            ->with(['category', 'brand', 'primaryImage', 'variants'])
            ->where('placement', 'home')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($dbProducts->isEmpty()) {
            return [];
        }

        return $dbProducts->map(function (Product $product): array {
            $imagePath = self::resolveModelImagePath($product);
            $variants = $product->variants->map(fn (ProductVariant $variant): array => [
                'label' => $variant->label,
                'price' => $variant->price,
                'original_price' => $variant->original_price,
            ])->values()->all();

            $defaultIndex = $product->variants->search(fn (ProductVariant $variant): bool => $variant->is_default);

            return [
                'id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'slug' => $product->slug,
                'category' => $product->category?->slug ?? 'pendingin',
                'category_label' => $product->category?->name ?? 'Produk',
                'brand' => $product->brand?->name ?? 'Generic',
                'price' => $product->price,
                'original_price' => $product->original_price,
                'discount_label' => $product->discount_label ?? '',
                'service_badge' => $product->service_badge ?? 'Garansi Resmi',
                'rating' => 5.0,
                'reviews_count' => 0,
                'variants' => $variants,
                'default_variant_index' => is_int($defaultIndex) ? $defaultIndex : 0,
                'description' => $product->description ?? '',
                'specs' => is_array($product->specs) ? $product->specs : [],
                'stock' => (int) $product->stock,
                'stock_status' => $product->stock_status,
                'stock_note' => $product->stock_note ?? 'Tersedia di gerai.',
                'image' => $imagePath,
                'tag' => $product->badge ?? 'READY STOK',
                'highlight' => $product->highlight ?? '',
                'sort_order' => $product->sort_order,
            ];
        })->all();
    }

    /**
     * @return array<string, mixed>
     */
    private static function mapProductModelToArray(Product $product): array
    {
        $variants = $product->variants->map(fn (ProductVariant $variant): array => [
            'label' => $variant->label,
            'price' => $variant->price,
            'original_price' => $variant->original_price,
        ])->values()->all();

        $defaultIndex = $product->variants->search(fn (ProductVariant $variant): bool => $variant->is_default);

        return [
            'id' => $product->id,
            'sku' => $product->sku,
            'name' => $product->name,
            'slug' => $product->slug,
            'brand' => $product->brand?->name ?? 'Generic',
            'category' => $product->category?->slug ?? 'aksesoris-listrik',
            'category_label' => strtoupper($product->category?->name ?? 'PRODUK'),
            'wattage' => $product->wattage,
            'price' => $product->price,
            'highlight' => $product->highlight ?? '',
            'description' => $product->description ?? '',
            'specs' => is_array($product->specs) ? $product->specs : [],
            'variants' => $variants,
            'default_variant_index' => is_int($defaultIndex) ? $defaultIndex : 0,
            'warranty' => $product->warranty ?? 'Garansi Toko Yudindo',
            'badge' => $product->badge ?? 'READY STOK',
            'stock' => (int) $product->stock,
            'stock_status' => $product->stock_status ?? ($product->stock > 0 ? 'in_stock' : 'out_of_stock'),
            'ready_pedungan' => $product->ready_pedungan,
            'negotiable' => $product->negotiable,
            'popularity' => $product->popularity,
            'is_new' => $product->is_new,
            'image' => self::resolveModelImagePath($product),
        ];
    }

    private static function resolveModelImagePath(Product $product): string
    {
        $image = $product->primaryImage;
        if ($image === null) {
            return '';
        }

        if ($image->disk === 'public_assets' || $image->disk === 'external') {
            return (string) $image->path;
        }

        return $image->url;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function catalogProducts(): array
    {
        return [
            [
                'id' => 1,
                'sku' => 'YUD-DPR-001',
                'name' => 'Miyako Magic Com Rice Cooker Batik 1.8L',
                'brand' => 'Miyako',
                'category' => 'peralatan-dapur',
                'category_label' => 'PERALATAN DAPUR',
                'wattage' => '395 WATT',
                'price' => 295000,
                'highlight' => 'Magic com 3-in-1 motif batik elegan dengan panci anti lengket & centong nasi.',
                'description' => 'Rice cooker Miyako motif batik berkapasitas 1.8 liter dengan fungsi memasak, menghangatkan, dan mengukus secara merata serta hemat daya.',
                'specs' => [
                    'Kapasitas' => '1.8 Liter (Cukup 6–8 Porsi)',
                    'Konsumsi Daya' => '395 Watt (Memasak) / 73 Watt (Hangat)',
                    'Fungsi' => '3-in-1 (Masak, Hangatkan, Kukus)',
                    'Kelengkapan' => 'Panci Anti Lengket, Kukusan & Centong',
                ],
                'variants' => [
                    ['label' => '1.2 Liter', 'price' => 255000],
                    ['label' => '1.8 Liter', 'price' => 295000],
                ],
                'default_variant_index' => 1,
                'warranty' => 'Garansi Resmi Miyako 1 Tahun Elemen Pemanas',
                'badge' => 'TERLARIS',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 98,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0407.jpg',
            ],
            [
                'id' => 2,
                'sku' => 'YUD-DPR-002',
                'name' => 'Miyako Blender Plastik Anti Pecah 1L',
                'brand' => 'Miyako',
                'category' => 'peralatan-dapur',
                'category_label' => 'PERALATAN DAPUR',
                'wattage' => '250 WATT',
                'price' => 245000,
                'highlight' => 'Gelas 1000 ml berbahan plastik food-grade anti pecah dengan 2 kecepatan + pulse.',
                'description' => 'Blender Miyako praktis untuk jus dan bumbu harian, dilengkapi gelas transparan 1000 ml bertanda takar, pisau stainless tajam, dan tombol kecepatan responsif.',
                'specs' => [
                    'Kapasitas Gelas' => '1000 ml (1 Liter) Anti Pecah',
                    'Konsumsi Daya' => '250 Watt / 220V',
                    'Pengaturan' => '2 Tingkat Kecepatan + Tombol Pulse',
                    'Material Pisau' => 'Stainless Steel Food-Grade',
                ],
                'variants' => [
                    ['label' => '1 Liter', 'price' => 245000],
                    ['label' => '1.5 Liter', 'price' => 295000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Resmi Miyako 1 Tahun Motor',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 95,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0399.jpg',
            ],
            [
                'id' => 3,
                'sku' => 'YUD-TVD-003',
                'name' => 'Matrix Burger Set Top Box DVB-T2 Full HD',
                'brand' => 'Matrix',
                'category' => 'tv-digital',
                'category_label' => 'TV DIGITAL & ANTENA',
                'wattage' => '10 WATT',
                'price' => 175000,
                'highlight' => 'Penerima siaran TV digital DVB-T2 Full HD 1080p lengkap dengan remote & kabel RCA.',
                'description' => 'Set Top Box Matrix Burger DVB-T2 mendukung siaran TV digital jernih beresolusi Full HD 1080p, dilengkapi port HDMI, USB, fitur EWS, remote control, dan kabel RCA.',
                'specs' => [
                    'Standar Siaran' => 'DVB-T2 Digital TV Indonesia',
                    'Resolusi Video' => 'Full HD 1080p (HDMI & RCA)',
                    'Fitur Tambahan' => 'Port USB, EWS & Perekam Siaran',
                    'Kelengkapan' => 'Unit STB, Remote Control & Kabel RCA',
                ],
                'variants' => [
                    ['label' => '+ Kabel RCA', 'price' => 175000],
                    ['label' => '+ Kabel HDMI', 'price' => 195000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Resmi Matrix 1 Tahun',
                'badge' => 'TERLARIS',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 96,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0423.jpg',
            ],
            [
                'id' => 4,
                'sku' => 'YUD-AUD-004',
                'name' => 'Kimiso Microphone Wireless Dual Mic',
                'brand' => 'Kimiso',
                'category' => 'home-audio',
                'category_label' => 'HOME AUDIO',
                'wattage' => 'WIRELESS',
                'price' => 185000,
                'highlight' => 'Sepasang mic wireless karaoke bodi metal gold dengan ring anti-roll biru & oranye.',
                'description' => 'Set 2 buah mikrofon wireless Kimiso dengan suara vokal jernih, sinyal stabil, layar indikator digital, dan ring pelindung anti-gelinding untuk karaoke maupun acara keluarga.',
                'specs' => [
                    'Isi Paket' => '2 Unit Mic Wireless (Biru & Oranye)',
                    'Desain Bodi' => 'Champagne Gold Metal + Anti-Roll Ring',
                    'Koneksi' => 'Wireless UHF/VHF Stabil',
                    'Penggunaan' => 'Karaoke Rumah, Rapat & Acara',
                ],
                'variants' => [
                    ['label' => 'Single Mic', 'price' => 115000],
                    ['label' => 'Dual Mic Set', 'price' => 185000],
                ],
                'default_variant_index' => 1,
                'warranty' => 'Garansi Toko Yudindo 30 Hari Tukar Baru',
                'badge' => 'PILIHAN',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 94,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0417.jpg',
            ],
            [
                'id' => 5,
                'sku' => 'YUD-ELK-005',
                'name' => 'The Vextra Universal Power Starting 2500W',
                'brand' => 'Vextra',
                'category' => 'aksesoris-listrik',
                'category_label' => 'AKSESORIS & KELISTRIKAN',
                'wattage' => '2500 WATT',
                'price' => 135000,
                'highlight' => 'Soft start listrik 2500W mencegah MCB anjlok saat menyalakan TV, kipas, tools & audio.',
                'description' => 'The Vextra Universal Power Starting berkapasitas hingga 2500 Watt berfungsi menahan lonjakan tarikan daya awal pada perangkat elektronik agar listrik rumah tetap stabil.',
                'specs' => [
                    'Kapasitas Maksimal' => '2500 Watt (Universal Soft Start)',
                    'Kompatibilitas' => 'TV, Kipas, Bor/Tools, Audio & Kulkas',
                    'Indikator' => 'LED Power & LED Output',
                    'Material Bodi' => 'Casing Besi Kokoh Berventilasi',
                ],
                'variants' => [
                    ['label' => '1500 Watt', 'price' => 105000],
                    ['label' => '2500 Watt', 'price' => 135000],
                ],
                'default_variant_index' => 1,
                'warranty' => 'Garansi Toko Yudindo 3 Bulan',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 92,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0405.jpg',
            ],
            [
                'id' => 6,
                'sku' => 'YUD-TVD-006',
                'name' => 'Finito Antena TV Digital F18C-2',
                'brand' => 'Finito',
                'category' => 'tv-digital',
                'category_label' => 'TV DIGITAL & ANTENA',
                'wattage' => '3 WATT',
                'price' => 125000,
                'highlight' => 'Antena TV digital Finito F18C-2 desain panel tipis lengkap dengan power supply booster.',
                'description' => 'Antena TV digital Finito F18C-2 dengan penguat sinyal (booster) dan adaptor power supply bawaan, cocok untuk menangkap siaran DVB-T2 jernih di dalam maupun luar ruangan.',
                'specs' => [
                    'Model' => 'Finito F18C-2 Digital Panel',
                    'Kompatibilitas' => 'TV Digital DVB-T2 & Set Top Box',
                    'Daya Booster' => 'Adaptor Power Supply 5V Termasuk',
                    'Pemasangan' => 'Indoor / Outdoor Praktis',
                ],
                'variants' => [
                    ['label' => 'Unit Standar', 'price' => 125000],
                    ['label' => '+ Kabel 10m', 'price' => 155000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Toko Yudindo 30 Hari',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 91,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0420.jpg',
            ],
            [
                'id' => 7,
                'sku' => 'YUD-DPR-007',
                'name' => 'Panci Listrik Serbaguna + Kukusan 1.8L',
                'brand' => 'Generic',
                'category' => 'peralatan-dapur',
                'category_label' => 'PERALATAN DAPUR',
                'wattage' => '450 WATT',
                'price' => 115000,
                'highlight' => 'Panci elektrik warna sage green lengkap dengan steamer kukusan & tutup kaca transparan.',
                'description' => 'Panci listrik multifungsi untuk merebus, menumis, dan mengukus sekaligus. Dilengkapi pegangan ergonomis anti panas, tutup kaca berlubang uap, dan lapisan anti lengket.',
                'specs' => [
                    'Kapasitas' => '1.8 Liter + Wadah Kukusan',
                    'Konsumsi Daya' => '225 – 450 Watt (2 Mode Panas)',
                    'Tutup' => 'Kaca Tempered Transparan',
                    'Keamanan' => 'Pegangan Anti Panas & Lapisan Anti Lengket',
                ],
                'variants' => [
                    ['label' => 'Tanpa Kukusan', 'price' => 95000],
                    ['label' => '+ Kukusan 1.8L', 'price' => 115000],
                ],
                'default_variant_index' => 1,
                'warranty' => 'Garansi Toko Yudindo 30 Hari',
                'badge' => 'FAVORIT KOS',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 90,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0398.jpg',
            ],
            [
                'id' => 8,
                'sku' => 'YUD-DPR-008',
                'name' => 'Teko Listrik Stainless Steel 2L',
                'brand' => 'Generic',
                'category' => 'peralatan-dapur',
                'category_label' => 'PERALATAN DAPUR',
                'wattage' => '600 WATT',
                'price' => 85000,
                'highlight' => 'Pemanas air bodi stainless steel cepat mendidih dengan fitur mati otomatis (auto shut-off).',
                'description' => 'Teko pemanas air elektrik berbahan stainless steel higienis dengan gagang anti panas, lampu indikator, dan sistem proteksi otomatis saat air sudah mendidih.',
                'specs' => [
                    'Kapasitas' => '2.0 Liter',
                    'Material Bodi' => 'Stainless Steel Food-Grade',
                    'Konsumsi Daya' => '600 Watt / 220V',
                    'Fitur Keamanan' => 'Auto Shut-Off & Pegangan Anti Panas',
                ],
                'variants' => [
                    ['label' => '1.8 Liter', 'price' => 75000],
                    ['label' => '2.0 Liter', 'price' => 85000],
                ],
                'default_variant_index' => 1,
                'warranty' => 'Garansi Toko Yudindo 30 Hari',
                'badge' => 'HEMAT',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 89,
                'is_new' => false,
                'image' => 'images/belanja/IMG_0395.jpg',
            ],
            [
                'id' => 9,
                'sku' => 'YUD-ELK-009',
                'name' => 'ANENG B16 Tespen Listrik Digital & Analog',
                'brand' => 'ANENG',
                'category' => 'aksesoris-listrik',
                'category_label' => 'AKSESORIS & KELISTRIKAN',
                'wattage' => '12V–500V',
                'price' => 45000,
                'highlight' => 'Tespen induksi digital LCD ANENG B16 (12V–300V) serta pilihan analog KOSS & AMASCO.',
                'description' => 'Alat uji tegangan listrik akurat untuk kebutuhan rumah tangga maupun teknisi. Tersedia versi digital LCD ANENG B16 (AC 12V–300V) dan versi analog KOSS 17150A serta AMASCO AMC0211 (100–500V).',
                'specs' => [
                    'Varian Digital' => 'ANENG B16 LCD Induction (AC 12V–300V)',
                    'Varian Analog' => 'KOSS 17150A & AMASCO AMC0211 (100–500V)',
                    'Fungsi' => 'Deteksi Arus Listrik, Fase & Kabel Putus',
                    'Material Ujung' => 'Obeng Baja Terisolasi Aman',
                ],
                'variants' => [
                    ['label' => 'KOSS Analog', 'price' => 15000],
                    ['label' => 'AMASCO Analog', 'price' => 18000],
                    ['label' => 'ANENG B16 Digital', 'price' => 45000],
                ],
                'default_variant_index' => 2,
                'warranty' => 'Garansi Fungsi Cek di Tempat',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 88,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0458.jpg',
            ],
            [
                'id' => 10,
                'sku' => 'YUD-ELK-010',
                'name' => 'Stop Kontak Kuningan 1, 2 & 3 Lubang SNI',
                'brand' => 'Generic',
                'category' => 'aksesoris-listrik',
                'category_label' => 'AKSESORIS & KELISTRIKAN',
                'wattage' => '2500 WATT',
                'price' => 25000,
                'highlight' => 'Terminal kuningan tahan panas berstandar SNI tersedia pilihan 1, 2, dan 3 lubang.',
                'description' => 'Stop kontak listrik rumah tangga dengan pelat terminal kuningan anti leleh, bodi plastik tahan panas (pilihan warna putih & hitam), serta soket arde pengaman.',
                'specs' => [
                    'Kapasitas Arus' => '10A – 16A / 250V (Maks. 2500W)',
                    'Terminal Kontak' => 'Kuningan Asli Tahan Panas',
                    'Pilihan Lubang' => '1 Lubang, 2 Lubang & 3 Lubang',
                    'Standar Keamanan' => 'SNI dengan Soket Arde',
                ],
                'variants' => [
                    ['label' => '1 Lubang', 'price' => 15000],
                    ['label' => '2 Lubang', 'price' => 20000],
                    ['label' => '3 Lubang', 'price' => 25000],
                ],
                'default_variant_index' => 2,
                'warranty' => 'Garansi Fungsi Cek di Tempat',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 87,
                'is_new' => false,
                'image' => 'images/belanja/IMG_0415.jpg',
            ],
            [
                'id' => 11,
                'sku' => 'YUD-LMP-011',
                'name' => 'Philips Essential SmartBright Solar 200W (BRC010)',
                'brand' => 'Philips',
                'category' => 'lampu-pencahayaan',
                'category_label' => 'LAMPU & PENCAHAYAAN',
                'wattage' => '200W / 2000 LM',
                'price' => 695000,
                'highlight' => 'Lampu jalan tenaga surya all-in-one IP65 tahan air, baterai LiFePO4, sensor gerak & remote.',
                'description' => 'Philips Essential SmartBright Solar All-in-One Pathway Light (BRC010 LED20 G2) menghasilkan cahaya 2000 Lumens (13.1W LED), panel surya monocrystalline, menyala hingga 12 jam dengan smart dimming.',
                'specs' => [
                    'Model' => 'Philips BRC010 LED20 G2 (200W Eq.)',
                    'Fluks Cahaya' => '2000 Lumens (13.1W LED)',
                    'Ketahanan & Baterai' => 'IP65 Waterproof • Baterai LiFePO4',
                    'Fitur' => 'Panel Surya Monocrystalline, Motion Sensor & Remote',
                ],
                'variants' => [
                    ['label' => '100W Solar', 'price' => 495000],
                    ['label' => '200W (BRC010)', 'price' => 695000],
                ],
                'default_variant_index' => 1,
                'warranty' => 'Garansi Resmi Philips 1 Tahun',
                'badge' => 'TENAGA SURYA',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 97,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0431.jpg',
            ],
            [
                'id' => 12,
                'sku' => 'YUD-PRK-012',
                'name' => 'Blackfoot Bor Cordless 12V Lithium (2 Baterai)',
                'brand' => 'Blackfoot',
                'category' => 'aksesoris-listrik',
                'category_label' => 'KELISTRIKAN & PERKAKAS',
                'wattage' => '12V LITHIUM',
                'price' => 485000,
                'highlight' => 'Bor baterai cordless Blackfoot 12V Lithium lengkap dengan 2 baterai, charger & koper kokoh.',
                'description' => 'Mesin bor baterai tanpa kabel Blackfoot 12V Lithium untuk pengeboran kayu, besi ringan, dan pemasangan sekrup. Dilengkapi 21+1 pengaturan torsi, 2 unit baterai lithium, charger, dan koper penyimpanan.',
                'specs' => [
                    'Tegangan Baterai' => '12V Lithium-Ion (2 Unit Baterai)',
                    'Pengaturan Torsi' => '21+1 Level Torsi Presisi',
                    'Kelengkapan' => 'Unit Bor, 2 Baterai, Charger & Koper',
                    'Kegunaan' => 'Pemasangan Sekrup, Kayu & Pekerjaan Teknisi',
                ],
                'variants' => [
                    ['label' => '1 Baterai', 'price' => 385000],
                    ['label' => '2 Baterai + Koper', 'price' => 485000],
                ],
                'default_variant_index' => 1,
                'warranty' => 'Garansi Resmi Blackfoot 6 Bulan',
                'badge' => 'PAKET LENGKAP',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 96,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0461.jpg',
            ],
            [
                'id' => 13,
                'sku' => 'YUD-AUD-013',
                'name' => 'JBL Speaker Bluetooth Portable',
                'brand' => 'JBL',
                'category' => 'home-audio',
                'category_label' => 'HOME AUDIO',
                'wattage' => 'BLUETOOTH',
                'price' => 325000,
                'highlight' => 'Speaker Bluetooth portable JBL desain silinder kokoh dengan dentuman bass bertenaga.',
                'description' => 'Speaker Bluetooth portable JBL dengan bodi jaring akustik tahan lama, tombol kontrol musik di bagian atas, baterai isi ulang praktis untuk ruangan maupun aktivitas luar ruang.',
                'specs' => [
                    'Konektivitas' => 'Bluetooth Wireless & AUX / USB',
                    'Karakter Suara' => 'Deep Bass & Vokal Jernih',
                    'Desain' => 'Portable Silinder Jaring Akustik Hitam',
                    'Baterai' => 'Rechargeable Li-Ion',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'price' => 325000],
                    ['label' => 'Edisi Khusus', 'price' => 355000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Toko Yudindo 30 Hari',
                'badge' => 'TERLARIS',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 95,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0438.jpg',
            ],
            [
                'id' => 14,
                'sku' => 'YUD-ELK-014',
                'name' => 'Master Cable Kabel Listrik NYM 2x1.5mm (50m)',
                'brand' => 'Master Cable',
                'category' => 'aksesoris-listrik',
                'category_label' => 'KELISTRIKAN & PERKAKAS',
                'wattage' => '300/500V SNI',
                'price' => 285000,
                'highlight' => 'Kabel instalasi tembaga NYM 2x1.5mm panjang 50 meter berstandar SNI & LMK.',
                'description' => 'Master Cable NYM 2x1.5mm (Cu/PVC/PVC 300/500V) bersertifikat SNI 04-6629.4-2006 dan LMK dengan lapisan isolasi ganda putih untuk instalasi listrik rumah yang aman dan tahan lama.',
                'specs' => [
                    'Tipe & Ukuran' => 'NYM 2 x 1.5 mm² (Cu/PVC/PVC)',
                    'Panjang Roll' => '50 Meter (Pasti Asli & QC Passed)',
                    'Tegangan Kerja' => '300 / 500 Volt',
                    'Sertifikasi' => 'SNI 04-6629.4-2006 & LMK',
                ],
                'variants' => [
                    ['label' => 'Ecer 10m', 'price' => 65000],
                    ['label' => '1 Roll (50m)', 'price' => 285000],
                ],
                'default_variant_index' => 1,
                'warranty' => 'Jaminan Produk Asli SNI',
                'badge' => 'SNI & LMK',
                'ready_pedungan' => true,
                'negotiable' => true,
                'popularity' => 93,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0444.jpg',
            ],
            [
                'id' => 15,
                'sku' => 'YUD-AUD-015',
                'name' => 'Kisonli Speaker Multimedia 2.1 Subwoofer',
                'brand' => 'Kisonli',
                'category' => 'home-audio',
                'category_label' => 'HOME AUDIO',
                'wattage' => '2.1 CHANNEL',
                'price' => 165000,
                'highlight' => 'Speaker 2.1 dengan subwoofer bertenaga serta knob pengatur Treble, Bass, dan Volume terpisah.',
                'description' => 'Kisonli Speaker Multimedia 2.1 terdiri dari 1 unit subwoofer dan 2 speaker satelit stereo, dilengkapi pengaturan Treble, Bass, dan Volume On/Off untuk PC, laptop, TV, maupun ponsel.',
                'specs' => [
                    'Konfigurasi' => '2.1 Channel (1 Subwoofer + 2 Satelit)',
                    'Kontrol Panel' => 'Knob Treble, Bass & Volume On/Off',
                    'Input Audio' => 'Jack 3.5mm & Power USB',
                    'Kompatibilitas' => 'PC, Laptop, TV & Smartphone',
                ],
                'variants' => [
                    ['label' => '2.1 Subwoofer', 'price' => 165000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Toko Yudindo 30 Hari',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 91,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0440.jpg',
            ],
            [
                'id' => 16,
                'sku' => 'YUD-AUD-016',
                'name' => 'Lumment High-Quality Audio Cable Tipe 100Y',
                'brand' => 'Lumment',
                'category' => 'home-audio',
                'category_label' => 'HOME AUDIO',
                'wattage' => 'AUDIO CABLE',
                'price' => 145000,
                'highlight' => 'Kabel audio speaker serabut tembaga transparan tipe 100Y pilihan ukuran 2x80 & 2x120.',
                'description' => 'Lumment High-Quality Audio Cable Tipe 100Y dengan serabut konduktor halus berkualitas untuk hantaran suara jernih tanpa noise pada speaker rumah, amplifier, dan sistem audio.',
                'specs' => [
                    'Tipe Kabel' => 'Lumment Audio Cable Tipe 100Y',
                    'Pilihan Ukuran' => '2x80 (Biru) & 2x120 (Emas Transparan)',
                    'Kegunaan' => 'Khusus Kabel Speaker & Sistem Audio',
                    'Kualitas' => 'Serabut Halus Low-Noise',
                ],
                'variants' => [
                    ['label' => '2x80 (100Y)', 'price' => 115000],
                    ['label' => '2x120 (100Y)', 'price' => 145000],
                ],
                'default_variant_index' => 1,
                'warranty' => 'Jaminan Kualitas Produk Baru',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 89,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0446.jpg',
            ],
            [
                'id' => 17,
                'sku' => 'YUD-LMP-017',
                'name' => 'Philips Eridani Essential LED Downlight 7.5W',
                'brand' => 'Philips',
                'category' => 'lampu-pencahayaan',
                'category_label' => 'LAMPU & PENCAHAYAAN',
                'wattage' => '7.5 WATT',
                'price' => 55000,
                'highlight' => 'Lampu plafon downlight LED Philips Eridani 59263 7.5W hemat energi & mudah dipasang.',
                'description' => 'Philips Eridani 59263 Essential LED Downlight 7.5W memberikan pencahayaan plafon yang merata, nyaman di mata, hemat energi, dan tahan lama untuk hunian modern.',
                'specs' => [
                    'Seri / Model' => 'Philips Eridani Essential 59263',
                    'Konsumsi Daya' => '7.5 Watt LED Hemat Energi',
                    'Pemasangan' => 'Inbow Plafon (Easy Installation)',
                    'Umur Lampu' => 'Long Life LED Light Source',
                ],
                'variants' => [
                    ['label' => '7.5W Putih', 'price' => 55000],
                    ['label' => '7.5W Warm White', 'price' => 55000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Resmi Philips 1 Tahun',
                'badge' => 'HEMAT ENERGI',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 90,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0433.jpg',
            ],
            [
                'id' => 18,
                'sku' => 'YUD-LMP-018',
                'name' => 'MEGAMAN LED Bulb E27 Daylight 6500K',
                'brand' => 'MEGAMAN',
                'category' => 'lampu-pencahayaan',
                'category_label' => 'LAMPU & PENCAHAYAAN',
                'wattage' => '5W – 30W',
                'price' => 28000,
                'highlight' => 'Bohlam LED merek Jerman sejak 1994, terang hingga 140 lm/W dengan umur pakai 25.000 jam.',
                'description' => 'MEGAMAN LED Bulb (German Brand since 1994) tersedia berbagai pilihan daya 5W hingga 30W, cahaya putih terang 6500K Daylight, fitting standar E27, dan awet hingga 25.000 jam.',
                'specs' => [
                    'Pilihan Daya' => '5W, 6W, 10W, 12W, 15W, 25W & 30W',
                    'Warna Cahaya' => '6500K Cool Daylight (Putih Terang)',
                    'Efisiensi' => '120 – 140 lm/W • Umur 25.000 Jam',
                    'Fitting' => 'E27 Base Standar',
                ],
                'variants' => [
                    ['label' => '5W (600 lm)', 'price' => 18000],
                    ['label' => '10W (HB)', 'price' => 28000],
                    ['label' => '15W (1800 lm)', 'price' => 42000],
                    ['label' => '30W', 'price' => 75000],
                ],
                'default_variant_index' => 1,
                'warranty' => 'Garansi Resmi MEGAMAN 1 Tahun',
                'badge' => 'GERMAN BRAND',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 94,
                'is_new' => true,
                'image' => 'images/belanja/IMG_0429.jpg',
            ],
            [
                'id' => 20,
                'sku' => 'YUD-ELK-020',
                'name' => 'VPR P.T.F.E. Thread Seal Tape 10 Meter',
                'brand' => 'VPR',
                'category' => 'aksesoris-listrik',
                'category_label' => 'KELISTRIKAN & PERKAKAS',
                'wattage' => '10 METER',
                'price' => 2000,
                'highlight' => 'Seal tape pipa P.T.F.E. VPR panjang 10 meter elastis, rapat, dan anti bocor untuk sambungan drat.',
                'description' => 'VPR P.T.F.E. Thread Seal Tape (Certified 10 Meters) dirancang khusus untuk merapatkan sambungan ulir/drat pipa air, keran, shower, hingga fitting rumah tangga agar bebas rembes dan bocor.',
                'specs' => [
                    'Merek & Bahan' => 'VPR • P.T.F.E. (Polytetrafluoroethylene) Murni',
                    'Panjang Roll' => '10 Meter (Certified Length)',
                    'Kegunaan' => 'Sambungan Drat Keran, Pipa Air, Shower & Fitting',
                    'Keunggulan' => 'Elastis, Tidak Mudah Putus & Anti Rembes',
                ],
                'variants' => [
                    ['label' => '1 Roll (10m)', 'price' => 2000],
                    ['label' => 'Paket 5 Roll', 'price' => 9500],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Jaminan Produk Baru & Original',
                'badge' => 'HARGA HEMAT',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 95,
                'is_new' => true,
                'image' => 'images/belanja/vpr-seal-tape-10m.jpg',
            ],
            [
                'id' => 21,
                'sku' => 'YUD-ELK-021',
                'name' => 'Baterai Philips AA R6 1.5V (Isi 4)',
                'brand' => 'Philips',
                'category' => 'aksesoris-listrik',
                'category_label' => 'KELISTRIKAN & PERKAKAS',
                'wattage' => 'AA 1.5 VOLT',
                'price' => 16000,
                'highlight' => 'Baterai Philips AA R6 1.5V kemasan isi 4 bebas merkuri, awet untuk remote, jam dinding, dan mainan.',
                'description' => 'Baterai Philips ukuran AA (R6 / 1.5V) tersedia pilihan seri LongLife dan Extra Zinc Chloride dalam kemasan segel pabrik isi 4 butir. Daya stabil, aman tanpa kebocoran, ideal untuk perangkat elektronik harian berdaya rendah hingga menengah.',
                'specs' => [
                    'Ukuran & Tegangan' => 'AA (R6 / UM-3) • 1.5 Volt',
                    'Pilihan Seri' => 'Philips LongLife & Extra Zinc Chloride',
                    'Isi Kemasan' => '4 Pcs per Pack (Segel Original)',
                    'Kegunaan' => 'Remote TV/AC, Jam Dinding, Mouse & Mainan',
                ],
                'variants' => [
                    ['label' => 'LongLife (Isi 4)', 'price' => 16000],
                    ['label' => 'Extra Zinc Chloride (Isi 4)', 'price' => 18000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Resmi Philips Original',
                'badge' => 'READY STOK',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 94,
                'is_new' => true,
                'image' => 'images/belanja/philips-baterai-aa-r6.jpg',
            ],
            [
                'id' => 22,
                'sku' => 'YUD-ELK-022',
                'name' => 'Steker T Arde 3 Lubang Terminal Kuningan',
                'brand' => 'Generic',
                'category' => 'aksesoris-listrik',
                'category_label' => 'KELISTRIKAN & PERKAKAS',
                'wattage' => '10A / 250V',
                'price' => 15000,
                'highlight' => 'Steker cabang T 3 arah dengan pin dan pelat arde kuningan tebal anti panas dan tidak mudah longgar.',
                'description' => 'Steker T Arde 3 Lubang berwarna putih bersih yang memudahkan percabangan 1 stop kontak dinding menjadi 3 colokan sekaligus. Dilengkapi konduktor dan pelat grounding (arde) kuningan presisi untuk aliran listrik aman dan stabil.',
                'specs' => [
                    'Jumlah Cabang' => '3 Lubang (Tipe T / 3 Arah)',
                    'Material Kontak' => 'Pin & Pelat Arde Kuningan Tebal',
                    'Kapasitas Arus' => '10A – 16A / 250V~',
                    'Material Bodi' => 'Polikarbonat Putih Tahan Panas',
                ],
                'variants' => [
                    ['label' => '1 Pcs', 'price' => 15000],
                    ['label' => 'Paket 2 Pcs', 'price' => 28000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Fungsi Cek di Gerai',
                'badge' => 'KUNINGAN',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 90,
                'is_new' => true,
                'image' => 'images/belanja/steker-t-arde-kuningan.jpg',
            ],
            [
                'id' => 23,
                'sku' => 'YUD-DPR-023',
                'name' => 'Lap Kanebo Chamois INDOCHAM (Dengan Tabung)',
                'brand' => 'Indocham',
                'category' => 'peralatan-dapur',
                'category_label' => 'PERALATAN DAPUR',
                'wattage' => 'SERBAGUNA',
                'price' => 18000,
                'highlight' => 'Lap chamois serbaguna INDOCHAM daya serap tinggi lengkap tabung penyimpan, ideal untuk kaca & perabot.',
                'description' => 'Lap Kanebo Chamois INDOCHAM berbahan sintetis lembut berdaya serap air sangat tinggi. Ideal untuk membersihkan permukaan enamel, kaca, peralatan dapur, bodi kendaraan, hingga perabot rumah tanpa meninggalkan goresan.',
                'specs' => [
                    'Merek' => 'INDOCHAM Chamois Original',
                    'Kemasan' => 'Kain Lap Segel + Tabung Penyimpan Kuning',
                    'Kegunaan' => 'Enamel, Kaca, Perabot Dapur & Kendaraan',
                    'Perawatan' => 'Bilas Air Bersih & Simpan Lembap di Tabung',
                ],
                'variants' => [
                    ['label' => '1 Tabung', 'price' => 18000],
                    ['label' => 'Paket 2 Tabung', 'price' => 34000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Jaminan Produk Baru & Original',
                'badge' => 'SERBAGUNA',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 88,
                'is_new' => true,
                'image' => 'images/belanja/indocham-lap-kanebo.jpg',
            ],
            [
                'id' => 24,
                'sku' => 'YUD-PRK-024',
                'name' => 'FREED Jet Shower Bidet Spray Stainless Set',
                'brand' => 'Freed',
                'category' => 'aksesoris-listrik',
                'category_label' => 'KELISTRIKAN & PERKAKAS',
                'wattage' => 'STAINLESS SET',
                'price' => 65000,
                'highlight' => 'Set semprotan toilet jet shower FREED finishing stainless brushed lengkap selang fleksibel & bracket dinding.',
                'description' => 'FREED Sanitary Wares Toilet Companion adalah paket jet shower / bidet spray lengkap berbahan stainless steel tahan karat dengan tuas semprotan ergonomis, selang fleksibel ulir 1/2 inci standar, serta bracket gantungan dinding siap pasang.',
                'specs' => [
                    'Merek' => 'FREED Sanitary Wares (Toilet Companion)',
                    'Material' => 'Stainless Steel Brushed Anti Karat',
                    'Kelengkapan' => 'Kepala Spray, Selang Fleksibel Stainless, Bracket & Baut',
                    'Ukuran Drat' => 'Standar Universal 1/2 Inch',
                ],
                'variants' => [
                    ['label' => 'Set Lengkap Stainless', 'price' => 65000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Toko Yudindo 30 Hari',
                'badge' => 'SET LENGKAP',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 91,
                'is_new' => true,
                'image' => 'images/belanja/freed-jet-shower-stainless.jpg',
            ],
            [
                'id' => 25,
                'sku' => 'YUD-DPR-025',
                'name' => 'Regulator Gas LPG SUPER SAFE dengan Meteran SNI',
                'brand' => 'Super Safe',
                'category' => 'peralatan-dapur',
                'category_label' => 'PERALATAN DAPUR',
                'wattage' => 'LOW PRESSURE SNI',
                'price' => 75000,
                'highlight' => 'Regulator gas LPG tekanan rendah SUPER SAFE berstandar SNI dilengkapi meteran indikator tekanan & tuas kunci aman.',
                'description' => 'Regulator Gas SUPER SAFE berstandar SNI untuk tabung LPG 3 kg, 5.5 kg, maupun 12 kg (Propane/Butane). Dilengkapi manometer indikator isi dan tekanan gas, tuas pengunci ganda yang presisi anti bocor, serta bodi logam kokoh berwarna merah-kuning.',
                'specs' => [
                    'Merek & Standar' => 'SUPER SAFE • Bersertifikat SNI (100% Indonesia)',
                    'Tipe Tekanan' => 'Tekanan Rendah (Low Pressure LPG / Propane / Butane)',
                    'Fitur Keamanan' => 'Meteran Indikator Gas & Tuas Pengunci Rapat Anti Bocor',
                    'Kompatibilitas' => 'Tabung LPG 3 kg, 5.5 kg & 12 kg',
                ],
                'variants' => [
                    ['label' => 'Regulator + Meteran SNI', 'price' => 75000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Resmi SNI & Cek di Gerai',
                'badge' => 'SNI AMAN',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 93,
                'is_new' => true,
                'image' => 'images/belanja/super-safe-regulator-gas.jpg',
            ],
            [
                'id' => 26,
                'sku' => 'YUD-ELK-026',
                'name' => 'Schneider Electric Domae MCB C16 (16A 1P SNI)',
                'brand' => 'Schneider Electric',
                'category' => 'aksesoris-listrik',
                'category_label' => 'KELISTRIKAN & PERKAKAS',
                'wattage' => '16A / 1 POLE',
                'price' => 58000,
                'highlight' => 'MCB pengaman instalasi listrik rumah Schneider Electric Domae C16 16 Ampere 1 kutub bersertifikat SNI.',
                'description' => 'Schneider Electric Domae MCB C16 (1 Pole, 16A) melindungi jaringan listrik hunian dan toko dari beban berlebih (overload) serta korsleting (short-circuit). Dilengkapi tuas toggle oranye khas Domae, terminal baut kokoh, dan sertifikasi resmi SNI MGI.',
                'specs' => [
                    'Merek & Seri' => 'Schneider Electric • Domae MCB',
                    'Kapasitas & Kurva' => 'C16 (16 Ampere • Kurva C • 1 Pole)',
                    'Tegangan & Daya' => '230/400V~ (Cocok untuk Daya hingga 3500VA)',
                    'Sertifikasi' => 'SNI / MGI Original',
                ],
                'variants' => [
                    ['label' => 'C16 / 16A (1 Pole)', 'price' => 58000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Resmi Schneider Electric 1 Tahun',
                'badge' => 'SNI ORIGINAL',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 95,
                'is_new' => true,
                'image' => 'images/belanja/schneider-domae-mcb-c16.jpg',
            ],
            [
                'id' => 27,
                'sku' => 'YUD-LMP-027',
                'name' => 'Broco 216L Fitting Lampu Gantung E27 (SNI)',
                'brand' => 'Broco',
                'category' => 'lampu-pencahayaan',
                'category_label' => 'LAMPU & PENCAHAYAAN',
                'wattage' => '300W / 250V~',
                'price' => 9500,
                'highlight' => 'Fitting gantung Broco 216L ulir E27 kapasitas hingga 300W 250V~ berbahan bakelit tahan panas berstandar SNI.',
                'description' => 'Broco 216L Pendant Lamp Holder (Fitting Gantung) berwarna hitam elegan dengan drat standar E27. Dibuat dari material tahan panas berstandar SNI untuk daya hingga 300W 250V~, cocok untuk instalasi lampu gantung rumah, gudang, teras, maupun kafe.',
                'specs' => [
                    'Merek & Tipe' => 'Broco Original • Tipe 216L',
                    'Jenis Fitting' => 'Pendant Lamp Holder (Fitting Gantung) E27',
                    'Kapasitas Maksimal' => '300 Watt • 250 Volt~',
                    'Sertifikasi' => 'SNI & QC Passed (1 Kotak Isi 12 Pcs)',
                ],
                'variants' => [
                    ['label' => 'Satuan (1 Pcs)', 'price' => 9500],
                    ['label' => '1 Kotak (12 Pcs)', 'price' => 105000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Jaminan Produk Asli Broco SNI',
                'badge' => 'SNI BROCO',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 92,
                'is_new' => true,
                'image' => 'images/belanja/broco-fitting-gantung-216l.jpg',
            ],
            [
                'id' => 28,
                'sku' => 'YUD-LMP-028',
                'name' => 'Lampu LED Disko Putar Full Color Rotating E27',
                'brand' => 'Generic',
                'category' => 'lampu-pencahayaan',
                'category_label' => 'LAMPU & PENCAHAYAAN',
                'wattage' => 'RGB LED E27',
                'price' => 28000,
                'highlight' => 'Lampu LED kristal putar otomatis warna-warni RGB dengan fitting ulir standar E27 langsung pasang.',
                'description' => 'LED Full Color Rotating Lamp dengan kubah prisma kristal berputar otomatis 360 derajat yang memancarkan efek cahaya warna-warni RGB meriah. Menggunakan fitting standar E27 sehingga bisa langsung dipasang di plafon atau dudukan lampu meja untuk pesta, kamar, maupun dekorasi ruangan.',
                'specs' => [
                    'Efek Cahaya' => 'Full Color RGB Otomatis Berputar 360°',
                    'Tipe Kubah' => 'Kristal Prisma Multi-Faset + Ring Emas',
                    'Fitting & Daya' => 'E27 Standar Rumah • AC 220V Hemat Listrik',
                    'Kegunaan' => 'Dekorasi Pesta, Kamar, Karaoke & Acara Keluarga',
                ],
                'variants' => [
                    ['label' => 'Lampu Putar E27', 'price' => 28000],
                    ['label' => 'Lampu + Dudukan Fitting', 'price' => 38000],
                ],
                'default_variant_index' => 0,
                'warranty' => 'Garansi Fungsi Cek di Gerai',
                'badge' => 'RGB PUTAR',
                'ready_pedungan' => true,
                'negotiable' => false,
                'popularity' => 91,
                'is_new' => true,
                'image' => 'images/belanja/lampu-led-disko-putar-e27.jpg',
            ],
        ];
    }
}
