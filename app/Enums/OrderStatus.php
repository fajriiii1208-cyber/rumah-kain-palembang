<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case PACKING = 'packing';
    case SHIPPED = 'shipped';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Konfirmasi',
            self::CONFIRMED => 'Dikonfirmasi',
            self::PACKING => 'Sedang Dikemas',
            self::SHIPPED => 'Dalam Pengiriman',
            self::COMPLETED => 'Selesai',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    /**
     * Nama token warna semantik untuk badge status di UI & Panel Penjual.
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING => '--rk-warning',
            self::CONFIRMED => '--rk-info',
            self::PACKING => '--rk-gold-500',
            self::SHIPPED => '--rk-info',
            self::COMPLETED => '--rk-success',
            self::CANCELLED => '--rk-danger',
        };
    }
}
