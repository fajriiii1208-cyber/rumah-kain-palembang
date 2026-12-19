@extends('layouts.app')

@php
    $rkSettings = $catalogPayload['settings'] ?? [];
@endphp

@section('title', ($rkSettings['store_name'] ?? 'Rumah Kain Palembang').' — Atelier Wastra Interaktif')

@push('head')
    <script>
        window.__RK_CATALOG__ = {!! json_encode($catalogPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!};
    </script>
@endpush

@section('content')
<div class="rk-app" x-data>
    <x-promo-ribbon :text="$rkSettings['promo_banner_text'] ?? ''" />
    <x-backdrop-atelier />
    <x-top-bar />

    <main class="rk-main">
        {{-- Zona Mode 1: Meja Rancang Busana --}}
        <div
            class="rk-mode-zone"
            x-show="$store.rk.activeMode === 'atelier'"
            x-transition.opacity.duration.400ms
        >
            @include('atelier.stage')
        </div>

        {{-- Zona Mode 2: Lemari Hampers --}}
        <div
            class="rk-mode-zone"
            x-show="$store.rk.activeMode === 'cabinet'"
            x-transition.opacity.duration.400ms
            x-cloak
        >
            @include('cabinet.stage')
        </div>
    </main>

    <x-toast-banner />
    <x-hint-pill />

    {{-- ================= BILAH BAWAH MOBILE (MEJA RANCANG) ================= --}}
    <div class="rk-mobile-bar-wrap" x-show="$store.rk.activeMode === 'atelier'" x-cloak>
        <div class="rk-mobile-bar">
            <div class="bar-total">
                <span>Total Estimasi</span>
                <strong x-text="$store.rk.currentQuote?.formatted?.grand_total ?? 'Rp0'"></strong>
            </div>
            <button type="button" class="bar-btn bar-btn--ghost" @click="$store.rk.openMobileSheet('wheel')">
                <x-icon name="grid" size="15" />
                Roda
            </button>
            <button type="button" class="bar-btn bar-btn--gold" @click="$store.rk.openMobileSheet('receipt')">
                <x-icon name="receipt" size="15" />
                Nota
            </button>
        </div>
    </div>

    {{-- Bottom sheet mobile: roda pilihan --}}
    <div class="rk-sheet rk-mobile-sheet" x-show="$store.rk.ui.mobileSheet === 'wheel'" x-cloak>
        <div class="rk-sheet-panel surface-velvet-dark">
            <div class="rk-sheet-head">
                <div class="min-w-0">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#e7c86e]">Meja Rancang</p>
                    <p class="text-[16px] font-black text-[#fbf0cf]" style="font-family: var(--font-display);">Pilih Komponen Rancangan</p>
                </div>
                <button type="button" class="rk-sheet-close" @click="$store.rk.closeMobileSheet()" aria-label="Tutup panel roda">
                    <x-icon name="x" size="16" />
                </button>
            </div>
            <div class="rk-sheet-body">
                @include('atelier.wheel')
            </div>
        </div>
    </div>

    {{-- Bottom sheet mobile: nota live --}}
    <div class="rk-sheet rk-mobile-sheet" x-show="$store.rk.ui.mobileSheet === 'receipt'" x-cloak>
        <div class="rk-sheet-panel surface-linen-paper">
            <div class="rk-sheet-head">
                <div class="min-w-0">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#a47b1f]">Meja Rancang</p>
                    <p class="text-[16px] font-black text-[#3b0816]" style="font-family: var(--font-display);">Nota Estimasi Rancangan</p>
                </div>
                <button type="button" class="rk-sheet-close !bg-[#5a0f24]/10 !text-[#5a0f24] !border-[#5a0f24]/25" @click="$store.rk.closeMobileSheet()" aria-label="Tutup panel nota">
                    <x-icon name="x" size="16" />
                </button>
            </div>
            <div class="rk-sheet-body">
                @include('atelier.receipt', ['barcodeId' => 'rk-sheet-barcode-target'])
            </div>
        </div>
    </div>

    {{-- Lapisan fixed: pemindai kode batang & modal checkout --}}
    @include('atelier.partials.barcode-scanner')
    @include('atelier.partials.checkout-modal')
    @include('cabinet.partials.checkout-modal')
</div>
@endsection
