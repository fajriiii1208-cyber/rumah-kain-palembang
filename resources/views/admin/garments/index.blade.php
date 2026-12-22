@extends('layouts.admin')

@section('title', 'Model Busana')
@section('eyebrow', 'Katalog Busana')

@section('header-actions')
    <a href="{{ route('admin.garments.create') }}" class="admin-btn admin-btn--gold">
        <x-icon name="plus" size="15" />
        Tambah Busana
    </a>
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
                <p class="text-[11px] text-[#8b746b]">{{ $garments->count() }} model terdaftar · tambahkan model baru beserta harga dasar, kebutuhan kain, aksen, dan foto.</p>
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
                    @forelse ($garments as $garment)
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
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.garments.edit', $garment) }}" class="admin-btn admin-btn--ghost !min-h-[32px] !px-3 !py-1 !text-[11px]">
                                        <x-icon name="save" size="13" />
                                        Sunting
                                    </a>
                                    <form method="POST" action="{{ route('admin.garments.destroy', $garment) }}" data-confirm="Hapus model busana {{ $garment->name }}? Tindakan ini tidak dapat dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-mini-btn admin-mini-btn--danger" aria-label="Hapus {{ $garment->name }}" title="Hapus model busana">
                                            <x-icon name="trash" size="13" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="flex flex-col items-center gap-2 px-5 py-10 text-center">
                                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-[#5a0f24]/8 text-[#5a0f24]">
                                        <x-icon name="shirt" size="20" />
                                    </span>
                                    <p class="text-[13px] font-extrabold text-[#3b0816]">Belum ada model busana</p>
                                    <p class="max-w-md text-[11.5px] leading-relaxed text-[#8b746b]">Tambahkan model busana pertama Anda agar pembeli dapat merancang di Meja Rancang.</p>
                                    <a href="{{ route('admin.garments.create') }}" class="admin-btn admin-btn--gold mt-2">
                                        <x-icon name="plus" size="15" />
                                        Tambah Busana Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
