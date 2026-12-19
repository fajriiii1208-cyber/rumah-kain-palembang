@extends('layouts.app')

@section('title', 'Nota '.$order->order_code.' — Rumah Kain Palembang')
@section('body-class', 'rk-body rk-receipt-page-body')

@php
    use App\Enums\DeliveryMethod;

    $fmt = is_array($quote['formatted'] ?? null) ? $quote['formatted'] : [];
    $summary = is_array($quote['summary'] ?? null) ? $quote['summary'] : [];
    $promo = is_array($quote['promo'] ?? null) ? $quote['promo'] : [];

    $promoCode = $order->promo_code_snapshot ?: ($order->promoCode?->code);
    $packageDiscount = (int) ($summary['package_discount'] ?? data_get($snapshot, 'extras.package_discount', 0));
    $bundleSavings = (int) ($summary['bundle_savings'] ?? data_get($snapshot, 'extras.bundle_savings', 0));
    $discountAmount = (int) $order->discount_amount;
    $discountFormatted = $fmt['promo_discount'] ?? format_idr($discountAmount);

    $isPickup = $order->delivery_method === DeliveryMethod::PICKUP;
    $methodLabel = $order->delivery_method->label();
    $addressLine = $isPickup
        ? ($settings['pickup_address'] ?? 'Butik Rumah Kain Palembang')
        : trim(implode(', ', array_filter([$order->shipping_address, $order->city])));
    if ($addressLine === '') {
        $addressLine = 'Alamat pengiriman belum diisi';
    }

    $createdAtLong = $order->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i').' WIB';
    $createdAtShort = $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB';

    $receiptItems = $order->items->map(function ($item) {
        $formatted = data_get($item->meta, 'formatted_line_total');
        if (! $formatted) {
            $formatted = $item->line_total > 0 ? format_idr((int) $item->line_total) : 'Termasuk';
        }

        return [
            'label' => $item->label,
            'detail_text' => (string) ($item->detail_text ?? ''),
            'quantity' => (int) $item->quantity,
            'line_total' => (int) $item->line_total,
            'formatted_line_total' => $formatted,
        ];
    })->values()->all();

    $totalMetersFormatted = $fmt['total_meters'] ?? format_meters((float) $order->total_meters);

    $receiptData = [
        'order_code' => $order->order_code,
        'created_at' => $createdAtShort,
        'status_label' => $order->status->label(),
        'customer_name' => $order->customer_name,
        'customer_phone' => $order->customer_phone,
        'method_label' => $methodLabel,
        'address' => $addressLine,
        'mode' => $order->mode->value,
        'mode_label' => $order->mode->label(),
        'items' => $receiptItems,
        'total_meters' => $totalMetersFormatted,
        'subtotal_formatted' => $fmt['subtotal'] ?? format_idr((int) $order->subtotal),
        'package_discount' => $packageDiscount,
        'package_discount_formatted' => format_idr($packageDiscount),
        'bundle_savings' => $bundleSavings,
        'bundle_savings_formatted' => format_idr($bundleSavings),
        'promo_code' => $promoCode,
        'discount_amount' => $discountAmount,
        'discount_amount_formatted' => $discountFormatted,
        'packaging_fee' => (int) $order->packaging_fee,
        'packaging_fee_formatted' => $fmt['packaging_fee'] ?? format_idr((int) $order->packaging_fee),
        'shipping_estimate_formatted' => $fmt['shipping_estimate'] ?? format_idr((int) $order->shipping_estimate),
        'grand_total_formatted' => $fmt['grand_total'] ?? format_idr((int) $order->grand_total),
    ];
@endphp

