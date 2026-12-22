@extends('layouts.admin')

@section('title', 'Kain Wastra')
@section('eyebrow', 'Katalog Kain')

@section('header-actions')
    <a href="{{ route('admin.fabrics.create') }}" class="admin-btn admin-btn--gold">
        <x-icon name="plus" size="15" />
        Tambah Kain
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
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Daftar Kain Wastra</h2>
                <p class="text-[11px] text-[#8b746b]">{{ $fabrics->count() }} kain terdaftar · tambahkan kain baru beserta harga, stok, foto, dan penempatan drum lemari.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[960px]">
                <thead>
                    <tr>
                        <th>Kain</th>
                        <th>Asal / Motif</th>
                        <th class="text-right">Harga Satuan</th>
                        <th class="text-right">Add-on Atelier</th>
                        <th class="text-right">Stok</th>
                        <th>Lemari</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fabrics as $fabric)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if ($fabric->image_url)
                                        <img src="{{ $fabric->image_url }}" alt="" class="h-12 w-12 shrink-0 rounded-xl border border-[#5a0f24]/15 object-cover">
                                    @else
                                        <span
                                            class="grid h-12 w-12 shrink-0 place-items-center rounded-xl border border-[#5a0f24]/15 text-[10px] font-black text-white/90"
                                            style="background: linear-gradient(135deg, {{ $fabric->primary_hex }} 0%, {{ $fabric->secondary_hex }} 55%, {{ $fabric->motif_hex }} 100%);"
                                            aria-hidden="true"
                                        >{{ strtoupper(mb_substr($fabric->short_label ?: $fabric->name, 0, 2)) }}</span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-bold text-[#2b1b16]">{{ $fabric->name }}</p>
                                        <p class="font-mono-rk text-[10px] text-[#8b746b]">{{ $fabric->sku }} · {{ $fabric->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="inline-flex items-center rounded-full bg-[#5a0f24]/8 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-[0.06em] text-[#5a0f24]">{{ $fabric->origin_type }}</span>
                                <p class="mt-1 font-mono-rk text-[10px] text-[#8b746b]">{{ $fabric->pattern_key }} · urutan {{ $fabric->sort_order }}</p>
                            </td>
                            <td class="whitespace-nowrap text-right font-mono-rk text-[12px] font-bold text-[#3b0816]">{{ format_idr((int) $fabric->price_per_piece) }}</td>
                            <td class="whitespace-nowrap text-right font-mono-rk text-[11.5px] text-[#5b453d]">{{ format_idr((int) $fabric->price_addon_atelier) }}</td>
                            <td class="text-right font-mono-rk text-[12px] font-bold {{ (int) $fabric->stock_qty > 0 ? 'text-[#2b1b16]' : 'text-red-700' }}">{{ number_format((int) $fabric->stock_qty, 0, ',', '.') }}</td>
                            <td>
                                @if ($fabric->cabinet_enabled)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#d4af37]/20 px-2.5 py-0.5 font-mono-rk text-[10px] font-extrabold text-[#7a5a1c]">Drum #{{ $fabric->cabinet_slot_order ?? '—' }}</span>
                                @else
                                    <span class="text-[11px] text-[#8b746b]">Tidak tampil</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[9.5px] font-extrabold {{ $fabric->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">{{ $fabric->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    @if ($fabric->is_featured)
                                        <span class="inline-flex items-center rounded-full bg-[#5a0f24]/10 px-2 py-0.5 text-[9.5px] font-extrabold text-[#5a0f24]">Unggulan</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.fabrics.edit', $fabric) }}" class="admin-btn admin-btn--ghost !min-h-[32px] !px-3 !py-1 !text-[11px]">
                                        <x-icon name="save" size="13" />
                                        Sunting
                                    </a>
                                    <form method="POST" action="{{ route('admin.fabrics.destroy', $fabric) }}" data-confirm="Hapus kain {{ $fabric->name }}? Tindakan ini tidak dapat dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-mini-btn admin-mini-btn--danger" aria-label="Hapus {{ $fabric->name }}" title="Hapus kain">
                                            <x-icon name="trash" size="13" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="flex flex-col items-center gap-2 px-5 py-10 text-center">
                                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-[#5a0f24]/8 text-[#5a0f24]">
                                        <x-icon name="scissors" size="20" />
                                    </span>
                                    <p class="text-[13px] font-extrabold text-[#3b0816]">Belum ada kain wastra</p>
                                    <p class="max-w-md text-[11.5px] leading-relaxed text-[#8b746b]">Tambahkan kain pertama Anda agar muncul di etalase publik, Meja Rancang, dan Lemari Hampers.</p>
                                    <a href="{{ route('admin.fabrics.create') }}" class="admin-btn admin-btn--gold mt-2">
                                        <x-icon name="plus" size="15" />
                                        Tambah Kain Pertama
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
