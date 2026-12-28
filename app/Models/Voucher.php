<?php

namespace App\Models;

use Database\Factories\VoucherFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'code',
    'name',
    'description',
    'type',
    'value',
    'min_purchase',
    'max_discount',
    'usage_limit',
    'used_count',
    'starts_at',
    'expires_at',
    'is_active',
])]
class Voucher extends Model
{
    /** @use HasFactory<VoucherFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'min_purchase' => 'integer',
            'max_discount' => 'integer',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Evaluate whether this voucher applies to the given subtotal and return discount details.
     *
     * @return array{valid: bool, discount: int, message: string}
     */
    public function evaluateForSubtotal(int $subtotal): array
    {
        $now = now();

        if (! $this->is_active) {
            return [
                'valid' => false,
                'discount' => 0,
                'message' => 'Kode voucher ini sudah tidak aktif.',
            ];
        }

        if ($this->starts_at !== null && $now->lt($this->starts_at)) {
            return [
                'valid' => false,
                'discount' => 0,
                'message' => 'Periode promo voucher ini belum dimulai.',
            ];
        }

        if ($this->expires_at !== null && $now->gt($this->expires_at)) {
            return [
                'valid' => false,
                'discount' => 0,
                'message' => 'Kode voucher sudah kedaluwarsa.',
            ];
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return [
                'valid' => false,
                'discount' => 0,
                'message' => 'Kuota pemakaian kode voucher sudah habis.',
            ];
        }

        if ($subtotal < $this->min_purchase) {
            return [
                'valid' => false,
                'discount' => 0,
                'message' => 'Minimal belanja Rp '.number_format($this->min_purchase, 0, ',', '.').' untuk memakai voucher ini.',
            ];
        }

        if ($this->type === 'percent') {
            $discount = (int) round($subtotal * ($this->value / 100));
            if ($this->max_discount !== null && $this->max_discount > 0) {
                $discount = min($discount, $this->max_discount);
            }
        } else {
            $discount = (int) $this->value;
        }

        $discount = max(0, min($discount, $subtotal));

        return [
            'valid' => true,
            'discount' => $discount,
            'message' => 'Voucher '.$this->code.' berhasil diterapkan (-Rp '.number_format($discount, 0, ',', '.').').',
        ];
    }

    /**
     * Format voucher for dashboard and storefront API responses.
     *
     * @return array<string, mixed>
     */
    public function toSummaryArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type,
            'value' => $this->value,
            'min_purchase' => $this->min_purchase,
            'max_discount' => $this->max_discount,
            'usage_limit' => $this->usage_limit,
            'used_count' => $this->used_count,
            'starts_at' => $this->starts_at?->toIso8601String(),
            'expires_at' => $this->expires_at?->toIso8601String(),
            'is_active' => $this->is_active,
        ];
    }
}
