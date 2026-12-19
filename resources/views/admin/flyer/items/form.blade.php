@extends('layouts.admin')

@php
    $isEdit = $item->exists;
    $tones = \App\Models\FlyerCard::TONES;
    $currentTone = old('badge_tone', $item->badge_tone);
    $currentTone = $currentTone !== null && array_key_exists((string) $currentTone, $tones) ? (string) $currentTone : '';
@endphp

@section('title', $isEdit ? 'Sunting Item · '.$item->name : 'Tambah Item')
@section('eyebrow', 'Kabar & Brosur · '.$section->title)

@section('header-actions')
    <a href="{{ route('admin.flyer.sections.edit', $section) }}" class="admin-btn admin-btn--ghost">
        <x-icon name="arrow-left" size="15" />
        Kembali ke Bagian
    </a>
@endsection

@section('content')
    <form
        method="POST"
        action="{{ $isEdit ? route('admin.flyer.items.update', [$section, $item]) : route('admin.flyer.items.store', $section) }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="space-y-5">
            {{-- Isi item --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Isi Item</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Produk atau sorotan yang tampil sebagai kartu di rak geser bagian {{ $section->title }}.</p>

                @if (! empty($catalogOptions))
                    <div class="mt-4 rounded-2xl border border-[#a47b1f]/25 bg-[#fdf8ec] p-3.5">
                        <label for="item-catalog" class="admin-label">Isi Cepat dari Katalog (Opsional)</label>
                        <select id="item-catalog" class="admin-input !bg-white" data-kb-catalog-select>
                            <option value="">— Pilih kain atau busana untuk mengisi formulir —</option>
                            @foreach ($catalogOptions as $index => $option)
                                <option value="{{ $index }}" data-fill="{{ json_encode($option) }}">{{ $option['label'] }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Nama, keterangan, harga, dan tautan etalase akan terisi otomatis. Anda tetap bisa mengubahnya sesudahnya.</p>
                    </div>
                @endif

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="item-name" class="admin-label">Nama Item</label>
                        <input id="item-name" type="text" name="name" value="{{ old('name', $item->name) }}" required maxlength="120" placeholder="Songket Marun Benang Emas" class="admin-input @error('name') !border-red-500 @enderror">
                        @error('name')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item-meta" class="admin-label">Keterangan Singkat (Opsional)</label>
                        <input id="item-meta" type="text" name="meta" value="{{ old('meta', $item->meta) }}" maxlength="120" placeholder="Kain wastra · Songket" class="admin-input @error('meta') !border-red-500 @enderror">
                        @error('meta')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="item-filter-label" class="admin-label">Label Filter Tab (Opsional)</label>
                        <input id="item-filter-label" type="text" name="filter_label" value="{{ old('filter_label', $item->filter_label) }}" maxlength="40" list="item-filter-options" placeholder="Wanita" class="admin-input @error('filter_label') !border-red-500 @enderror">
                        <datalist id="item-filter-options">
                            @foreach ($filters ?? [] as $filter)
                                <option value="{{ $filter }}"></option>
                            @endforeach
                            @foreach (['Kain Wastra', 'Busana', 'Pria', 'Wanita', 'Couple', 'Songket', 'Tenun', 'Jumputan', 'Motif Modern'] as $suggestion)
                                <option value="{{ $suggestion }}"></option>
                            @endforeach
                        </datalist>
                        <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Item dengan label sama akan dikelompokkan dalam satu tab filter di halaman publik.</p>
                        @error('filter_label')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="item-link-url" class="admin-label">Tautan Item (Opsional)</label>
                        <input id="item-link-url" type="text" name="link_url" value="{{ old('link_url', $item->link_url) }}" maxlength="255" placeholder="/?mode=atelier&amp;f=songket-marun-sriwijaya" class="admin-input font-mono-rk @error('link_url') !border-red-500 @enderror">
                        <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Contoh: <span class="font-mono-rk">/?mode=atelier&amp;f=slug-kain</span>, <span class="font-mono-rk">/?mode=atelier&amp;g=slug-busana</span>, <span class="font-mono-rk">/?mode=cabinet</span>, atau URL lengkap.</p>
                        @error('link_url')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Harga --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Harga (Opsional)</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Isi dalam Rupiah tanpa titik/koma. Kosongkan bila item tidak menampilkan harga.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="item-price" class="admin-label">Harga</label>
                        <input id="item-price" type="number" name="price" value="{{ old('price', $item->price) }}" min="0" max="999999999" step="1" inputmode="numeric" placeholder="295000" class="admin-input @error('price') !border-red-500 @enderror">
                        @error('price')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="item-compare-price" class="admin-label">Harga Coret Sebelum Promo (Opsional)</label>
                        <input id="item-compare-price" type="number" name="compare_price" value="{{ old('compare_price', $item->compare_price) }}" min="0" max="999999999" step="1" inputmode="numeric" placeholder="330000" class="admin-input @error('compare_price') !border-red-500 @enderror">
                        <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Tampil dicoret hanya bila nilainya lebih besar dari harga.</p>
                        @error('compare_price')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="item-price-note" class="admin-label">Catatan Harga (Opsional)</label>
                        <input id="item-price-note" type="text" name="price_note" value="{{ old('price_note', $item->price_note) }}" maxlength="120" placeholder="Harga per lembar · 2 m" class="admin-input @error('price_note') !border-red-500 @enderror">
                        @error('price_note')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Gambar item --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Gambar Item (Opsional)</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Bila kosong, halaman publik menampilkan placeholder berwarna yang rapi di kartu produk.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-[180px_minmax(0,1fr)]">
                    <div class="flex aspect-[4/5] w-full max-w-[180px] items-center justify-center overflow-hidden rounded-2xl border border-dashed border-[#5a0f24]/25 bg-white/60">
                        <img
                            id="item-image-preview"
                            src="{{ $item->image_url }}"
                            alt="Pratinjau gambar item"
                            class="h-full w-full object-cover"
                            @if (! $item->image_url) hidden @endif
                        >
                        <span id="item-image-empty" class="px-3 text-center text-[11px] font-semibold leading-snug text-[#8b746b]" @if ($item->image_url) hidden @endif>
                            Belum ada gambar<br><span class="font-mono-rk text-[10px]">jpg · png · webp</span>
                        </span>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <label for="item-image" class="admin-label">Unggah Gambar Baru (maks. 4MB)</label>
                            <input
                                id="item-image"
                                type="file"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                                class="admin-input !py-2 text-[12px] @error('image') !border-red-500 @enderror"
                                data-image-input="#item-image-preview"
                                data-image-empty="#item-image-empty"
                            >
                            @error('image')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                        </div>
                        @if (filled($item->image_path))
                            <input type="hidden" name="remove_image" value="0">
                            <label for="item-remove-image" class="flex cursor-pointer items-center gap-2.5 text-[12px] font-bold text-[#8b2b2b]">
                                <input id="item-remove-image" type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="h-4 w-4 rounded border-red-400 accent-red-700">
                                Hapus gambar item yang tersimpan saat ini
                            </label>
                            <p class="font-mono-rk text-[10px] text-[#8b746b]">{{ $item->image_path }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom kanan: label & publikasi --}}
        <div class="space-y-5">
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Label &amp; Publikasi</h2>

                <div class="mt-4 space-y-4">
                    <div>
                        <label for="item-badge-text" class="admin-label">Teks Badge (Opsional)</label>
                        <input id="item-badge-text" type="text" name="badge_text" value="{{ old('badge_text', $item->badge_text) }}" maxlength="60" placeholder="Promo" class="admin-input @error('badge_text') !border-red-500 @enderror">
                        @error('badge_text')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="item-badge-tone" class="admin-label">Warna Badge</label>
                        <select id="item-badge-tone" name="badge_tone" class="admin-input @error('badge_tone') !border-red-500 @enderror">
                            <option value="" @selected($currentTone === '')>Tanpa badge / bawaan (Merah)</option>
                            @foreach ($tones as $value => $label)
                                <option value="{{ $value }}" @selected($currentTone === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('badge_tone')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item-sort-order" class="admin-label">Urutan Tampil (Opsional)</label>
                        <input id="item-sort-order" type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order) }}" min="0" max="9999" step="1" placeholder="Otomatis di akhir" class="admin-input @error('sort_order') !border-red-500 @enderror">
                        <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Kosongkan agar diletakkan otomatis di urutan terakhir. Urutan juga bisa diubah dari daftar item.</p>
                        @error('sort_order')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <input type="hidden" name="is_active" value="0">
                    <label for="item-active" class="flex cursor-pointer items-start gap-2.5 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-3 text-[12px] font-bold text-[#2b1b16]">
                        <input id="item-active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active)) class="mt-0.5 h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                        <span>
                            Tampilkan item di halaman publik
                            <span class="mt-0.5 block text-[10.5px] font-medium text-[#8b746b]">Nonaktifkan untuk menyimpan item sebagai draf tanpa menghapus datanya.</span>
                        </span>
                    </label>
                </div>

                <div class="mt-4 flex flex-col gap-2">
                    <button type="submit" class="admin-btn admin-btn--gold w-full">
                        <x-icon name="save" size="15" />
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Item' }}
                    </button>
                    <a href="{{ route('admin.flyer.sections.edit', $section) }}" class="admin-btn admin-btn--ghost w-full">Batal</a>
                </div>
            </div>

            <div class="admin-card p-4 text-[11.5px] leading-relaxed text-[#5b453d] sm:p-5">
                <p class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#a47b1f]">Bagian</p>
                <p class="mt-2 font-extrabold text-[#3b0816]">{{ $section->title }}</p>
                <p class="mt-1 text-[11px] text-[#8b746b]">Tautan publik: <a href="{{ route('kabar.show') }}#{{ $section->dom_id }}" target="_blank" rel="noopener" class="font-mono-rk font-bold text-[#5a0f24] underline">/kabar#{{ $section->dom_id }}</a></p>
            </div>
        </div>
    </form>

    @if ($isEdit)
        <div class="admin-card mt-5 border-red-200 p-4 sm:p-5">
            <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Hapus Item</h2>
            <p class="mt-0.5 text-[11.5px] leading-relaxed text-[#8b746b]">Item dan gambarnya akan dihapus permanen dari bagian {{ $section->title }}.</p>
            <form method="POST" action="{{ route('admin.flyer.items.destroy', [$section, $item]) }}" data-confirm="Hapus item ini beserta gambarnya? Tindakan ini tidak dapat dibatalkan." class="mt-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="admin-btn admin-btn--ghost !text-red-700">
                    <x-icon name="trash" size="15" />
                    Hapus Item
                </button>
            </form>
        </div>
    @endif
@endsection

@push('scripts')
<script>
(function () {
    'use strict';
    var select = document.querySelector('[data-kb-catalog-select]');
    if (!select) return;

    select.addEventListener('change', function () {
        var option = select.options[select.selectedIndex];
        if (!option || !option.value) return;

        var data = null;
        try {
            data = JSON.parse(option.getAttribute('data-fill') || 'null');
        } catch (error) {
            data = null;
        }
        if (!data) return;

        var setValue = function (id, value) {
            var field = document.getElementById(id);
            if (field && value !== undefined && value !== null && value !== '') {
                field.value = value;
                field.dispatchEvent(new Event('input', { bubbles: true }));
                field.dispatchEvent(new Event('change', { bubbles: true }));
            }
        };

        setValue('item-name', data.name);
        setValue('item-meta', data.meta);
        setValue('item-price', data.price);
        setValue('item-link-url', data.link);
    });
})();
</script>
@endpush
