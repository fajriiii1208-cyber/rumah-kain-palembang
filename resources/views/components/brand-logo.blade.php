@props(['size' => 'md'])

@php
    $px = match ($size) {
        'sm' => 30,
        'lg' => 54,
        'xl' => 72,
        default => 38,
    };
    $uid = 'rk-logo-'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
@endphp

<svg
    {{ $attributes->merge(['class' => 'rk-brand-logo shrink-0']) }}
    width="{{ $px }}"
    height="{{ $px }}"
    viewBox="0 0 64 64"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    role="img"
    aria-label="Rumah Kain Palembang"
>
    <defs>
        <linearGradient id="{{ $uid }}-gold" x1="8" y1="6" x2="56" y2="60" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#FBF0CF"/>
            <stop offset="0.45" stop-color="#E7C86E"/>
            <stop offset="1" stop-color="#A47B1F"/>
        </linearGradient>
        <linearGradient id="{{ $uid }}-maroon" x1="10" y1="10" x2="54" y2="56" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#6E1430"/>
            <stop offset="1" stop-color="#2A0712"/>
        </linearGradient>
    </defs>
    {{-- Perisai songket --}}
    <path d="M32 3 58 13v20c0 14-11 23.5-26 29C17 56.5 6 47 6 33V13L32 3Z" fill="url(#{{ $uid }}-maroon)" stroke="url(#{{ $uid }}-gold)" stroke-width="2.4"/>
    <path d="M32 9.5 52 17.2V33c0 10.8-8.4 18.2-20 22.8C20.4 51.2 12 43.8 12 33V17.2L32 9.5Z" stroke="url(#{{ $uid }}-gold)" stroke-width="1" opacity="0.55"/>
    {{-- Atap rumah limas / kain tenun --}}
    <path d="M32 16 46 29H18L32 16Z" fill="url(#{{ $uid }}-gold)"/>
    <path d="M18 29h28v3H18z" fill="#E7C86E" opacity="0.9"/>
    {{-- Pilin songket --}}
    <path d="M22 38c3.3-3 6.6-3 10 0s6.7 3 10 0" stroke="#F3DF9F" stroke-width="2" stroke-linecap="round"/>
    <path d="M22 44c3.3-3 6.6-3 10 0s6.7 3 10 0" stroke="#D4AF37" stroke-width="1.6" stroke-linecap="round" opacity="0.85"/>
    <path d="M26 50h12" stroke="#E7C86E" stroke-width="1.6" stroke-linecap="round" opacity="0.8"/>
</svg>
