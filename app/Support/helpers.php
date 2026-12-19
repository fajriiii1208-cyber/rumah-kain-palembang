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

if (! function_exists('rk_link')) {
    /**
     * Normalisasi tautan bebas dari Panel Penjual menjadi URL yang aman untuk tag <a>.
     * Menerima path relatif ("/...", "#...", "?..." ), URL http(s), mailto:, dan tel:.
     */
    function rk_link(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        if (str_starts_with($value, '#') || str_starts_with($value, '/')) {
            return $value;
        }

        if (preg_match('#^(https?://|mailto:|tel:)#i', $value) === 1) {
            return $value;
        }

        if (str_starts_with($value, '?')) {
            return '/'.$value;
        }

        return 'https://'.$value;
    }
}

if (! function_exists('rk_link_is_external')) {
    /**
     * Apakah tautan hasil rk_link() mengarah ke situs luar (bukan domain aplikasi ini).
     */
    function rk_link_is_external(?string $href): bool
    {
        if (! is_string($href) || preg_match('#^https?://#i', $href) !== 1) {
            return false;
        }

        $host = parse_url($href, PHP_URL_HOST);
        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);

        return is_string($host) && $host !== '' && strcasecmp($host, (string) $appHost) !== 0;
    }
}

if (! function_exists('rk_whatsapp_url')) {
    /**
     * Bangun tautan wa.me dari nomor WhatsApp toko (0812... / 62812... / +62 812...).
     */
    function rk_whatsapp_url(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }
}
