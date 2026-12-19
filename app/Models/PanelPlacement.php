<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PanelPlacement extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'short_label',
        'description',
        'compatible_categories',
        'extra_meters',
        'price_delta',
        'svg_overlay_key',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'compatible_categories' => 'array',
            'extra_meters' => 'decimal:2',
            'price_delta' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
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
}
