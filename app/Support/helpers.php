<?php

use Illuminate\Support\Carbon;

if (! function_exists('format_idr')) {
    /**
     * Format angka Rupiah bulat: 1450000 => "Rp1.450.000".
     */
    function format_idr(int|float|string|null $amount): string
    {
        $value = (int) round((float) ($amount ?? 0));
        $sign = $value < 0 ? '-' : '';

        return $sign.'Rp'.number_format(abs($value), 0, ',', '.');
    }
}

if (! function_exists('format_meters')) {
    /**
     * Format panjang kain dalam meter dengan koma desimal Indonesia: 2.5 => "2,50 m".
     */
    function format_meters(int|float|string|null $meters): string
    {
        return number_format((float) ($meters ?? 0), 2, ',', '.').' m';
    }
}

if (! function_exists('rk_now')) {
    /**
     * Waktu saat ini pada zona Asia/Jakarta.
     */
    function rk_now(): Carbon
    {
        return Carbon::now('Asia/Jakarta');
    }
}
