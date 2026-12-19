<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FlyerSection extends Model
{
    protected $fillable = [
        'anchor',
        'nav_label',
        'badge_text',
        'badge_tone',
        'title',
        'subtitle',
        'cta_text',
        'cta_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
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

    public function items(): HasMany
    {
        return $this->hasMany(FlyerItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getDomIdAttribute(): string
    {
        return filled($this->anchor) ? 'seksi-'.$this->anchor : '';
    }
}
