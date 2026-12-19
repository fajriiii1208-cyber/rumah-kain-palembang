<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\GarmentStyle
 */
class GarmentStyleResource extends JsonResource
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
            'category' => $this->category->value,
            'category_label' => $this->category->label(),
            'occasion' => $this->occasion,
            'description' => $this->description,
            'base_price' => (int) $this->base_price,
            'base_price_formatted' => format_idr((int) $this->base_price),
            'base_meters' => (float) $this->base_meters,
            'svg_key' => $this->svg_key,
            'image_url' => $this->image_url,
            'accent_hex' => $this->accent_hex,
            'badge_text' => $this->badge_text,
            'sort_order' => (int) $this->sort_order,
            'is_featured' => (bool) $this->is_featured,
        ];
    }
}
