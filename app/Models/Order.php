<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DeliveryMethod;
use App\Enums\OrderMode;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'buyer_id',
        'order_code',
        'mode',
        'status',
        'customer_name',
        'customer_phone',
        'delivery_method',
        'shipping_address',
        'city',
        'notes',
        'subtotal',
        'discount_amount',
        'packaging_fee',
        'shipping_estimate',
        'grand_total',
        'total_meters',
        'promo_code_id',
        'promo_code_snapshot',
        'cabinet_bundle_id',
        'config_snapshot',
        'whatsapp_url',
    ];

    protected function casts(): array
    {
        return [
            'mode' => OrderMode::class,
            'status' => OrderStatus::class,
            'delivery_method' => DeliveryMethod::class,
            'subtotal' => 'integer',
            'discount_amount' => 'integer',
            'packaging_fee' => 'integer',
            'shipping_estimate' => 'integer',
            'grand_total' => 'integer',
            'total_meters' => 'decimal:2',
            'config_snapshot' => 'array',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotIn('status', [OrderStatus::CANCELLED->value]);
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Buyer::class);
    }

    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function cabinetBundle(): BelongsTo
    {
        return $this->belongsTo(CabinetBundle::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('slot_index')->orderBy('id');
    }

    public function orderItems(): HasMany
    {
        return $this->items();
    }
}
