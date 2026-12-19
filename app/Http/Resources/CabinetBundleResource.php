<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\CabinetBundle
 */
class CabinetBundleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'subtitle' => $this->subtitle,
            'slots_count' => (int) $this->slots_count,
            'bundle_price' => (int) $this->bundle_price,
            'bundle_price_formatted' => format_idr((int) $this->bundle_price),
            'compare_at_price' => $this->compare_at_price !== null ? (int) $this->compare_at_price : null,
            'compare_at_price_formatted' => $this->compare_at_price !== null ? format_idr((int) $this->compare_at_price) : null,
            'packaging_label' => $this->packaging_label,
            'pickup_location' => $this->pickup_location,
            'is_default' => (bool) $this->is_default,
        ];
    }
}
