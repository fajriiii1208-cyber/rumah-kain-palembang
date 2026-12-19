<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class OrderPackage extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'short_label',
        'description',
        'multiplier_sets',
        'meter_multiplier',
        'discount_percent',
        'tailoring_fee_per_set',
        'requires_tailoring',
        'badge_text',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'multiplier_sets' => 'integer',
            'meter_multiplier' => 'decimal:2',
            'discount_percent' => 'integer',
            'tailoring_fee_per_set' => 'integer',
            'requires_tailoring' => 'boolean',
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
