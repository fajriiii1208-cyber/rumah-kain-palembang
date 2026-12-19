@extends('layouts.admin')

@php
    $isEdit = $card->exists;
    $tones = \App\Models\FlyerCard::TONES;
    $sizes = \App\Models\FlyerCard::SIZES;
    $currentTone = old('badge_tone', $card->badge_tone);
    $currentTone = array_key_exists((string) $currentTone, $tones) ? (string) $currentTone : 'red';
@endphp

@section('title', $isEdit ? 'Sunting Kartu · '.$card->title : 'Tambah Kartu Sorotan')
@section('eyebrow', 'Kabar & Brosur · Kartu Sorotan')

@section('header-actions')
    <a href="{{ route('admin.flyer.index') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="arrow-left" size="15" />
        Semua Kartu
    </a>
@endsection

@section('content')
    <form
        method="POST"
        action="{{ $isEdit ? route('admin.flyer.cards.update', $card) : route('admin.flyer.cards.store') }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="space-y-5">
            {{-- Isi kartu --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Isi Kartu</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Label, judul, subjudul, dan tautan kartu sorotan di bagian atas halaman kabar.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="card-title" class="admin-label">Judul Kartu</label>
                        <input id="card-title" type="text" name="title" value="{{ old('title', $card->title) }}" required maxlength="120" placeholder="Diskon Akhir Tahun" class="admin-input @error('title') !border-red-500 @enderror">
                        @error('title')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="card-subtitle" class="admin-label">Subjudul (Opsional)</label>
                        <textarea id="card-subtitle" name="subtitle" rows="2" maxlength="255" placeholder="Potongan spesial untuk wastra pilihan hingga akhir edisi." class="admin-input @error('subtitle') !border-red-500 @enderror">{{ old('subtitle', $card->subtitle) }}</textarea>
                        @error('subtitle')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="card-badge-text" class="admin-label">Label Kecil / Badge (Opsional)</label>
                        <input id="card-badge-text" type="text" name="badge_text" value="{{ old('badge_text', $card->badge_text) }}" maxlength="60" placeholder="Promo Akhir Tahun" class="admin-input @error('badge_text') !border-red-500 @enderror">
                        @error('badge_text')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="card-badge-tone" class="admin-label">Warna Label</label>
                        <select id="card-badge-tone" name="badge_tone" class="admin-input @error('badge_tone') !border-red-500 @enderror">
                            @foreach ($tones as $value => $label)
                                <option value="{{ $value }}" @selected($currentTone === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('badge_tone')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="card-size" class="admin-label">Ukuran Kartu</label>
                        <select id="card-size" name="size" class="admin-input @error('size') !border-red-500 @enderror">
                            @foreach ($sizes as $value => $label)
                                <option value="{{ $value }}" @selected(old('size', $card->size) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Kartu besar tampil di baris atas (3 kolom); kartu kecil di baris kedua (4 kolom).</p>
                        @error('size')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="card-link-url" class="admin-label">Tautan Kartu (Opsional)</label>
                        <input id="card-link-url" type="text" name="link_url" value="{{ old('link_url', $card->link_url) }}" maxlength="255" placeholder="#seksi-promo-akhir-tahun" class="admin-input font-mono-rk @error('link_url') !border-red-500 @enderror">
                        <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Contoh: <span class="font-mono-rk">/?mode=atelier</span>, <span class="font-mono-rk">#seksi-songket-terbaru</span>, atau URL lengkap.</p>
                        @error('link_url')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Gambar kartu --}}
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Gambar Kartu (Opsional)</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Bila kosong, halaman publik menampilkan bidang placeholder berwarna sesuai label kartu.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-[200px_minmax(0,1fr)]">
                    <div class="flex aspect-square w-full max-w-[200px] items-center justify-center overflow-hidden rounded-2xl border border-dashed border-[#5a0f24]/25 bg-white/60">
                        <img
                            id="card-image-preview"
                            src="{{ $card->image_url }}"
                            alt="Pratinjau gambar kartu"
                            class="h-full w-full object-cover"
                            @if (! $card->image_url) hidden @endif
                        >
                        <span id="card-image-empty" class="px-3 text-center text-[11px] font-semibold leading-snug text-[#8b746b]" @if ($card->image_url) hidden @endif>
                            Belum ada gambar<br><span class="font-mono-rk text-[10px]">jpg · png · webp</span>
                        </span>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <label for="card-image" class="admin-label">Unggah Gambar Baru (maks. 4MB)</label>
                            <input
                                id="card-image"
                                type="file"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                                class="admin-input !py-2 text-[12px] @error('image') !border-red-500 @enderror"
                                data-image-input="#card-image-preview"
                                data-image-empty="#card-image-empty"
                            >
                            @error('image')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                        </div>
                        @if (filled($card->image_path))
                            <input type="hidden" name="remove_image" value="0">
                            <label for="card-remove-image" class="flex cursor-pointer items-center gap-2.5 text-[12px] font-bold text-[#8b2b2b]">
                                <input id="card-remove-image" type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="h-4 w-4 rounded border-red-400 accent-red-700">
                                Hapus gambar kartu yang tersimpan saat ini
                            </label>
                            <p class="font-mono-rk text-[10px] text-[#8b746b]">{{ $card->image_path }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom kanan: publikasi --}}
        <div class="space-y-5">
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Publikasi</h2>

                <div class="mt-4 space-y-3">
                    <div>
                        <label for="card-sort-order" class="admin-label">Urutan Tampil (Opsional)</label>
                        <input id="card-sort-order" type="number" name="sort_order" value="{{ old('sort_order', $card->sort_order) }}" min="0" max="9999" step="1" placeholder="Otomatis di akhir" class="admin-input @error('sort_order') !border-red-500 @enderror">
                        <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Kosongkan agar diletakkan otomatis di urutan terakhir. Urutan juga bisa diubah dari daftar kartu.</p>
                        @error('sort_order')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <input type="hidden" name="is_active" value="0">
                    <label for="card-active" class="flex cursor-pointer items-start gap-2.5 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-3 text-[12px] font-bold text-[#2b1b16]">
                        <input id="card-active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $card->is_active)) class="mt-0.5 h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                        <span>
                            Tampilkan kartu di halaman publik
                            <span class="mt-0.5 block text-[10.5px] font-medium text-[#8b746b]">Nonaktifkan untuk menyimpan kartu sebagai draf tanpa menghapus datanya.</span>
                        </span>
                    </label>
                </div>

                <div class="mt-4 flex flex-col gap-2">
                    <button type="submit" class="admin-btn admin-btn--gold w-full">
                        <x-icon name="save" size="15" />
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan & Lanjutkan' }}
                    </button>
                    <a href="{{ route('admin.flyer.index') }}" class="admin-btn admin-btn--ghost w-full">Batal</a>
                </div>
            </div>

            <div class="admin-card p-4 text-[11.5px] leading-relaxed text-[#5b453d] sm:p-5">
                <p class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#a47b1f]">Pratinjau Cepat</p>
                @if (filled($card->badge_text))
                    <span class="kb-badge kb-badge--{{ $currentTone }} mt-2">{{ $card->badge_text }}</span>
                @endif
                <p class="mt-2 text-[13px] font-extrabold text-[#3b0816]">{{ $card->title ?: 'Judul kartu baru' }}</p>
                @if (filled($card->subtitle))
                    <p class="mt-1 text-[11px] text-[#8b746b]">{{ $card->subtitle }}</p>
                @endif
                @if ($isEdit)
                    <p class="mt-3 text-[10.5px] text-[#8b746b]">Halaman publik: <a href="{{ route('kabar.show') }}#sorotan" target="_blank" rel="noopener" class="font-bold text-[#5a0f24] underline">/kabar</a></p>
                @endif
            </div>
        </div>
    </form>

    @if ($isEdit)
        <div class="admin-card mt-5 border-red-200 p-4 sm:p-5">
            <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Hapus Kartu</h2>
            <p class="mt-0.5 text-[11.5px] leading-relaxed text-[#8b746b]">Kartu dan gambarnya akan dihapus permanen dari halaman kabar.</p>
            <form method="POST" action="{{ route('admin.flyer.cards.destroy', $card) }}" data-confirm="Hapus kartu sorotan ini? Tindakan ini tidak dapat dibatalkan." class="mt-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="admin-btn admin-btn--ghost !text-red-700">
                    <x-icon name="trash" size="15" />
                    Hapus Kartu
                </button>
            </form>
        </div>
    @endif
@endsection
