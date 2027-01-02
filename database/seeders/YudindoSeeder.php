<?php

namespace Database\Seeders;

use App\Http\Controllers\ShopController;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Image;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use App\Models\StoreLocation;
use App\Models\StoreSetting;
use App\Models\User;
use App\Models\WhatsappOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class YudindoSeeder extends Seeder
{
    /**
     * Seed accounts, images, catalog, orders, reviews, locations, and settings.
     */
    public function run(): void
    {
        $admin = $this->seedAccounts();
        $this->seedSettings();
        $this->seedSiteImages($admin);
        $categories = $this->seedCategories();
        $brands = $this->seedBrands($admin);
        $this->seedProducts($categories, $brands, $admin);
        $this->seedLocations();
        $this->importExistingJsonData();
    }

    private function seedAccounts(): User
    {
        $admin = User::query()->updateOrCreate(
            ['email' => (string) config('yudindo.admin.email', 'admin@yudindo.id')],
            [
                'name' => (string) config('yudindo.admin.name', 'Admin Yudindo'),
                'role' => User::ROLE_ADMIN,
                'phone' => (string) config('yudindo.brand.whatsapp_display', '082115668611'),
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make((string) config('yudindo.admin.password', 'yudindo2026')),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => (string) config('yudindo.staff.email', 'pegawai@yudindo.id')],
            [
                'name' => (string) config('yudindo.staff.name', 'Pegawai Yudindo'),
                'role' => User::ROLE_STAFF,
                'phone' => '082115668612',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make((string) config('yudindo.staff.password', 'pegawai2026')),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'pelanggan@yudindo.id'],
            [
                'name' => 'Pelanggan Yudindo',
                'role' => User::ROLE_CUSTOMER,
                'phone' => '081234567890',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('pelanggan2026'),
            ],
        );

        return $admin;
    }

    private function seedSettings(): void
    {
        foreach ((array) config('yudindo.brand', []) as $key => $value) {
            StoreSetting::setValue('brand.'.$key, (string) $value, 'brand');
        }
    }

    private function seedSiteImages(User $admin): void
    {
        foreach ((array) config('yudindo.hero.cards', []) as $index => $card) {
            $path = (string) ($card['image'] ?? '');
            if ($path === '') {
                continue;
            }

            $this->upsertImage($path, [
                'title' => (string) ($card['caption'] ?? 'Hero Card '.($index + 1)),
                'alt_text' => (string) ($card['alt'] ?? ''),
                'collection' => 'hero',
                'sort_order' => $index + 1,
                'uploaded_by' => $admin->id,
            ]);
        }

        foreach ((array) config('yudindo.pillars', []) as $index => $pillar) {
            $path = (string) ($pillar['image'] ?? '');
            if ($path === '') {
                continue;
            }

            $this->upsertImage($path, [
                'title' => (string) ($pillar['title'] ?? 'Pillar '.($index + 1)),
                'alt_text' => (string) ($pillar['image_alt'] ?? ''),
                'collection' => 'pillar',
                'sort_order' => (int) ($pillar['sort_order'] ?? ($index + 1)),
                'uploaded_by' => $admin->id,
            ]);
        }

        $siteAssets = [
            ['path' => 'images/yudindo-logo.png', 'title' => 'Logo Yudindo Elektrik', 'collection' => 'branding'],
            ['path' => 'images/logo-footer-transparent.png', 'title' => 'Logo Footer Transparan', 'collection' => 'branding'],
            ['path' => 'images/anjay/toko.jpeg', 'title' => 'Foto Gerai Yudindo Elektrik', 'collection' => 'store'],
            ['path' => 'images/perdana.jpg', 'title' => 'Pembukaan Gerai Perdana', 'collection' => 'story'],
            ['path' => 'images/karyawan.png', 'title' => 'Tim Yudindo Elektrik', 'collection' => 'story'],
            ['path' => 'images/kipas-stand-3d.png', 'title' => 'Promo Kipas Berdiri 3D', 'collection' => 'promo'],
        ];

        foreach ($siteAssets as $index => $asset) {
            if (! is_file(public_path($asset['path']))) {
                continue;
            }

            $this->upsertImage($asset['path'], [
                'title' => $asset['title'],
                'alt_text' => $asset['title'],
                'collection' => $asset['collection'],
                'sort_order' => $index + 1,
                'uploaded_by' => $admin->id,
            ]);
        }
    }

    /**
     * @return array<string, Category>
     */
    private function seedCategories(): array
    {
        $definitions = [
            ['slug' => 'peralatan-dapur', 'name' => 'Peralatan Dapur', 'description' => 'Rice cooker, blender, panci listrik, dan teko elektrik harian.', 'sort_order' => 1],
            ['slug' => 'lampu-pencahayaan', 'name' => 'Lampu & Pencahayaan', 'description' => 'Bohlam LED MEGAMAN, downlight plafon, dan lampu jalan tenaga surya Philips.', 'sort_order' => 2],
            ['slug' => 'home-audio', 'name' => 'Home Audio', 'description' => 'Speaker Bluetooth JBL, subwoofer 2.1 Kisonli, mic wireless Kimiso, dan kabel audio Lumment.', 'sort_order' => 3],
            ['slug' => 'tv-digital', 'name' => 'TV Digital & Antena', 'description' => 'Set Top Box Matrix DVB-T2 Full HD dan antena digital Finito.', 'sort_order' => 4],
            ['slug' => 'aksesoris-listrik', 'name' => 'Kelistrikan & Perkakas', 'description' => 'Bor cordless Blackfoot, kabel NYM SNI, soft start Vextra, tespen ANENG, dan stop kontak.', 'sort_order' => 5],
            ['slug' => 'pendingin', 'name' => 'Kipas & Pendingin', 'description' => 'Kipas angin Krisbow dan kipas rumah tangga hemat daya.', 'sort_order' => 6],
            ['slug' => 'energy', 'name' => 'Energy & Baterai', 'description' => 'Baterai harian Teknox dan perlengkapan daya elektronik.', 'sort_order' => 7],
            ['slug' => 'penerangan', 'name' => 'Pencahayaan', 'description' => 'Lampu LED Philips dan Orenchi untuk rumah, toko, dan ruang kerja.', 'sort_order' => 8],
            ['slug' => 'workspace', 'name' => 'Workspace', 'description' => 'Kabel roll terminal kuningan dan kelengkapan listrik meja kerja.', 'sort_order' => 9],
        ];

        $categories = [];
        foreach ($definitions as $data) {
            $categories[$data['slug']] = Category::query()->updateOrCreate(
                ['slug' => $data['slug']],
                $data,
            );
        }

        return $categories;
    }

    /**
     * @return array<string, Brand>
     */
    private function seedBrands(User $admin): array
    {
        $warrantyMap = [
            'Miyako' => 'Garansi Resmi Miyako 1 Tahun',
            'Philips' => 'Garansi Resmi Philips 1 Tahun',
            'MEGAMAN' => 'Garansi Resmi MEGAMAN 1 Tahun',
            'Blackfoot' => 'Garansi Resmi Blackfoot 6 Bulan',
            'Matrix' => 'Garansi Resmi Matrix 1 Tahun',
            'Krisbow' => 'Garansi Resmi Krisbow 1 Tahun',
            'Master Cable' => 'Jaminan Produk Asli SNI & LMK',
            'JBL' => 'Garansi Toko Yudindo 30 Hari',
            'Kisonli' => 'Garansi Toko Yudindo 30 Hari',
            'Kimiso' => 'Garansi Toko Yudindo 30 Hari Tukar Baru',
            'Lumment' => 'Jaminan Kualitas Produk Baru',
            'Finito' => 'Garansi Toko Yudindo 30 Hari',
            'Vextra' => 'Garansi Toko Yudindo 3 Bulan',
            'ANENG' => 'Garansi Fungsi Cek di Gerai',
            'Teknox' => 'Garansi Resmi Pabrikan',
            'Orenchi' => 'Garansi Toko Yudindo 30 Hari',
            'Generic' => 'Garansi Toko Yudindo 30 Hari',
            'Himel' => 'Garansi Resmi Himel',
            'Sharp' => 'Garansi Resmi Sharp 1 Tahun',
            'SMC' => 'Garansi Resmi SMC',
            'VPR' => 'Jaminan Produk Baru & Original',
            'Indocham' => 'Jaminan Produk Baru & Original',
            'Freed' => 'Garansi Toko Yudindo 30 Hari',
            'Super Safe' => 'Garansi Resmi SNI & Cek di Gerai',
            'Schneider Electric' => 'Garansi Resmi Schneider Electric 1 Tahun',
            'Broco' => 'Jaminan Produk Asli Broco SNI',
        ];

        $logoMap = [
            'Himel' => 'images/brand/logo_himel.png',
            'Krisbow' => 'images/brand/logo_krisbow.png',
            'Miyako' => 'images/brand/logo_miyako.png',
            'Philips' => 'images/brand/logo_philip.png',
            'Sharp' => 'images/brand/logo_sharp.png',
            'SMC' => 'images/brand/logo_smc.png',
        ];

        $brands = [];
        $sortOrder = 1;

        foreach ($warrantyMap as $name => $warranty) {
            $logoImageId = null;

            if (isset($logoMap[$name]) && is_file(public_path($logoMap[$name]))) {
                $logoImage = $this->upsertImage($logoMap[$name], [
                    'title' => 'Logo '.$name,
                    'alt_text' => 'Logo resmi '.$name,
                    'collection' => 'brand',
                    'sort_order' => $sortOrder,
                    'uploaded_by' => $admin->id,
                ]);
                $logoImageId = $logoImage->id;
            }

            $brands[$name] = Brand::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'warranty_info' => $warranty,
                    'logo_image_id' => $logoImageId,
                    'is_featured' => isset($logoMap[$name]),
                    'sort_order' => $sortOrder++,
                ],
            );
        }

        return $brands;
    }

    /**
     * @param  array<string, Category>  $categories
     * @param  array<string, Brand>  $brands
     */
    private function seedProducts(array $categories, array $brands, User $admin): void
    {
        $stockPattern = [14, 9, 4, 12, 16, 3, 11, 18, 22, 5, 6, 8, 15, 7, 10, 4, 19, 25, 36, 24, 20, 15, 12, 10, 18, 30, 14, 13, 8, 24, 17, 11, 9];
        $index = 0;

        foreach (ShopController::staticCatalogItems() as $item) {
            $this->upsertProduct($item, 'shop', $categories, $brands, $admin, $stockPattern[$index % count($stockPattern)], $index + 1);
            $index++;
        }

        foreach ((array) config('yudindo.products', []) as $homeIndex => $item) {
            $this->upsertProduct($item, 'home', $categories, $brands, $admin, $stockPattern[$index % count($stockPattern)], (int) ($item['sort_order'] ?? ($homeIndex + 1)));
            $index++;
        }

        foreach (ShopController::staticPromoItems() as $promoIndex => $item) {
            $this->upsertProduct($item, 'promo', $categories, $brands, $admin, (int) ($item['stock'] ?? 15), $promoIndex + 1);
        }
    }

    /**
     * @param  array<string, mixed>  $item
     * @param  array<string, Category>  $categories
     * @param  array<string, Brand>  $brands
     */
    private function upsertProduct(
        array $item,
        string $placement,
        array $categories,
        array $brands,
        User $admin,
        int $defaultStock,
        int $sortOrder,
    ): void {
        $sku = (string) ($item['sku'] ?? ('YUD-'.$sortOrder));
        $name = (string) ($item['name'] ?? 'Produk Yudindo');
        $slug = (string) ($item['slug'] ?? Str::slug($name));
        $catSlug = (string) ($item['category'] ?? 'aksesoris-listrik');
        $brandName = (string) ($item['brand'] ?? 'Generic');

        $category = $categories[$catSlug] ?? Category::query()->firstOrCreate(
            ['slug' => $catSlug],
            ['name' => ucwords(str_replace('-', ' ', $catSlug))],
        );

        $brand = $brands[$brandName] ?? Brand::query()->firstOrCreate(
            ['slug' => Str::slug($brandName)],
            ['name' => $brandName, 'warranty_info' => 'Garansi Resmi & Layanan Yudindo'],
        );

        $product = Product::query()->updateOrCreate(
            ['sku' => $sku],
            [
                'name' => $name,
                'slug' => $slug,
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'placement' => $placement,
                'wattage' => isset($item['wattage']) ? (string) $item['wattage'] : null,
                'price' => (int) ($item['price'] ?? 0),
                'original_price' => isset($item['original_price']) ? (int) $item['original_price'] : null,
                'discount_label' => isset($item['discount_label']) ? (string) $item['discount_label'] : null,
                'service_badge' => isset($item['service_badge']) ? (string) $item['service_badge'] : null,
                'badge' => isset($item['badge']) ? (string) $item['badge'] : (isset($item['tag']) ? (string) $item['tag'] : null),
                'highlight' => isset($item['highlight']) ? (string) $item['highlight'] : null,
                'description' => isset($item['description']) ? (string) $item['description'] : null,
                'specs' => isset($item['specs']) && is_array($item['specs']) ? $item['specs'] : null,
                'warranty' => isset($item['warranty']) ? (string) $item['warranty'] : null,
                'stock' => isset($item['stock']) ? (int) $item['stock'] : $defaultStock,
                'stock_status' => (string) ($item['stock_status'] ?? 'in_stock'),
                'stock_note' => isset($item['stock_note']) ? (string) $item['stock_note'] : 'Tersedia di gerai.',
                'ready_pedungan' => (bool) ($item['ready_pedungan'] ?? true),
                'negotiable' => (bool) ($item['negotiable'] ?? false),
                'popularity' => (int) ($item['popularity'] ?? (100 - $sortOrder)),
                'is_new' => (bool) ($item['is_new'] ?? false),
                'is_active' => true,
                'sort_order' => $sortOrder,
            ],
        );

        $rawImage = (string) ($item['image'] ?? '');
        if ($rawImage !== '') {
            $image = $this->upsertImage($rawImage, [
                'title' => $name,
                'alt_text' => $name,
                'collection' => 'product',
                'imageable_type' => Product::class,
                'imageable_id' => $product->id,
                'is_primary' => true,
                'sort_order' => 1,
                'uploaded_by' => $admin->id,
            ]);

            if ($product->primary_image_id !== $image->id) {
                $product->forceFill(['primary_image_id' => $image->id])->save();
            }
        }

        $variants = (array) ($item['variants'] ?? []);
        $defaultVariantIndex = (int) ($item['default_variant_index'] ?? 0);

        if ($variants !== []) {
            foreach (array_values($variants) as $vIndex => $variant) {
                ProductVariant::query()->updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'label' => (string) ($variant['label'] ?? 'Standard'),
                    ],
                    [
                        'price' => (int) ($variant['price'] ?? $product->price),
                        'original_price' => isset($variant['original_price']) ? (int) $variant['original_price'] : null,
                        'stock' => isset($item['stock']) ? (int) $item['stock'] : $defaultStock,
                        'is_default' => $vIndex === $defaultVariantIndex,
                        'sort_order' => $vIndex + 1,
                    ],
                );
            }
        }
    }

    private function seedLocations(): void
    {
        foreach ((array) config('yudindo.locations', []) as $index => $location) {
            StoreLocation::query()->updateOrCreate(
                ['name' => (string) ($location['name'] ?? 'Yudindo Elektrik')],
                [
                    'address' => (string) ($location['address'] ?? ''),
                    'city' => (string) ($location['city'] ?? ''),
                    'phone' => isset($location['phone']) ? (string) $location['phone'] : null,
                    'maps_url' => isset($location['maps_url']) ? (string) $location['maps_url'] : null,
                    'opening_hours' => isset($location['opening_hours']) ? (string) $location['opening_hours'] : null,
                    'is_active' => true,
                    'sort_order' => (int) ($location['sort_order'] ?? ($index + 1)),
                ],
            );
        }
    }

    private function importExistingJsonData(): void
    {
        if (Storage::disk('local')->exists('whatsapp_orders.json')) {
            $decoded = json_decode((string) Storage::disk('local')->get('whatsapp_orders.json'), true);

            if (is_array($decoded)) {
                foreach ($decoded as $row) {
                    $code = (string) ($row['id'] ?? '');
                    if ($code === '') {
                        continue;
                    }

                    $order = WhatsappOrder::query()->firstOrCreate(
                        ['order_code' => $code],
                        [
                            'customer_name' => (string) ($row['customer'] ?? 'Pelanggan WhatsApp'),
                            'product_summary' => (string) ($row['product'] ?? 'Pesanan Elektronik'),
                            'total_qty' => (int) ($row['total_qty'] ?? 1),
                            'total_amount' => (int) ($row['total'] ?? 0),
                            'priority' => (string) ($row['priority'] ?? 'Sedang'),
                            'pic' => (string) ($row['pic'] ?? 'Admin WhatsApp'),
                            'status' => (string) ($row['status'] ?? 'Menunggu ACC'),
                            'source' => (string) ($row['source'] ?? 'whatsapp_checkout'),
                            'with_installation' => (bool) ($row['with_installation'] ?? false),
                            'deadline_label' => (string) ($row['deadline'] ?? 'Hari Ini'),
                            'reviewed_at' => $row['reviewed_at'] ?? null,
                        ],
                    );

                    if ($order->wasRecentlyCreated && ! empty($row['items']) && is_array($row['items'])) {
                        foreach ($row['items'] as $item) {
                            $productId = ! empty($item['sku'])
                                ? Product::query()->where('sku', (string) $item['sku'])->value('id')
                                : null;

                            $order->items()->create([
                                'product_id' => $productId,
                                'product_name' => (string) ($item['name'] ?? 'Produk'),
                                'sku' => isset($item['sku']) ? (string) $item['sku'] : null,
                                'price' => (int) ($item['price'] ?? 0),
                                'qty' => (int) ($item['qty'] ?? 1),
                                'with_installation' => (bool) ($item['withInstallation'] ?? false),
                            ]);
                        }
                    }
                }
            }
        }

        if (Storage::disk('local')->exists('product_reviews.json')) {
            $decoded = json_decode((string) Storage::disk('local')->get('product_reviews.json'), true);

            if (is_array($decoded)) {
                foreach ($decoded as $row) {
                    $productName = (string) ($row['product'] ?? '');
                    $customerName = (string) ($row['customer'] ?? '');
                    $comment = (string) ($row['comment'] ?? '');

                    if ($productName === '' || $customerName === '' || $comment === '') {
                        continue;
                    }

                    ProductReview::query()->firstOrCreate(
                        [
                            'product_name' => $productName,
                            'customer_name' => $customerName,
                            'comment' => $comment,
                        ],
                        [
                            'rating' => max(1, min(5, (int) ($row['rating'] ?? 5))),
                            'approved' => (bool) ($row['approved'] ?? true),
                        ],
                    );
                }
            }
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function upsertImage(string $path, array $attributes): Image
    {
        $isExternal = preg_match('#^https?://#i', $path) === 1;
        $disk = $isExternal ? 'external' : 'public_assets';
        $sizeBytes = null;
        $mimeType = null;
        $width = null;
        $height = null;

        if (! $isExternal) {
            $fullPath = public_path(ltrim($path, '/'));
            if (is_file($fullPath)) {
                $sizeBytes = filesize($fullPath) ?: null;
                $imageInfo = @getimagesize($fullPath);
                if (is_array($imageInfo)) {
                    $width = $imageInfo[0] ?? null;
                    $height = $imageInfo[1] ?? null;
                    $mimeType = $imageInfo['mime'] ?? null;
                }
            }
        }

        return Image::query()->updateOrCreate(
            [
                'disk' => $disk,
                'path' => $path,
                'collection' => (string) ($attributes['collection'] ?? 'general'),
            ],
            array_merge($attributes, [
                'mime_type' => $mimeType,
                'size_bytes' => $sizeBytes,
                'width' => $width,
                'height' => $height,
            ]),
        );
    }
}
