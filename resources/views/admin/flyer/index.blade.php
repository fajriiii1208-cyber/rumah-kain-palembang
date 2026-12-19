@extends('layouts.admin')

@section('title', 'Kabar & Brosur')
@section('eyebrow', 'Halaman Publik /kabar')

@section('header-actions')
    <a href="{{ route('kabar.show') }}" target="_blank" rel="noopener" class="admin-btn admin-btn--ghost">
        <x-icon name="external-link" size="15" />
        Lihat Halaman Publik
    </a>
@endsection

@section('content')
    @php
        $tones = \App\Models\FlyerCard::TONES;
        $sizes = \App\Models\FlyerCard::SIZES;
    @endphp

    {{-- Header halaman --}}
    <form method="POST" action="{{ route('admin.flyer.header.update') }}" enctype="multipart/form-data" class="admin-card p-4 sm:p-5">
        @csrf
        @method('PUT')

        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Header Halaman Kabar</h2>
                <p class="mt-0.5 max-w-2xl text-[11px] leading-relaxed text-[#8b746b]">
                    Bagian paling atas halaman publik <span class="font-mono-rk">/kabar</span>: label kecil, judul utama, edisi, subjudul, tombol utama, dan info layanan.
                </p>
            </div>
            <button type="submit" class="admin-btn admin-btn--gold">
                <x-icon name="save" size="15" />
                Simpan Header
            </button>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_250px]">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="flyer-kicker" class="admin-label">Label Kecil (Kicker)</label>
                    <input id="flyer-kicker" type="text" name="kicker" value="{{ old('kicker', $header['flyer_kicker']) }}" maxlength="60" placeholder="Kabar Mingguan" class="admin-input @error('kicker') !border-red-500 @enderror">
                    @error('kicker')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="flyer-date-range" class="admin-label">Rentang Tanggal / Edisi</label>
                    <input id="flyer-date-range" type="text" name="date_range" value="{{ old('date_range', $header['flyer_date_range']) }}" maxlength="80" placeholder="18 – 24 Desember 2026" class="admin-input @error('date_range') !border-red-500 @enderror">
                    @error('date_range')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="flyer-title" class="admin-label">Judul Utama</label>
                    <input id="flyer-title" type="text" name="title" value="{{ old('title', $header['flyer_title']) }}" required maxlength="120" placeholder="Temukan Pilihan Minggu Ini" class="admin-input @error('title') !border-red-500 @enderror">
                    @error('title')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="flyer-subtitle" class="admin-label">Subjudul</label>
                    <textarea id="flyer-subtitle" name="subtitle" rows="2" maxlength="255" placeholder="Racikan wastra, busana, dan paket hadiah pilihan dari Rumah Kain Palembang." class="admin-input @error('subtitle') !border-red-500 @enderror">{{ old('subtitle', $header['flyer_subtitle']) }}</textarea>
                    @error('subtitle')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="flyer-cta-text" class="admin-label">Teks Tombol Utama</label>
                    <input id="flyer-cta-text" type="text" name="cta_text" value="{{ old('cta_text', $header['flyer_cta_text']) }}" maxlength="60" placeholder="Mulai Merancang" class="admin-input @error('cta_text') !border-red-500 @enderror">
                    <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Kosongkan untuk menyembunyikan tombol.</p>
                    @error('cta_text')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="flyer-cta-url" class="admin-label">Tautan Tombol Utama</label>
                    <input id="flyer-cta-url" type="text" name="cta_url" value="{{ old('cta_url', $header['flyer_cta_url']) }}" maxlength="255" placeholder="/?mode=atelier" class="admin-input font-mono-rk @error('cta_url') !border-red-500 @enderror">
                    <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Contoh: <span class="font-mono-rk">/?mode=atelier</span>, <span class="font-mono-rk">#seksi-promo-akhir-tahun</span>, atau <span class="font-mono-rk">https://…</span></p>
                    @error('cta_url')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="flyer-info-title" class="admin-label">Judul Info Layanan (Accordion)</label>
                    <input id="flyer-info-title" type="text" name="info_title" value="{{ old('info_title', $header['flyer_info_title']) }}" maxlength="100" placeholder="Layanan &amp; Pengiriman" class="admin-input @error('info_title') !border-red-500 @enderror">
                    @error('info_title')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="flyer-info-text" class="admin-label">Isi Info Layanan</label>
                    <textarea id="flyer-info-text" name="info_text" rows="3" maxlength="1000" placeholder="Informasi pengiriman, ambil di butik, atau layanan lain." class="admin-input @error('info_text') !border-red-500 @enderror">{{ old('info_text', $header['flyer_info_text']) }}</textarea>
                    <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Tampil saat pembeli membuka baris info di halaman publik. Kosongkan keduanya untuk menyembunyikan baris ini.</p>
                    @error('info_text')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Gambar header --}}
            <div class="space-y-3 rounded-2xl border border-[#5a0f24]/10 bg-white/55 p-3.5">
                <p class="admin-label !mb-0">Gambar Header (Opsional)</p>
                <div class="relative flex h-[120px] w-full items-center justify-center overflow-hidden rounded-xl border border-dashed border-[#5a0f24]/25 bg-[#f6efe6]">
                    <img
                        id="kb-hero-preview"
                        src="{{ $header['hero_image_url'] }}"
                        alt="Pratinjau gambar header"
                        class="h-full w-full object-cover"
                        @if (! $header['hero_image_url']) hidden @endif
                    >
                    <span id="kb-hero-empty" class="px-3 text-center text-[10.5px] font-semibold leading-snug text-[#8b746b]" @if ($header['hero_image_url']) hidden @endif>
                        Belum ada gambar — header memakai latar merah bawaan
                    </span>
                </div>
                <input
                    id="kb-hero-image"
                    type="file"
                    name="hero_image"
                    accept="image/jpeg,image/png,image/webp"
                    class="admin-input !py-2 text-[12px] @error('hero_image') !border-red-500 @enderror"
                    data-image-input="#kb-hero-preview"
                    data-image-empty="#kb-hero-empty"
                >
                @error('hero_image')<p class="text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                <p class="text-[10.5px] leading-snug text-[#8b746b]">Format jpg, png, atau webp, maks. 4MB. Gambar ditimpa lapisan merah transparan agar teks tetap terbaca.</p>
                @if (filled($header['flyer_hero_image_path']))
                    <input type="hidden" name="remove_hero_image" value="0">
                    <label for="kb-remove-hero" class="flex cursor-pointer items-center gap-2 text-[11.5px] font-bold text-[#8b2b2b]">
                        <input id="kb-remove-hero" type="checkbox" name="remove_hero_image" value="1" @checked(old('remove_hero_image')) class="h-4 w-4 rounded border-red-400 accent-red-700">
                        Hapus gambar header
                    </label>
                @endif
            </div>
        </div>
    </form>

    {{-- Kartu sorotan --}}
    <div class="admin-card mt-5 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#5a0f24]/10 px-4 py-4 sm:px-5">
            <div>
                <h2 class="flex items-center gap-2 text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">
                    Kartu Sorotan
                    <span class="rounded-full bg-[#5a0f24]/8 px-2 py-0.5 text-[11px] font-extrabold text-[#5a0f24]">{{ $cards->count() }}</span>
                </h2>
                <p class="mt-0.5 max-w-2xl text-[11px] leading-relaxed text-[#8b746b]">
                    Kartu besar tampil 3 kolom di baris atas, kartu kecil tampil 4 kolom di baris bawahnya. Semua gambar boleh kosong — halaman memakai bidang placeholder berwarna yang rapi.
                </p>
            </div>
            <a href="{{ route('admin.flyer.cards.create') }}" class="admin-btn admin-btn--dark">
                <x-icon name="plus" size="15" />
                Tambah Kartu
            </a>
        </div>

        @if ($cards->isEmpty())
            <p class="px-5 py-8 text-center text-[12px] text-[#8b746b]">Belum ada kartu sorotan. Tambahkan kartu pertama untuk mengisi halaman kabar.</p>
        @else
            <div class="overflow-x-auto">
                <table class="admin-table w-full min-w-[760px]">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Pratinjau</th>
                            <th>Kartu</th>
                            <th>Ukuran</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cards as $card)
                            @php $tone = array_key_exists($card->badge_tone, $tones) ? $card->badge_tone : 'red'; @endphp
                            <tr>
                                <td>
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-mono-rk w-6 text-[10px] text-[#8b746b]">{{ $card->sort_order }}</span>
                                        <form method="POST" action="{{ route('admin.flyer.cards.move', $card) }}">
                                            @csrf
                                            <input type="hidden" name="direction" value="up">
                                            <button type="submit" class="admin-mini-btn !px-2" @disabled($loop->first) aria-label="Naikkan urutan {{ $card->title }}" title="Naikkan">
                                                <x-icon name="arrow-up" size="13" />
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.flyer.cards.move', $card) }}">
                                            @csrf
                                            <input type="hidden" name="direction" value="down">
                                            <button type="submit" class="admin-mini-btn !px-2" @disabled($loop->last) aria-label="Turunkan urutan {{ $card->title }}" title="Turunkan">
                                                <x-icon name="arrow-down" size="13" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex h-12 w-16 items-center justify-center overflow-hidden rounded-lg border border-[#5a0f24]/12 bg-[#f6efe6]">
                                        @if ($card->image_url)
                                            <img src="{{ $card->image_url }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <span class="flex flex-col items-center gap-0.5 text-[#8b746b]">
                                                <x-icon name="image" size="14" />
                                                <span class="text-[9px] font-bold">Kosong</span>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if (filled($card->badge_text))
                                        <span class="kb-badge kb-badge--{{ $tone }} !px-1.5 !py-0.5 !text-[9px]">{{ $card->badge_text }}</span>
                                    @endif
                                    <p class="mt-1 font-extrabold text-[#3b0816]">{{ $card->title }}</p>
                                    @if (filled($card->subtitle))
                                        <p class="mt-0.5 max-w-[360px] text-[11px] leading-snug text-[#8b746b]">{{ $card->subtitle }}</p>
                                    @endif
                                    @if (filled($card->link_url))
                                        <p class="font-mono-rk mt-1 text-[10px] text-[#8b746b]">{{ $card->link_url }}</p>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-[11.5px] font-bold text-[#3b0816]">{{ $sizes[$card->size] ?? $card->size }}</span>
                                </td>
                                <td>
                                    @if ($card->is_active)
                                        <span class="inline-flex items-center rounded-full bg-emerald-600/10 px-2 py-0.5 text-[10px] font-extrabold text-emerald-800">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-[#5a0f24]/8 px-2 py-0.5 text-[10px] font-extrabold text-[#8b746b]">Draf</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.flyer.cards.edit', $card) }}" class="admin-mini-btn">Edit</a>
                                        <form method="POST" action="{{ route('admin.flyer.cards.destroy', $card) }}" data-confirm="Hapus kartu sorotan ini? Tindakan ini tidak dapat dibatalkan.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="admin-mini-btn admin-mini-btn--danger" aria-label="Hapus kartu {{ $card->title }}" title="Hapus">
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

    {{-- Bagian rak belanja --}}
    <div class="admin-card mt-5 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#5a0f24]/10 px-4 py-4 sm:px-5">
            <div>
                <h2 class="flex items-center gap-2 text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">
                    Bagian Rak Belanja
                    <span class="rounded-full bg-[#5a0f24]/8 px-2 py-0.5 text-[11px] font-extrabold text-[#5a0f24]">{{ $sections->count() }}</span>
                </h2>
                <p class="mt-0.5 max-w-2xl text-[11px] leading-relaxed text-[#8b746b]">
                    Setiap bagian aktif muncul di navigasi lengket dan daftar kategori halaman publik. Buka bagian untuk mengelola item produk di dalamnya.
                </p>
            </div>
            <a href="{{ route('admin.flyer.sections.create') }}" class="admin-btn admin-btn--dark">
                <x-icon name="plus" size="15" />
                Tambah Bagian
            </a>
        </div>

        @if ($sections->isEmpty())
            <p class="px-5 py-8 text-center text-[12px] text-[#8b746b]">Belum ada bagian rak belanja. Tambahkan bagian pertama untuk mulai mengisi produk.</p>
        @else
            <div class="overflow-x-auto">
                <table class="admin-table w-full min-w-[760px]">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Bagian</th>
                            <th>Item</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sections as $section)
                            @php $tone = array_key_exists($section->badge_tone, $tones) ? $section->badge_tone : 'red'; @endphp
                            <tr>
                                <td>
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-mono-rk w-6 text-[10px] text-[#8b746b]">{{ $section->sort_order }}</span>
                                        <form method="POST" action="{{ route('admin.flyer.sections.move', $section) }}">
                                            @csrf
                                            <input type="hidden" name="direction" value="up">
                                            <button type="submit" class="admin-mini-btn !px-2" @disabled($loop->first) aria-label="Naikkan urutan {{ $section->title }}" title="Naikkan">
                                                <x-icon name="arrow-up" size="13" />
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.flyer.sections.move', $section) }}">
                                            @csrf
                                            <input type="hidden" name="direction" value="down">
                                            <button type="submit" class="admin-mini-btn !px-2" @disabled($loop->last) aria-label="Turunkan urutan {{ $section->title }}" title="Turunkan">
                                                <x-icon name="arrow-down" size="13" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td>
                                    @if (filled($section->badge_text))
                                        <span class="kb-badge kb-badge--{{ $tone }} !px-1.5 !py-0.5 !text-[9px]">{{ $section->badge_text }}</span>
                                    @endif
                                    <p class="mt-1 font-extrabold text-[#3b0816]">{{ $section->title }}</p>
                                    @if (filled($section->subtitle))
                                        <p class="mt-0.5 max-w-[420px] text-[11px] leading-snug text-[#8b746b]">{{ $section->subtitle }}</p>
                                    @endif
                                    <p class="font-mono-rk mt-1 text-[10px] text-[#8b746b]">#{{ $section->dom_id }} · {{ $section->nav_label ?: $section->title }}</p>
                                </td>
                                <td>
                                    <span class="font-extrabold text-[#3b0816]">{{ $section->active_items_count }}</span>
                                    <span class="text-[11px] text-[#8b746b]">aktif / {{ $section->items_count }} total</span>
                                </td>
                                <td>
                                    @if ($section->is_active)
                                        <span class="inline-flex items-center rounded-full bg-emerald-600/10 px-2 py-0.5 text-[10px] font-extrabold text-emerald-800">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-[#5a0f24]/8 px-2 py-0.5 text-[10px] font-extrabold text-[#8b746b]">Draf</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.flyer.sections.edit', $section) }}" class="admin-mini-btn">
                                            <x-icon name="sliders" size="13" />
                                            Kelola
                                        </a>
                                        <form method="POST" action="{{ route('admin.flyer.sections.destroy', $section) }}" data-confirm="Hapus bagian ini beserta seluruh item dan gambarnya?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="admin-mini-btn admin-mini-btn--danger" aria-label="Hapus bagian {{ $section->title }}" title="Hapus">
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

    <div class="mt-5 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-4 py-3.5 text-[11.5px] leading-relaxed text-[#5b453d] sm:px-5">
        <p class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#a47b1f]">Cara Kerja Singkat</p>
        <ul class="mt-2 list-disc space-y-1.5 pl-4">
            <li>Semua gambar dibiarkan kosong secara bawaan; pembeli tetap melihat kartu dan item lengkap dengan bidang placeholder berwarna.</li>
            <li>Unggah gambar kapan saja (jpg, jpeg, png, webp, maks. 4MB) lewat halaman edit kartu, bagian, atau item.</li>
            <li>Item dengan label filter yang sama (mis. <span class="font-mono-rk">Wanita</span> atau <span class="font-mono-rk">Pria</span>) otomatis mendapat tab filter di halaman publik.</li>
            <li>Halaman publik dapat dibuka di <a href="{{ route('kabar.show') }}" target="_blank" rel="noopener" class="font-bold text-[#5a0f24] underline">{{ route('kabar.show') }}</a> dan tertaut dari ikon kabar di etalase serta Panel Pembeli.</li>
        </ul>
    </div>
@endsection
