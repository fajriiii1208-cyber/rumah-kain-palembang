<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\BaseColor;
use App\Models\CabinetBundle;
use App\Models\Fabric;
use App\Models\GarmentStyle;
use App\Models\OrderPackage;
use App\Models\PackagingAddon;
use App\Models\PanelPlacement;
use Illuminate\Database\Eloquent\Collection;

class PricingService
{
    public function __construct(private readonly PromoService $promoService)
    {
    }

    /**
     * Estimasi ongkir sederhana berdasarkan metode & kota tujuan.
     */
    public function estimateShipping(string $deliveryMethod, ?string $city): int
    {
        if ($deliveryMethod === 'pickup') {
            return 0;
        }

        $rates = config('rumahkain.shipping', ['palembang' => 15000, 'sumsel' => 25000, 'other' => 38000]);
        $normalized = strtolower(trim((string) $city));

        if ($normalized === '') {
            return (int) $rates['other'];
        }

        if (str_contains($normalized, 'palembang')) {
            return (int) $rates['palembang'];
        }

        $sumselKeywords = [
            'sumatera selatan', 'sumsel', 'prabumulih', 'banyuasin', 'ogan', 'muara enim',
            'lubuk linggau', 'lubuklinggau', 'lahat', 'pagar alam', 'kayu agung', 'musi', 'empatsuku',
            'empat lawang', 'penukal', 'abat', 'pali', 'muara rupit', 'sekayu',
        ];

        foreach ($sumselKeywords as $keyword) {
            if (str_contains($normalized, $keyword)) {
                return (int) $rates['sumsel'];
            }
        }

        return (int) $rates['other'];
    }

