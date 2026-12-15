<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImageRequest;
use App\Models\Image;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    /**
     * List stored images, optionally filtered by collection.
     */
    public function index(Request $request): JsonResponse
    {
        $collection = $request->query('collection');

        $images = Image::query()
            ->when(is_string($collection) && $collection !== '', fn ($query) => $query->where('collection', $collection))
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
                'width' => $image->width,
                'height' => $image->height,
                'is_primary' => $image->is_primary,
                'created_at' => $image->created_at?->toIso8601String(),
            ])
            ->values();

        return response()->json([
            'images' => $images,
        ]);
    }

    /**
     * Upload an image file to public storage and save its record in the images table.
     */
    public function store(StoreImageRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $file = $request->file('file');
        $collection = (string) ($validated['collection'] ?? 'general');
        $storedPath = Storage::disk('public')->putFile('uploads/'.$collection, $file);

        $dimensions = @getimagesize($file->getRealPath());
        $width = is_array($dimensions) ? ($dimensions[0] ?? null) : null;
        $height = is_array($dimensions) ? ($dimensions[1] ?? null) : null;

        $product = isset($validated['product_id'])
            ? Product::query()->find((int) $validated['product_id'])
            : null;

        $sessionUser = (array) $request->session()->get('yudindo.admin', []);
        $uploaderId = Auth::id() ?? (isset($sessionUser['id']) ? (int) $sessionUser['id'] : null);

        $image = Image::query()->create([
            'title' => $validated['title'] ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'alt_text' => $validated['alt_text'] ?? ($validated['title'] ?? $product?->name),
            'disk' => 'public',
            'path' => $storedPath,
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'width' => $width,
            'height' => $height,
            'collection' => $collection,
            'imageable_type' => $product !== null ? Product::class : null,
            'imageable_id' => $product?->id,
            'is_primary' => (bool) ($validated['is_primary'] ?? false),
            'uploaded_by' => $uploaderId,
        ]);

        if ($product !== null && ($image->is_primary || $product->primary_image_id === null)) {
            $product->forceFill(['primary_image_id' => $image->id])->save();
        }

        return response()->json([
            'image' => [
                'id' => $image->id,
                'title' => $image->title,
                'alt_text' => $image->alt_text,
                'collection' => $image->collection,
                'disk' => $image->disk,
                'path' => $image->path,
                'url' => $image->url,
                'mime_type' => $image->mime_type,
                'size_bytes' => $image->size_bytes,
                'width' => $image->width,
                'height' => $image->height,
                'is_primary' => $image->is_primary,
            ],
            'message' => 'Gambar berhasil diunggah dan disimpan ke database.',
        ], 201);
    }

    /**
     * Delete an image record and remove its uploaded file if stored on the public disk.
     */
    public function destroy(Image $image): JsonResponse
    {
        if ($image->disk === 'public' && $image->path !== '' && Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        $image->delete();

        return response()->json([
            'message' => 'Gambar berhasil dihapus.',
        ]);
    }
}
