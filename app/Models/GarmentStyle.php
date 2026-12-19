<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\GarmentCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GarmentStyle extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'short_label',
        'category',
        'occasion',
        'description',
        'base_price',
        'base_meters',
        'svg_key',
        'image_path',
        'accent_hex',
        'badge_text',
        'sort_order',
        'is_active',
        'is_featured',
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'category' => GarmentCategory::class,
            'base_price' => 'integer',
            'base_meters' => 'decimal:2',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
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
     * URL foto asli busana dari disk public, atau null bila belum diunggah
     * (frontend otomatis memakai ilustrasi SVG prosedural).
     */
    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->image_path)) {
            return null;
        }

        $disk = Storage::disk('public');

        return $disk->exists($this->image_path) ? $disk->url($this->image_path) : null;
    }
}
