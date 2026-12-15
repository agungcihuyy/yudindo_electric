<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'whatsapp_order_id',
    'product_id',
    'product_name',
    'sku',
    'price',
    'qty',
    'with_installation',
])]
class WhatsappOrderItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'qty' => 'integer',
            'with_installation' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<WhatsappOrder, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(WhatsappOrder::class, 'whatsapp_order_id');
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
