@extends('layouts.admin')

@section('title', 'Pesanan')
@section('eyebrow', 'Manajemen Pesanan')

@section('header-actions')
    <a href="{{ route('admin.dashboard') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="dashboard" size="15" />
        Dasbor
    </a>
@endsection

@section('content')
    {{-- Tab filter status --}}
    <div class="mb-5 flex flex-wrap items-center gap-2">
        <a
            href="{{ route('admin.orders.index') }}"
            class="admin-btn {{ $activeStatus === '' ? 'admin-btn--dark' : 'admin-btn--ghost' }} !min-h-[36px] !px-3.5 !py-1.5 !text-[11.5px]"
        >
            Semua Status
        </a>
        @foreach ($statuses as $status)
            <a
                href="{{ route('admin.orders.index', ['status' => $status->value]) }}"
                class="admin-btn {{ $activeStatus === $status->value ? 'admin-btn--dark' : 'admin-btn--ghost' }} !min-h-[36px] !px-3.5 !py-1.5 !text-[11.5px]"
            >
                {{ $status->label() }}
            </a>
        @endforeach
    </div>

    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#5a0f24]/10 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">
                    {{ $activeStatus === '' ? 'Semua Pesanan' : 'Pesanan Berstatus '.collect($statuses)->firstWhere('value', $activeStatus)?->label() }}
                </h2>
                <p class="text-[11px] text-[#8b746b]">{{ number_format($orders->total(), 0, ',', '.') }} pesanan ditemukan · diurutkan dari yang terbaru.</p>
            </div>
        </div>

        @if ($orders->isEmpty())
            <div class="px-5 py-14 text-center">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-[#5a0f24]/8 text-[#5a0f24]">
                    <x-icon name="receipt-text" size="24" />
                </span>
                <p class="mt-3 text-[14px] font-extrabold text-[#3b0816]">Tidak ada pesanan pada filter ini</p>
                <p class="mt-1 text-[12px] text-[#8b746b]">Coba pilih status lain atau kembali ke daftar semua pesanan.</p>
                @if ($activeStatus !== '')
                    <a href="{{ route('admin.orders.index') }}" class="admin-btn admin-btn--ghost mt-4">Lihat semua pesanan</a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="admin-table w-full min-w-[860px]">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Mode</th>
                            <th>Item</th>
                            <th>Total Estimasi</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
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
                                <td class="font-mono-rk text-[11.5px] text-[#5b453d]">{{ $order->items_count }} item</td>
                                <td class="whitespace-nowrap font-mono-rk text-[12px] font-bold text-[#3b0816]">{{ format_idr((int) $order->grand_total) }}</td>
                                <td>
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-extrabold" style="background: color-mix(in srgb, var({{ $order->status->badgeColor() }}) 16%, #ffffff); color: #3b0816;">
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

            {{-- Paginasi --}}
            @if ($orders->lastPage() > 1)
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#5a0f24]/10 px-4 py-4 sm:px-5">
                    <p class="text-[11px] text-[#8b746b]">
                        Halaman <strong class="text-[#3b0816]">{{ $orders->currentPage() }}</strong> dari {{ $orders->lastPage() }}
                        · menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }}
                    </p>
                    <div class="flex flex-wrap items-center gap-1.5">
                        @if ($orders->onFirstPage())
                            <span class="admin-btn admin-btn--ghost !min-h-[34px] !px-3 !py-1 !text-[11px] opacity-40">← Sebelumnya</span>
                        @else
                            <a href="{{ $orders->previousPageUrl() }}" class="admin-btn admin-btn--ghost !min-h-[34px] !px-3 !py-1 !text-[11px]">← Sebelumnya</a>
                        @endif

                        @foreach ($orders->getUrlRange(max(1, $orders->currentPage() - 2), min($orders->lastPage(), $orders->currentPage() + 2)) as $page => $url)
                            <a
                                href="{{ $url }}"
                                class="admin-btn {{ $page === $orders->currentPage() ? 'admin-btn--dark' : 'admin-btn--ghost' }} !min-h-[34px] !min-w-[34px] !px-2.5 !py-1 !text-[11px]"
                                @if ($page === $orders->currentPage()) aria-current="page" @endif
                            >{{ $page }}</a>
                        @endforeach

                        @if ($orders->hasMorePages())
                            <a href="{{ $orders->nextPageUrl() }}" class="admin-btn admin-btn--ghost !min-h-[34px] !px-3 !py-1 !text-[11px]">Berikutnya →</a>
                        @else
                            <span class="admin-btn admin-btn--ghost !min-h-[34px] !px-3 !py-1 !text-[11px] opacity-40">Berikutnya →</span>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection
