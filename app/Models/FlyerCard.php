<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FlyerCard extends Model
{
    /**
     * Pilihan warna label / badge yang dipakai kartu sorotan, bagian, dan item.
     *
     * @var array<string, string>
     */
    public const TONES = [
        'red' => 'Merah',
        'black' => 'Hitam',
        'green' => 'Hijau',
        'blue' => 'Biru',
        'gold' => 'Emas',
    ];

    /**
     * @var array<string, string>
     */
    public const SIZES = [
        'large' => 'Kartu Besar',
        'small' => 'Kartu Kecil',
    ];

    protected $fillable = [
        'size',
        'badge_text',
        'badge_tone',
        'title',
        'subtitle',
        'image_path',
        'link_url',
        'sort_order',
        'is_active',
    ];

    protected $appends = ['image_url'];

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

    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->image_path)) {
            return null;
        }

        $disk = Storage::disk('public');

        return $disk->exists($this->image_path) ? $disk->url($this->image_path) : null;
    }
}
