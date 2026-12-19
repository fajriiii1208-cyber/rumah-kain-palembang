@extends('layouts.admin')

@section('title', 'Pengaturan Toko')
@section('eyebrow', 'Identitas & Kontak')

@section('header-actions')
    <a href="{{ route('admin.dashboard') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="dashboard" size="15" />
        Dasbor
    </a>
@endsection

@section('content')
    @php
        $meta = [
            'store_name' => ['label' => 'Nama Toko', 'help' => 'Tampil di judul halaman, nota digital, dan pita informasi.', 'type' => 'text', 'placeholder' => 'Rumah Kain Palembang'],
            'instagram_handle' => ['label' => 'Akun Instagram', 'help' => 'Sertakan awalan @, contoh @rumahkain_palembang.', 'type' => 'text', 'placeholder' => '@rumahkain_palembang'],
            'whatsapp_number' => ['label' => 'Nomor WhatsApp Toko', 'help' => 'Hanya angka, spasi, tanda hubung, atau awalan +. Contoh: 6281200000000.', 'type' => 'text', 'placeholder' => '6281200000000'],
            'store_city' => ['label' => 'Kota Toko', 'help' => 'Kota asal butik untuk informasi pengiriman.', 'type' => 'text', 'placeholder' => 'Palembang'],
            'pickup_address' => ['label' => 'Alamat Butik (Ambil di Butik)', 'help' => 'Ditampilkan pada opsi Ambil di Butik di modal checkout.', 'type' => 'textarea', 'rows' => 3, 'placeholder' => 'Nama butik, jalan, nomor, kelurahan, kecamatan, kota'],
            'pickup_hours' => ['label' => 'Jam Operasional Butik', 'help' => 'Contoh: Seninâ€“Sabtu, 09.00â€“20.00 WIB.', 'type' => 'textarea', 'rows' => 2, 'placeholder' => 'Seninâ€“Sabtu, 09.00â€“20.00 WIB'],
            'promo_banner_text' => ['label' => 'Teks Pita Promo', 'help' => 'Tampil di pita atas etalase publik. Kosongkan untuk menyembunyikan pita.', 'type' => 'textarea', 'rows' => 2, 'placeholder' => 'Disc akhir tahun Â· Gunakan kode AKHIRTAHUN untuk potongan 10%'],
            'price_disclaimer' => ['label' => 'Catatan Harga', 'help' => 'Catatan singkat mengenai estimasi harga katalog.', 'type' => 'textarea', 'rows' => 2, 'placeholder' => 'Harga katalog adalah estimasi awal dan dapat diperbarui melalui Panel Penjual.'],
        ];

        $groups = [
            'brand' => ['title' => 'Identitas Merek', 'keys' => ['store_name', 'instagram_handle']],
            'contact' => ['title' => 'Kontak & Lokasi Butik', 'keys' => ['whatsapp_number', 'store_city', 'pickup_address', 'pickup_hours']],
            'promo' => ['title' => 'Pita Promo', 'keys' => ['promo_banner_text']],
            'general' => ['title' => 'Catatan Harga', 'keys' => ['price_disclaimer']],
        ];
    @endphp

    <form method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            @foreach ($groups as $groupKey => $group)
                <div class="admin-card p-4 sm:p-5">
                    <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">{{ $group['title'] }}</h2>
                    <div class="mt-4 grid grid-cols-1 gap-4 {{ $groupKey === 'contact' ? 'sm:grid-cols-2' : '' }}">
                        @foreach ($group['keys'] as $key)
                            @php
                                $setting = $settings[$key] ?? null;
                                $config = $meta[$key] ?? ['label' => $setting?->label ?? $key, 'help' => '', 'type' => 'text', 'placeholder' => ''];
                                $value = old($key, $setting?->value ?? '');
                                $wide = in_array($config['type'], ['textarea'], true) || ! in_array($key, ['whatsapp_number', 'store_city'], true);
                            @endphp
                            <div class="{{ $wide ? 'sm:col-span-2' : '' }}">
                                <label for="setting-{{ $key }}" class="admin-label">{{ $config['label'] }}</label>
                                @if ($config['type'] === 'textarea')
                                    <textarea
                                        id="setting-{{ $key }}"
                                        name="{{ $key }}"
                                        rows="{{ $config['rows'] ?? 2 }}"
                                        placeholder="{{ $config['placeholder'] ?? '' }}"
                                        class="admin-input @error($key) !border-red-500 @enderror"
                                    >{{ $value }}</textarea>
                                @else
                                    <input
                                        id="setting-{{ $key }}"
                                        type="{{ $config['type'] }}"
                                        name="{{ $key }}"
                                        value="{{ $value }}"
                                        placeholder="{{ $config['placeholder'] ?? '' }}"
                                        class="admin-input @error($key) !border-red-500 @enderror"
                                    >
                                @endif
                                @if (! empty($config['help']))
                                    <p class="mt-1 text-[10.5px] leading-snug text-[#8b746b]">{{ $config['help'] }}</p>
                                @endif
                                @error($key)
                                    <p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="flex flex-wrap items-center justify-end gap-2">
                <a href="{{ route('admin.settings.index') }}" class="admin-btn admin-btn--ghost">Muat Ulang</a>
                <button type="submit" class="admin-btn admin-btn--gold">
                    <x-icon name="save" size="15" />
                    Simpan Pengaturan
                </button>
            </div>
        </div>

        {{-- Panel pratinjau & catatan --}}
        <div class="space-y-5">
            <div class="admin-card p-4 sm:p-5">
                <h2 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Pratinjau Pita Promo</h2>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Teks pita diambil dari pengaturan <span class="font-mono-rk">promo_banner_text</span> yang tersimpan.</p>
                <div class="mt-3 overflow-hidden rounded-2xl border border-[#5a0f24]/12">
                    <x-promo-ribbon :text="$settings['promo_banner_text']->value ?? ''" />
                </div>
                <div class="mt-4 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-3 text-[11.5px] leading-relaxed text-[#5b453d]">
                    <p class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Alamat Butik Tersimpan</p>
                    <p class="mt-1 font-bold text-[#3b0816]">{{ $settings['pickup_address']->value ?? 'â€”' }}</p>
                    <p class="font-mono-rk text-[10.5px] text-[#8b746b]">{{ $settings['pickup_hours']->value ?? '' }}</p>
                </div>
            </div>

            <div class="admin-card p-4 text-[11.5px] leading-relaxed text-[#5b453d] sm:p-5">
                <p class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#a47b1f]">Keterangan</p>
                <ul class="mt-2 list-disc space-y-1.5 pl-4">
                    <li>Pengaturan ini dipakai bersama oleh etalase publik, nota digital (<span class="font-mono-rk">/nota/{kode}</span>), dan tautan WhatsApp pesanan.</li>
                    <li>Kode promo dikelola terpisah di menu <a href="{{ route('admin.promos.index') }}" class="font-bold text-[#5a0f24] underline">Kode Promo</a>.</li>
                    <li>Nomor WhatsApp toko dipakai sebagai nomor tujuan tautan <span class="font-mono-rk">wa.me</span> saat pelanggan mengonfirmasi pesanan.</li>
                </ul>
            </div>
        </div>
    </form>
@endsection
