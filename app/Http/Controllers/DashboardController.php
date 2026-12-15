<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Image;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\User;
use App\Services\ProductReviewStore;
use App\Services\WhatsappOrderStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __construct(
        public WhatsappOrderStore $orderStore,
        public ProductReviewStore $reviewStore,
    ) {}

    /**
     * Display the dashboard synced with database catalog, accounts, images, orders, reviews, and inquiries.
     */
    public function index(Request $request): View
    {
        $sessionUser = (array) $request->session()->get('yudindo.admin', []);
        $role = ($sessionUser['role'] ?? 'admin') === 'pegawai' ? 'pegawai' : 'admin';

        $catalogData = $this->buildSyncedCatalogData();

        $dbAccounts = (Schema::hasTable('users') && Schema::hasColumn('users', 'role'))
            ? User::query()
                ->orderBy('id')
                ->get(['id', 'name', 'email', 'role', 'phone', 'is_active', 'last_login_at'])
                ->map(fn (User $user): array => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'phone' => $user->phone,
                    'is_active' => $user->is_active,
                    'last_login_at' => $user->last_login_at?->toIso8601String(),
                ])
                ->all()
            : [];

        $dbImages = Schema::hasTable('images')
            ? Image::query()
                ->latest()
                ->limit(100)
                ->get()
                ->map(fn (Image $image): array => [
                    'id' => $image->id,
                    'title' => $image->title,
                    'alt_text' => $image->alt_text,
                    'collection' => $image->collection,
                    'disk' => $image->disk,
                    'path' => $image->path,
                    'url' => $image->url,
                    'mime_type' => $image->mime_type,
                    'size_bytes' => $image->size_bytes,
                ])
                ->all()
            : [];

        $dbInquiries = Schema::hasTable('inquiries')
            ? Inquiry::query()
                ->latest()
                ->limit(50)
                ->get()
                ->map(fn (Inquiry $inquiry): array => [
                    'id' => $inquiry->id,
                    'name' => $inquiry->name,
                    'company' => $inquiry->company,
                    'email' => $inquiry->email,
                    'phone' => $inquiry->phone,
                    'message' => $inquiry->message,
                    'status' => $inquiry->status,
                    'created_at' => $inquiry->created_at?->toIso8601String(),
                ])
                ->all()
            : [];

        return view('admin.dashboard', [
            'whatsappOrders' => $this->orderStore->all(),
            'serverReviews' => $this->reviewStore->all(),
            'catalogProducts' => $catalogData['products'],
            'catalogCategories' => $catalogData['categories'],
            'catalogBrands' => $catalogData['brands'],
            'dbAccounts' => $dbAccounts,
            'dbImages' => $dbImages,
            'dbInquiries' => $dbInquiries,
            'dashboardUser' => [
                'name' => (string) ($sessionUser['name'] ?? config('yudindo.admin.name')),
                'email' => (string) ($sessionUser['email'] ?? config('yudindo.admin.email')),
                'role' => $role,
                'is_admin' => $role === 'admin',
            ],
        ]);
    }

    /**
     * Build dashboard products, categories, and brands from database (with static fallback).
     *
     * @return array{
     *     products: array<int, array<string, mixed>>,
     *     categories: array<int, array{id: int, name: string, description: string}>,
     *     brands: array<int, array{id: int, name: string, warranty: string}>
     * }
     */
    private function buildSyncedCatalogData(): array
    {
        if (Schema::hasTable('products') && Product::query()->exists()) {
            $products = Product::query()
                ->with(['category', 'brand', 'primaryImage'])
                ->orderBy('placement')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Product $product): array => [
                    'id' => $product->id,
                    'sku' => $product->sku,
                    'name' => $product->name,
                    'category' => $product->category?->name ?? 'Produk',
                    'brand' => $product->brand?->name ?? 'Generic',
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'negotiable' => $product->negotiable,
                    'image_url' => $product->primaryImage?->url,
                ])
                ->all();

            $categories = Category::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description ?? 'Koleksi perangkat elektronik pilihan Yudindo Elektrik.',
                ])
                ->all();

            $brands = Brand::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Brand $brand): array => [
                    'id' => $brand->id,
                    'name' => $brand->name,
                    'warranty' => $brand->warranty_info ?? 'Garansi Resmi & Layanan Yudindo',
                ])
                ->all();

            return [
                'products' => $products,
                'categories' => $categories,
                'brands' => $brands,
            ];
        }

        $stockPattern = [14, 9, 4, 12, 16, 3, 11, 18, 22, 5, 6, 8, 15, 7, 10, 4, 19, 25, 13, 8, 24, 17, 11, 9];
        $categoryMap = [
            'peralatan-dapur' => ['name' => 'Peralatan Dapur', 'description' => 'Rice cooker, blender, panci listrik, dan teko elektrik harian.'],
            'lampu-pencahayaan' => ['name' => 'Lampu & Pencahayaan', 'description' => 'Bohlam LED MEGAMAN, downlight plafon, dan lampu jalan tenaga surya Philips.'],
            'home-audio' => ['name' => 'Home Audio', 'description' => 'Speaker Bluetooth JBL, subwoofer 2.1 Kisonli, mic wireless Kimiso, dan kabel audio Lumment.'],
            'tv-digital' => ['name' => 'TV Digital & Antena', 'description' => 'Set Top Box Matrix DVB-T2 Full HD dan antena digital Finito.'],
            'aksesoris-listrik' => ['name' => 'Kelistrikan & Perkakas', 'description' => 'Bor cordless Blackfoot, kabel NYM SNI, soft start Vextra, tespen ANENG, dan stop kontak.'],
            'pendingin' => ['name' => 'Kipas & Pendingin', 'description' => 'Kipas angin Krisbow dan kipas rumah tangga hemat daya.'],
            'energy' => ['name' => 'Energy & Baterai', 'description' => 'Baterai harian Teknox dan perlengkapan daya elektronik.'],
            'pencahayaan' => ['name' => 'Lampu & Pencahayaan', 'description' => 'Bohlam LED, downlight plafon, dan lampu tenaga surya.'],
        ];

        $products = [];
        $id = 1;

        foreach (ShopController::staticCatalogItems() as $item) {
            $catSlug = (string) ($item['category'] ?? 'aksesoris-listrik');
            $catName = $categoryMap[$catSlug]['name'] ?? ucwords(str_replace('-', ' ', $catSlug));

            $products[] = [
                'id' => $id,
                'sku' => (string) ($item['sku'] ?? ('YUD-'.$id)),
                'name' => (string) ($item['name'] ?? ''),
                'category' => $catName,
                'brand' => (string) ($item['brand'] ?? 'Generic'),
                'price' => (int) ($item['price'] ?? 0),
                'stock' => $stockPattern[($id - 1) % count($stockPattern)],
                'negotiable' => (bool) ($item['negotiable'] ?? false),
            ];
            $id++;
        }

        foreach (config('yudindo.products', []) as $item) {
            $catSlug = (string) ($item['category'] ?? 'pendingin');
            $catName = $categoryMap[$catSlug]['name'] ?? (string) ($item['category_label'] ?? 'Produk Unggulan');

            $products[] = [
                'id' => $id,
                'sku' => (string) ($item['sku'] ?? ('HOME-'.$id)),
                'name' => (string) ($item['name'] ?? ''),
                'category' => $catName,
                'brand' => (string) ($item['brand'] ?? 'Generic'),
                'price' => (int) ($item['price'] ?? 0),
                'stock' => $stockPattern[($id - 1) % count($stockPattern)],
                'negotiable' => false,
            ];
            $id++;
        }

        $categories = [];
        $seenCategories = [];
        $catId = 1;

        foreach ($products as $product) {
            $name = $product['category'];
            if (isset($seenCategories[$name])) {
                continue;
            }
            $seenCategories[$name] = true;
            $desc = collect($categoryMap)->firstWhere('name', $name)['description']
                ?? 'Koleksi perangkat elektronik pilihan Yudindo Elektrik.';

            $categories[] = [
                'id' => $catId++,
                'name' => $name,
                'description' => $desc,
            ];
        }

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
            'Generic' => 'Garansi Toko Yudindo 30 Hari',
        ];

        $brands = [];
        $seenBrands = [];
        $brandId = 1;

        foreach ($products as $product) {
            $brandName = $product['brand'];
            if (isset($seenBrands[$brandName])) {
                continue;
            }
            $seenBrands[$brandName] = true;

            $brands[] = [
                'id' => $brandId++,
                'name' => $brandName,
                'warranty' => $warrantyMap[$brandName] ?? 'Garansi Resmi & Layanan Yudindo',
            ];
        }

        return [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
        ];
    }
}
