@php
    $garments = require resource_path('data/garment_shapes.php');
    $uid = 'rk-g' . substr(md5(uniqid('garment', true)), 0, 7);
@endphp

<svg
    class="garment-svg w-full h-full"
    viewBox="0 0 260 220"
    preserveAspectRatio="xMidYMid meet"
    xmlns="http://www.w3.org/2000/svg"
    role="img"
    aria-label="Pratinjau busana pada baki"
>
    <defs>
        <linearGradient id="{{ $uid }}-base" x1="0" y1="0" x2="0.25" y2="1">
            <stop offset="0" :stop-color="$store.rk.selectedBaseColor?.hex_code || '#5A0F24'" />
            <stop offset="1" :stop-color="$store.rk.selectedBaseColor?.shadow_hex || '#29040E'" />
        </linearGradient>

        <pattern id="{{ $uid }}-motif" width="26" height="26" patternUnits="userSpaceOnUse">
            <rect width="26" height="26" :fill="$store.rk.selectedFabric?.primary_hex || '#B8532A'" />
            <path d="M13 2 24 13 13 24 2 13Z" fill="none" :stroke="$store.rk.selectedFabric?.motif_hex || '#F3DF9F'" stroke-width="1.5" />
            <circle cx="13" cy="13" r="2.6" :fill="$store.rk.selectedFabric?.motif_hex || '#F3DF9F'" />
            <circle cx="0" cy="0" r="1.5" :fill="$store.rk.selectedFabric?.motif_hex || '#F3DF9F'" />
            <circle cx="26" cy="0" r="1.5" :fill="$store.rk.selectedFabric?.motif_hex || '#F3DF9F'" />
            <circle cx="0" cy="26" r="1.5" :fill="$store.rk.selectedFabric?.motif_hex || '#F3DF9F'" />
            <circle cx="26" cy="26" r="1.5" :fill="$store.rk.selectedFabric?.motif_hex || '#F3DF9F'" />
            <image
                x="0" y="0" width="26" height="26" preserveAspectRatio="xMidYMid slice"
                :href="$store.rk.selectedFabric?.image_url || null"
                x-show="Boolean($store.rk.selectedFabric?.image_url)"
            />
        </pattern>

        <linearGradient id="{{ $uid }}-sheen" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#ffffff" stop-opacity="0.22" />
            <stop offset="0.5" stop-color="#ffffff" stop-opacity="0" />
            <stop offset="1" stop-color="#000000" stop-opacity="0.22" />
        </linearGradient>

        @foreach ($garments as $key => $def)
            <clipPath id="{{ $uid }}-clip-{{ $key }}">
                @foreach ($def['paths'] as $d)
                    <path d="{{ $d }}" />
                @endforeach
            </clipPath>
        @endforeach
    </defs>

    {{-- Siluet busana aktif dirender reaktif sesuai svg_key terpilih --}}
    @foreach ($garments as $key => $def)
        <g x-show="$store.rk.selectedGarment?.svg_key === '{{ $key }}'" @if ($key !== 'jacket_men') x-cloak @endif>
            {{-- Bayangan dasar --}}
            <g fill="url(#{{ $uid }}-base)" stroke="rgba(0,0,0,0.35)" stroke-width="1.2" stroke-linejoin="round">
                @foreach ($def['paths'] as $d)
                    <path d="{{ $d }}" />
                @endforeach
            </g>

            {{-- Kilau kain & lipatan --}}
            <g clip-path="url(#{{ $uid }}-clip-{{ $key }})">
                <rect x="20" y="0" width="220" height="220" fill="url(#{{ $uid }}-sheen)" opacity="0.75" />

                {{-- Panel motif wastra sesuai penempatan terpilih --}}
                <g clip-path="url(#{{ $uid }}-clip-{{ $key }})">
                    <g x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_chest_hem'" x-cloak>
                        <rect x="66" y="56" width="128" height="26" fill="url(#{{ $uid }}-motif)" opacity="0.95" />
                        <rect x="30" y="168" width="200" height="52" fill="url(#{{ $uid }}-motif)" opacity="0.95" />
                        <rect x="66" y="56" width="128" height="26" fill="none" stroke="#e7c86e" stroke-width="1.2" opacity="0.8" />
                    </g>
                    <g x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_asymmetric'" x-cloak>
                        <path d="M158 8 L246 8 L150 214 L66 214 Z" fill="url(#{{ $uid }}-motif)" opacity="0.95" />
                        <path d="M158 8 L66 214" fill="none" stroke="#e7c86e" stroke-width="1.4" opacity="0.85" />
                    </g>
                    <g x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_colorblock'" x-cloak>
                        <rect x="130" y="0" width="130" height="220" fill="url(#{{ $uid }}-motif)" opacity="0.95" />
                        <path d="M130 0 V220" fill="none" stroke="#e7c86e" stroke-width="1.4" opacity="0.85" />
                    </g>
                    <g x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_skirt_cuff'" x-cloak>
                        <rect x="108" y="0" width="44" height="220" fill="url(#{{ $uid }}-motif)" opacity="0.95" />
                        <rect x="104" y="0" width="4" height="220" fill="#e7c86e" opacity="0.7" />
                        <rect x="152" y="0" width="4" height="220" fill="#e7c86e" opacity="0.7" />
                    </g>
                    <g x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_runway_collar'" x-cloak>
                        <rect x="44" y="18" width="172" height="52" fill="url(#{{ $uid }}-motif)" opacity="0.95" />
                        <rect x="44" y="70" width="172" height="3" fill="#e7c86e" opacity="0.8" />
                    </g>
                </g>
            </g>

            {{-- Kemeja dalam / kerah --}}
            @if ($def['inner'])
                <path d="{{ $def['inner'] }}" fill="#f6efe6" opacity="0.92" stroke="rgba(0,0,0,0.3)" stroke-width="1" />
            @endif

            {{-- Garis jahit & detail --}}
            <g fill="none" :stroke="$store.rk.selectedBaseColor?.shadow_hex || '#29040E'" stroke-width="1.5" stroke-linecap="round" opacity="0.75">
                @foreach ($def['details'] as $d)
                    <path d="{{ $d }}" />
                @endforeach
            </g>

            {{-- Kancing --}}
            @foreach ($def['buttons'] as [$bx, $by])
                <circle cx="{{ $bx }}" cy="{{ $by }}" r="2.6" fill="#e7c86e" stroke="#7a5a1c" stroke-width="0.8" />
            @endforeach
        </g>
    @endforeach
</svg>
