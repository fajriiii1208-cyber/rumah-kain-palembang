<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderMode: string
{
    case ATELIER = 'atelier';
    case CABINET = 'cabinet';

    public function label(): string
    {
        return match ($this) {
            self::ATELIER => 'Meja Rancang Busana',
            self::CABINET => 'Lemari Hampers 6 Gulungan',
        };
    }
}
