<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AtelierQuoteRequest extends FormRequest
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
            'garment_style_slug' => ['required', 'string', Rule::exists('garment_styles', 'slug')->where('is_active', true)],
            'fabric_slug' => ['required', 'string', Rule::exists('fabrics', 'slug')->where('is_active', true)],
            'base_color_slug' => ['required', 'string', Rule::exists('base_colors', 'slug')->where('is_active', true)],
            'panel_placement_slug' => ['required', 'string', Rule::exists('panel_placements', 'slug')->where('is_active', true)],
            'order_package_slug' => ['required', 'string', Rule::exists('order_packages', 'slug')->where('is_active', true)],
            'packaging_addon_slugs' => ['sometimes', 'array', 'max:6'],
            'packaging_addon_slugs.*' => ['string', 'distinct', Rule::exists('packaging_addons', 'slug')->where('is_active', true)],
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
            'required' => ':attribute wajib dipilih.',
            'exists' => ':attribute yang dipilih tidak tersedia atau sudah tidak aktif.',
            'array' => ':attribute harus berupa daftar pilihan.',
            'max' => ':attribute melebihi batas maksimum.',
            'distinct' => ':attribute tidak boleh dipilih lebih dari sekali.',
            'in' => ':attribute tidak valid.',
            'string' => ':attribute harus berupa teks.',
            'packaging_addon_slugs.*.exists' => 'Tambahan kemasan yang dipilih tidak tersedia.',
            'packaging_addon_slugs.*.distinct' => 'Tambahan kemasan tidak boleh duplikat.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'garment_style_slug' => 'Model busana',
            'fabric_slug' => 'Kain wastra',
            'base_color_slug' => 'Warna pendamping',
            'panel_placement_slug' => 'Penempatan motif',
            'order_package_slug' => 'Paket pesanan',
            'packaging_addon_slugs' => 'Kemasan & ekstra',
            'delivery_method' => 'Metode pengiriman',
            'city' => 'Kota tujuan',
            'promo_code' => 'Kode promo',
        ];
    }
}
