<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateMidtransCheckoutRequest extends FormRequest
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
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'min:8', 'max:32'],
            'shipping_address' => ['nullable', 'string', 'max:500'],
            'province' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:120'],
            'delivery_method' => ['nullable', 'string', 'in:standard,express'],
            'shipping_cost' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'voucher_code' => ['nullable', 'string', 'max:40'],
            'payment_channel' => ['nullable', 'string', 'in:all,qris,gopay,shopeepay,bca_va,bri_va,bni_va,echannel,bank_transfer,credit_card'],
            'card_token_id' => ['nullable', 'string', 'max:120'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.name' => ['required', 'string', 'max:200'],
            'items.*.sku' => ['nullable', 'string', 'max:64'],
            'items.*.price' => ['required', 'integer', 'min:1'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.withInstallation' => ['nullable', 'boolean'],
            'source' => ['nullable', 'string', 'max:40'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'Nama lengkap wajib diisi untuk melanjutkan pembayaran.',
            'customer_email.required' => 'Alamat email wajib diisi untuk menerima bukti pembayaran.',
            'customer_email.email' => 'Format alamat email tidak valid.',
            'customer_phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'items.required' => 'Keranjang pesanan tidak boleh kosong.',
            'items.min' => 'Pilih minimal 1 produk sebelum melanjutkan pembayaran.',
        ];
    }
}