    /**
     * Kalkulasi lengkap Mode 1 — Meja Rancang Busana (6 tahap).
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function quoteAtelier(array $payload): array
    {
        $garment = GarmentStyle::query()->active()->where('slug', $payload['garment_style_slug'] ?? '')->firstOrFail();
        $fabric = Fabric::query()->active()->where('slug', $payload['fabric_slug'] ?? '')->firstOrFail();
        $color = BaseColor::query()->active()->where('slug', $payload['base_color_slug'] ?? '')->firstOrFail();
        $panel = PanelPlacement::query()->active()->where('slug', $payload['panel_placement_slug'] ?? '')->firstOrFail();
        $package = OrderPackage::query()->active()->where('slug', $payload['order_package_slug'] ?? '')->firstOrFail();

        $requestedSlugs = array_values(array_unique(array_filter((array) ($payload['packaging_addon_slugs'] ?? []))));
        $addons = PackagingAddon::query()->active()->whereIn('slug', $requestedSlugs)->get();

        $packagingAddons = $addons->where('addon_type', 'packaging')->values();

        if ($packagingAddons->isEmpty()) {
            $defaultPackaging = PackagingAddon::query()->active()
                ->where('addon_type', 'packaging')
                ->where('is_default', true)
                ->first()
                ?? PackagingAddon::query()->active()->where('addon_type', 'packaging')->ordered()->first();

            if ($defaultPackaging) {
                $addons = $addons->push($defaultPackaging);
            }
        } elseif ($packagingAddons->count() > 1) {
            $firstPackagingSlug = $packagingAddons->first()->slug;
            $addons = $addons->reject(
                fn (PackagingAddon $addon) => $addon->addon_type === 'packaging' && $addon->slug !== $firstPackagingSlug
            );
        }

        $addons = $addons->sortBy(fn (PackagingAddon $addon) => sprintf('%03d-%03d', $addon->sort_order, $addon->id))->values();

        $sets = (int) $package->multiplier_sets;
        $singleSetBase = (int) $garment->base_price
            + (int) $fabric->price_addon_atelier
            + (int) $color->price_delta
            + (int) $panel->price_delta;

        $rawGarmentSubtotal = $singleSetBase * $sets;
        $packageDiscount = (int) round($rawGarmentSubtotal * ((int) $package->discount_percent / 100));
        $tailoringTotal = $package->requires_tailoring ? ((int) $package->tailoring_fee_per_set * $sets) : 0;
        $itemsSubtotal = ($rawGarmentSubtotal - $packageDiscount) + $tailoringTotal;

        $packagingFee = (int) $addons->where('addon_type', 'packaging')->sum('price');
        $addonsTotal = (int) $addons->whereIn('addon_type', ['accessory', 'card'])->sum('price');

        $subtotalBeforePromo = $itemsSubtotal + $addonsTotal;

        $deliveryMethod = ($payload['delivery_method'] ?? 'delivery') === 'pickup' ? 'pickup' : 'delivery';
        $shippingEstimate = $this->estimateShipping($deliveryMethod, $payload['city'] ?? null);

        $promoEval = $this->promoService->evaluate($payload['promo_code'] ?? null, 'atelier', $subtotalBeforePromo);
        $promoDiscount = (int) $promoEval['discount_amount'];

        $grandTotal = max(0, $subtotalBeforePromo - $promoDiscount + $packagingFee + $shippingEstimate);
        $totalMeters = round(((float) $garment->base_meters + (float) $panel->extra_meters) * (float) $package->meter_multiplier, 2);

        $lines = [];
        $pushLine = function (string $role, string $label, ?string $detail, int $qty, int $unitPrice, int $lineTotal, array $extra = []) use (&$lines): void {
            $lines[] = array_merge([
                'slot_index' => count($lines) + 1,
                'item_role' => $role,
                'label' => $label,
                'detail_text' => $detail,
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'formatted_unit_price' => format_idr($unitPrice),
                'line_total' => $lineTotal,
                'formatted_line_total' => format_idr($lineTotal),
            ], $extra);
        };

        $pushLine(
            'garment',
            $garment->name,
            "{$garment->short_label} · {$package->name} · {$sets} set",
            $sets,
            (int) $garment->base_price,
            (int) $garment->base_price * $sets,
            ['fabric_id' => null],
        );
        $pushLine(
            'fabric',
            $fabric->name,
            $fabric->price_addon_atelier > 0
                ? "Aksen kain wastra · {$fabric->sku}"
                : "Aksen kain wastra termasuk · {$fabric->sku}",
            $sets,
            (int) $fabric->price_addon_atelier,
            (int) $fabric->price_addon_atelier * $sets,
            ['fabric_id' => $fabric->id],
        );
        $pushLine(
            'color',
            $color->name,
            'Warna kain polos pendamping',
            $sets,
            (int) $color->price_delta,
            (int) $color->price_delta * $sets,
            ['fabric_id' => null],
        );
        $pushLine(
            'panel',
            $panel->name,
            'Penempatan motif · +'.number_format((float) $panel->extra_meters, 2, ',', '.').' m',
            $sets,
            (int) $panel->price_delta,
            (int) $panel->price_delta * $sets,
            ['fabric_id' => null],
        );

        if ($tailoringTotal > 0) {
            $pushLine(
                'package',
                "Jasa Pola & Jahit — {$package->name}",
                "{$sets} set × ".format_idr((int) $package->tailoring_fee_per_set),
                $sets,
                (int) $package->tailoring_fee_per_set,
                $tailoringTotal,
                ['fabric_id' => null],
            );
        }

        foreach ($addons as $addon) {
            $roleLabel = match ($addon->addon_type) {
                'packaging' => 'Kemasan',
                'accessory' => 'Aksesori',
                'card' => 'Kartu ucapan',
                default => 'Ekstra',
            };

            $pushLine(
                'addon',
                $addon->name,
                "{$roleLabel} · {$addon->short_label}",
                1,
                (int) $addon->price,
                (int) $addon->price,
                ['fabric_id' => null, 'addon_type' => $addon->addon_type],
            );
        }

        $summary = [
            'subtotal' => $subtotalBeforePromo,
            'package_discount' => $packageDiscount,
            'promo_discount' => $promoDiscount,
            'packaging_fee' => $packagingFee,
            'shipping_estimate' => $shippingEstimate,
            'grand_total' => $grandTotal,
            'total_meters' => $totalMeters,
            'bundle_savings' => 0,
            'raw_garment_subtotal' => $rawGarmentSubtotal,
            'tailoring_total' => $tailoringTotal,
            'addons_total' => $addonsTotal,
            'items_subtotal' => $itemsSubtotal,
            'single_set_base' => $singleSetBase,
            'sets' => $sets,
        ];

        $seedSource = implode('|', [
            'atelier',
            $garment->slug,
            $fabric->slug,
            $color->slug,
            $panel->slug,
            $package->slug,
            $addons->pluck('slug')->implode(','),
            $deliveryMethod,
        ]);

        return [
            'mode' => 'atelier',
            'is_complete' => true,
            'summary' => $summary,
            'formatted' => $this->formatSummary($summary),
            'promo' => $this->promoPayload($promoEval),
            'receipt_lines' => $lines,
            'barcode_seed' => 'RKP-AT-'.strtoupper(substr(hash('sha256', $seedSource), 0, 6)),
            'delivery_method' => $deliveryMethod,
            'city' => $payload['city'] ?? null,
        ];
    }

    /**
     * Kalkulasi lengkap Mode 2 — Lemari Hampers 6 Gulungan.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function quoteCabinet(array $payload): array
    {
        $bundle = null;

        if (! empty($payload['cabinet_bundle_slug'])) {
            $bundle = CabinetBundle::query()->active()->where('slug', $payload['cabinet_bundle_slug'])->first();
        }

        if (! $bundle) {
            $bundle = CabinetBundle::query()->active()->where('is_default', true)->first()
                ?? CabinetBundle::query()->active()->ordered()->firstOrFail();
        }

        $fabricSlugs = array_values(array_filter((array) ($payload['fabric_slugs'] ?? [])));
        $fabricsBySlug = Fabric::query()->active()->whereIn('slug', array_unique($fabricSlugs))->get()->keyBy('slug');

        /** @var Collection<int, Fabric> $selected */
        $selected = collect($fabricSlugs)
            ->map(fn (string $slug) => $fabricsBySlug->get($slug))
            ->filter()
            ->values();

