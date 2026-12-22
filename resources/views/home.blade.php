@extends('layouts.app')

@php
    $rkSettings = $catalogPayload['settings'] ?? [];
    $hasProducts = count($catalogPayload['garment_styles'] ?? []) > 0
        && count($catalogPayload['fabrics'] ?? []) > 0;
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
        @if ($hasProducts)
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
        @else
            {{-- Etalase kosong: penjual belum mengisi kain & busana --}}
            <section class="mx-auto flex min-h-[68vh] w-full max-w-2xl items-center justify-center px-4 py-10">
                <div class="w-full rounded-[28px] border border-[#e7c86e]/30 bg-[#2a0712]/85 px-6 py-10 text-center shadow-2xl backdrop-blur sm:px-10">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border border-[#e7c86e]/40 bg-[#e7c86e]/10 text-[#e7c86e]">
                        <x-icon name="scissors" size="24" />
                    </span>
                    <p class="mt-4 text-[10px] font-extrabold uppercase tracking-[0.22em] text-[#e7c86e]">Rumah Kain Palembang</p>
                    <h1 class="mt-2 text-2xl font-black text-[#fbf0cf] sm:text-3xl" style="font-family: var(--font-display);">Koleksi Wastra Segera Hadir</h1>
                    <p class="mx-auto mt-3 max-w-md text-[12.5px] leading-relaxed text-[#f3df9f]/80">
                        Pilihan kain wastra dan model busana sedang disiapkan. Sementara itu, simak kabar, promo, dan brosur mingguan kami.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
                        <a href="{{ route('kabar.show') }}" class="brass-btn brass-btn--gold brass-btn--sm">
                            <x-icon name="newspaper" size="14" />
                            Lihat Kabar Mingguan
                        </a>
                        @php $rkWhatsApp = rk_whatsapp_url($rkSettings['whatsapp_number'] ?? null); @endphp
                        @if ($rkWhatsApp)
                            <a href="{{ $rkWhatsApp }}" target="_blank" rel="noopener" class="brass-btn brass-btn--sm !border-[#e7c86e]/40 !bg-transparent !text-[#f3df9f]">
                                <x-icon name="message" size="14" />
                                Tanya via WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        @endif
    </main>

    <x-toast-banner />
    <x-hint-pill />

    @if ($hasProducts)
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
    @endif
</div>
@endsection
