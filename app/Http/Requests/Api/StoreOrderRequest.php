<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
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
            'mode' => ['required', 'string', Rule::in(['atelier', 'cabinet'])],
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:24', 'regex:/^[0-9+\-\s()]{9,24}$/'],
            'delivery_method' => ['sometimes', 'string', Rule::in(['delivery', 'pickup'])],
            'shipping_address' => ['nullable', 'string', 'max:500', 'required_if:delivery_method,delivery'],
            'city' => ['nullable', 'string', 'max:80', 'required_if:delivery_method,delivery'],
            'notes' => ['nullable', 'string', 'max:500'],

            // Mode Atelier
            'garment_style_slug' => ['required_if:mode,atelier', 'nullable', 'string', Rule::exists('garment_styles', 'slug')->where('is_active', true)],
            'fabric_slug' => ['required_if:mode,atelier', 'nullable', 'string', Rule::exists('fabrics', 'slug')->where('is_active', true)],
            'base_color_slug' => ['required_if:mode,atelier', 'nullable', 'string', Rule::exists('base_colors', 'slug')->where('is_active', true)],
            'panel_placement_slug' => ['required_if:mode,atelier', 'nullable', 'string', Rule::exists('panel_placements', 'slug')->where('is_active', true)],
            'order_package_slug' => ['required_if:mode,atelier', 'nullable', 'string', Rule::exists('order_packages', 'slug')->where('is_active', true)],
            'packaging_addon_slugs' => ['sometimes', 'array', 'max:6'],
            'packaging_addon_slugs.*' => ['string', 'distinct', Rule::exists('packaging_addons', 'slug')->where('is_active', true)],

            // Mode Cabinet
            'cabinet_bundle_slug' => ['nullable', 'string', Rule::exists('cabinet_bundles', 'slug')->where('is_active', true)],
            'fabric_slugs' => ['required_if:mode,cabinet', 'nullable', 'array', 'min:1', 'max:6'],
            'fabric_slugs.*' => ['string', Rule::exists('fabrics', 'slug')->where('is_active', true)],

            'promo_code' => ['nullable', 'string', 'max:32'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi untuk pilihan ini.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute maksimal :max karakter.',
            'regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, atau awalan +.',
            'exists' => ':attribute yang dipilih tidak tersedia.',
            'in' => ':attribute tidak valid.',
            'array' => ':attribute harus berupa daftar.',
            'fabric_slugs.max' => 'Maksimal 6 gulungan kain dalam satu kotak hampers.',
            'fabric_slugs.*.exists' => 'Gulungan kain yang dipilih tidak tersedia.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'mode' => 'Mode pesanan',
            'customer_name' => 'Nama lengkap',
            'customer_phone' => 'Nomor WhatsApp',
            'delivery_method' => 'Metode pengiriman',
            'shipping_address' => 'Alamat lengkap',
            'city' => 'Kota tujuan',
            'notes' => 'Catatan',
            'garment_style_slug' => 'Model busana',
            'fabric_slug' => 'Kain wastra',
            'base_color_slug' => 'Warna pendamping',
            'panel_placement_slug' => 'Penempatan motif',
            'order_package_slug' => 'Paket pesanan',
            'packaging_addon_slugs' => 'Kemasan & ekstra',
            'cabinet_bundle_slug' => 'Paket hampers',
            'fabric_slugs' => 'Gulungan kain',
            'promo_code' => 'Kode promo',
        ];
    }
}
