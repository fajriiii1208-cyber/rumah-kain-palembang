@extends('layouts.admin')

@section('title', 'Kode Promo')
@section('eyebrow', 'Promosi Toko')

@section('header-actions')
    <a href="{{ route('admin.dashboard') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="dashboard" size="15" />
        Dasbor
    </a>
@endsection

@section('content')
    @php
        use App\Enums\DiscountType;

        $modeLabels = [
            'all' => 'Semua Mode',
            'atelier' => 'Meja Rancang (Atelier)',
            'cabinet' => 'Lemari Hampers (Cabinet)',
        ];
    @endphp

    <div class="mb-5 rounded-2xl border border-[#d4af37]/40 bg-[#d4af37]/10 px-4 py-3 text-[11.5px] leading-relaxed text-[#5b453d]">
        <p class="font-extrabold text-[#7a5a1c]">Cara kerja promo</p>
        <p class="mt-0.5">Kode promo <strong>tidak dapat diubah</strong> (dipakai pelanggan di kolom promo). Persentase dihitung dari subtotal sebelum promo; batas maksimal potongan dan minimal belanja dihormati saat kutipan &amp; checkout di server.</p>
    </div>

    @if ($errors->hasAny(['title', 'description', 'discount_type', 'discount_value', 'min_subtotal', 'max_discount', 'applies_to_mode', 'usage_limit', 'starts_at', 'ends_at', 'is_active']))
        <div class="mb-5 rounded-2xl border border-red-600/25 bg-red-50 px-4 py-3 text-[12px] text-red-900" role="alert">
            Ada kesalahan pada salah satu formulir promo di bawah. Periksa kembali isian yang ditandai.
        </div>
    @endif

    <div class="grid grid-cols-1 gap-5 2xl:grid-cols-2">
        @foreach ($promos as $promo)
            @php
                $isExpired = $promo->ends_at && $promo->ends_at->isPast();
                $isScheduled = $promo->starts_at && $promo->starts_at->isFuture();
                $formId = 'promo-form-'.$promo->id;
            @endphp

            <form id="{{ $formId }}" method="POST" action="{{ route('admin.promos.update', $promo) }}" class="admin-card flex flex-col">
                @csrf
                @method('PUT')

                {{-- Kepala kartu promo --}}
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#5a0f24]/10 px-4 py-4 sm:px-5">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-lg bg-[#2a0712] px-2.5 py-1 font-mono-rk text-[13px] font-black tracking-[0.08em] text-[#f3df9f]">{{ $promo->code }}</span>
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[9.5px] font-extrabold {{ $promo->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            @if ($isExpired)
                                <span class="inline-flex items-center rounded-full bg-[#5a0f24]/10 px-2.5 py-0.5 text-[9.5px] font-extrabold text-[#5a0f24]">Kedaluwarsa</span>
                            @elseif ($isScheduled)
                                <span class="inline-flex items-center rounded-full bg-[#4a7fb5]/15 px-2.5 py-0.5 text-[9.5px] font-extrabold text-[#2f5b86]">Terjadwal</span>
                            @endif
                        </div>
                        <p class="mt-2 font-mono-rk text-[10.5px] text-[#8b746b]">
                            Terpakai: <strong class="text-[#3b0816]">{{ number_format((int) $promo->used_count, 0, ',', '.') }}×</strong>
                            @if ($promo->usage_limit)
                                / kuota {{ number_format((int) $promo->usage_limit, 0, ',', '.') }}
                            @else
                                · tanpa batas kuota
                            @endif
                        </p>
                    </div>
                    <div class="rounded-2xl bg-[#5a0f24]/6 px-3 py-2 text-right">
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Nilai Potongan</p>
                        <p class="font-mono-rk text-[15px] font-black text-[#5a0f24]">
                            @if ($promo->discount_type === DiscountType::PERCENT)
                                {{ (int) $promo->discount_value }}%
                            @else
                                {{ format_idr((int) $promo->discount_value) }}
                            @endif
                        </p>
                        @if ($promo->max_discount)
                            <p class="font-mono-rk text-[9.5px] text-[#8b746b]">maks. {{ format_idr((int) $promo->max_discount) }}</p>
                        @endif
                    </div>
                </div>

                {{-- Isian promo --}}
                <div class="flex-1 px-4 py-4 sm:px-5">
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="promo-{{ $promo->id }}-title" class="admin-label">Judul Promo</label>
                            <input id="promo-{{ $promo->id }}-title" type="text" name="title" value="{{ old('title', $promo->title) }}" required maxlength="100" class="admin-input">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="promo-{{ $promo->id }}-description" class="admin-label">Deskripsi Singkat</label>
                            <input id="promo-{{ $promo->id }}-description" type="text" name="description" value="{{ old('description', $promo->description) }}" required maxlength="255" class="admin-input">
                        </div>

                        <div>
                            <label for="promo-{{ $promo->id }}-type" class="admin-label">Tipe Diskon</label>
                            <select id="promo-{{ $promo->id }}-type" name="discount_type" class="admin-input" required>
                                @foreach (DiscountType::cases() as $type)
                                    <option value="{{ $type->value }}" @selected(old('discount_type', $promo->discount_type?->value) === $type->value)>{{ $type->label() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="promo-{{ $promo->id }}-value" class="admin-label">Nilai Diskon (angka)</label>
                            <input id="promo-{{ $promo->id }}-value" type="number" name="discount_value" value="{{ old('discount_value', (int) $promo->discount_value) }}" required min="0" step="1" inputmode="numeric" class="admin-input">
                            <p class="mt-1 text-[10px] text-[#8b746b]">Persen: 10 berarti 10%. Tetap: tulis dalam Rupiah, contoh 50000.</p>
                        </div>

                        <div>
                            <label for="promo-{{ $promo->id }}-min" class="admin-label">Minimal Belanja (Rp)</label>
                            <input id="promo-{{ $promo->id }}-min" type="number" name="min_subtotal" value="{{ old('min_subtotal', (int) $promo->min_subtotal) }}" required min="0" step="1000" inputmode="numeric" class="admin-input">
                        </div>

                        <div>
                            <label for="promo-{{ $promo->id }}-max" class="admin-label">Maks. Potongan (Rp, opsional)</label>
                            <input id="promo-{{ $promo->id }}-max" type="number" name="max_discount" value="{{ old('max_discount', $promo->max_discount) }}" min="0" step="1000" placeholder="Kosongkan = tanpa batas" class="admin-input">
                        </div>

                        <div>
                            <label for="promo-{{ $promo->id }}-mode" class="admin-label">Berlaku Untuk Mode</label>
                            <select id="promo-{{ $promo->id }}-mode" name="applies_to_mode" class="admin-input" required>
                                @foreach ($modeLabels as $value => $label)
                                    <option value="{{ $value }}" @selected(old('applies_to_mode', $promo->applies_to_mode) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="promo-{{ $promo->id }}-limit" class="admin-label">Batas Kuota Pemakaian (opsional)</label>
                            <input id="promo-{{ $promo->id }}-limit" type="number" name="usage_limit" value="{{ old('usage_limit', $promo->usage_limit) }}" min="1" step="1" placeholder="Kosongkan = tanpa batas" class="admin-input">
                        </div>

                        <div>
                            <label for="promo-{{ $promo->id }}-start" class="admin-label">Mulai Berlaku</label>
                            <input id="promo-{{ $promo->id }}-start" type="date" name="starts_at" value="{{ old('starts_at', $promo->starts_at?->timezone('Asia/Jakarta')->format('Y-m-d')) }}" class="admin-input">
                        </div>

                        <div>
                            <label for="promo-{{ $promo->id }}-end" class="admin-label">Berakhir</label>
                            <input id="promo-{{ $promo->id }}-end" type="date" name="ends_at" value="{{ old('ends_at', $promo->ends_at?->timezone('Asia/Jakarta')->format('Y-m-d')) }}" class="admin-input">
                        </div>
                    </div>

                    <input type="hidden" name="is_active" value="0">
                    <label for="promo-{{ $promo->id }}-active" class="mt-3.5 flex cursor-pointer items-center gap-2.5 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-2.5 text-[12px] font-bold text-[#2b1b16]">
                        <input id="promo-{{ $promo->id }}-active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $promo->is_active)) class="h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                        Aktifkan kode promo ini di etalase publik
                    </label>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-[#5a0f24]/10 bg-white/40 px-4 py-3.5 sm:px-5">
                    <button type="submit" class="admin-btn admin-btn--gold">
                        <x-icon name="save" size="15" />
                        Simpan {{ $promo->code }}
                    </button>
                </div>
            </form>
        @endforeach
    </div>
@endsection
