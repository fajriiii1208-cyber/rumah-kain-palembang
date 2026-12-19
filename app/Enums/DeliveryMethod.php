<?php

declare(strict_types=1);

namespace App\Enums;

enum DeliveryMethod: string
{
    case DELIVERY = 'delivery';
    case PICKUP = 'pickup';

    public function label(): string
    {
        return match ($this) {
            self::DELIVERY => 'Kirim Ekspedisi',
            self::PICKUP => 'Ambil di Butik',
        };
    }
}