@section('content')
<div class="rk-receipt-page rk-print-hide-bg">
    <div class="rk-receipt-page-shell">
        {{-- Tombol aksi (tidak tercetak) --}}
        <div class="rk-no-print flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#e7c86e] hover:text-[#fbf0cf]">
                    <x-icon name="arrow-left" size="14" />
                    Kembali ke Atelier
                </a>
                <a href="{{ route('buyer.dashboard') }}" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#e7c86e] hover:text-[#fbf0cf]">
                    <x-icon name="user" size="14" />
                    Panel Pembeli
                </a>
            </div>
            <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#e7c86e]/70">Nota Resmi · {{ $order->order_code }}</span>
        </div>

        {{-- Kertas nota --}}
        <div class="rk-receipt-wrap mt-4">
            <div class="rk-receipt-paper rk-receipt-page-paper">
                {{-- Kepala nota --}}
                <div class="rk-receipt-header">
                    <div class="flex items-center gap-2.5">
                        <x-brand-logo size="sm" />
                        <div class="min-w-0">
                            <p class="rk-receipt-brand-title">RUMAH KAIN PALEMBANG</p>
                            <p class="rk-receipt-brand-sub">{{ $settings['instagram_handle'] ?? '@rumahkain_palembang' }} · Nota Pesanan Resmi</p>
                        </div>
                    </div>
                </div>

                {{-- Badge status --}}
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                    <span class="rk-status-badge">
                        <x-icon name="check-circle" size="12" />
                        {{ $order->status->label() }}
                    </span>
                    <span class="font-mono-rk text-[10px] font-bold uppercase tracking-[0.12em] text-[#8b746b]">{{ $order->mode->label() }}</span>
                </div>

                <hr class="rk-divider-dashed my-4">

                {{-- Kode & tanggal --}}
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#8b746b]">Kode Pesanan</p>
                        <p class="font-mono-rk text-[17px] font-black text-[#5a0f24]">{{ $order->order_code }}</p>
                    </div>
                    <div class="sm:text-right">
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#8b746b]">Tanggal (WIB)</p>
                        <p class="font-mono-rk text-[11.5px] font-bold text-[#2b1b16]">{{ $createdAtLong }}</p>
                    </div>
                </div>

                <hr class="rk-divider-dashed my-4">

                {{-- Data pemesan & pengiriman --}}
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#8b746b]">Pemesan</p>
                        <p class="text-[12.5px] font-bold text-[#2b1b16]">{{ $order->customer_name }}</p>
                        <p class="font-mono-rk text-[10.5px] text-[#5b453d]">{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#8b746b]">
                            {{ $isPickup ? 'Ambil di Butik' : 'Kirim Ekspedisi' }}
                        </p>
                        <p class="text-[11.5px] font-bold text-[#2b1b16]">{{ $methodLabel }}@if (! $isPickup && $order->city) · {{ $order->city }}@endif</p>
                        <p class="text-[10.5px] leading-snug text-[#5b453d]">{{ $addressLine }}</p>
                        @if ($isPickup && ! empty($settings['pickup_hours']))
                            <p class="text-[10px] text-[#8b746b]">{{ $settings['pickup_hours'] }}</p>
                        @endif
                    </div>
                </div>

                <hr class="rk-divider-dashed my-4">

                {{-- Daftar item --}}
                <div class="rk-receipt-page-items">
                    @foreach ($order->items as $item)
                        @php
                            $formattedItem = data_get($item->meta, 'formatted_line_total')
                                ?: ($item->line_total > 0 ? format_idr((int) $item->line_total) : 'Termasuk');
                        @endphp
                        <div class="rk-receipt-page-item">
                            <div class="min-w-0">
                                <p class="item-label">{{ $item->label }}</p>
                                @if (! empty($item->detail_text))
                                    <p class="item-detail">{{ $item->detail_text }}</p>
                                @endif
                            </div>
                            <span class="item-amount">
                                @if ((int) $item->quantity > 1 && (int) $item->line_total > 0)
                                    {{ (int) $item->quantity }}×
                                @endif
                                {{ $formattedItem }}
                            </span>
                        </div>
                    @endforeach
                </div>

                {{-- Ringkasan angka --}}
                <div class="rk-receipt-summary mt-4">
                    <div class="rk-receipt-row">
                        <span>Total Kain</span>
                        <span class="val">{{ $totalMetersFormatted }}</span>
                    </div>
                    <div class="rk-receipt-row">
                        <span>Subtotal</span>
                        <span class="val">{{ $receiptData['subtotal_formatted'] }}</span>
                    </div>
                    @if ($packageDiscount > 0)
                        <div class="rk-receipt-row is-discount">
                            <span>Diskon Paket</span>
                            <span class="val">− {{ format_idr($packageDiscount) }}</span>
                        </div>
                    @endif
                    @if ($bundleSavings > 0)
                        <div class="rk-receipt-row is-discount">
                            <span>Hemat Paket</span>
                            <span class="val">− {{ format_idr($bundleSavings) }}</span>
                        </div>
                    @endif
                    @if ($promoCode && $discountAmount > 0)
                        <div class="rk-receipt-row is-discount">
                            <span>Promo {{ $promoCode }}</span>
                            <span class="val">− {{ $discountFormatted }}</span>
                        </div>
                    @endif
                    @if ((int) $order->packaging_fee > 0)
                        <div class="rk-receipt-row">
                            <span>Biaya Kemasan</span>
                            <span class="val">{{ $receiptData['packaging_fee_formatted'] }}</span>
                        </div>
                    @endif
                    <div class="rk-receipt-row">
                        <span>Estimasi Ongkir</span>
                        <span class="val">{{ $receiptData['shipping_estimate_formatted'] }}</span>
                    </div>
                </div>

                {{-- Total --}}
                <div class="rk-receipt-total">
                    <span class="total-label">TOTAL ESTIMASI</span>
                    <span class="total-value">{{ $receiptData['grand_total_formatted'] }}</span>
                </div>

                {{-- Kode batang --}}
                <div class="rk-receipt-barcode" data-rk-barcode="{{ $order->order_code }}"></div>
                <p class="rk-receipt-barcode-code">{{ $order->order_code }}</p>

                <hr class="rk-divider-dashed my-4">

                {{-- Catatan & footer --}}
                @if (! empty($order->notes))
                    <div class="mb-3 rounded-xl border border-[#5a0f24]/10 bg-white/50 px-3 py-2 text-[10.5px] leading-relaxed text-[#5b453d]">
                        <span class="font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Catatan:</span>
                        {{ $order->notes }}
                    </div>
                @endif
                <div class="space-y-1 text-center text-[10px] leading-relaxed text-[#8b746b]">
                    <p class="font-semibold text-[#5b453d]">Terima kasih telah merancang wastra bersama {{ $settings['store_name'] ?? 'Rumah Kain Palembang' }}.</p>
                    <p>Simpan nota digital ini dan konfirmasi pesanan melalui WhatsApp butik.</p>
                    @if (! empty($settings['pickup_address']))
                        <p class="pt-1">{{ $settings['pickup_address'] }}@if (! empty($settings['pickup_hours'])) · {{ $settings['pickup_hours'] }}@endif</p>
                    @endif
                    @if (! empty($settings['whatsapp_number']))
                        <p class="font-mono-rk">WhatsApp Butik: {{ $settings['whatsapp_number'] }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tombol aksi bawah --}}
        <div class="rk-receipt-page-actions rk-no-print">
            <a
                href="{{ $order->whatsapp_url }}"
                target="_blank"
                rel="noopener"
                class="brass-btn brass-btn--gold brass-btn--md rk-btn-press"
            >
                <x-icon name="message" size="15" />
                Kirim ke WhatsApp
            </a>
            <button type="button" class="brass-btn brass-btn--dark brass-btn--md" data-export-receipt>
                <x-icon name="download" size="15" />
                Unduh Struk PNG
            </button>
            <button type="button" class="brass-btn brass-btn--ghost brass-btn--md" onclick="window.print()">
                <x-icon name="printer" size="15" />
                Cetak Nota
            </button>
        </div>
        <p class="rk-no-print mt-3 text-center text-[10px] text-[#e7c86e]/60">
            Nota ini merupakan estimasi resmi berdasarkan konfigurasi yang tersimpan saat pesanan dibuat.
        </p>
    </div>

    <script type="application/json" id="rk-receipt-data">{!! json_encode($receiptData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
</div>
@endsection
