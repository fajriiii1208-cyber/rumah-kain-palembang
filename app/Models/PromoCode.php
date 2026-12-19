<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DiscountType;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromoCode extends Model
{
    protected $fillable = [
        'code',
        'title',
        'description',
        'discount_type',
        'discount_value',
        'min_subtotal',
        'max_discount',
        'applies_to_mode',
        'usage_limit',
        'used_count',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_type' => DiscountType::class,
            'discount_value' => 'integer',
            'min_subtotal' => 'integer',
            'max_discount' => 'integer',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Promo yang sedang berlaku: aktif, dalam rentang tanggal, dan kuota masih tersedia.
     */
    public function scopeCurrentlyValid(Builder $query): Builder
    {
        $now = now('Asia/Jakarta');

        return $query->where('is_active', true)
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->where(function (Builder $q) {
                $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit');
            });
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Apakah promo ini layak dipakai untuk mode & subtotal tertentu.
     */
    public function isEligibleFor(string $mode, int $subtotal, ?CarbonInterface $now = null): bool
    {
        $now = $now ? $now->copy()->timezone('Asia/Jakarta') : now('Asia/Jakarta');

        if (! $this->is_active) {
            return false;
        }

        if ($this->starts_at !== null && $this->starts_at->greaterThan($now)) {
            return false;
        }

        if ($this->ends_at !== null && $this->ends_at->lessThan($now)) {
            return false;
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }

        if ($this->applies_to_mode !== 'all' && $this->applies_to_mode !== $mode) {
            return false;
        }

        return $subtotal >= $this->min_subtotal;
    }

    /**
     * Hitung nominal potongan Rupiah bulat (tidak pernah negatif / melebihi subtotal).
     */
    public function calculateDiscount(int $subtotal): int
    {
        $subtotal = max(0, $subtotal);

        if ($subtotal <= 0) {
            return 0;
        }

        $discount = match ($this->discount_type) {
            DiscountType::PERCENT => (int) round($subtotal * ($this->discount_value / 100)),
            DiscountType::FIXED => (int) $this->discount_value,
        };

        if ($this->max_discount !== null) {
            $discount = min($discount, (int) $this->max_discount);
        }

        return max(0, min($discount, $subtotal));
    }
}
