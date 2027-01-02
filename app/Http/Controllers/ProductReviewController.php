<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductReviewRequest;
use App\Models\AuditLog;
use App\Services\ProductReviewStore;
use Illuminate\Http\JsonResponse;

class ProductReviewController extends Controller
{
    public function __construct(public ProductReviewStore $reviewStore) {}

    /**
     * Store a newly submitted customer comment/review for a product.
     */
    public function store(StoreProductReviewRequest $request): JsonResponse
    {
        $review = $this->reviewStore->create($request->validated());

        return response()->json([
            'review' => $review,
            'message' => 'Komentar produk berhasil dikirim dan tercatat di dashboard admin.',
        ], 201);
    }

    /**
     * Toggle approval visibility of a product review from the admin dashboard.
     */
    public function toggleApproval(int $reviewId): JsonResponse
    {
        $updated = $this->reviewStore->toggleApproval($reviewId);

        if ($updated === null) {
            return response()->json([
                'message' => 'Ulasan produk tidak ditemukan.',
            ], 404);
        }

        AuditLog::record(
            request(),
            'review.toggled',
            'Mengubah status tampil ulasan #'.$reviewId.' menjadi '.(! empty($updated['approved']) ? 'Tampil' : 'Disembunyikan').'.',
            'Ulasan',
            'Ulasan #'.$reviewId,
        );

        return response()->json([
            'review' => $updated,
            'message' => 'Status ulasan berhasil diperbarui.',
        ]);
    }

    /**
     * Delete a product review from the admin dashboard.
     */
    public function destroy(int $reviewId): JsonResponse
    {
        $deleted = $this->reviewStore->delete($reviewId);

        if (! $deleted) {
            return response()->json([
                'message' => 'Ulasan produk tidak ditemukan.',
            ], 404);
        }

        AuditLog::record(
            request(),
            'review.deleted',
            'Menghapus ulasan produk #'.$reviewId.'.',
            'Ulasan',
            'Ulasan #'.$reviewId,
        );

        return response()->json([
            'message' => 'Ulasan produk berhasil dihapus.',
        ]);
    }
}
