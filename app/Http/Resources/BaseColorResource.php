<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\BaseColor
 */
class BaseColorResource extends JsonResource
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
            'hex_code' => $this->hex_code,
            'shadow_hex' => $this->shadow_hex,
            'ink_contrast_hex' => $this->ink_contrast_hex,
            'swatch_family' => $this->swatch_family,
            'price_delta' => (int) $this->price_delta,
            'price_delta_formatted' => format_idr((int) $this->price_delta),
            'sort_order' => (int) $this->sort_order,
        ];
    }
}
