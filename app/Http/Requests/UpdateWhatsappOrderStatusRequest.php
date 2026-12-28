<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWhatsappOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    'Menunggu ACC',
                    'Menunggu Pembayaran',
                    'Lunas (Midtrans)',
                    'Diterima',
                    'Ditolak',
                    'In Review',
                    'Nego -18%',
                    'Proses Instalasi',
                    'Terkirim',
                    'Dibatalkan',
                ]),
            ],
            'shipping_courier' => ['nullable', 'string', 'max:80'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ];
    }
}
