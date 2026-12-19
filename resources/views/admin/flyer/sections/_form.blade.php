@php
    $isEdit = $section->exists;
    $tones = \App\Models\FlyerCard::TONES;
    $currentTone = old('badge_tone', $section->badge_tone);
    $currentTone = array_key_exists((string) $currentTone, $tones) ? (string) $currentTone : 'red';
@endphp

<form
    method="POST"
    action="{{ $isEdit ? route('admin.flyer.sections.update', $section) : route('admin.flyer.sections.store') }}"
    class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="space-y-5">
        {{-- Identitas bagian --}}
        <div class="admin-card p-4 sm:p-5">
            <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Identitas Bagian</h2>
            <p class="mt-0.5 text-[11px] text-[#8b746b]">Judul, label, dan subjudul yang tampil di atas rak produk pada halaman publik.</p>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="section-title" class="admin-label">Judul Bagian</label>
                    <input id="section-title" type="text" name="title" value="{{ old('title', $section->title) }}" required maxlength="120" placeholder="Promo Akhir Tahun" class="admin-input @error('title') !border-red-500 @enderror">
                    @error('title')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="section-nav-label" class="admin-label">Label di Navigasi Lengket (Opsional)</label>
                    <input id="section-nav-label" type="text" name="nav_label" value="{{ old('nav_label', $section->nav_label) }}" maxlength="60" placeholder="Promo Akhir Tahun" class="admin-input @error('nav_label') !border-red-500 @enderror">
                    <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Bila kosong, navigasi memakai judul bagian.</p>
                    @error('nav_label')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="section-anchor" class="admin-label">Slug Tautan / Anchor (Opsional)</label>
                    <input id="section-anchor" type="text" name="anchor" value="{{ old('anchor', $section->anchor) }}" maxlength="64" placeholder="promo-akhir-tahun" class="admin-input font-mono-rk @error('anchor') !border-red-500 @enderror">
                    <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Kosongkan agar dibuat otomatis dari judul. Dipakai untuk tautan <span class="font-mono-rk">#{{ $section->dom_id ?: 'seksi-slug' }}</span>.</p>
                    @error('anchor')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="section-subtitle" class="admin-label">Subjudul (Opsional)</label>
                    <textarea id="section-subtitle" name="subtitle" rows="2" maxlength="255" placeholder="Potongan harga untuk wastra dan busana pilihan hingga akhir edisi." class="admin-input @error('subtitle') !border-red-500 @enderror">{{ old('subtitle', $section->subtitle) }}</textarea>
                    @error('subtitle')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="section-badge-text" class="admin-label">Label Kecil / Badge (Opsional)</label>
                    <input id="section-badge-text" type="text" name="badge_text" value="{{ old('badge_text', $section->badge_text) }}" maxlength="60" placeholder="Penawaran Spesial" class="admin-input @error('badge_text') !border-red-500 @enderror">
                    @error('badge_text')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="section-badge-tone" class="admin-label">Warna Label</label>
                    <select id="section-badge-tone" name="badge_tone" class="admin-input @error('badge_tone') !border-red-500 @enderror">
                        @foreach ($tones as $value => $label)
                            <option value="{{ $value }}" @selected($currentTone === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('badge_tone')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Tombol ajakan --}}
        <div class="admin-card p-4 sm:p-5">
            <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Tombol Ajakan (Opsional)</h2>
            <p class="mt-0.5 text-[11px] text-[#8b746b]">Tampil di kanan judul bagian, mis. "Lihat Semua" atau "Mulai Merancang".</p>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="section-cta-text" class="admin-label">Teks Tombol</label>
                    <input id="section-cta-text" type="text" name="cta_text" value="{{ old('cta_text', $section->cta_text) }}" maxlength="60" placeholder="Lihat Semua" class="admin-input @error('cta_text') !border-red-500 @enderror">
                    @error('cta_text')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="section-cta-url" class="admin-label">Tautan Tombol</label>
                    <input id="section-cta-url" type="text" name="cta_url" value="{{ old('cta_url', $section->cta_url) }}" maxlength="255" placeholder="/?mode=atelier&promo=AKHIRTAHUN" class="admin-input font-mono-rk @error('cta_url') !border-red-500 @enderror">
                    <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Contoh: <span class="font-mono-rk">/?mode=atelier</span>, <span class="font-mono-rk">/?mode=cabinet</span>, atau <span class="font-mono-rk">https://…</span></p>
                    @error('cta_url')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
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
                    <label for="section-sort-order" class="admin-label">Urutan Tampil (Opsional)</label>
                    <input id="section-sort-order" type="number" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" min="0" max="9999" step="1" placeholder="Otomatis di akhir" class="admin-input @error('sort_order') !border-red-500 @enderror">
                    <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">Kosongkan agar diletakkan otomatis di urutan terakhir.</p>
                    @error('sort_order')<p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>@enderror
                </div>

                <input type="hidden" name="is_active" value="0">
                <label for="section-active" class="flex cursor-pointer items-start gap-2.5 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-3 text-[12px] font-bold text-[#2b1b16]">
                    <input id="section-active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $section->is_active)) class="mt-0.5 h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                    <span>
                        Tampilkan bagian di halaman publik
                        <span class="mt-0.5 block text-[10.5px] font-medium text-[#8b746b]">Bagian aktif otomatis masuk navigasi lengket dan daftar kategori.</span>
                    </span>
                </label>
            </div>

            <div class="mt-4 flex flex-col gap-2">
                <button type="submit" class="admin-btn admin-btn--gold w-full">
                    <x-icon name="save" size="15" />
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan & Tambah Item' }}
                </button>
                <a href="{{ route('admin.flyer.index') }}" class="admin-btn admin-btn--ghost w-full">Kembali ke Daftar</a>
            </div>
        </div>

        <div class="admin-card p-4 text-[11.5px] leading-relaxed text-[#5b453d] sm:p-5">
            <p class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#a47b1f]">Keterangan</p>
            <ul class="mt-2 list-disc space-y-1.5 pl-4">
                <li>Bagian aktif muncul berurutan di halaman publik sesuai nilai urutan.</li>
                <li>Item produk dikelola dari halaman sunting bagian ini.</li>
                <li>Tautan langsung ke bagian: <span class="font-mono-rk break-all">/kabar#{{ $section->dom_id ?: 'seksi-slug' }}</span>.</li>
            </ul>
        </div>
    </div>
</form>
