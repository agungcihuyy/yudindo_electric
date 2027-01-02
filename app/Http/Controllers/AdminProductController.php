<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Image;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    /**
     * Store a newly created product in the database catalog.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sku' => ['nullable', 'string', 'max:64', Rule::unique('products', 'sku')],
            'name' => ['required', 'string', 'min:2', 'max:180'],
            'category' => ['required', 'string', 'max:100'],
            'brand' => ['required', 'string', 'max:100'],
            'placement' => ['nullable', 'string', Rule::in(['shop', 'home', 'promo'])],
            'price' => ['required', 'integer', 'min:1000', 'max:999999999'],
            'original_price' => ['nullable', 'integer', 'min:0', 'max:999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:99999'],
            'negotiable' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'wattage' => ['nullable', 'string', 'max:64'],
            'highlight' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'warranty' => ['nullable', 'string', 'max:200'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'sku.unique' => 'SKU tersebut sudah digunakan produk lain.',
            'price.required' => 'Harga produk wajib diisi.',
            'stock.required' => 'Jumlah stok wajib diisi.',
        ]);

        $category = $this->resolveCategory($validated['category']);
        $brand = $this->resolveBrand($validated['brand']);
        $sku = trim((string) ($validated['sku'] ?? '')) !== ''
            ? strtoupper(trim((string) $validated['sku']))
            : 'YUD-'.strtoupper(Str::random(6));
        $slug = $this->generateUniqueSlug($validated['name']);
        $stock = (int) $validated['stock'];

        $primaryImageId = $this->resolveUploadedImage($request, $validated['name'], $validated['image_url'] ?? null);

        $product = Product::query()->create([
            'sku' => $sku,
            'name' => trim($validated['name']),
            'slug' => $slug,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'primary_image_id' => $primaryImageId,
            'placement' => $validated['placement'] ?? 'shop',
            'wattage' => $validated['wattage'] ?? null,
            'price' => (int) $validated['price'],
            'original_price' => isset($validated['original_price']) && (int) $validated['original_price'] > (int) $validated['price']
                ? (int) $validated['original_price']
                : null,
            'service_badge' => 'Garansi Resmi',
            'badge' => $stock > 0 ? 'READY STOK' : 'STOK HABIS',
            'highlight' => $validated['highlight'] ?? null,
            'description' => $validated['description'] ?? ($validated['highlight'] ?? null),
            'warranty' => $validated['warranty'] ?? 'Garansi Resmi & Layanan Yudindo Elektrik',
            'stock' => $stock,
            'stock_status' => $this->resolveStockStatus($stock),
            'stock_note' => $stock > 0 ? 'Tersedia di gerai Pedungan, Denpasar Selatan.' : 'Stok sedang habis.',
            'ready_pedungan' => $stock > 0,
            'negotiable' => $request->boolean('negotiable'),
            'popularity' => 80,
            'is_new' => true,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'sort_order' => (int) Product::query()->max('sort_order') + 1,
        ]);

        $product->load(['category', 'brand', 'primaryImage']);

        AuditLog::record(
            $request,
            'product.created',
            "Menambahkan produk baru {$product->name} ({$product->sku}) dengan harga Rp ".number_format($product->price, 0, ',', '.')." dan stok {$product->stock} unit.",
            'Produk',
            "{$product->name} ({$product->sku})",
            ['product_id' => $product->id, 'price' => $product->price, 'stock' => $product->stock],
        );

        return response()->json([
            'product' => $this->formatDashboardProduct($product),
            'message' => 'Produk baru berhasil disimpan ke database.',
        ], 201);
    }

    /**
     * Update an existing product in the database catalog.
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:64', Rule::unique('products', 'sku')->ignore($product->id)],
            'name' => ['required', 'string', 'min:2', 'max:180'],
            'category' => ['required', 'string', 'max:100'],
            'brand' => ['required', 'string', 'max:100'],
            'placement' => ['nullable', 'string', Rule::in(['shop', 'home', 'promo'])],
            'price' => ['required', 'integer', 'min:1000', 'max:999999999'],
            'original_price' => ['nullable', 'integer', 'min:0', 'max:999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:99999'],
            'negotiable' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'wattage' => ['nullable', 'string', 'max:64'],
            'highlight' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'warranty' => ['nullable', 'string', 'max:200'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:500'],
        ]);

        $category = $this->resolveCategory($validated['category']);
        $brand = $this->resolveBrand($validated['brand']);
        $stock = (int) $validated['stock'];

        $updates = [
            'sku' => strtoupper(trim($validated['sku'])),
            'name' => trim($validated['name']),
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'placement' => $validated['placement'] ?? $product->placement,
            'price' => (int) $validated['price'],
            'original_price' => isset($validated['original_price']) && (int) $validated['original_price'] > (int) $validated['price']
                ? (int) $validated['original_price']
                : null,
            'stock' => $stock,
            'stock_status' => $this->resolveStockStatus($stock),
            'stock_note' => $stock > 0 ? 'Tersedia di gerai Pedungan, Denpasar Selatan.' : 'Stok sedang habis.',
            'ready_pedungan' => $stock > 0,
            'negotiable' => $request->has('negotiable') ? $request->boolean('negotiable') : $product->negotiable,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $product->is_active,
        ];

        if (array_key_exists('wattage', $validated)) {
            $updates['wattage'] = $validated['wattage'];
        }
        if (array_key_exists('highlight', $validated)) {
            $updates['highlight'] = $validated['highlight'];
        }
        if (array_key_exists('description', $validated)) {
            $updates['description'] = $validated['description'];
        }
        if (array_key_exists('warranty', $validated)) {
            $updates['warranty'] = $validated['warranty'];
        }

        $newImageId = $this->resolveUploadedImage($request, $validated['name'], $validated['image_url'] ?? null);
        if ($newImageId !== null) {
            $updates['primary_image_id'] = $newImageId;
        }

        $product->forceFill($updates)->save();
        $product->load(['category', 'brand', 'primaryImage']);

        AuditLog::record(
            $request,
            'product.updated',
            "Memperbarui produk {$product->name} ({$product->sku}) — harga Rp ".number_format($product->price, 0, ',', '.').", stok {$product->stock} unit.",
            'Produk',
            "{$product->name} ({$product->sku})",
            ['product_id' => $product->id, 'price' => $product->price, 'stock' => $product->stock],
        );

        return response()->json([
            'product' => $this->formatDashboardProduct($product),
            'message' => 'Data produk berhasil diperbarui.',
        ]);
    }

    /**
     * Adjust product stock atomically (delta or direct stock value).
     */
    public function adjustStock(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'delta' => ['nullable', 'integer', 'between:-10000,10000'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'negotiable' => ['nullable', 'boolean'],
        ]);

        if (isset($validated['stock'])) {
            $newStock = (int) $validated['stock'];
        } elseif (isset($validated['delta'])) {
            $newStock = max(0, (int) $product->stock + (int) $validated['delta']);
        } else {
            $newStock = (int) $product->stock;
        }

        $updates = [
            'stock' => $newStock,
            'stock_status' => $this->resolveStockStatus($newStock),
            'ready_pedungan' => $newStock > 0,
        ];

        if ($request->has('negotiable')) {
            $updates['negotiable'] = $request->boolean('negotiable');
        }

        $previousStock = (int) $product->stock;
        $product->forceFill($updates)->save();
        $product->load(['category', 'brand', 'primaryImage']);

        AuditLog::record(
            $request,
            'product.stock_adjusted',
            "Mengubah stok {$product->name} ({$product->sku}) dari {$previousStock} menjadi {$newStock} unit.",
            'Produk',
            "{$product->name} ({$product->sku})",
            ['product_id' => $product->id, 'from' => $previousStock, 'to' => $newStock],
        );

        return response()->json([
            'product' => $this->formatDashboardProduct($product),
            'message' => 'Stok produk diperbarui menjadi '.$newStock.' unit.',
        ]);
    }

    /**
     * Delete a product from the database catalog.
     */
    public function destroy(Product $product): JsonResponse
    {
        $name = $product->name;
        $sku = $product->sku;
        $product->delete();

        AuditLog::record(
            request(),
            'product.deleted',
            "Menghapus produk {$name} ({$sku}) dari katalog database.",
            'Produk',
            "{$name} ({$sku})",
        );

        return response()->json([
            'message' => 'Produk "'.$name.'" berhasil dihapus dari database.',
        ]);
    }

    private function resolveCategory(string $name): Category
    {
        $trimmed = trim($name);
        $slug = Str::slug($trimmed) ?: 'produk';

        return Category::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $trimmed,
                'description' => 'Koleksi perangkat elektronik pilihan Yudindo Elektrik.',
                'is_active' => true,
            ],
        );
    }

    private function resolveBrand(string $name): Brand
    {
        $trimmed = trim($name);
        $slug = Str::slug($trimmed) ?: 'generic';

        return Brand::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $trimmed,
                'warranty_info' => 'Garansi Resmi & Layanan Yudindo Elektrik',
                'is_active' => true,
            ],
        );
    }

    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'produk-yudindo';
        $slug = $base;
        $counter = 2;

        while (Product::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function resolveUploadedImage(Request $request, string $title, ?string $imageUrl): ?int
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $storedPath = Storage::disk('public')->putFile('uploads/products', $file);

            $image = Image::query()->create([
                'title' => trim($title),
                'alt_text' => trim($title),
                'collection' => 'products',
                'disk' => 'public',
                'path' => $storedPath,
                'mime_type' => $file->getMimeType(),
                'size_bytes' => $file->getSize(),
                'uploaded_by' => Auth::id(),
            ]);

            return $image->id;
        }

        $trimmedUrl = trim((string) $imageUrl);
        if ($trimmedUrl !== '') {
            $isExternal = preg_match('#^https?://#i', $trimmedUrl) === 1;
            $image = Image::query()->create([
                'title' => trim($title),
                'alt_text' => trim($title),
                'collection' => 'products',
                'disk' => $isExternal ? 'external' : 'public_assets',
                'path' => $trimmedUrl,
                'uploaded_by' => Auth::id(),
            ]);

            return $image->id;
        }

        return null;
    }

    private function resolveStockStatus(int $stock): string
    {
        if ($stock <= 0) {
            return 'out_of_stock';
        }

        if ($stock <= 5) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    /**
     * @return array<string, mixed>
     */
    private function formatDashboardProduct(Product $product): array
    {
        return [
            'id' => $product->id,
            'sku' => $product->sku,
            'name' => $product->name,
            'slug' => $product->slug,
            'category' => $product->category?->name ?? 'Produk',
            'brand' => $product->brand?->name ?? 'Generic',
            'placement' => $product->placement,
            'price' => $product->price,
            'original_price' => $product->original_price,
            'stock' => $product->stock,
            'stock_status' => $product->stock_status,
            'negotiable' => $product->negotiable,
            'is_active' => $product->is_active,
            'highlight' => $product->highlight ?? '',
            'description' => $product->description ?? '',
            'image_url' => $product->primaryImage?->url,
        ];
    }
}
