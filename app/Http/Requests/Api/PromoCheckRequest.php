<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromoCheckRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:32'],
            'mode' => ['required', 'string', Rule::in(['atelier', 'cabinet'])],
            'subtotal' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode promo wajib diisi.',
            'code.max' => 'Kode promo maksimal 32 karakter.',
            'mode.required' => 'Mode pesanan wajib diisi.',
            'mode.in' => 'Mode pesanan tidak valid.',
            'subtotal.required' => 'Subtotal wajib diisi.',
            'subtotal.integer' => 'Subtotal harus berupa angka.',
            'subtotal.min' => 'Subtotal tidak boleh negatif.',
        ];
    }
}
