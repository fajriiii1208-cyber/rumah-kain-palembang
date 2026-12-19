@php
    $garments = require resource_path('data/garment_shapes.php');
@endphp

{{--
    Logo/siluet busana untuk medali roda pilihan (langkah Busana).
    Dirender di dalam <template x-for> Alpine, sehingga x-show memakai
    variabel lingkup `m` (medali) dari wheel.blade.php.
    Pemanggilan: @include('atelier.partials.garment-medallion')
--}}
<svg
    class="medallion-garment-svg"
    viewBox="24 12 212 204"
    preserveAspectRatio="xMidYMid meet"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
    focusable="false"
>
    @foreach ($garments as $key => $def)
        <g x-show="m.item.svg_key === '{{ $key }}'" x-cloak>
            {{-- Badan busana: warna aksen milik model --}}
            <g
                :fill="m.item.accent_hex || '#5A0F24'"
                fill-opacity="0.96"
                stroke="rgba(20, 4, 10, 0.55)"
                stroke-width="4"
                stroke-linejoin="round"
            >
                @foreach ($def['paths'] as $d)
                    <path d="{{ $d }}" />
                @endforeach
            </g>

            {{-- Kemeja dalam / kerah --}}
            @if ($def['inner'])
                <path d="{{ $def['inner'] }}" fill="#f6efe6" opacity="0.92" stroke="rgba(20, 4, 10, 0.4)" stroke-width="3" />
            @endif

            {{-- Garis jahit & detail --}}
            <g fill="none" stroke="rgba(251, 240, 207, 0.65)" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round">
                @foreach ($def['details'] as $d)
                    <path d="{{ $d }}" />
                @endforeach
            </g>

            {{-- Kancing emas --}}
            @foreach ($def['buttons'] as [$bx, $by])
                <circle cx="{{ $bx }}" cy="{{ $by }}" r="4.4" fill="#e7c86e" stroke="#7a5a1c" stroke-width="1.6" />
            @endforeach
        </g>
    @endforeach
</svg>
