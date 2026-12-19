<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Fabric
 */
class FabricResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'name' => $this->name,
            'short_label' => $this->short_label,
            'origin_type' => $this->origin_type,
            'description' => $this->description,
            'story_note' => $this->story_note,
            'price_per_piece' => (int) $this->price_per_piece,
            'price_per_piece_formatted' => format_idr((int) $this->price_per_piece),
            'price_addon_atelier' => (int) $this->price_addon_atelier,
            'price_addon_atelier_formatted' => format_idr((int) $this->price_addon_atelier),
            'meters_per_piece' => (float) $this->meters_per_piece,
            'width_cm' => (int) $this->width_cm,
            'primary_hex' => $this->primary_hex,
            'secondary_hex' => $this->secondary_hex,
            'motif_hex' => $this->motif_hex,
            'pattern_key' => $this->pattern_key,
            'image_url' => $this->image_url,
            'cabinet_enabled' => (bool) $this->cabinet_enabled,
            'cabinet_slot_order' => $this->cabinet_slot_order !== null ? (int) $this->cabinet_slot_order : null,
            'stock_qty' => (int) $this->stock_qty,
            'is_featured' => (bool) $this->is_featured,
            'sort_order' => (int) $this->sort_order,
        ];
    }
}
