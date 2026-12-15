<?php

namespace App\Models;

use Database\Factories\ProductReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'product_id',
    'user_id',
    'product_name',
    'customer_name',
    'rating',
    'comment',
    'approved',
])]
class ProductReview extends Model
{
    /** @use HasFactory<ProductReviewFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'approved' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Format the review into the array shape expected by the storefront & dashboard UI.
     *
     * @return array<string, mixed>
     */
    public function toStorefrontArray(): array
    {
        $created = ($this->created_at ?? now())->copy()->timezone('Asia/Makassar');

        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product' => $this->product_name,
            'customer' => $this->customer_name,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'approved' => $this->approved,
            'date' => $created->format('d M Y, H:i').' WITA',
            'created_at' => $created->toIso8601String(),
            'is_server_review' => true,
        ];
    }
}
