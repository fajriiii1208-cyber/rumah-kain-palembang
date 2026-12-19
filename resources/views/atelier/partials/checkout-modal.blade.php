{{-- Modal checkout Meja Rancang (desktop & dipicu setelah urutan penutupan hardbox) --}}
<div
    class="checkout-modal-layer"
    x-show="$store.rk.ui.checkoutOpen"
    x-cloak
    role="dialog"
    aria-modal="true"
    aria-labelledby="atelier-checkout-title"
>
    <div class="checkout-backdrop" @click="window.rkReopenBox && window.rkReopenBox()"></div>

    <div class="checkout-card surface-linen-paper relative w-full max-w-[500px] p-5 sm:p-6">
        <button
            type="button"
            class="checkout-close"
            @click="window.rkReopenBox && window.rkReopenBox()"
            aria-label="Tutup modal pemesanan"
        >
            <x-icon name="x" size="18" />
        </button>

        <p class="text-[9.5px] font-extrabold uppercase tracking-[0.22em] text-[#a47b1f]">Meja Rancang · Langkah Terakhir</p>
        <h2 id="atelier-checkout-title" class="checkout-card-title mt-1.5">KIRIM KE MANA?</h2>

        <div class="mt-3.5 space-y-3">
            {{-- Metode pengambilan / pengiriman --}}
            <div class="checkout-segment" role="group" aria-label="Metode pengiriman">
                <button
                    type="button"
                    :class="{ 'is-active': $store.rk.atelier.delivery_method === 'delivery' }"
                    @click="$store.rk.setAtelierDelivery('delivery')"
                >
                    Kirim Ekspedisi
                </button>
                <button
                    type="button"
                    :class="{ 'is-active': $store.rk.atelier.delivery_method === 'pickup' }"
                    @click="$store.rk.setAtelierDelivery('pickup')"
                >
                    Ambil di Butik
                </button>
            </div>

            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <div>
                    <label for="at-co-name" class="checkout-field-label">Nama Lengkap</label>
                    <input
                        id="at-co-name"
                        type="text"
                        class="rk-input"
                        placeholder="Nama pemesan"
                        autocomplete="name"
                        x-model="$store.rk.checkoutForm.customer_name"
                    >
                </div>
                <div>
                    <label for="at-co-phone" class="checkout-field-label">Nomor WhatsApp</label>
                    <input
                        id="at-co-phone"
                        type="tel"
                        class="rk-input"
                        placeholder="08xxxxxxxxxx"
                        autocomplete="tel"
                        x-model="$store.rk.checkoutForm.customer_phone"
                    >
                </div>
            </div>

            {{-- Ekspedisi --}}
            <div class="space-y-2.5" x-show="$store.rk.atelier.delivery_method === 'delivery'">
                <div>
                    <label for="at-co-address" class="checkout-field-label">Alamat Pengiriman</label>
                    <textarea
                        id="at-co-address"
                        rows="2"
                        class="rk-input"
                        placeholder="Jalan, nomor rumah, kelurahan, kecamatan"
                        autocomplete="street-address"
                        x-model="$store.rk.checkoutForm.shipping_address"
                    ></textarea>
                </div>
                <div>
                    <label for="at-co-city" class="checkout-field-label">Kota / Kabupaten Tujuan</label>
                    <input
                        id="at-co-city"
                        type="text"
                        class="rk-input"
                        placeholder="Contoh: Palembang"
                        autocomplete="address-level2"
                        :value="$store.rk.atelier.city"
                        @input="$store.rk.setAtelierCity($event.target.value)"
                    >
                    <p class="mt-1 text-[10px] leading-snug text-[#8b746b]">Ongkir Palembang Rp15.000 · Sumsel lainnya Rp25.000 · Luar Sumsel Rp38.000.</p>
                </div>
            </div>

            {{-- Ambil di butik --}}
            <div class="pickup-info" x-show="$store.rk.atelier.delivery_method === 'pickup'" x-cloak>
                <p class="flex items-start gap-2 font-bold text-[#5a0f24]">
                    <x-icon name="map-pin" size="15" class="mt-0.5" />
                    <span x-text="$store.rk.catalog?.settings?.pickup_address || 'Butik Rumah Kain Palembang'"></span>
                </p>
                <p class="mt-1 pl-6" x-text="$store.rk.catalog?.settings?.pickup_hours || 'Senin–Sabtu, 09.00–20.00 WIB'"></p>
                <p class="mt-0.5 pl-6">Tanpa biaya ongkos kirim — ambil langsung di butik.</p>
            </div>

            <div>
                <label for="at-co-notes" class="checkout-field-label">Catatan (opsional)</label>
                <textarea
                    id="at-co-notes"
                    rows="2"
                    class="rk-input"
                    placeholder="Permintaan khusus, jadwal fitting, atau referensi ukuran"
                    x-model="$store.rk.checkoutForm.notes"
                ></textarea>
            </div>

            <div class="checkout-error" x-show="$store.rk.order.error" x-text="$store.rk.order.error" role="alert" x-cloak></div>

            {{-- Ringkasan total --}}
            <div class="flex items-center justify-between gap-3 rounded-xl border border-[#5a0f24]/15 bg-white/60 px-3.5 py-2.5">
                <div>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#8b746b]">Total Estimasi</p>
                    <p class="text-[10.5px] text-[#5b453d]">Sudah termasuk kain, jahit, kemasan &amp; ongkir</p>
                </div>
                <p class="font-mono-rk text-[19px] font-black tabular-nums-rk text-[#5a0f24]" x-text="$store.rk.quotes.atelier?.formatted?.grand_total || 'Rp0'"></p>
            </div>

            <button
                type="button"
                class="brass-btn brass-btn--gold brass-btn--lg brass-btn--block rk-btn-press"
                :disabled="$store.rk.order.submitting"
                @click="$store.rk.submitAtelierOrder()"
            >
                <x-icon name="check-circle" size="18" x-show="!$store.rk.order.submitting" />
                <span x-show="!$store.rk.order.submitting">LANJUT &amp; PESAN</span>
                <span x-show="$store.rk.order.submitting" x-cloak>MEMPROSES PESANAN…</span>
            </button>
            <p class="text-center text-[10px] leading-relaxed text-[#8b746b]">
                Nota digital &amp; tautan WhatsApp akan dibuat otomatis setelah pesanan tersimpan.
            </p>
        </div>
    </div>
</div>
