{{-- Modal checkout Lemari Hampers --}}
<div x-data="cabinetCounter">
    <div
        class="cabinet-checkout-layer"
        x-show="$store.rk.ui.cabinetCheckoutOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="cabinet-checkout-title"
    >
        <div class="checkout-backdrop" @click="closeCheckout()"></div>

        <div class="checkout-card checkout-card--cabinet surface-linen-paper relative w-full max-w-[500px] p-5 sm:p-6">
            <button type="button" class="checkout-close" @click="closeCheckout()" aria-label="Tutup modal pemesanan">
                <x-icon name="x" size="18" />
            </button>

            <p class="text-[9.5px] font-extrabold uppercase tracking-[0.22em] text-[#a47b1f]">Lemari Hampers · Langkah Terakhir</p>
            <h2 id="cabinet-checkout-title" class="checkout-card-title mt-1.5">KIRIM KE MANA?</h2>

            <div class="mt-3.5 space-y-3">
                {{-- Metode pengambilan --}}
                <div class="checkout-segment" role="group" aria-label="Metode pengiriman hampers">
                    <button
                        type="button"
                        :class="{ 'is-active': $store.rk.cabinet.delivery_method === 'pickup' }"
                        @click="$store.rk.setCabinetDelivery('pickup')"
                    >
                        Ambil di Butik
                    </button>
                    <button
                        type="button"
                        :class="{ 'is-active': $store.rk.cabinet.delivery_method === 'delivery' }"
                        @click="$store.rk.setCabinetDelivery('delivery')"
                    >
                        Kirim Ekspedisi
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    <div>
                        <label for="cab-co-name" class="checkout-field-label">Nama Lengkap</label>
                        <input
                            id="cab-co-name"
                            type="text"
                            class="rk-input"
                            placeholder="Nama pemesan"
                            autocomplete="name"
                            x-model="$store.rk.checkoutForm.customer_name"
                        >
                    </div>
                    <div>
                        <label for="cab-co-phone" class="checkout-field-label">Nomor WhatsApp</label>
                        <input
                            id="cab-co-phone"
                            type="tel"
                            class="rk-input"
                            placeholder="08xxxxxxxxxx"
                            autocomplete="tel"
                            x-model="$store.rk.checkoutForm.customer_phone"
                        >
                    </div>
                </div>

                {{-- Ekspedisi --}}
                <div class="space-y-2.5" x-show="$store.rk.cabinet.delivery_method === 'delivery'" x-cloak>
                    <div>
                        <label for="cab-co-address" class="checkout-field-label">Alamat Pengiriman</label>
                        <textarea
                            id="cab-co-address"
                            rows="2"
                            class="rk-input"
                            placeholder="Jalan, nomor rumah, kelurahan, kecamatan"
                            autocomplete="street-address"
                            x-model="$store.rk.checkoutForm.shipping_address"
                        ></textarea>
                    </div>
                    <div>
                        <label for="cab-co-city" class="checkout-field-label">Kota / Kabupaten Tujuan</label>
                        <input
                            id="cab-co-city"
                            type="text"
                            class="rk-input"
                            placeholder="Contoh: Palembang"
                            autocomplete="address-level2"
                            :value="$store.rk.cabinet.city"
                            @input="$store.rk.setCabinetCity($event.target.value)"
                        >
                        <p class="mt-1 text-[10px] leading-snug text-[#8b746b]">Ongkir Palembang Rp15.000 · Sumsel lainnya Rp25.000 · Luar Sumsel Rp38.000.</p>
                    </div>
                </div>

                {{-- Ambil di butik --}}
                <div class="pickup-info" x-show="$store.rk.cabinet.delivery_method === 'pickup'">
                    <p class="flex items-start gap-2 font-bold text-[#5a0f24]">
                        <x-icon name="map-pin" size="15" class="mt-0.5" />
                        <span x-text="$store.rk.currentCabinetBundle?.pickup_location || $store.rk.catalog?.settings?.pickup_address || 'Butik Rumah Kain Palembang'"></span>
                    </p>
                    <p class="mt-1 pl-6" x-text="$store.rk.catalog?.settings?.pickup_address || 'Butik Rumah Kain Palembang'"></p>
                    <p class="mt-0.5 pl-6" x-text="$store.rk.catalog?.settings?.pickup_hours || 'Senin–Sabtu, 09.00–20.00 WIB'"></p>
                    <p class="mt-0.5 pl-6">Tanpa biaya ongkos kirim — ambil langsung di butik.</p>
                </div>

                <div>
                    <label for="cab-co-notes" class="checkout-field-label">Catatan (opsional)</label>
                    <textarea
                        id="cab-co-notes"
                        rows="2"
                        class="rk-input"
                        placeholder="Ucapan kartu, permintaan pita, atau jadwal pengambilan"
                        x-model="$store.rk.checkoutForm.notes"
                    ></textarea>
                </div>

                <div class="checkout-error" x-show="$store.rk.order.error" x-text="$store.rk.order.error" role="alert" x-cloak></div>

                {{-- Ringkasan total --}}
                <div class="flex items-center justify-between gap-3 rounded-xl border border-[#5a0f24]/15 bg-white/60 px-3.5 py-2.5">
                    <div>
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-[#8b746b]">Total Estimasi</p>
                        <p class="text-[10.5px] text-[#5b453d]">6 gulungan kain dalam kemasan hampers eksklusif</p>
                    </div>
                    <p class="font-mono-rk text-[19px] font-black tabular-nums-rk text-[#5a0f24]" x-text="$store.rk.quotes.cabinet?.formatted?.grand_total || 'Rp0'"></p>
                </div>

                <button
                    type="button"
                    class="brass-btn brass-btn--gold brass-btn--lg brass-btn--block rk-btn-press"
                    :disabled="$store.rk.order.submitting"
                    @click="$store.rk.submitCabinetOrder()"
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
</div>