        $slotsRequired = (int) $bundle->slots_count;
        $selectedCount = $selected->count();
        $isComplete = $selectedCount === $slotsRequired;
        $retailSum = (int) $selected->sum(fn (Fabric $fabric) => (int) $fabric->price_per_piece);

        if ($isComplete) {
            $subtotal = (int) $bundle->bundle_price;
            $bundleSavings = max(0, $retailSum - $subtotal);
        } else {
            $subtotal = $retailSum;
            $bundleSavings = 0;
        }

        $totalMeters = round((float) $selected->sum(fn (Fabric $fabric) => (float) $fabric->meters_per_piece), 2);

        $deliveryMethod = ($payload['delivery_method'] ?? 'pickup') === 'delivery' ? 'delivery' : 'pickup';
        $shippingEstimate = $this->estimateShipping($deliveryMethod, $payload['city'] ?? null);

        $promoEval = $this->promoService->evaluate($payload['promo_code'] ?? null, 'cabinet', $subtotal);
        $promoDiscount = (int) $promoEval['discount_amount'];

        $grandTotal = max(0, $subtotal - $promoDiscount + $shippingEstimate);

        $lines = [];

        foreach ($selected as $index => $fabric) {
            $retailPrice = (int) $fabric->price_per_piece;

            if ($isComplete) {
                $lines[] = [
                    'slot_index' => $index + 1,
                    'item_role' => 'bundle_slot',
                    'label' => $fabric->name,
                    'detail_text' => "Gulungan #".($index + 1)." · {$fabric->sku} · Termasuk paket (nilai eceran ".format_idr($retailPrice).')',
                    'qty' => 1,
                    'unit_price' => 0,
                    'formatted_unit_price' => format_idr(0),
                    'line_total' => 0,
                    'formatted_line_total' => 'Termasuk',
                    'fabric_id' => $fabric->id,
                    'fabric_slug' => $fabric->slug,
                ];
            } else {
                $lines[] = [
                    'slot_index' => $index + 1,
                    'item_role' => 'bundle_slot',
                    'label' => $fabric->name,
                    'detail_text' => "Gulungan #".($index + 1)." · {$fabric->sku} · {$fabric->short_label}",
                    'qty' => 1,
                    'unit_price' => $retailPrice,
                    'formatted_unit_price' => format_idr($retailPrice),
                    'line_total' => $retailPrice,
                    'formatted_line_total' => format_idr($retailPrice),
                    'fabric_id' => $fabric->id,
                    'fabric_slug' => $fabric->slug,
                ];
            }
        }

