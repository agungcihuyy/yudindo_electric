<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreImageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'title' => ['nullable', 'string', 'max:160'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'collection' => ['nullable', 'string', Rule::in(['general', 'product', 'hero', 'pillar', 'brand', 'banner', 'avatar', 'store'])],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'is_primary' => ['nullable', 'boolean'],
        ];
    }
}
