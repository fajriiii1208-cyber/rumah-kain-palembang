<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Resources\BaseColorResource;
use App\Http\Resources\CabinetBundleResource;
use App\Http\Resources\FabricResource;
use App\Http\Resources\GarmentStyleResource;
use App\Http\Resources\OrderPackageResource;
use App\Http\Resources\PackagingAddonResource;
use App\Http\Resources\PanelPlacementResource;
use App\Models\BaseColor;
use App\Models\CabinetBundle;
use App\Models\Fabric;
use App\Models\GarmentStyle;
use App\Models\OrderPackage;
use App\Models\PackagingAddon;
use App\Models\PanelPlacement;
use App\Models\StoreSetting;

class CatalogService
{
    public const PUBLIC_SETTING_KEYS = [
        'store_name',
        'instagram_handle',
        'whatsapp_number',
        'store_city',
        'pickup_address',
        'pickup_hours',
        'promo_banner_text',
        'price_disclaimer',
    ];

    /**
     * Payload katalog publik — dipakai bersama oleh GET /api/catalog & hydration Blade.
     *
     * @return array<string, mixed>
     */
    public function getPublicPayload(): array
    {
        $settings = StoreSetting::query()
            ->whereIn('key', self::PUBLIC_SETTING_KEYS)
            ->pluck('value', 'key');

        return [
            'garment_styles' => GarmentStyleResource::collection(
                GarmentStyle::query()->active()->ordered()->get()
            )->resolve(),
            'fabrics' => FabricResource::collection(
                Fabric::query()->active()->ordered()->get()
            )->resolve(),
            'cabinet_fabrics' => FabricResource::collection(
                Fabric::query()->forCabinet()->get()
            )->resolve(),
            'base_colors' => BaseColorResource::collection(
                BaseColor::query()->active()->ordered()->get()
            )->resolve(),
            'panel_placements' => PanelPlacementResource::collection(
                PanelPlacement::query()->active()->ordered()->get()
            )->resolve(),
            'order_packages' => OrderPackageResource::collection(
                OrderPackage::query()->active()->ordered()->get()
            )->resolve(),
            'packaging_addons' => PackagingAddonResource::collection(
                PackagingAddon::query()->active()->ordered()->get()
            )->resolve(),
            'cabinet_bundles' => CabinetBundleResource::collection(
                CabinetBundle::query()->active()->ordered()->get()
            )->resolve(),
            'settings' => [
                'store_name' => $settings->get('store_name', config('rumahkain.store_name')),
                'instagram_handle' => $settings->get('instagram_handle', config('rumahkain.instagram_handle')),
                'whatsapp_number' => $settings->get('whatsapp_number', config('rumahkain.whatsapp_number')),
                'store_city' => $settings->get('store_city', config('rumahkain.city')),
                'pickup_address' => $settings->get('pickup_address', 'Butik Rumah Kain Palembang'),
                'pickup_hours' => $settings->get('pickup_hours', 'Senin–Sabtu, 09.00–20.00 WIB'),
                'promo_banner_text' => $settings->get('promo_banner_text', ''),
                'price_disclaimer' => $settings->get('price_disclaimer', ''),
            ],
        ];
    }
}
