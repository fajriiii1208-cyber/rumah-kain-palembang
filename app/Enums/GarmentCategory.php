<?php

declare(strict_types=1);

namespace App\Enums;

enum GarmentCategory: string
{
    case PRIA = 'pria';
    case WANITA = 'wanita';
    case COUPLE = 'couple';
    case KAIN = 'kain';

    public function label(): string
    {
        return match ($this) {
            self::PRIA => 'Pria',
            self::WANITA => 'Wanita',
            self::COUPLE => 'Pasangan (Couple)',
            self::KAIN => 'Potongan Kain',
        };
    }
}
