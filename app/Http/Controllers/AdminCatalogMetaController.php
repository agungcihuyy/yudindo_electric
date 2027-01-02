<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\StoreSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCatalogMetaController extends Controller
{
    public function storeCategory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'kategori';
        $slug = $baseSlug;
        $counter = 2;
        while (Category::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        $nextOrder = ((int) Category::query()->max('sort_order')) + 1;

        $category = Category::query()->create([
            'slug' => $slug,
            'name' => trim($validated['name']),
            'description' => trim((string) ($validated['description'] ?? '')),
            'sort_order' => $nextOrder,
        ]);

        return response()->json([
            'message' => 'Kategori berhasil disimpan ke database.',
            'category' => [
                'id' => $category->id,
                'slug' => $category->slug,
                'name' => $category->name,
                'description' => (string) ($category->description ?? ''),
            ],
        ], 201);
    }

    public function updateCategory(Request $request, Category $category): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category->update([
            'name' => trim($validated['name']),
            'description' => trim((string) ($validated['description'] ?? '')),
        ]);

        return response()->json([
            'message' => 'Kategori diperbarui di database.',
            'category' => [
                'id' => $category->id,
                'slug' => $category->slug,
                'name' => $category->name,
                'description' => (string) ($category->description ?? ''),
            ],
        ]);
    }

    public function destroyCategory(Category $category): JsonResponse
    {
        $linkedCount = $category->products()->count();
        if ($linkedCount > 0) {
            return response()->json([
                'message' => "Kategori \"{$category->name}\" masih digunakan oleh {$linkedCount} produk. Pindahkan produk terlebih dahulu sebelum menghapus.",
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Kategori dihapus permanen dari database.',
        ]);
    }

    public function storeBrand(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'warranty' => ['nullable', 'string', 'max:255'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'brand';
        $slug = $baseSlug;
        $counter = 2;
        while (Brand::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        $nextOrder = ((int) Brand::query()->max('sort_order')) + 1;

        $brand = Brand::query()->create([
            'slug' => $slug,
            'name' => trim($validated['name']),
            'warranty_info' => trim((string) ($validated['warranty'] ?? 'Garansi Resmi Pabrikan')),
            'is_featured' => false,
            'sort_order' => $nextOrder,
        ]);

        return response()->json([
            'message' => 'Brand berhasil disimpan ke database.',
            'brand' => [
                'id' => $brand->id,
                'slug' => $brand->slug,
                'name' => $brand->name,
                'warranty' => (string) ($brand->warranty_info ?? 'Garansi Resmi'),
            ],
        ], 201);
    }

    public function updateBrand(Request $request, Brand $brand): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'warranty' => ['nullable', 'string', 'max:255'],
        ]);

        $brand->update([
            'name' => trim($validated['name']),
            'warranty_info' => trim((string) ($validated['warranty'] ?? '')),
        ]);

        return response()->json([
            'message' => 'Brand diperbarui di database.',
            'brand' => [
                'id' => $brand->id,
                'slug' => $brand->slug,
                'name' => $brand->name,
                'warranty' => (string) ($brand->warranty_info ?? 'Garansi Resmi'),
            ],
        ]);
    }

    public function destroyBrand(Brand $brand): JsonResponse
    {
        $linkedCount = $brand->products()->count();
        if ($linkedCount > 0) {
            return response()->json([
                'message' => "Brand \"{$brand->name}\" masih terhubung dengan {$linkedCount} produk. Ubah brand produk terlebih dahulu sebelum menghapus.",
            ], 422);
        }

        $brand->delete();

        return response()->json([
            'message' => 'Brand dihapus permanen dari database.',
        ]);
    }

    public function updateSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'storeName' => ['required', 'string', 'max:160'],
            'hours' => ['required', 'string', 'max:160'],
            'address' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:160'],
        ]);

        $map = [
            'store.name' => trim($validated['storeName']),
            'store.hours' => trim($validated['hours']),
            'store.address' => trim($validated['address']),
            'store.whatsapp' => trim($validated['whatsapp']),
            'store.email' => trim($validated['email']),
        ];

        foreach ($map as $key => $value) {
            StoreSetting::setValue($key, $value, 'store');
        }

        return response()->json([
            'message' => 'Pengaturan toko berhasil disimpan permanen ke database.',
            'settings' => [
                'storeName' => $map['store.name'],
                'hours' => $map['store.hours'],
                'address' => $map['store.address'],
                'whatsapp' => $map['store.whatsapp'],
                'email' => $map['store.email'],
            ],
        ]);
    }
}
