@extends('layouts.admin')

@php
    $tones = \App\Models\FlyerCard::TONES;
@endphp

@section('title', 'Sunting Bagian · '.$section->title)
@section('eyebrow', 'Kabar & Brosur · Bagian')

@section('header-actions')
    <a href="{{ route('kabar.show') }}#{{ $section->dom_id }}" target="_blank" rel="noopener" class="admin-btn admin-btn--ghost">
        <x-icon name="external-link" size="15" />
        Lihat di Publik
    </a>
    <a href="{{ route('admin.flyer.index') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="arrow-left" size="15" />
        Kembali
    </a>
@endsection

@section('content')
    @include('admin.flyer.sections._form', ['section' => $section])

    {{-- Daftar item --}}
    <div class="admin-card mt-5 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#5a0f24]/10 px-4 py-4 sm:px-5">
            <div>
                <h2 class="flex items-center gap-2 text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">
                    Item Produk
                    <span class="rounded-full bg-[#5a0f24]/8 px-2 py-0.5 text-[11px] font-extrabold text-[#5a0f24]">{{ $items->count() }}</span>
                </h2>
                <p class="mt-0.5 max-w-2xl text-[11px] leading-relaxed text-[#8b746b]">
                    Tiap item tampil sebagai kartu produk di rak geser bagian ini. Gambar boleh kosong — halaman publik memakai placeholder rapi.
                </p>
            </div>
            <a href="{{ route('admin.flyer.items.create', $section) }}" class="admin-btn admin-btn--dark">
                <x-icon name="plus" size="15" />
                Tambah Item
            </a>
        </div>

        @if ($items->isEmpty())
            <p class="px-5 py-8 text-center text-[12px] text-[#8b746b]">
                Belum ada item di bagian ini. Klik <span class="font-bold text-[#3b0816]">Tambah Item</span> untuk memasukkan produk pertama.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="admin-table w-full min-w-[860px]">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Pratinjau</th>
                            <th>Item</th>
                            <th>Harga</th>
                            <th>Filter</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            @php $tone = $item->badge_tone && array_key_exists($item->badge_tone, $tones) ? $item->badge_tone : 'red'; @endphp
                            <tr>
                                <td>
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-mono-rk w-6 text-[10px] text-[#8b746b]">{{ $item->sort_order }}</span>
                                        <form method="POST" action="{{ route('admin.flyer.items.move', [$section, $item]) }}">
                                            @csrf
                                            <input type="hidden" name="direction" value="up">
                                            <button type="submit" class="admin-mini-btn !px-2" @disabled($loop->first) aria-label="Naikkan urutan {{ $item->name }}" title="Naikkan">
                                                <x-icon name="arrow-up" size="13" />
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.flyer.items.move', [$section, $item]) }}">
                                            @csrf
                                            <input type="hidden" name="direction" value="down">
                                            <button type="submit" class="admin-mini-btn !px-2" @disabled($loop->last) aria-label="Turunkan urutan {{ $item->name }}" title="Turunkan">
                                                <x-icon name="arrow-down" size="13" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex h-14 w-12 items-center justify-center overflow-hidden rounded-lg border border-[#5a0f24]/12 bg-[#f6efe6]">
                                        @if ($item->image_url)
                                            <img src="{{ $item->image_url }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <span class="flex flex-col items-center gap-0.5 text-[#8b746b]">
                                                <x-icon name="image" size="14" />
                                                <span class="text-[9px] font-bold">Kosong</span>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if (filled($item->badge_text))
                                        <span class="kb-badge kb-badge--{{ $tone }} !px-1.5 !py-0.5 !text-[9px]">{{ $item->badge_text }}</span>
                                    @endif
                                    <p class="mt-1 font-extrabold text-[#3b0816]">{{ $item->name }}</p>
                                    @if (filled($item->meta))
                                        <p class="mt-0.5 text-[11px] text-[#8b746b]">{{ $item->meta }}</p>
                                    @endif
                                    @if (filled($item->link_url))
                                        <p class="font-mono-rk mt-1 text-[10px] text-[#8b746b]">{{ $item->link_url }}</p>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->price !== null)
                                        <p class="font-extrabold text-[#3b0816]">{{ format_idr($item->price) }}</p>
                                        @if ($item->compare_price !== null && $item->compare_price > $item->price)
                                            <p class="text-[10.5px] text-[#8b746b] line-through">{{ format_idr($item->compare_price) }}</p>
                                        @endif
                                    @else
                                        <p class="text-[11px] text-[#8b746b]">—</p>
                                    @endif
                                    @if (filled($item->price_note))
                                        <p class="mt-0.5 max-w-[160px] text-[10px] leading-snug text-[#8b746b]">{{ $item->price_note }}</p>
                                    @endif
                                </td>
                                <td>
                                    @if (filled($item->filter_label))
                                        <span class="inline-flex items-center rounded-full bg-[#5a0f24]/8 px-2 py-0.5 text-[10px] font-extrabold text-[#5a0f24]">{{ $item->filter_label }}</span>
                                    @else
                                        <span class="text-[11px] text-[#8b746b]">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->is_active)
                                        <span class="inline-flex items-center rounded-full bg-emerald-600/10 px-2 py-0.5 text-[10px] font-extrabold text-emerald-800">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-[#5a0f24]/8 px-2 py-0.5 text-[10px] font-extrabold text-[#8b746b]">Draf</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.flyer.items.edit', [$section, $item]) }}" class="admin-mini-btn">Edit</a>
                                        <form method="POST" action="{{ route('admin.flyer.items.destroy', [$section, $item]) }}" data-confirm="Hapus item ini beserta gambarnya?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="admin-mini-btn admin-mini-btn--danger" aria-label="Hapus item {{ $item->name }}" title="Hapus">
                                                <x-icon name="trash" size="13" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Hapus bagian --}}
    <div class="admin-card mt-5 border-red-200 p-4 sm:p-5">
        <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Hapus Bagian</h2>
        <p class="mt-0.5 max-w-2xl text-[11.5px] leading-relaxed text-[#8b746b]">
            Menghapus bagian akan menghapus seluruh item produk dan gambarnya di dalamnya. Untuk menyembunyikan sementara, matikan opsi "Tampilkan bagian di halaman publik" di atas.
        </p>
        <form method="POST" action="{{ route('admin.flyer.sections.destroy', $section) }}" data-confirm="Hapus bagian ini beserta seluruh item dan gambarnya? Tindakan ini tidak dapat dibatalkan." class="mt-3">
            @csrf
            @method('DELETE')
            <button type="submit" class="admin-btn admin-btn--ghost !text-red-700">
                <x-icon name="trash" size="15" />
                Hapus Bagian &amp; Semua Item
            </button>
        </form>
    </div>
@endsection
