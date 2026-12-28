<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWhatsappOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.name' => ['required', 'string', 'max:200'],
            'items.*.sku' => ['nullable', 'string', 'max:64'],
            'items.*.price' => ['required', 'integer', 'min:0'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.withInstallation' => ['nullable', 'boolean'],
            'total' => ['required', 'integer', 'min:0'],
            'customer' => ['nullable', 'string', 'max:120'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:32'],
            'shipping_address' => ['nullable', 'string', 'max:500'],
            'province' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:120'],
            'delivery_method' => ['nullable', 'string', 'in:standard,express'],
            'voucher_code' => ['nullable', 'string', 'max:40'],
            'source' => ['nullable', 'string', 'max:40'],
        ];
    }
}
