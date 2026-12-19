<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\PackagingAddon
 */
class PackagingAddonResource extends JsonResource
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
            'addon_type' => $this->addon_type,
            'description' => $this->description,
            'price' => (int) $this->price,
            'price_formatted' => format_idr((int) $this->price),
            'box_color_hex' => $this->box_color_hex,
            'ribbon_hex' => $this->ribbon_hex,
            'svg_key' => $this->svg_key,
            'is_default' => (bool) $this->is_default,
            'sort_order' => (int) $this->sort_order,
        ];
    }
}
