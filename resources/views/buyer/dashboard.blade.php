@extends('layouts.app')

@php
    $settings = $catalog['settings'] ?? [];
    $storeName = $settings['store_name'] ?? config('rumahkain.store_name');
    $fabrics = collect($catalog['fabrics'] ?? []);
    $garments = collect($catalog['garment_styles'] ?? []);
    $bundles = collect($catalog['cabinet_bundles'] ?? []);
    $featuredFabrics = $fabrics->sortByDesc(fn ($f) => (bool) ($f['is_featured'] ?? false))->take(6);
    $featuredGarments = $garments->sortByDesc(fn ($g) => (bool) ($g['is_featured'] ?? false))->take(4);
    $waNumber = preg_replace('/\D+/', '', (string) ($settings['whatsapp_number'] ?? '')) ?: '';
    $waLink = $waNumber !== '' ? 'https://wa.me/'.$waNumber : null;
@endphp

@section('title', 'Panel Pembeli — '.$storeName)
@section('meta_description', 'Panel pembeli '.$storeName.': lacak pesanan, buka nota digital, dan mulai merancang wastra.')
@section('meta_robots', 'noindex, nofollow')
@section('body-class', 'rk-body antialiased')

@push('head')
    <style>
        .bp-page {
            min-height: 100dvh;
            background:
                radial-gradient(60% 45% at 10% 0%, rgba(184, 83, 42, 0.35), transparent 62%),
                radial-gradient(50% 40% at 95% 8%, rgba(212, 175, 55, 0.18), transparent 60%),
                linear-gradient(165deg, #2a0712 0%, #3b0816 48%, #1a040b 100%);
            color: #fbf0cf;
        }
        .bp-header {
            position: sticky; top: 0; z-index: 30;
            background: rgba(26, 4, 11, 0.82);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(231, 200, 110, 0.22);
        }
        .bp-card {
            background: linear-gradient(180deg, rgba(251, 247, 241, 0.98), rgba(246, 239, 230, 0.98));
            border: 1px solid rgba(212, 175, 55, 0.45);
            box-shadow: 0 24px 60px -32px rgba(0, 0, 0, 0.8), inset 0 1px 0 rgba(255, 255, 255, 0.8);
            color: #2b1b16;
        }
        .bp-dark-card {
            background: rgba(255, 247, 235, 0.05);
            border: 1px solid rgba(231, 200, 110, 0.22);
            border-radius: 1.25rem;
        }
        .bp-eyebrow {
            font-size: 10px; font-weight: 800; letter-spacing: 0.24em; text-transform: uppercase;
            color: #e7c86e;
        }
        .bp-feature {
            border-radius: 1.25rem;
            border: 1px solid rgba(231, 200, 110, 0.22);
            background: linear-gradient(180deg, rgba(255, 247, 235, 0.07), rgba(255, 247, 235, 0.02));
            overflow: hidden;
        }
        .bp-swatch { height: 92px; width: 100%; }
        .bp-chip {
            display: inline-flex; align-items: center; gap: 0.35rem;
            border-radius: 999px; padding: 0.25rem 0.65rem;
            font-size: 10px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase;
            border: 1px solid rgba(90, 15, 36, 0.18);
            background: rgba(90, 15, 36, 0.06);
            color: #5a0f24;
        }
    </style>
@endpush

@section('content')
<div class="bp-page">
    {{-- Kepala Panel Pembeli --}}
    <header class="bp-header">
        <div class="mx-auto flex h-16 w-full max-w-[1180px] items-center justify-between gap-3 px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5" aria-label="{{ $storeName }} — beranda">
                <x-brand-logo size="sm" />
                <span class="hidden min-w-0 flex-col leading-none sm:flex">
                    <span class="whitespace-nowrap text-[17px] font-black text-[#fbf0cf]" style="font-family: var(--font-display);">{{ $storeName }}</span>
                    <span class="mt-0.5 text-[8px] font-bold uppercase tracking-[0.2em] text-[#e7c86e]">Panel Pembeli</span>
                </span>
            </a>

            <nav class="flex items-center gap-2" aria-label="Navigasi panel pembeli">
                <a href="{{ route('kabar.show') }}" class="brass-btn brass-btn--ghost brass-btn--sm">
                    <x-icon name="newspaper" size="14" />
                    Kabar
                </a>
                <a href="{{ route('home') }}" class="brass-btn brass-btn--ghost brass-btn--sm">
                    <x-icon name="store" size="14" />
                    Etalase
                </a>
                <a href="{{ route('home', ['mode' => 'atelier']) }}" class="brass-btn brass-btn--gold brass-btn--sm">
                    <x-icon name="scissors" size="14" />
                    <span class="hidden sm:inline">Mulai Merancang</span>
                    <span class="sm:hidden">Rancang</span>
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-[1180px] px-4 py-8 sm:px-6 lg:py-12">
        {{-- Sapaan --}}
        <section class="mb-8">
            <p class="bp-eyebrow">Panel Pembeli</p>
            <h1 class="mt-2 text-3xl font-black leading-tight text-[#fbf0cf] sm:text-4xl" style="font-family: var(--font-display);">
                Selamat datang di Ruang Pembeli
            </h1>
            <p class="mt-2 max-w-2xl text-[13px] leading-relaxed text-[#e9d9b8]">
                Pantau pesanan wastra Anda, buka kembali nota digital, lalu lanjutkan merancang busana atau menyusun hampers kapan saja.
            </p>

            @if (! empty($buyer))
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#e7c86e]/25 bg-white/5 px-4 py-3">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#e7c86e]/15 text-[#e7c86e]">
                            <x-icon name="user" size="16" />
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-[12.5px] font-black text-[#fbf0cf]">Masuk sebagai {{ $buyer->name }}</p>
                            <p class="truncate text-[10.5px] text-[#e9d9b8]">{{ $buyer->email }} · {{ $buyer->phone }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('buyer.logout') }}">
                        @csrf
                        <button type="submit" class="brass-btn brass-btn--ghost brass-btn--sm">
                            <x-icon name="log-out" size="14" />
                            Keluar
                        </button>
                    </form>
                </div>
            @endif

            @if (session('status'))
                <div class="mt-4 flex items-start gap-2 rounded-2xl border border-emerald-400/30 bg-emerald-500/10 px-4 py-2.5 text-[12px] font-semibold text-emerald-100" role="status">
                    <x-icon name="check-circle" size="15" class="mt-0.5 shrink-0 text-emerald-300" />
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if (! empty($settings['promo_banner_text']))
                <p class="mt-4 inline-flex items-start gap-2 rounded-2xl border border-[#e7c86e]/30 bg-[#e7c86e]/10 px-4 py-2.5 text-[12px] font-semibold text-[#f3df9f]" role="note">
                    <x-icon name="sparkles" size="15" class="mt-0.5 shrink-0" />
                    <span>{{ $settings['promo_banner_text'] }}</span>
                </p>
            @endif

            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3 lg:max-w-3xl">
                <a href="{{ route('kabar.show') }}" class="bp-dark-card flex items-center gap-3 p-4 transition hover:border-[#e7c86e]/60">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#e7c86e]/15 text-[#e7c86e]">
                        <x-icon name="newspaper" size="18" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-[13px] font-black text-[#fbf0cf]" style="font-family: var(--font-display);">Kabar &amp; Brosur Mingguan</span>
                        <span class="block text-[11px] text-[#e9d9b8]">Promo, koleksi terbaru &amp; paket hadiah pilihan</span>
                    </span>
                </a>
                <a href="{{ route('home', ['mode' => 'atelier']) }}" class="bp-dark-card flex items-center gap-3 p-4 transition hover:border-[#e7c86e]/60">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#e7c86e]/15 text-[#e7c86e]">
                        <x-icon name="scissors" size="18" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-[13px] font-black text-[#fbf0cf]" style="font-family: var(--font-display);">Meja Rancang Busana</span>
                        <span class="block text-[11px] text-[#e9d9b8]">Pilih busana, kain, warna, panel &amp; kemasan</span>
                    </span>
                </a>
                <a href="{{ route('home', ['mode' => 'cabinet']) }}" class="bp-dark-card flex items-center gap-3 p-4 transition hover:border-[#e7c86e]/60">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#e7c86e]/15 text-[#e7c86e]">
                        <x-icon name="gift" size="18" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-[13px] font-black text-[#fbf0cf]" style="font-family: var(--font-display);">Lemari Hampers</span>
                        <span class="block text-[11px] text-[#e9d9b8]">Susun 6 gulungan kain dalam kotak hampers</span>
                    </span>
                </a>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]">
            {{-- Lacak Pesanan --}}
            <section id="lacak" class="bp-card rounded-[26px] p-5 sm:p-7" aria-labelledby="bp-lacak-title">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-[#a47b1f]">Lacak Pesanan</p>
                        <h2 id="bp-lacak-title" class="mt-1 text-2xl font-black text-[#3b0816]" style="font-family: var(--font-display);">Cek Status Pesanan</h2>
                        <p class="mt-1 text-[12px] leading-relaxed text-[#5b453d]">
                            Untuk pesanan tamu, masukkan kode pesanan (contoh <span class="font-mono-rk font-bold">RKP-202612-AB12</span>) dan nomor WhatsApp yang Anda pakai saat memesan.
                        </p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-[#a47b1f]/30 bg-[#a47b1f]/10 text-[#5a0f24]">
                        <x-icon name="package" size="20" />
                    </span>
                </div>

                <form method="POST" action="{{ route('buyer.track') }}" class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] sm:items-end" novalidate>
                    @csrf
                    <div>
                        <label for="buyer-order-code" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Kode Pesanan</label>
                        <input
                            id="buyer-order-code"
                            type="text"
                            name="order_code"
                            value="{{ old('order_code', $lookupCode ?? '') }}"
                            required
                            autocomplete="off"
                            placeholder="RKP-202612-AB12"
                            class="rk-input font-mono-rk uppercase @error('order_code') !border-red-500 @enderror"
                        >
                        @error('order_code')
                            <p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="buyer-phone" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Nomor WhatsApp</label>
                        <input
                            id="buyer-phone"
                            type="tel"
                            name="customer_phone"
                            value="{{ old('customer_phone') }}"
                            required
                            autocomplete="tel"
                            placeholder="0812-3456-7890"
                            class="rk-input @error('customer_phone') !border-red-500 @enderror"
                        >
                        @error('customer_phone')
                            <p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="brass-btn brass-btn--gold brass-btn--md sm:mb-[1px]">
                        <x-icon name="receipt-text" size="15" />
                        Lacak
                    </button>
                </form>

                @if (! empty($lookupError))
                    <div class="mt-4 flex items-start gap-2 rounded-2xl border border-red-600/25 bg-red-50 px-3.5 py-2.5 text-[12px] font-semibold text-red-900" role="alert">
                        <x-icon name="alert" size="16" class="mt-0.5 text-red-700" />
                        <span>{{ $lookupError }}</span>
                    </div>
                @endif

                @if (! empty($lookupOrder))
                    <div class="mt-5 rounded-2xl border border-[#a47b1f]/30 bg-white/70 p-4 sm:p-5" role="status">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="bp-chip">
                                <x-icon name="check-circle" size="12" />
                                {{ $lookupOrder->status->label() }}
                            </span>
                            <span class="font-mono-rk text-[11px] font-bold uppercase tracking-[0.1em] text-[#8b746b]">
                                {{ $lookupOrder->mode->label() }}
                            </span>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-[#8b746b]">Kode</p>
                                <p class="font-mono-rk text-[13px] font-black text-[#5a0f24]">{{ $lookupOrder->order_code }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-[#8b746b]">Pemesan</p>
                                <p class="text-[12px] font-bold text-[#2b1b16]">{{ $lookupOrder->customer_name }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-[#8b746b]">Tanggal</p>
                                <p class="text-[12px] font-bold text-[#2b1b16]">{{ $lookupOrder->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-[#8b746b]">Total Estimasi</p>
                                <p class="text-[13px] font-black text-[#5a0f24]">{{ format_idr((int) $lookupOrder->grand_total) }}</p>
                            </div>
                        </div>

                        @if ($lookupOrder->items->isNotEmpty())
                            <ul class="mt-3 space-y-1 border-t border-dashed border-[#5a0f24]/15 pt-3 text-[11.5px] text-[#3b2a22]">
                                @foreach ($lookupOrder->items as $item)
                                    <li class="flex items-start justify-between gap-3">
                                        <span>
                                            {{ $item->label }}
                                            @if ((int) $item->quantity > 1)
                                                <span class="font-semibold text-[#8b746b]">× {{ (int) $item->quantity }}</span>
                                            @endif
                                        </span>
                                        <span class="shrink-0 font-mono-rk text-[11px] font-bold text-[#5b453d]">
                                            {{ (int) $item->line_total > 0 ? format_idr((int) $item->line_total) : 'Termasuk' }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('receipt.show', $lookupOrder->order_code) }}" class="brass-btn brass-btn--gold brass-btn--sm">
                                <x-icon name="receipt" size="14" />
                                Lihat Nota Digital
                            </a>
                            @if ($lookupOrder->whatsapp_url)
                                <a href="{{ $lookupOrder->whatsapp_url }}" target="_blank" rel="noopener" class="brass-btn brass-btn--ghost brass-btn--sm">
                                    <x-icon name="message" size="14" />
                                    Konfirmasi via WhatsApp
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </section>

            {{-- Pesanan milik akun pembeli (tersimpan di server) --}}
            <section
                class="bp-card rounded-[26px] p-5 sm:p-7"
                aria-labelledby="bp-orders-title"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-[#a47b1f]">Pesanan Akun</p>
                        <h2 id="bp-orders-title" class="mt-1 text-2xl font-black text-[#3b0816]" style="font-family: var(--font-display);">Pesanan Anda</h2>
                        <p class="mt-1 text-[12px] leading-relaxed text-[#5b453d]">Pesanan yang dibuat saat Anda masuk dengan akun ini tampil otomatis di sini.</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-[#a47b1f]/30 bg-[#a47b1f]/10 text-[#5a0f24]">
                        <x-icon name="receipt" size="20" />
                    </span>
                </div>

                @if (($accountOrders ?? collect())->isNotEmpty())
                    <div class="mt-5 space-y-2.5">
                        @foreach ($accountOrders as $order)
                            <a
                                href="{{ route('receipt.show', $order->order_code) }}"
                                class="flex items-center justify-between gap-3 rounded-2xl border border-[#5a0f24]/12 bg-white/70 px-3.5 py-3 transition hover:border-[#a47b1f]/50 hover:bg-white"
                            >
                                <span class="min-w-0">
                                    <span class="block truncate font-mono-rk text-[12.5px] font-black text-[#5a0f24]">{{ $order->order_code }}</span>
                                    <span class="mt-0.5 block text-[10.5px] font-semibold text-[#8b746b]">
                                        {{ $order->mode->label() }}
                                        <span> · </span>
                                        <span>{{ $order->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</span>
                                    </span>
                                    <span class="bp-chip mt-1.5">{{ $order->status->label() }}</span>
                                </span>
                                <span class="flex shrink-0 items-center gap-2">
                                    <span class="font-mono-rk text-[11px] font-bold text-[#5b453d]">{{ format_idr((int) $order->grand_total) }}</span>
                                    <x-icon name="chevron-right" size="15" class="text-[#a47b1f]" />
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <p class="mt-3 text-[10.5px] leading-relaxed text-[#8b746b]">
                        Pesanan tamu yang dibuat tanpa masuk akun tidak tercantum di sini. Gunakan form Lacak Pesanan dengan kode pesanan dan nomor WhatsApp pemesan.
                    </p>
                @else
                    <div class="mt-5 rounded-2xl border border-dashed border-[#5a0f24]/20 bg-white/50 px-4 py-6 text-center">
                        <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-[#5a0f24]/8 text-[#5a0f24]">
                            <x-icon name="shopping-bag" size="19" />
                        </span>
                        <p class="mt-2 text-[12.5px] font-bold text-[#3b0816]">Belum ada pesanan di akun ini</p>
                        <p class="mt-1 text-[11.5px] leading-relaxed text-[#5b453d]">Setelah checkout saat Anda masuk, pesanan akan otomatis muncul di sini beserta status terbarunya.</p>
                        <a href="{{ route('home') }}" class="brass-btn brass-btn--gold brass-btn--sm mt-3">
                            <x-icon name="store" size="14" />
                            Mulai Belanja
                        </a>
                    </div>
                @endif
            </section>
        </div>

        {{-- Koleksi Wastra --}}
        <section class="mt-10" aria-labelledby="bp-koleksi-title">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="bp-eyebrow">Koleksi</p>
                    <h2 id="bp-koleksi-title" class="mt-1 text-2xl font-black text-[#fbf0cf] sm:text-3xl" style="font-family: var(--font-display);">Wastra Pilihan</h2>
                </div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[11.5px] font-bold text-[#e7c86e] hover:text-[#fbf0cf]">
                    Buka etalase lengkap
                    <x-icon name="arrow-right" size="14" />
                </a>
            </div>

            {{-- Kain --}}
            <h3 class="mt-5 text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#e7c86e]">Kain Wastra</h3>
            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($featuredFabrics as $fabric)
                    <article class="bp-feature">
                        <div
                            class="bp-swatch"
                            style="background:
                                radial-gradient(circle at 30% 30%, {{ $fabric['motif_hex'] ?? '#e7c86e' }} 0 18%, transparent 19%),
                                repeating-linear-gradient(45deg, {{ $fabric['primary_hex'] ?? '#5a0f24' }} 0 10px, {{ $fabric['secondary_hex'] ?? '#a47b1f' }} 10px 20px);"
                            aria-hidden="true"
                        ></div>
                        <div class="p-3">
                            <p class="text-[12px] font-black leading-snug text-[#fbf0cf]">{{ $fabric['name'] }}</p>
                            <p class="mt-1 text-[10.5px] text-[#e9d9b8]">{{ $fabric['short_label'] ?? '' }}</p>
                            <p class="mt-2 font-mono-rk text-[11px] font-bold text-[#e7c86e]">{{ $fabric['price_per_piece_formatted'] ?? '' }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Busana --}}
            <h3 class="mt-7 text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#e7c86e]">Model Busana</h3>
            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredGarments as $garment)
                    <article class="bp-feature p-4">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-[13.5px] font-black leading-snug text-[#fbf0cf]" style="font-family: var(--font-display);">{{ $garment['name'] }}</p>
                            @if (! empty($garment['badge_text']))
                                <span class="shrink-0 rounded-full border border-[#e7c86e]/40 px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-[0.08em] text-[#e7c86e]">{{ $garment['badge_text'] }}</span>
                            @endif
                        </div>
                        <p class="mt-1 text-[10.5px] font-semibold uppercase tracking-[0.12em] text-[#e9d9b8]">{{ $garment['category_label'] ?? '' }}</p>
                        <p class="mt-2 line-clamp-2 text-[11px] leading-relaxed text-[#e9d9b8]">{{ $garment['description'] ?? '' }}</p>
                        <p class="mt-3 font-mono-rk text-[11.5px] font-bold text-[#e7c86e]">Mulai {{ $garment['base_price_formatted'] ?? '' }}</p>
                    </article>
                @endforeach
            </div>

            {{-- Hampers --}}
            @if ($bundles->isNotEmpty())
                <h3 class="mt-7 text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#e7c86e]">Paket Hampers</h3>
                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($bundles as $bundle)
                        <article class="bp-feature p-4">
                            <p class="text-[13.5px] font-black leading-snug text-[#fbf0cf]" style="font-family: var(--font-display);">{{ $bundle['name'] }}</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-[#e9d9b8]">{{ $bundle['subtitle'] ?? '' }}</p>
                            <div class="mt-3 flex flex-wrap items-baseline gap-2">
                                <span class="font-mono-rk text-[12px] font-black text-[#e7c86e]">{{ $bundle['bundle_price_formatted'] ?? '' }}</span>
                                @if (! empty($bundle['compare_at_price_formatted']))
                                    <span class="font-mono-rk text-[10.5px] text-[#e9d9b8] line-through">{{ $bundle['compare_at_price_formatted'] }}</span>
                                @endif
                            </div>
                            <p class="mt-1 text-[10.5px] text-[#e9d9b8]">{{ (int) ($bundle['slots_count'] ?? 6) }} gulungan · {{ $bundle['packaging_label'] ?? 'Hardbox' }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    {{-- Footer --}}
    <footer class="mt-6 border-t border-[#e7c86e]/20 bg-[#14030a]/70">
        <div class="mx-auto grid w-full max-w-[1180px] grid-cols-1 gap-4 px-4 py-7 text-[11.5px] text-[#e9d9b8] sm:grid-cols-3 sm:px-6">
            <div>
                <p class="text-[13px] font-black text-[#fbf0cf]" style="font-family: var(--font-display);">{{ $storeName }}</p>
                <p class="mt-1">{{ $settings['store_city'] ?? 'Palembang' }} · {{ $settings['instagram_handle'] ?? '@rumahkain_palembang' }}</p>
            </div>
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#e7c86e]">Ambil di Butik</p>
                <p class="mt-1">{{ $settings['pickup_address'] ?? 'Butik Rumah Kain Palembang' }}</p>
                <p>{{ $settings['pickup_hours'] ?? 'Senin–Sabtu, 09.00–20.00 WIB' }}</p>
            </div>
            <div class="sm:text-right">
                @if ($waLink)
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="brass-btn brass-btn--ghost brass-btn--sm">
                        <x-icon name="message" size="14" />
                        Hubungi Butik
                    </a>
                @endif
                <p class="mt-2 text-[10.5px] text-[#e9d9b8]/80">{{ $settings['price_disclaimer'] ?? '' }}</p>
            </div>
        </div>
    </footer>
</div>
@endsection
