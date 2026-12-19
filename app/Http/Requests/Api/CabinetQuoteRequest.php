<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CabinetQuoteRequest extends FormRequest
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
            'cabinet_bundle_slug' => ['nullable', 'string', Rule::exists('cabinet_bundles', 'slug')->where('is_active', true)],
            'fabric_slugs' => ['required', 'array', 'min:1', 'max:6'],
            'fabric_slugs.*' => ['string', Rule::exists('fabrics', 'slug')->where('is_active', true)],
            'delivery_method' => ['sometimes', 'string', Rule::in(['delivery', 'pickup'])],
            'city' => ['nullable', 'string', 'max:80'],
            'promo_code' => ['nullable', 'string', 'max:32'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'fabric_slugs.required' => 'Pilih minimal satu gulungan kain untuk kotak hampers.',
            'fabric_slugs.array' => 'Daftar gulungan kain tidak valid.',
            'fabric_slugs.min' => 'Pilih minimal 1 gulungan kain.',
            'fabric_slugs.max' => 'Maksimal 6 gulungan kain dalam satu kotak hampers.',
            'fabric_slugs.*.exists' => 'Gulungan kain yang dipilih tidak tersedia atau sudah tidak aktif.',
            'cabinet_bundle_slug.exists' => 'Paket hampers yang dipilih tidak tersedia.',
            'delivery_method.in' => 'Metode pengiriman tidak valid.',
            'promo_code.max' => 'Kode promo maksimal 32 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'cabinet_bundle_slug' => 'Paket hampers',
            'fabric_slugs' => 'Gulungan kain',
            'delivery_method' => 'Metode pengiriman',
            'city' => 'Kota tujuan',
            'promo_code' => 'Kode promo',
        ];
    }
}
