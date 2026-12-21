<?php

namespace App\Models;

use Database\Factories\WhatsappOrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_code',
    'user_id',
    'customer_name',
    'customer_phone',
    'customer_email',
    'shipping_address',
    'product_summary',
    'total_qty',
    'total_amount',
    'priority',
    'pic',
    'status',
    'source',
    'payment_method',
    'payment_status',
    'midtrans_order_id',
    'midtrans_transaction_id',
    'midtrans_payment_type',
    'snap_token',
    'snap_redirect_url',
    'paid_at',
    'payment_payload',
    'with_installation',
    'deadline_label',
    'reviewed_by',
    'reviewed_at',
])]
class WhatsappOrder extends Model
{
    /** @use HasFactory<WhatsappOrderFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_qty' => 'integer',
            'total_amount' => 'integer',
            'with_installation' => 'boolean',
            'paid_at' => 'datetime',
            'payment_payload' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * @return HasMany<WhatsappOrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(WhatsappOrderItem::class);
    }

    /**
     * Format the order into the array shape expected by the storefront & dashboard UI.
     *
     * @return array<string, mixed>
     */
    public function toDashboardArray(): array
    {
        $created = ($this->created_at ?? now())->copy()->timezone('Asia/Makassar');
        $reviewed = $this->reviewed_at?->copy()->timezone('Asia/Makassar');
        $paid = $this->paid_at?->copy()->timezone('Asia/Makassar');

        return [
            'id' => $this->order_code,
            'product' => $this->product_summary,
            'items' => $this->items->map(fn (WhatsappOrderItem $item): array => [
                'name' => $item->product_name,
                'sku' => $item->sku,
                'price' => $item->price,
                'qty' => $item->qty,
                'withInstallation' => $item->with_installation,
            ])->values()->all(),
            'total_qty' => $this->total_qty,
            'customer' => $this->customer_name,
            'customer_phone' => $this->customer_phone,
            'customer_email' => $this->customer_email,
            'shipping_address' => $this->shipping_address,
            'total' => $this->total_amount,
            'priority' => $this->priority,
            'pic' => $this->pic,
            'status' => $this->status,
            'source' => $this->source,
            'payment_method' => $this->payment_method ?? 'whatsapp',
            'payment_status' => $this->payment_status ?? 'unpaid',
            'midtrans_order_id' => $this->midtrans_order_id,
            'midtrans_transaction_id' => $this->midtrans_transaction_id,
            'midtrans_payment_type' => $this->midtrans_payment_type,
            'snap_token' => $this->snap_token,
            'snap_redirect_url' => $this->snap_redirect_url,
            'paid_at' => $paid?->toIso8601String(),
            'with_installation' => $this->with_installation,
            'date' => $created->format('d M Y'),
            'time' => $created->format('H:i').' WITA',
            'deadline' => $this->deadline_label,
            'created_at' => $created->toIso8601String(),
            'reviewed_at' => $reviewed?->toIso8601String(),
            'is_whatsapp_order' => true,
            'is_midtrans_order' => ($this->payment_method ?? 'whatsapp') === 'midtrans',
        ];
    }
}
