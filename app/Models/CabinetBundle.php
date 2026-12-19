<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CabinetBundle extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'subtitle',
        'slots_count',
        'bundle_price',
        'compare_at_price',
        'packaging_label',
        'pickup_location',
        'is_default',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'slots_count' => 'integer',
            'bundle_price' => 'integer',
            'compare_at_price' => 'integer',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_default')->orderBy('id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
