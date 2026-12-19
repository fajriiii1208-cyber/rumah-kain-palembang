<?php

/*
 * Peta siluet busana (svg_key => jalur SVG).
 * Dipakai bersama oleh pratinjau baki (garment-svg.blade.php)
 * dan medali roda (garment-medallion.blade.php).
 * ViewBox dasar desain: 0 0 260 220.
 *
 * Pemakaian di Blade:
 *   @php $garments = require base_path('resources/data/garment_shapes.php'); @endphp
 */

return [
    'jacket_men' => [
        'paths' => [
            'M84 34 L110 26 L130 42 L150 26 L176 34 L202 52 L192 98 L178 90 L180 172 L80 172 L82 90 L68 98 L58 52 Z',
        ],
        'details' => [
            'M110 26 L124 44 L118 70',
            'M150 26 L136 44 L142 70',
            'M130 42 L130 172',
            'M84 120 H104',
            'M156 120 H176',
        ],
        'inner' => 'M112 28 L130 54 L148 28 L140 24 L130 36 L120 24 Z',
        'buttons' => [[130, 86], [130, 108], [130, 130], [130, 152]],
    ],
    'gamis_asymmetric' => [
        'paths' => [
            'M98 34 L116 26 L130 38 L144 26 L162 34 L186 50 L196 98 L180 102 L172 70 L174 104 L208 192 L158 206 L130 196 L84 202 L52 186 L86 104 L88 70 L80 102 L64 98 L74 50 Z',
        ],
        'details' => [
            'M130 38 L130 102',
            'M96 100 Q130 112 164 100',
            'M104 112 Q100 152 84 196',
            'M156 112 Q160 152 174 198',
        ],
        'inner' => 'M116 26 L130 44 L144 26 L136 22 L130 32 L124 22 Z',
        'buttons' => [],
    ],
    'tunic_colorblock' => [
        'paths' => [
            'M94 34 L114 26 L130 38 L146 26 L166 34 L190 50 L198 102 L182 104 L176 72 L176 114 L84 114 L84 72 L78 104 L62 102 L70 50 Z',
            'M84 118 H176 L194 198 H66 Z',
        ],
        'details' => [
            'M130 38 L130 114',
            'M84 114 H176',
            'M108 118 L96 198',
            'M152 118 L164 198',
        ],
        'inner' => 'M116 26 L130 44 L144 26 L136 22 L130 32 L124 22 Z',
        'buttons' => [],
    ],
    'sarimbit_pair' => [
        'paths' => [
            'M52 34 L66 28 L76 38 L86 28 L100 34 L114 48 L118 76 L108 78 L102 62 L102 104 L112 182 L36 182 L46 104 L46 62 L40 78 L30 76 L34 48 Z',
            'M156 30 L172 24 L184 36 L196 24 L212 30 L228 46 L234 78 L222 80 L214 62 L214 112 L226 192 L142 192 L154 112 L154 62 L146 80 L134 78 L140 46 Z',
        ],
        'details' => [
            'M76 38 L76 104',
            'M68 70 H84',
            'M184 36 L184 112',
            'M174 74 H194',
        ],
        'inner' => '',
        'buttons' => [],
    ],
    'runway_structured' => [
        'paths' => [
            'M96 34 L114 24 L130 36 L146 24 L164 34 L206 40 L198 78 L178 72 L176 118 L208 142 L188 184 L134 168 L126 184 L92 168 L72 184 L52 142 L82 118 L82 72 L62 78 L54 40 Z',
        ],
        'details' => [
            'M114 24 L130 46 L146 24',
            'M130 36 L130 166',
            'M82 118 Q130 128 178 118',
            'M104 140 L98 170',
            'M156 140 L162 170',
        ],
        'inner' => 'M114 24 L130 46 L146 24 L138 20 L130 32 L122 20 Z',
        'buttons' => [[130, 70], [130, 92]],
    ],
    'shirt_men' => [
        'paths' => [
            'M92 36 L114 28 L130 44 L146 28 L168 36 L194 52 L186 114 L170 112 L172 184 L88 184 L90 112 L74 114 L66 52 Z',
        ],
        'details' => [
            'M114 28 L122 48 L130 46 L138 48 L146 28',
            'M130 46 L130 184',
            'M96 120 H118',
            'M142 120 H164',
        ],
        'inner' => '',
        'buttons' => [[130, 66], [130, 86], [130, 106], [130, 126], [130, 146], [130, 166]],
    ],
];
