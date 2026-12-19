<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\OrderPackage
 */
class OrderPackageResource extends JsonResource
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
            'short_label' => $this->short_label,
            'description' => $this->description,
            'multiplier_sets' => (int) $this->multiplier_sets,
            'meter_multiplier' => (float) $this->meter_multiplier,
            'discount_percent' => (int) $this->discount_percent,
            'tailoring_fee_per_set' => (int) $this->tailoring_fee_per_set,
            'tailoring_fee_per_set_formatted' => format_idr((int) $this->tailoring_fee_per_set),
            'requires_tailoring' => (bool) $this->requires_tailoring,
            'badge_text' => $this->badge_text,
            'sort_order' => (int) $this->sort_order,
        ];
    }
}
