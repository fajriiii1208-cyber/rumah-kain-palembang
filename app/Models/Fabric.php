<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Fabric extends Model
{
    protected $fillable = [
        'slug',
        'sku',
        'name',
        'short_label',
        'origin_type',
        'description',
        'story_note',
        'price_per_piece',
        'price_addon_atelier',
        'meters_per_piece',
        'width_cm',
        'primary_hex',
        'secondary_hex',
        'motif_hex',
        'pattern_key',
        'image_path',
        'cabinet_enabled',
        'cabinet_slot_order',
        'stock_qty',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'price_per_piece' => 'integer',
            'price_addon_atelier' => 'integer',
            'meters_per_piece' => 'decimal:2',
            'width_cm' => 'integer',
            'cabinet_enabled' => 'boolean',
            'cabinet_slot_order' => 'integer',
            'stock_qty' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * 9 gulungan kain untuk drum carousel Lemari Hampers (Mode 2).
     */
    public function scopeForCabinet(Builder $query): Builder
    {
        return $query->active()
            ->where('cabinet_enabled', true)
            ->orderBy('cabinet_slot_order')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->image_path)) {
            return null;
        }

        $disk = Storage::disk('public');

        return $disk->exists($this->image_path) ? $disk->url($this->image_path) : null;
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
