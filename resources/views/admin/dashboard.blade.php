@extends('layouts.admin')

@section('title', 'Dasbor')
@section('eyebrow', 'Ringkasan Toko')

@section('header-actions')
    <a href="{{ route('admin.orders.index') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="receipt-text" size="15" />
        Semua Pesanan
    </a>
@endsection

@section('content')
    @php
        $stats = [
            ['label' => 'Total Pesanan', 'value' => number_format($totalOrders, 0, ',', '.'), 'hint' => 'Seluruh pesanan masuk', 'icon' => 'receipt-text', 'tone' => '#5a0f24'],
            ['label' => 'Menunggu Konfirmasi', 'value' => number_format($pendingOrders, 0, ',', '.'), 'hint' => 'Perlu ditindaklanjuti', 'icon' => 'alert', 'tone' => '#d98e2b'],
            ['label' => 'Estimasi Pendapatan', 'value' => format_idr((int) $revenueEstimate), 'hint' => 'Tidak termasuk pesanan dibatalkan', 'icon' => 'sparkles', 'tone' => '#1f6b42'],
            ['label' => 'Katalog Aktif', 'value' => $fabricCount.' kain · '.$garmentCount.' busana', 'hint' => 'Total baris katalog', 'icon' => 'layers', 'tone' => '#a47b1f'],
        ];
    @endphp

    {{-- Kartu statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="admin-card p-4.5 p-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#8b746b]">{{ $stat['label'] }}</p>
                        <p class="mt-2 truncate text-[22px] font-black leading-tight text-[#3b0816]" style="font-family: var(--font-display);">{{ $stat['value'] }}</p>
                        <p class="mt-1 text-[11px] text-[#8b746b]">{{ $stat['hint'] }}</p>
                    </div>
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl border" style="border-color: {{ $stat['tone'] }}33; background: {{ $stat['tone'] }}14; color: {{ $stat['tone'] }};">
                        <x-icon :name="$stat['icon']" size="19" />
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pintasan pengelolaan --}}
    <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-5">
        @foreach ([
            ['route' => 'admin.orders.index', 'label' => 'Kelola Pesanan', 'icon' => 'receipt-text'],
            ['route' => 'admin.fabrics.index', 'label' => 'Kain Wastra', 'icon' => 'layers'],
            ['route' => 'admin.garments.index', 'label' => 'Model Busana', 'icon' => 'shirt'],
            ['route' => 'admin.promos.index', 'label' => 'Kode Promo', 'icon' => 'ticket'],
            ['route' => 'admin.settings.index', 'label' => 'Pengaturan Toko', 'icon' => 'settings'],
        ] as $shortcut)
            <a href="{{ route($shortcut['route']) }}" class="admin-card flex items-center gap-2.5 px-3.5 py-3 text-[12px] font-extrabold text-[#3b0816] transition hover:-translate-y-0.5 hover:border-[#d4af37]/60">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#5a0f24]/8 text-[#5a0f24]">
                    <x-icon :name="$shortcut['icon']" size="17" />
                </span>
                {{ $shortcut['label'] }}
            </a>
        @endforeach
    </div>

    {{-- Pesanan terbaru --}}
    <div class="admin-card mt-5 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#5a0f24]/10 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Pesanan Terbaru</h2>
                <p class="text-[11px] text-[#8b746b]">5 pesanan terakhir yang masuk dari etalase publik.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="admin-btn admin-btn--ghost">
                Lihat semua
                <x-icon name="arrow-right" size="14" />
            </a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="px-5 py-12 text-center">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-[#5a0f24]/8 text-[#5a0f24]">
                    <x-icon name="receipt-text" size="24" />
                </span>
                <p class="mt-3 text-[14px] font-extrabold text-[#3b0816]">Belum ada pesanan masuk</p>
                <p class="mt-1 text-[12px] text-[#8b746b]">Pesanan dari Meja Rancang maupun Lemari Hampers akan muncul di sini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="admin-table w-full min-w-[720px]">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Mode</th>
                            <th>Total Estimasi</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-mono-rk text-[12px] font-bold text-[#5a0f24] hover:underline">{{ $order->order_code }}</a>
                                </td>
                                <td>
                                    <p class="font-bold text-[#2b1b16]">{{ $order->customer_name }}</p>
                                    <p class="font-mono-rk text-[10.5px] text-[#8b746b]">{{ $order->customer_phone }}</p>
                                </td>
                                <td>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $order->mode->value === 'atelier' ? 'bg-[#5a0f24]/10 text-[#5a0f24]' : 'bg-[#d4af37]/20 text-[#7a5a1c]' }}">
                                        {{ $order->mode->label() }}
                                    </span>
                                </td>
                                <td class="font-mono-rk text-[12px] font-bold text-[#3b0816]">{{ format_idr((int) $order->grand_total) }}</td>
                                <td>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-extrabold" style="background: color-mix(in srgb, var({{ $order->status->badgeColor() }}) 16%, #ffffff); color: #3b0816;">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background: var({{ $order->status->badgeColor() }});"></span>
                                        {{ $order->status->label() }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap font-mono-rk text-[10.5px] text-[#5b453d]">
                                    {{ $order->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="admin-btn admin-btn--ghost !min-h-[32px] !px-3 !py-1 !text-[11px]">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