        if ($isComplete) {
            $lines[] = [
                'slot_index' => count($lines) + 1,
                'item_role' => 'bundle',
                'label' => $bundle->name,
                'detail_text' => $bundle->packaging_label.' · Hemat '.format_idr($bundleSavings).' dibanding eceran',
                'qty' => 1,
                'unit_price' => (int) $bundle->bundle_price,
                'formatted_unit_price' => format_idr((int) $bundle->bundle_price),
                'line_total' => (int) $bundle->bundle_price,
                'formatted_line_total' => format_idr((int) $bundle->bundle_price),
                'fabric_id' => null,
            ];
        }

        $summary = [
            'subtotal' => $subtotal,
            'package_discount' => 0,
            'promo_discount' => $promoDiscount,
            'packaging_fee' => 0,
            'shipping_estimate' => $shippingEstimate,
            'grand_total' => $grandTotal,
            'total_meters' => $totalMeters,
            'bundle_savings' => $bundleSavings,
            'retail_sum' => $retailSum,
            'selected_count' => $selectedCount,
            'slots_required' => $slotsRequired,
            'bundle_price' => (int) $bundle->bundle_price,
        ];

        $seedSource = implode('|', [
            'cabinet',
            $bundle->slug,
            $selected->pluck('slug')->implode(','),
            $deliveryMethod,
        ]);

        return [
            'mode' => 'cabinet',
            'is_complete' => $isComplete,
            'summary' => $summary,
            'formatted' => $this->formatSummary($summary),
            'promo' => $this->promoPayload($promoEval),
            'receipt_lines' => $lines,
            'barcode_seed' => 'RKP-CB-'.strtoupper(substr(hash('sha256', $seedSource), 0, 6)),
            'delivery_method' => $deliveryMethod,
            'city' => $payload['city'] ?? null,
            'bundle' => [
                'slug' => $bundle->slug,
                'name' => $bundle->name,
                'slots_count' => $slotsRequired,
                'packaging_label' => $bundle->packaging_label,
                'pickup_location' => $bundle->pickup_location,
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $summary
     * @return array<string, string>
     */
    private function formatSummary(array $summary): array
    {
        $formatted = [];

        foreach ($summary as $key => $value) {
            if (in_array($key, ['total_meters'], true)) {
                $formatted[$key] = format_meters((float) $value);
                $formatted['total_meters_raw'] = number_format((float) $value, 2, ',', '.');
            } elseif (is_int($value) || is_float($value)) {
                $formatted[$key] = format_idr((int) $value);
            }
        }

        return $formatted;
    }

    /**
     * @param  array{applied: bool, code: string|null, promo: \App\Models\PromoCode|null, discount_amount: int, message: string}  $eval
     * @return array{applied: bool, code: string|null, title: string|null, discount_amount: int, message: string}
     */
    private function promoPayload(array $eval): array
    {
        return [
            'applied' => (bool) $eval['applied'],
            'code' => $eval['code'] ?? null,
            'title' => $eval['promo']?->title,
            'discount_amount' => (int) $eval['discount_amount'],
            'message' => (string) $eval['message'],
        ];
    }
}
