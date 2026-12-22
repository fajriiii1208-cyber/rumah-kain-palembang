@extends('layouts.admin')

@php
    $isEdit = $garment->exists;
    $categories = $categories ?? [];
    $svgOptions = $svgOptions ?? [];
    $occasionOptions = $occasionOptions ?? [];
    $currentCategory = old('category', $garment->category?->value ?? 'wanita');
    $currentSvg = old('svg_key', $garment->svg_key ?: 'gamis_asymmetric');
    $currentAccent = strtoupper((string) old('accent_hex', $garment->accent_hex ?: '#5A0F24'));
@endphp

@section('title', $isEdit ? 'Sunting Busana · '.$garment->name : 'Tambah Model Busana')
@section('eyebrow', 'Katalog Busana')

@section('header-actions')
    <a href="{{ route('admin.garments.index') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="arrow-left" size="15" />
        Daftar Busana
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $isEdit ? route('admin.garments.update', $garment) : route('admin.garments.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="space-y-5">
            {{-- Data utama --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Informasi Model Busana</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Harga dasar dan kebutuhan kain menjadi dasar perhitungan kutipan Meja Rancang. Tautan (slug) dibuat otomatis dari nama model.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="garment-name" class="admin-label">Nama Model Busana</label>
                        <input id="garment-name" type="text" name="name" value="{{ old('name', $garment->name) }}" required maxlength="120" placeholder="contoh: Gamis Songket Modern" class="admin-input @error('name') !border-red-500 @enderror">
                        @error('name')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="garment-short-label" class="admin-label">Label Pendek (opsional, maks. 40)</label>
                        <input id="garment-short-label" type="text" name="short_label" value="{{ old('short_label', $garment->short_label) }}" maxlength="40" placeholder="Otomatis dari nama model" class="admin-input @error('short_label') !border-red-500 @enderror">
                        @error('short_label')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="garment-category" class="admin-label">Kategori</label>
                        <select id="garment-category" name="category" class="admin-input @error('category') !border-red-500 @enderror">
                            @foreach ($categories as $category)
                                <option value="{{ $category->value }}" @selected($currentCategory === $category->value)>{{ $category->label() }}</option>
                            @endforeach
                        </select>
                        @error('category')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="garment-price" class="admin-label">Harga Dasar (Rp)</label>
                        <input id="garment-price" type="number" name="base_price" value="{{ old('base_price', (int) $garment->base_price) }}" required min="0" step="500" inputmode="numeric" class="admin-input @error('base_price') !border-red-500 @enderror">
                        @error('base_price')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="garment-meters" class="admin-label">Kebutuhan Kain Dasar (meter)</label>
                        <input id="garment-meters" type="number" name="base_meters" value="{{ old('base_meters', (float) ($garment->base_meters ?? 2)) }}" required min="0.5" max="20" step="0.25" inputmode="decimal" class="admin-input @error('base_meters') !border-red-500 @enderror">
                        @error('base_meters')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                        <p class="mt-1 text-[10.5px] text-[#8b746b]">Rentang 0,5–20 meter. Nilai contoh: 2.25 untuk dua seperempat meter.</p>
                    </div>

                    <div>
                        <label for="garment-occasion" class="admin-label">Kesempatan Pakai (opsional)</label>
                        <input id="garment-occasion" type="text" name="occasion" value="{{ old('occasion', $garment->occasion) }}" maxlength="40" list="garment-occasion-list" placeholder="contoh: kondangan" class="admin-input @error('occasion') !border-red-500 @enderror">
                        <datalist id="garment-occasion-list">
                            @foreach ($occasionOptions as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </datalist>
                        @error('occasion')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="garment-badge" class="admin-label">Teks Badge (opsional, maks. 40)</label>
                        <input id="garment-badge" type="text" name="badge_text" value="{{ old('badge_text', $garment->badge_text) }}" maxlength="40" placeholder="contoh: Best Seller" class="admin-input @error('badge_text') !border-red-500 @enderror">
                        @error('badge_text')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="garment-description" class="admin-label">Deskripsi Busana (opsional)</label>
                        <textarea id="garment-description" name="description" rows="4" maxlength="5000" placeholder="Ceritakan potongan, bahan, dan suasana busana ini untuk pembeli." class="admin-input @error('description') !border-red-500 @enderror">{{ old('description', $garment->description) }}</textarea>
                        @error('description')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Ilustrasi & warna --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Ilustrasi &amp; Warna Aksen</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Dipakai sebagai ilustrasi SVG prosedural busana bila foto asli belum diunggah.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="garment-svg" class="admin-label">Bentuk Ilustrasi</label>
                        <select id="garment-svg" name="svg_key" class="admin-input @error('svg_key') !border-red-500 @enderror">
                            @foreach ($svgOptions as $value => $label)
                                <option value="{{ $value }}" @selected($currentSvg === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('svg_key')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="garment-sort" class="admin-label">Urutan Tampil (0–999)</label>
                        <input id="garment-sort" type="number" name="sort_order" value="{{ old('sort_order', (int) $garment->sort_order) }}" min="0" max="999" step="1" class="admin-input @error('sort_order') !border-red-500 @enderror">
                        @error('sort_order')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="garment-accent" class="admin-label">Kode Hex Aksen</label>
                        <input id="garment-accent" type="text" name="accent_hex" value="{{ old('accent_hex', $garment->accent_hex ?: '#5A0F24') }}" required maxlength="7" pattern="^#[0-9A-Fa-f]{6}$" placeholder="#5A0F24" class="admin-input font-mono-rk @error('accent_hex') !border-red-500 @enderror">
                        @error('accent_hex')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                        <p class="mt-1 text-[10.5px] text-[#8b746b]">Format hex 6 digit diawali tanda pagar, contoh <span class="font-mono-rk">#5A0F24</span>.</p>
                    </div>
                    <div class="overflow-hidden self-start rounded-2xl border border-[#5a0f24]/12">
                        <div class="h-[74px] w-full" style="background: {{ $currentAccent }};"></div>
                        <p class="bg-white/70 px-2 py-2 text-center font-mono-rk text-[10px] font-bold text-[#3b0816]">{{ $currentAccent }}</p>
                    </div>
                </div>
            </div>

            {{-- Foto busana --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Foto Busana (Opsional)</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Bila kosong, Meja Rancang merender ilustrasi SVG prosedural sesuai model &amp; kain yang dipilih.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-[160px_minmax(0,1fr)]">
                    <div class="flex h-[160px] w-[160px] items-center justify-center overflow-hidden rounded-2xl border border-dashed border-[#5a0f24]/25 bg-white/60">
                        <img
                            id="garment-image-preview"
                            src="{{ $garment->image_url }}"
                            alt="Pratinjau foto busana"
                            class="h-full w-full object-cover"
                            @if (! $garment->image_url) hidden @endif
                        >
                        <span id="garment-image-empty" class="px-3 text-center text-[11px] font-semibold text-[#8b746b]" @if ($garment->image_url) hidden @endif>
                            Belum ada foto<br><span class="font-mono-rk text-[10px]">jpg · png · webp</span>
                        </span>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <label for="garment-image" class="admin-label">Unggah Foto Baru (maks. 4MB)</label>
                            <input
                                id="garment-image"
                                type="file"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                                class="admin-input !py-2 text-[12px] @error('image') !border-red-500 @enderror"
                                data-image-input="#garment-image-preview"
                                data-image-empty="#garment-image-empty"
                            >
                            @error('image')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                        </div>
                        @if ($garment->image_path)
                            <input type="hidden" name="remove_image" value="0">
                            <label for="garment-remove-image" class="flex cursor-pointer items-center gap-2.5 text-[12px] font-bold text-[#8b2b2b]">
                                <input id="garment-remove-image" type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="h-4 w-4 rounded border-red-400 accent-red-700">
                                Hapus foto busana yang tersimpan saat ini
                            </label>
                            <p class="font-mono-rk text-[10px] text-[#8b746b]">{{ $garment->image_path }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom kanan --}}
        <div class="space-y-5">
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Publikasi</h2>
                <div class="mt-3 space-y-3">
                    <input type="hidden" name="is_active" value="0">
                    <label for="garment-active" class="flex cursor-pointer items-start gap-2.5 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-3 text-[12px] font-bold text-[#2b1b16]">
                        <input id="garment-active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $garment->is_active)) class="mt-0.5 h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                        <span>
                            Aktif di etalase publik
                            <span class="mt-0.5 block text-[10.5px] font-medium text-[#8b746b]">Nonaktifkan untuk menyembunyikan model dari roda pilihan Meja Rancang.</span>
                        </span>
                    </label>

                    <input type="hidden" name="is_featured" value="0">
                    <label for="garment-featured" class="flex cursor-pointer items-start gap-2.5 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-3 text-[12px] font-bold text-[#2b1b16]">
                        <input id="garment-featured" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $garment->is_featured)) class="mt-0.5 h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                        <span>
                            Tandai sebagai model unggulan
                            <span class="mt-0.5 block text-[10.5px] font-medium text-[#8b746b]">Model unggulan tampil lebih menonjol pada pilihan roda.</span>
                        </span>
                    </label>
                </div>

                <div class="mt-4 flex flex-col gap-2">
                    <button type="submit" class="admin-btn admin-btn--gold w-full">
                        <x-icon name="save" size="15" />
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan & Lanjutkan' }}
                    </button>
                    <a href="{{ route('admin.garments.index') }}" class="admin-btn admin-btn--ghost w-full">Batal</a>
                </div>
            </div>

            @if ($isEdit)
                <div class="admin-card p-4 sm:p-5">
                    <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Metadata Busana</h2>
                    <dl class="mt-3 space-y-2.5 text-[11.5px]">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8b746b]">Slug</dt>
                            <dd class="font-mono-rk text-[#3b0816]">{{ $garment->slug }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8b746b]">Label Pendek</dt>
                            <dd class="font-bold text-[#3b0816]">{{ $garment->short_label ?: '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8b746b]">Kategori</dt>
                            <dd class="font-bold text-[#3b0816]">{{ $garment->category?->label() ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8b746b]">Kunci Ilustrasi SVG</dt>
                            <dd class="font-mono-rk text-[#3b0816]">{{ $garment->svg_key }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8b746b]">Kesempatan</dt>
                            <dd class="text-right font-bold text-[#3b0816]">{{ $garment->occasion ?: '—' }}</dd>
                        </div>
                    </dl>
                </div>
            @else
                <div class="admin-card p-4 text-[11.5px] leading-relaxed text-[#5b453d] sm:p-5">
                    <p class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#a47b1f]">Catatan</p>
                    <p class="mt-1.5">Tautan model dan label pendek dibuat otomatis saat disimpan. Anda dapat mengunggah foto sekarang atau menambahkannya nanti.</p>
                </div>
            @endif
        </div>
    </form>

    @if ($isEdit)
        <div class="admin-card mt-5 border-red-200 p-4 sm:p-5">
            <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Hapus Model Busana</h2>
            <p class="mt-0.5 text-[11.5px] leading-relaxed text-[#8b746b]">Model dan fotonya akan dihapus permanen dari katalog publik. Riwayat pesanan lama tetap menyimpan nama &amp; harga saat dipesan.</p>
            <form method="POST" action="{{ route('admin.garments.destroy', $garment) }}" data-confirm="Hapus model busana {{ $garment->name }}? Tindakan ini tidak dapat dibatalkan." class="mt-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="admin-btn admin-btn--ghost !text-red-700">
                    <x-icon name="trash" size="15" />
                    Hapus Model Busana
                </button>
            </form>
        </div>
    @endif
@endsection
