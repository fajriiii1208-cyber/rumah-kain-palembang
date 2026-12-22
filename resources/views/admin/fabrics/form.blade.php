@extends('layouts.admin')

@php
    $isEdit = $fabric->exists;
    $originTypes = $originTypes ?? [];
    $patternOptions = $patternOptions ?? [];
    $currentOrigin = old('origin_type', $fabric->origin_type ?: 'songket');
    $currentPattern = old('pattern_key', $fabric->pattern_key ?: 'gambir_diamond');
@endphp

@section('title', $isEdit ? 'Sunting Kain · '.$fabric->name : 'Tambah Kain Wastra')
@section('eyebrow', 'Katalog Kain')

@section('header-actions')
    <a href="{{ route('admin.fabrics.index') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="arrow-left" size="15" />
        Daftar Kain
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $isEdit ? route('admin.fabrics.update', $fabric) : route('admin.fabrics.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="space-y-5">
            {{-- Identitas & harga --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Informasi &amp; Harga</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Nama, harga, dan stok dihitung ulang oleh server setiap kali kutipan atau pesanan dibuat. Kode SKU dan tautan (slug) dibuat otomatis dari nama kain.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="fabric-name" class="admin-label">Nama Kain</label>
                        <input id="fabric-name" type="text" name="name" value="{{ old('name', $fabric->name) }}" required maxlength="120" placeholder="contoh: Songket Palembang Motif Bunga" class="admin-input @error('name') !border-red-500 @enderror">
                        @error('name')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="fabric-short-label" class="admin-label">Label Pendek (opsional, maks. 40)</label>
                        <input id="fabric-short-label" type="text" name="short_label" value="{{ old('short_label', $fabric->short_label) }}" maxlength="40" placeholder="Otomatis dari nama kain" class="admin-input @error('short_label') !border-red-500 @enderror">
                        @error('short_label')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="fabric-origin-type" class="admin-label">Jenis Kain</label>
                        <select id="fabric-origin-type" name="origin_type" class="admin-input @error('origin_type') !border-red-500 @enderror">
                            @foreach ($originTypes as $value => $label)
                                <option value="{{ $value }}" @selected($currentOrigin === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('origin_type')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="fabric-price" class="admin-label">Harga Satuan (Rp)</label>
                        <input id="fabric-price" type="number" name="price_per_piece" value="{{ old('price_per_piece', (int) $fabric->price_per_piece) }}" required min="0" step="500" inputmode="numeric" class="admin-input @error('price_per_piece') !border-red-500 @enderror">
                        @error('price_per_piece')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="fabric-addon" class="admin-label">Add-on Aksen di Atelier (Rp)</label>
                        <input id="fabric-addon" type="number" name="price_addon_atelier" value="{{ old('price_addon_atelier', (int) $fabric->price_addon_atelier) }}" required min="0" step="500" inputmode="numeric" class="admin-input @error('price_addon_atelier') !border-red-500 @enderror">
                        @error('price_addon_atelier')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="fabric-stock" class="admin-label">Stok (lembar / gulungan)</label>
                        <input id="fabric-stock" type="number" name="stock_qty" value="{{ old('stock_qty', (int) $fabric->stock_qty) }}" required min="0" max="100000" step="1" inputmode="numeric" class="admin-input @error('stock_qty') !border-red-500 @enderror">
                        @error('stock_qty')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="fabric-sort" class="admin-label">Urutan Tampil (0–999)</label>
                        <input id="fabric-sort" type="number" name="sort_order" value="{{ old('sort_order', (int) $fabric->sort_order) }}" min="0" max="999" step="1" class="admin-input @error('sort_order') !border-red-500 @enderror">
                        @error('sort_order')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="fabric-description" class="admin-label">Deskripsi Kain (opsional)</label>
                        <textarea id="fabric-description" name="description" rows="4" maxlength="5000" placeholder="Ceritakan bahan, motif, dan kesempatan pakai kain ini untuk pembeli." class="admin-input @error('description') !border-red-500 @enderror">{{ old('description', $fabric->description) }}</textarea>
                        @error('description')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="fabric-story-note" class="admin-label">Catatan Singkat / Story Note (opsional, maks. 255)</label>
                        <input id="fabric-story-note" type="text" name="story_note" value="{{ old('story_note', $fabric->story_note) }}" maxlength="255" placeholder="contoh: Belah ketupat gambir berpadu titik jumputan krem-emas." class="admin-input @error('story_note') !border-red-500 @enderror">
                        @error('story_note')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Warna & motif --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Warna, Motif &amp; Ukuran</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Dipakai etalase untuk menggambar motif prosedural SVG bila foto kain belum diunggah.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-3">
                        <label for="fabric-pattern" class="admin-label">Motif Prosedural</label>
                        <select id="fabric-pattern" name="pattern_key" class="admin-input @error('pattern_key') !border-red-500 @enderror">
                            @foreach ($patternOptions as $value => $label)
                                <option value="{{ $value }}" @selected($currentPattern === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('pattern_key')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="fabric-primary" class="admin-label">Warna Primer</label>
                        <input id="fabric-primary" type="text" name="primary_hex" value="{{ old('primary_hex', $fabric->primary_hex ?: '#5A0F24') }}" maxlength="7" pattern="^#[0-9A-Fa-f]{6}$" placeholder="#5A0F24" class="admin-input font-mono-rk @error('primary_hex') !border-red-500 @enderror">
                        @error('primary_hex')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="fabric-secondary" class="admin-label">Warna Sekunder</label>
                        <input id="fabric-secondary" type="text" name="secondary_hex" value="{{ old('secondary_hex', $fabric->secondary_hex ?: '#3B0716') }}" maxlength="7" pattern="^#[0-9A-Fa-f]{6}$" placeholder="#3B0716" class="admin-input font-mono-rk @error('secondary_hex') !border-red-500 @enderror">
                        @error('secondary_hex')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="fabric-motif" class="admin-label">Warna Motif</label>
                        <input id="fabric-motif" type="text" name="motif_hex" value="{{ old('motif_hex', $fabric->motif_hex ?: '#D4AF37') }}" maxlength="7" pattern="^#[0-9A-Fa-f]{6}$" placeholder="#D4AF37" class="admin-input font-mono-rk @error('motif_hex') !border-red-500 @enderror">
                        @error('motif_hex')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="fabric-meters" class="admin-label">Panjang per Potong (meter)</label>
                        <input id="fabric-meters" type="number" name="meters_per_piece" value="{{ old('meters_per_piece', (float) ($fabric->meters_per_piece ?? 2)) }}" min="0.5" max="20" step="0.25" inputmode="decimal" class="admin-input @error('meters_per_piece') !border-red-500 @enderror">
                        @error('meters_per_piece')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="fabric-width" class="admin-label">Lebar Kain (cm)</label>
                        <input id="fabric-width" type="number" name="width_cm" value="{{ old('width_cm', (int) ($fabric->width_cm ?: 115)) }}" min="30" max="500" step="1" inputmode="numeric" class="admin-input @error('width_cm') !border-red-500 @enderror">
                        @error('width_cm')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Penempatan Lemari Hampers --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Lemari Hampers</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Aktifkan agar kain muncul di drum carousel 9 gulungan pada Mode 2.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="fabric-cabinet-order" class="admin-label">Urutan Slot Drum (1–9)</label>
                        <input id="fabric-cabinet-order" type="number" name="cabinet_slot_order" value="{{ old('cabinet_slot_order', $fabric->cabinet_slot_order) }}" min="1" max="9" step="1" placeholder="contoh: 1" class="admin-input @error('cabinet_slot_order') !border-red-500 @enderror">
                        @error('cabinet_slot_order')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                        <p class="mt-1 text-[10.5px] text-[#8b746b]">Dipakai untuk mengurutkan posisi gulungan pada drum (slot 1 tampil paling kiri).</p>
                    </div>
                    <div class="flex flex-col justify-center gap-3 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-3">
                        <input type="hidden" name="cabinet_enabled" value="0">
                        <label for="fabric-cabinet-enabled" class="flex cursor-pointer items-center gap-2.5 text-[12px] font-bold text-[#2b1b16]">
                            <input id="fabric-cabinet-enabled" type="checkbox" name="cabinet_enabled" value="1" @checked(old('cabinet_enabled', $fabric->cabinet_enabled)) class="h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                            Tampilkan di drum Lemari Hampers
                        </label>
                        <input type="hidden" name="is_featured" value="0">
                        <label for="fabric-featured" class="flex cursor-pointer items-center gap-2.5 text-[12px] font-bold text-[#2b1b16]">
                            <input id="fabric-featured" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $fabric->is_featured)) class="h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                            Tandai sebagai kain unggulan
                        </label>
                    </div>
                </div>
            </div>

            {{-- Foto kain --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Foto Kain (Opsional)</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Bila kosong, etalase memakai motif prosedural SVG dari warna primer, sekunder, dan motif kain.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-[160px_minmax(0,1fr)]">
                    <div class="flex h-[160px] w-[160px] items-center justify-center overflow-hidden rounded-2xl border border-dashed border-[#5a0f24]/25 bg-white/60">
                        <img
                            id="fabric-image-preview"
                            src="{{ $fabric->image_url }}"
                            alt="Pratinjau foto kain"
                            class="h-full w-full object-cover"
                            @if (! $fabric->image_url) hidden @endif
                        >
                        <span id="fabric-image-empty" class="px-3 text-center text-[11px] font-semibold text-[#8b746b]" @if ($fabric->image_url) hidden @endif>
                            Belum ada foto<br><span class="font-mono-rk text-[10px]">jpg · png · webp</span>
                        </span>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <label for="fabric-image" class="admin-label">Unggah Foto Baru (maks. 4MB)</label>
                            <input
                                id="fabric-image"
                                type="file"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                                class="admin-input !py-2 text-[12px] @error('image') !border-red-500 @enderror"
                                data-image-input="#fabric-image-preview"
                                data-image-empty="#fabric-image-empty"
                            >
                            @error('image')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                        </div>
                        @if ($fabric->image_path)
                            <input type="hidden" name="remove_image" value="0">
                            <label for="fabric-remove-image" class="flex cursor-pointer items-center gap-2.5 text-[12px] font-bold text-[#8b2b2b]">
                                <input id="fabric-remove-image" type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="h-4 w-4 rounded border-red-400 accent-red-700">
                                Hapus foto kain yang tersimpan saat ini
                            </label>
                            <p class="font-mono-rk text-[10px] text-[#8b746b]">{{ $fabric->image_path }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom kanan: status & info --}}
        <div class="space-y-5">
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Publikasi</h2>
                <div class="mt-3 space-y-3">
                    <input type="hidden" name="is_active" value="0">
                    <label for="fabric-active" class="flex cursor-pointer items-start gap-2.5 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-3 text-[12px] font-bold text-[#2b1b16]">
                        <input id="fabric-active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $fabric->is_active)) class="mt-0.5 h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                        <span>
                            Aktif di etalase publik
                            <span class="mt-0.5 block text-[10.5px] font-medium text-[#8b746b]">Nonaktifkan untuk menyembunyikan kain dari roda atelier &amp; drum lemari tanpa menghapus data.</span>
                        </span>
                    </label>
                </div>

                <div class="mt-4 flex flex-col gap-2">
                    <button type="submit" class="admin-btn admin-btn--gold w-full">
                        <x-icon name="save" size="15" />
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan & Lanjutkan' }}
                    </button>
                    <a href="{{ route('admin.fabrics.index') }}" class="admin-btn admin-btn--ghost w-full">Batal</a>
                </div>
            </div>

            @if ($isEdit)
                <div class="admin-card p-4 sm:p-5">
                    <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Metadata Kain</h2>
                    <dl class="mt-3 space-y-2.5 text-[11.5px]">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8b746b]">SKU</dt>
                            <dd class="font-mono-rk font-bold text-[#3b0816]">{{ $fabric->sku }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8b746b]">Slug</dt>
                            <dd class="font-mono-rk text-[#3b0816]">{{ $fabric->slug }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8b746b]">Jenis Asal</dt>
                            <dd class="font-bold text-[#3b0816]">{{ $originTypes[$fabric->origin_type] ?? $fabric->origin_type }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8b746b]">Pola Prosedural</dt>
                            <dd class="font-mono-rk text-[#3b0816]">{{ $fabric->pattern_key }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8b746b]">Label Pendek</dt>
                            <dd class="font-bold text-[#3b0816]">{{ $fabric->short_label ?: '—' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4 grid grid-cols-3 gap-2">
                        @foreach ([['Primer', $fabric->primary_hex], ['Sekunder', $fabric->secondary_hex], ['Motif', $fabric->motif_hex]] as [$label, $hex])
                            <div class="overflow-hidden rounded-xl border border-[#5a0f24]/12">
                                <div class="h-12 w-full" style="background: {{ $hex }};"></div>
                                <div class="bg-white/70 px-2 py-1.5 text-center">
                                    <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-[#8b746b]">{{ $label }}</p>
                                    <p class="font-mono-rk text-[10px] font-bold text-[#3b0816]">{{ $hex }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="admin-card p-4 text-[11.5px] leading-relaxed text-[#5b453d] sm:p-5">
                    <p class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#a47b1f]">Catatan</p>
                    <p class="mt-1.5">Kode SKU (mulai <span class="font-mono-rk">RKP-KW-</span>) dan tautan kain dibuat otomatis saat disimpan. Anda dapat mengunggah foto sekarang atau menambahkannya nanti.</p>
                </div>
            @endif
        </div>
    </form>

    @if ($isEdit)
        <div class="admin-card mt-5 border-red-200 p-4 sm:p-5">
            <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Hapus Kain</h2>
            <p class="mt-0.5 text-[11.5px] leading-relaxed text-[#8b746b]">Kain dan fotonya akan dihapus permanen dari katalog publik. Riwayat pesanan lama tetap menyimpan nama &amp; harga saat dipesan.</p>
            <form method="POST" action="{{ route('admin.fabrics.destroy', $fabric) }}" data-confirm="Hapus kain {{ $fabric->name }}? Tindakan ini tidak dapat dibatalkan." class="mt-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="admin-btn admin-btn--ghost !text-red-700">
                    <x-icon name="trash" size="15" />
                    Hapus Kain
                </button>
            </form>
        </div>
    @endif
@endsection
