@extends('layouts.admin')

@section('title', 'Model Busana')
@section('eyebrow', 'Katalog Busana')

@section('header-actions')
    <a href="{{ route('admin.dashboard') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="dashboard" size="15" />
        Dasbor
    </a>
@endsection

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#5a0f24]/10 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Daftar Model Busana</h2>
                <p class="text-[11px] text-[#8b746b]">{{ $garments->count() }} model terdaftar · harga dasar, kebutuhan kain, aksen, dan foto dapat disunting.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[920px]">
                <thead>
                    <tr>
                        <th>Model Busana</th>
                        <th>Kategori</th>
                        <th class="text-right">Harga Dasar</th>
                        <th class="text-right">Kebutuhan Kain</th>
                        <th>Ilustrasi</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($garments as $garment)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if ($garment->image_url)
                                        <img src="{{ $garment->image_url }}" alt="" class="h-12 w-12 shrink-0 rounded-xl border border-[#5a0f24]/15 object-cover">
                                    @else
                                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl border border-[#5a0f24]/15 text-white" style="background: linear-gradient(135deg, {{ $garment->accent_hex }} 0%, #2a0712 100%);" aria-hidden="true">
                                            <x-icon name="shirt" size="20" />
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-bold text-[#2b1b16]">{{ $garment->name }}</p>
                                        <p class="font-mono-rk text-[10px] text-[#8b746b]">{{ $garment->slug }} · urutan {{ $garment->sort_order }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="inline-flex items-center rounded-full bg-[#5a0f24]/8 px-2.5 py-0.5 text-[10px] font-extrabold text-[#5a0f24]">{{ $garment->category?->label() ?? '—' }}</span>
                                <p class="mt-1 text-[10.5px] text-[#8b746b]">{{ $garment->occasion ?: '—' }}</p>
                            </td>
                            <td class="whitespace-nowrap text-right font-mono-rk text-[12px] font-bold text-[#3b0816]">{{ format_idr((int) $garment->base_price) }}</td>
                            <td class="whitespace-nowrap text-right font-mono-rk text-[11.5px] text-[#5b453d]">{{ format_meters((float) $garment->base_meters) }}</td>
                            <td>
                                <span class="font-mono-rk text-[10.5px] font-bold text-[#3b0816]">{{ $garment->svg_key }}</span>
                                <span class="mt-1 flex items-center gap-1.5 text-[10px] text-[#8b746b]">
                                    <span class="h-3 w-3 rounded-full border border-black/10" style="background: {{ $garment->accent_hex }};"></span>
                                    {{ $garment->accent_hex }}
                                </span>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[9.5px] font-extrabold {{ $garment->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">{{ $garment->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    @if ($garment->is_featured)
                                        <span class="inline-flex items-center rounded-full bg-[#5a0f24]/10 px-2 py-0.5 text-[9.5px] font-extrabold text-[#5a0f24]">Unggulan</span>
                                    @endif
                                    @if ($garment->badge_text)
                                        <span class="inline-flex items-center rounded-full bg-[#d4af37]/25 px-2 py-0.5 text-[9.5px] font-extrabold text-[#7a5a1c]">{{ $garment->badge_text }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.garments.edit', $garment) }}" class="admin-btn admin-btn--ghost !min-h-[32px] !px-3 !py-1 !text-[11px]">
                                    <x-icon name="save" size="13" />
                                    Sunting
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
