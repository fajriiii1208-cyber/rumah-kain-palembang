@extends('layouts.admin')

@section('title', 'Pesanan '.$order->order_code)
@section('eyebrow', 'Detail Pesanan')

@section('header-actions')
    <a href="{{ route('admin.orders.index') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="arrow-left" size="15" />
        Daftar Pesanan
    </a>
@endsection

@section('content')
    @php
        $snapshot = is_array($order->config_snapshot) ? $order->config_snapshot : [];
        $quote = is_array($snapshot['quote'] ?? null) ? $snapshot['quote'] : [];
        $summary = is_array($quote['summary'] ?? null) ? $quote['summary'] : [];
        $input = is_array($snapshot['input'] ?? null) ? $snapshot['input'] : [];
        $promoCode = $order->promo_code_snapshot ?: ($order->promoCode?->code);
        $promoTitle = $quote['promo']['title'] ?? $order->promoCode?->title;
        $isPickup = $order->delivery_method->value === 'pickup';
    @endphp

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
        {{-- Kolom kiri: rincian pesanan --}}
        <div class="space-y-5">
            {{-- Ringkasan kepala --}}
            <div class="admin-card p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#8b746b]">Kode Pesanan</p>
                        <div class="mt-1 flex flex-wrap items-center gap-2">
                            <h2 class="font-mono-rk text-[22px] font-black text-[#5a0f24]">{{ $order->order_code }}</h2>
                            <button
                                type="button"
                                class="admin-btn admin-btn--ghost !min-h-[30px] !px-2.5 !py-1 !text-[10.5px]"
                                data-copy="{{ $order->order_code }}"
                                data-copy-label="Salin"
                            >Salin</button>
                        </div>
                        <p class="mt-1.5 text-[11.5px] text-[#8b746b]">
                            Masuk {{ $order->created_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB
                            · Diperbarui {{ $order->updated_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB
                        </p>
                    </div>
                    <div class="flex flex-col items-start gap-2 sm:items-end">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-extrabold" style="background: color-mix(in srgb, var({{ $order->status->badgeColor() }}) 16%, #ffffff); color: #3b0816;">
                            <span class="h-2 w-2 rounded-full" style="background: var({{ $order->status->badgeColor() }});"></span>
                            {{ $order->status->label() }}
                        </span>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $order->mode->value === 'atelier' ? 'bg-[#5a0f24]/10 text-[#5a0f24]' : 'bg-[#d4af37]/20 text-[#7a5a1c]' }}">
                            {{ $order->mode->label() }}
                        </span>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap gap-2 border-t border-[#5a0f24]/10 pt-4">
                    <a href="{{ route('receipt.show', $order->order_code) }}" target="_blank" rel="noopener" class="admin-btn admin-btn--gold">
                        <x-icon name="receipt" size="15" />
                        Buka Nota Digital
                    </a>
                    @if ($order->whatsapp_url)
                        <a href="{{ $order->whatsapp_url }}" target="_blank" rel="noopener" class="admin-btn admin-btn--ghost">
                            <x-icon name="message" size="15" />
                            Chat WhatsApp Pelanggan
                        </a>
                    @endif
                </div>
            </div>

            {{-- Item pesanan --}}
            <div class="admin-card overflow-hidden">
                <div class="border-b border-[#5a0f24]/10 px-4 py-4 sm:px-5">
                    <h3 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Rincian Item</h3>
                    <p class="text-[11px] text-[#8b746b]">Snapshot histori saat pesanan dibuat — harga tidak berubah mengikuti katalog terkini.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="admin-table w-full min-w-[680px]">
                        <thead>
                            <tr>
                                <th>Slot</th>
                                <th>Item</th>
                                <th>Kain Terkait</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="font-mono-rk text-[11px] text-[#8b746b]">{{ $item->slot_index !== null ? str_pad((string) $item->slot_index, 2, '0', STR_PAD_LEFT) : '—' }}</td>
                                    <td>
                                        <p class="font-bold text-[#2b1b16]">{{ $item->label }}</p>
                                        @if ($item->detail_text)
                                            <p class="mt-0.5 text-[11px] leading-snug text-[#8b746b]">{{ $item->detail_text }}</p>
                                        @endif
                                        <span class="mt-1 inline-flex items-center rounded-full bg-[#5a0f24]/7 px-2 py-0.5 font-mono-rk text-[9px] uppercase tracking-[0.08em] text-[#5a0f24]">{{ $item->item_role }}</span>
                                    </td>
                                    <td>
                                        @if ($item->fabric)
                                            <p class="text-[11.5px] font-semibold text-[#2b1b16]">{{ $item->fabric->name }}</p>
                                            <p class="font-mono-rk text-[10px] text-[#8b746b]">{{ $item->fabric->sku }}</p>
                                        @else
                                            <span class="text-[11px] text-[#8b746b]">—</span>
                                        @endif
                                    </td>
                                    <td class="text-right font-mono-rk text-[12px]">{{ $item->quantity }}×</td>
                                    <td class="whitespace-nowrap text-right font-mono-rk text-[11.5px] text-[#5b453d]">{{ format_idr((int) $item->unit_price) }}</td>
                                    <td class="whitespace-nowrap text-right font-mono-rk text-[12px] font-bold text-[#3b0816]">
                                        {{ $item->line_total > 0 ? format_idr((int) $item->line_total) : 'Termasuk' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Ringkasan harga --}}
                <div class="border-t border-[#5a0f24]/10 bg-white/45 px-4 py-4 sm:px-5">
                    <div class="ml-auto max-w-[360px] space-y-2 text-[12px]">
                        <div class="flex items-center justify-between gap-4 text-[#5b453d]">
                            <span>Total kain</span>
                            <span class="font-mono-rk font-bold text-[#2b1b16]">{{ $quote['formatted']['total_meters'] ?? format_meters((float) $order->total_meters) }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4 text-[#5b453d]">
                            <span>Subtotal</span>
                            <span class="font-mono-rk font-bold text-[#2b1b16]">{{ format_idr((int) $order->subtotal) }}</span>
                        </div>
                        @if ((int) ($summary['package_discount'] ?? 0) > 0)
                            <div class="flex items-center justify-between gap-4 text-[#1f6b42]">
                                <span>Diskon paket</span>
                                <span class="font-mono-rk font-bold">− {{ format_idr((int) $summary['package_discount']) }}</span>
                            </div>
                        @endif
                        @if ((int) ($summary['bundle_savings'] ?? 0) > 0)
                            <div class="flex items-center justify-between gap-4 text-[#1f6b42]">
                                <span>Hemat paket (vs eceran)</span>
                                <span class="font-mono-rk font-bold">− {{ format_idr((int) $summary['bundle_savings']) }}</span>
                            </div>
                        @endif
                        @if ((int) $order->discount_amount > 0)
                            <div class="flex items-center justify-between gap-4 text-[#1f6b42]">
                                <span>Diskon promo {{ $promoCode ? '('.$promoCode.')' : '' }}</span>
                                <span class="font-mono-rk font-bold">− {{ format_idr((int) $order->discount_amount) }}</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between gap-4 text-[#5b453d]">
                            <span>Biaya kemasan</span>
                            <span class="font-mono-rk font-bold text-[#2b1b16]">{{ format_idr((int) $order->packaging_fee) }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4 text-[#5b453d]">
                            <span>Estimasi ongkir</span>
                            <span class="font-mono-rk font-bold text-[#2b1b16]">{{ format_idr((int) $order->shipping_estimate) }}</span>
                        </div>
                        <div class="mt-1 flex items-center justify-between gap-4 border-t border-dashed border-[#5a0f24]/20 pt-2.5">
                            <span class="text-[11px] font-extrabold uppercase tracking-[0.1em] text-[#3b0816]">Total Estimasi</span>
                            <span class="font-mono-rk text-[18px] font-black text-[#5a0f24]">{{ format_idr((int) $order->grand_total) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Snapshot konfigurasi --}}
            <div class="admin-card p-4 sm:p-5">
                <h3 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Snapshot Konfigurasi</h3>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Data mentah yang tersimpan saat pesanan dibuat (dasar penerbitan nota digital).</p>

                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @if ($promoCode)
                        <div class="rounded-xl border border-[#5a0f24]/10 bg-white/60 px-3 py-2 text-[11.5px]">
                            <span class="block text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Promo Terpakai</span>
                            <span class="font-mono-rk font-bold text-[#5a0f24]">{{ $promoCode }}</span>
                            @if ($promoTitle)<span class="text-[#5b453d]"> · {{ $promoTitle }}</span>@endif
                        </div>
                    @endif
                    @if ($order->cabinetBundle)
                        <div class="rounded-xl border border-[#5a0f24]/10 bg-white/60 px-3 py-2 text-[11.5px]">
                            <span class="block text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Paket Hampers</span>
                            <span class="font-bold text-[#3b0816]">{{ $order->cabinetBundle->name }}</span>
                            <span class="font-mono-rk text-[10.5px] text-[#8b746b]"> · {{ $order->cabinetBundle->slug }}</span>
                        </div>
                    @endif
                    @if (! empty($quote['barcode_seed']))
                        <div class="rounded-xl border border-[#5a0f24]/10 bg-white/60 px-3 py-2 text-[11.5px]">
                            <span class="block text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Barcode Seed</span>
                            <span class="font-mono-rk font-bold text-[#3b0816]">{{ $quote['barcode_seed'] }}</span>
                        </div>
                    @endif
                    @if (! empty($summary['retail_sum']))
                        <div class="rounded-xl border border-[#5a0f24]/10 bg-white/60 px-3 py-2 text-[11.5px]">
                            <span class="block text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Nilai Eceran 6 Gulungan</span>
                            <span class="font-mono-rk font-bold text-[#3b0816]">{{ format_idr((int) $summary['retail_sum']) }}</span>
                        </div>
                    @endif
                </div>

                <details class="mt-3 rounded-xl border border-[#5a0f24]/10 bg-white/50 px-3.5 py-3">
                    <summary class="cursor-pointer text-[11.5px] font-extrabold text-[#5a0f24]">Lihat JSON input &amp; ringkasan kutipan</summary>
                    <div class="mt-3 grid grid-cols-1 gap-3 lg:grid-cols-2">
                        <div>
                            <p class="mb-1 text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Input</p>
                            <pre class="max-h-72 overflow-auto rounded-lg bg-[#2a0712] p-3 font-mono-rk text-[10px] leading-relaxed text-[#fbf0cf]">{{ json_encode($input, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                        </div>
                        <div>
                            <p class="mb-1 text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Ringkasan</p>
                            <pre class="max-h-72 overflow-auto rounded-lg bg-[#2a0712] p-3 font-mono-rk text-[10px] leading-relaxed text-[#fbf0cf]">{{ json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                        </div>
                    </div>
                </details>
            </div>
        </div>

        {{-- Kolom kanan: pelanggan & status --}}
        <div class="space-y-5">
            {{-- Ubah status --}}
            <div class="admin-card p-4 sm:p-5">
                <h3 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Perbarui Status</h3>
                <p class="mt-0.5 text-[11px] text-[#8b746b]">Status terbaru langsung tampil di nota digital pelanggan.</p>

                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-3 space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="order-status" class="admin-label">Status Pesanan</label>
                        <select id="order-status" name="status" class="admin-input" required>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected(old('status', $order->status->value) === $status->value)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1 text-[11px] font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="admin-btn admin-btn--gold w-full">
                        <x-icon name="save" size="15" />
                        Simpan Status
                    </button>
                </form>
            </div>

            {{-- Data pelanggan --}}
            <div class="admin-card p-4 sm:p-5">
                <h3 class="text-lg font-black text-[#3b0816]" style="font-family: var(--font-display);">Data Pemesan</h3>
                <dl class="mt-3 space-y-3 text-[12px]">
                    <div>
                        <dt class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Nama</dt>
                        <dd class="mt-0.5 font-bold text-[#2b1b16]">{{ $order->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">WhatsApp</dt>
                        <dd class="mt-0.5 font-mono-rk font-bold text-[#2b1b16]">{{ $order->customer_phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Metode</dt>
                        <dd class="mt-0.5 font-bold text-[#2b1b16]">{{ $order->delivery_method->label() }}</dd>
                    </div>
                    @if (! $isPickup)
                        <div>
                            <dt class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Kota / Kabupaten</dt>
                            <dd class="mt-0.5 font-bold text-[#2b1b16]">{{ $order->city ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Alamat Pengiriman</dt>
                            <dd class="mt-0.5 whitespace-pre-line leading-relaxed text-[#2b1b16]">{{ $order->shipping_address ?: '—' }}</dd>
                        </div>
                    @else
                        <div>
                            <dt class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Pengambilan</dt>
                            <dd class="mt-0.5 leading-relaxed text-[#2b1b16]">Diambil langsung di butik Rumah Kain Palembang.</dd>
                        </div>
                    @endif
                    @if ($order->notes)
                        <div>
                            <dt class="text-[9.5px] font-extrabold uppercase tracking-[0.12em] text-[#8b746b]">Catatan Pelanggan</dt>
                            <dd class="mt-0.5 whitespace-pre-line rounded-xl border border-[#5a0f24]/10 bg-white/60 px-3 py-2 leading-relaxed text-[#2b1b16]">{{ $order->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Info sistem --}}
            <div class="admin-card p-4 text-[11px] leading-relaxed text-[#8b746b] sm:p-5">
                <p class="font-extrabold uppercase tracking-[0.12em] text-[#a47b1f]">Catatan</p>
                <p class="mt-1">Seluruh nominal pada halaman ini dihitung ulang di server saat pesanan dibuat dan disimpan permanen di tabel <code class="font-mono-rk">orders</code> &amp; <code class="font-mono-rk">order_items</code>.</p>
            </div>
        </div>
    </div>
@endsection
