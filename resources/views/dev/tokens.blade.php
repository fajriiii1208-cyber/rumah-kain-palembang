@extends('layouts.app')

@section('title', 'Inspeksi Design Tokens — Rumah Kain Palembang')
@section('body-class', 'rk-body rk-tokens-body antialiased')

@push('head')
    <meta name="robots" content="noindex, nofollow, noarchive">
    <style>
        body.rk-tokens-body {
            background:
                radial-gradient(70% 45% at 50% 0%, #4a0c1e 0%, #2a0712 55%, #14030a 100%);
            color: #fbf0cf;
            min-height: 100dvh;
        }
        .tk-swatch {
            border-radius: 14px;
            border: 1px solid rgba(231, 200, 110, 0.22);
            overflow: hidden;
            background: rgba(255, 247, 235, 0.04);
        }
        .tk-swatch-color { height: 64px; width: 100%; }
        .tk-swatch-meta { padding: 8px 10px; font-size: 10px; line-height: 1.35; }
        .tk-panel {
            border-radius: 20px;
            border: 1px solid rgba(231, 200, 110, 0.2);
            background: rgba(20, 4, 10, 0.5);
            padding: 20px;
        }
    </style>
@endpush

@section('content')
@php
    $swatches = [
        ['Maroon 950', '#2a0712', '--rk-maroon-950'],
        ['Maroon 900', '#3b0816', '--rk-maroon-900'],
        ['Maroon 800', '#4a0c1e', '--rk-maroon-800'],
        ['Maroon 700', '#5a0f24', '--rk-maroon-700'],
        ['Maroon 600', '#6e1430', '--rk-maroon-600'],
        ['Terracotta 500', '#b8532a', '--rk-terracotta-500'],
        ['Terracotta 400', '#c8643a', '--rk-terracotta-400'],
        ['Terracotta 300', '#e08a5f', '--rk-terracotta-300'],
        ['Gold 600', '#a47b1f', '--rk-gold-600'],
        ['Gold 500', '#c29a3b', '--rk-gold-500'],
        ['Gold 400', '#d4af37', '--rk-gold-400'],
        ['Gold 300', '#e7c86e', '--rk-gold-300'],
        ['Gold 200', '#f3df9f', '--rk-gold-200'],
        ['Gold 100', '#fbf0cf', '--rk-gold-100'],
        ['Brass Light', '#f0d998', '--rk-brass-light'],
        ['Brass Dark', '#7a5a1c', '--rk-brass-dark'],
        ['Linen 50', '#fbf7f1', '--rk-linen-50'],
        ['Linen 100', '#f6efe6', '--rk-linen-100'],
        ['Linen 200', '#efe4d6', '--rk-linen-200'],
        ['Ink 900', '#2b1b16', '--rk-ink-900'],
        ['Ink 600', '#5b453d', '--rk-ink-600'],
        ['Ink 400', '#8b746b', '--rk-ink-400'],
        ['Night Tile', '#161e33', '--rk-night-tile'],
        ['Night Grout', '#232e4b', '--rk-night-grout'],
        ['Night 900', '#0d1424', '--rk-night-900'],
        ['Night 800', '#111a2e', '--rk-night-800'],
        ['Lamp Amber', '#ffc478', '--rk-lamp-amber'],
        ['Success', '#3fa66b', '--rk-success'],
        ['Danger', '#c0392b', '--rk-danger'],
        ['Warning', '#d98e2b', '--rk-warning'],
        ['Info', '#4a7fb5', '--rk-info'],
        ['LED BG', '#120b18', '--rk-led-bg'],
        ['LED Amber', '#ffc96b', '--rk-led-amber'],
        ['LED Green', '#7df0a8', '--rk-led-green'],
    ];

    $audioCues = [
        ['tick', 'Tick', 'Klik roda / tombol'],
        ['fabric_place', 'Fabric Place', 'Kain ditempatkan ke slot'],
        ['lever_pull', 'Lever Pull', 'Tuas lemari ditarik'],
        ['roll_drop', 'Roll Drop', 'Gulungan jatuh ke baki'],
        ['lid_close', 'Lid Close', 'Tutup hardbox / kado'],
        ['stamp', 'Stamp', 'Segel nota / checkout'],
        ['checkout_chime', 'Checkout Chime', 'Pesanan berhasil dibuat'],
    ];
@endphp

<div class="mx-auto w-full max-w-[1180px] px-4 py-8 sm:px-6 lg:px-8">
    {{-- Kepala halaman --}}
    <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-[#e7c86e]">Rumah Kain Palembang · Hanya Lingkungan Lokal</p>
            <h1 class="mt-2 text-3xl font-black sm:text-4xl" style="font-family: var(--font-display); color: var(--rk-gold-100);">Inspeksi Design Tokens</h1>
            <p class="mt-1 max-w-2xl text-[12.5px] leading-relaxed text-[#fbf0cf]/70">
                Lembar audit visual untuk token warna <code class="font-mono-rk text-[#e7c86e]">--rk-*</code>, tipografi, 5 permukaan fisik, komponen Blade inti, helper Rupiah, dan 7 cue audio Web Audio API.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('home') }}" class="brass-btn brass-btn--gold brass-btn--sm">
                <x-icon name="arrow-left" size="14" /> Etalase Publik
            </a>
            <a href="{{ route('admin.dashboard') }}" class="brass-btn brass-btn--dark brass-btn--sm">
                <x-icon name="dashboard" size="14" /> Panel Penjual
            </a>
        </div>
    </header>

    {{-- 1. Warna --}}
    <section class="tk-panel mb-6">
        <div class="mb-4 flex items-center justify-between gap-3">
            <h2 class="text-lg font-black text-[#fbf0cf]" style="font-family: var(--font-display);">1 · Palet Warna Wastra</h2>
            <span class="font-mono-rk text-[10px] text-[#e7c86e]/70">{{ count($swatches) }} token</span>
        </div>
        <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
            @foreach ($swatches as [$name, $hex, $token])
                <div class="tk-swatch">
                    <div class="tk-swatch-color" style="background-color: var(--{{ $token }});"></div>
                    <div class="tk-swatch-meta">
                        <p class="font-bold text-[#fbf0cf]">{{ $name }}</p>
                        <p class="font-mono-rk text-[9.5px] text-[#e7c86e]/80">{{ $hex }}</p>
                        <p class="font-mono-rk text-[9px] text-[#fbf0cf]/45">{{ $token }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 2. Tipografi --}}
    <section class="tk-panel mb-6">
        <h2 class="mb-4 text-lg font-black text-[#fbf0cf]" style="font-family: var(--font-display);">2 · Tipografi</h2>
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            <div class="rounded-2xl border border-[#e7c86e]/15 bg-black/20 p-4">
                <p class="mb-1 font-mono-rk text-[9.5px] uppercase tracking-[0.16em] text-[#e7c86e]">Playfair Display · Display</p>
                <p class="text-3xl font-black leading-tight text-[#fbf0cf]" style="font-family: var(--font-display);">Rumah Kain Palembang</p>
                <p class="mt-1 text-[11px] text-[#fbf0cf]/55">Judul editorial, nama busana, angka total.</p>
            </div>
            <div class="rounded-2xl border border-[#e7c86e]/15 bg-black/20 p-4">
                <p class="mb-1 font-mono-rk text-[9.5px] uppercase tracking-[0.16em] text-[#e7c86e]">Plus Jakarta Sans · UI</p>
                <p class="text-[15px] font-bold leading-snug text-[#fbf0cf]">Pilih komponen rancangan wastra Anda</p>
                <p class="mt-1 text-[11.5px] leading-relaxed text-[#fbf0cf]/70">Teks antarmuka, label formulir, tombol, dan deskripsi produk.</p>
            </div>
            <div class="rounded-2xl border border-[#e7c86e]/15 bg-black/20 p-4">
                <p class="mb-1 font-mono-rk text-[9.5px] uppercase tracking-[0.16em] text-[#e7c86e]">JetBrains Mono · Angka</p>
                <p class="font-mono-rk text-2xl font-bold text-[#f3df9f]">Rp1.450.000</p>
                <p class="mt-1 font-mono-rk text-[11px] text-[#fbf0cf]/60">RKP-202612-AB12 · 4,75 m · 09.00–20.00 WIB</p>
            </div>
        </div>
    </section>

    {{-- 3. 5 Permukaan fisik --}}
    <section class="tk-panel mb-6">
        <h2 class="mb-4 text-lg font-black text-[#fbf0cf]" style="font-family: var(--font-display);">3 · Lima Permukaan Fisik</h2>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div class="surface-velvet-dark flex h-32 flex-col justify-end rounded-2xl p-3 text-[#fbf0cf]">
                <p class="text-[12px] font-extrabold">Velvet Dark</p>
                <p class="font-mono-rk text-[9px] opacity-70">.surface-velvet-dark</p>
            </div>
            <div class="surface-lacquer-maroon flex h-32 flex-col justify-end rounded-2xl p-3 text-[#fbf0cf]">
                <p class="text-[12px] font-extrabold">Lacquer Maroon</p>
                <p class="font-mono-rk text-[9px] opacity-70">.surface-lacquer-maroon</p>
            </div>
            <div class="surface-walnut-wood flex h-32 flex-col justify-end rounded-2xl p-3 text-[#fbf0cf]">
                <p class="text-[12px] font-extrabold">Walnut Wood</p>
                <p class="font-mono-rk text-[9px] opacity-70">.surface-walnut-wood</p>
            </div>
            <div class="surface-linen-paper flex h-32 flex-col justify-end rounded-2xl p-3 text-[#2b1b16]">
                <p class="text-[12px] font-extrabold">Linen Paper</p>
                <p class="font-mono-rk text-[9px] opacity-70">.surface-linen-paper</p>
            </div>
            <div class="surface-brushed-brass flex h-32 flex-col justify-end rounded-2xl p-3 text-[#2b1b16]">
                <p class="text-[12px] font-extrabold">Brushed Brass</p>
                <p class="font-mono-rk text-[9px] opacity-70">.surface-brushed-brass</p>
            </div>
        </div>
    </section>

    {{-- 4. Komponen & helper --}}
    <section class="tk-panel mb-6">
        <h2 class="mb-4 text-lg font-black text-[#fbf0cf]" style="font-family: var(--font-display);">4 · Komponen Blade &amp; Helper</h2>
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button" class="brass-btn brass-btn--gold brass-btn--md"><x-icon name="scissors" size="15" /> Gold MD</button>
                    <button type="button" class="brass-btn brass-btn--dark brass-btn--md"><x-icon name="shirt" size="15" /> Dark MD</button>
                    <button type="button" class="brass-btn brass-btn--ghost brass-btn--sm"><x-icon name="rotate-ccw" size="13" /> Ghost SM</button>
                    <button type="button" class="brass-btn brass-btn--gold brass-btn--sm" disabled>Disabled</button>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <x-gold-badge>Songket Premium</x-gold-badge>
                    <x-gold-badge>Hampers 6 Gulungan</x-gold-badge>
                    <x-gold-badge>Sejak 2014 · Palembang</x-gold-badge>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <x-brand-logo size="sm" />
                    <x-brand-logo size="md" />
                    <x-brand-logo size="lg" />
                </div>
                <x-promo-ribbon :text="'Disc akhir tahun · Gunakan kode AKHIRTAHUN untuk potongan 10%'" />
            </div>
            <div class="space-y-3">
                <div class="rounded-2xl border border-[#e7c86e]/15 bg-black/25 p-3.5 font-mono-rk text-[11.5px] leading-relaxed text-[#fbf0cf]/85">
                    <p><span class="text-[#e7c86e]">format_idr(1450000)</span> → {{ format_idr(1450000) }}</p>
                    <p><span class="text-[#e7c86e]">format_idr(0)</span> → {{ format_idr(0) }}</p>
                    <p><span class="text-[#e7c86e]">format_meters(4.75)</span> → {{ format_meters(4.75) }}</p>
                    <p><span class="text-[#e7c86e]">rk_now()->format(...)</span> → {{ rk_now()->format('d/m/Y H:i') }} WIB</p>
                    <p><span class="text-[#e7c86e]">locale / timezone</span> → {{ app()->getLocale() }} · {{ config('app.timezone') }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-[#fbf0cf]/80">
                    @foreach (['scissors', 'shirt', 'grid', 'package', 'gift', 'sparkles', 'ticket', 'message', 'shopping-bag', 'receipt', 'download', 'printer'] as $iconName)
                        <span class="grid h-9 w-9 place-items-center rounded-full border border-[#e7c86e]/20 bg-black/25" title="{{ $iconName }}">
                            <x-icon :name="$iconName" size="16" />
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Audio --}}
    <section class="tk-panel">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-black text-[#fbf0cf]" style="font-family: var(--font-display);">5 · Uji Cue Audio (Web Audio API)</h2>
                <p class="mt-1 text-[11.5px] text-[#fbf0cf]/60">7 cue disintesis prosedural lewat <code class="font-mono-rk text-[#e7c86e]">window.rkAudio.play(cue)</code> — tanpa file MP3/WAV.</p>
            </div>
            <button
                type="button"
                class="brass-btn brass-btn--ghost brass-btn--sm"
                onclick="(function(){ var m = window.rkAudio && window.rkAudio.toggleMute(); this.textContent = m ? 'Audio: Senyap (M)' : 'Audio: Aktif (M)'; }).call(this)"
            >
                Audio: Aktif (M)
            </button>
        </div>
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($audioCues as [$cue, $label, $desc])
                <button
                    type="button"
                    class="rk-token-cue group flex items-center gap-3 rounded-2xl border border-[#e7c86e]/25 bg-black/25 px-3.5 py-3 text-left transition hover:border-[#e7c86e]/60 hover:bg-black/40"
                    data-audio-cue="{{ $cue }}"
                    onclick="window.rkAudio && window.rkAudio.play('{{ $cue }}')"
                >
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gradient-to-b from-[#f3df9f] via-[#d4af37] to-[#a47b1f] text-[#2a0712]">
                        <x-icon name="volume-2" size="16" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-[12.5px] font-extrabold text-[#fbf0cf]">{{ $label }}</span>
                        <span class="block truncate text-[10px] text-[#fbf0cf]/55">{{ $desc }}</span>
                        <span class="block font-mono-rk text-[9px] text-[#e7c86e]/70">{{ $cue }}</span>
                    </span>
                </button>
            @endforeach
        </div>
    </section>

    <footer class="mt-8 text-center text-[10px] text-[#fbf0cf]/45">
        Halaman ini hanya tersedia saat <code class="font-mono-rk">APP_ENV=local</code> · Rumah Kain Palembang
    </footer>
</div>
@endsection
