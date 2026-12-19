<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\PanelPlacement
 */
class PanelPlacementResource extends JsonResource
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
            'compatible_categories' => $this->compatible_categories ?? [],
            'extra_meters' => (float) $this->extra_meters,
            'price_delta' => (int) $this->price_delta,
            'price_delta_formatted' => format_idr((int) $this->price_delta),
            'svg_overlay_key' => $this->svg_overlay_key,
            'sort_order' => (int) $this->sort_order,
        ];
    }
}
