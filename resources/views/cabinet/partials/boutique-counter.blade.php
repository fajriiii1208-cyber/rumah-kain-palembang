{{-- Panggung meja butik malam: kotak kado 6 gulungan + kartu ringkasan / checkout / packed --}}
<div
    class="boutique-counter-scene"
    x-data="cabinetCounter"
    x-show="$store.rk.ui.cabinetStage !== 'machine'"
    x-cloak
>
    <div class="boutique-bokeh boutique-bokeh--left" aria-hidden="true"></div>
    <div class="boutique-bokeh boutique-bokeh--right" aria-hidden="true"></div>

    <div class="boutique-counter-grid">
        {{-- Kolom kiri: meja kayu & kotak kado --}}
        <div class="min-w-0">
            <div class="boutique-table" aria-hidden="true"></div>

            <div class="boutique-caption">
                <span class="caption-title">Hampers Box · Rumah Kain Palembang</span>
                <span class="caption-sub" x-text="($store.rk.currentCabinetBundle?.packaging_label || 'Hardbox Eksklusif')"></span>
            </div>

            <div class="cabinet-gift-box">
                <div class="gift-box-grid">
                    <template x-for="idx in 6" :key="idx">
                        <div class="gift-roll-slot">
                            <template x-if="$store.rk.cabinetFabricAt(idx - 1)">
                                <div
                                    class="gift-roll-body"
                                    :style="window.rkPatterns ? window.rkPatterns.fabricBackgroundStyle($store.rk.cabinetFabricAt(idx - 1) || {}) : {}"
                                >
                                    <template x-if="$store.rk.cabinetFabricAt(idx - 1)?.image_url">
                                        <img :src="$store.rk.cabinetFabricAt(idx - 1).image_url" alt="" loading="lazy" x-on:error="$el.style.display = 'none'">
                                    </template>
                                </div>
                            </template>
                            <span class="gift-roll-label" x-text="$store.rk.cabinetFabricAt(idx - 1)?.short_label || $store.rk.cabinetFabricAt(idx - 1)?.name || ('Slot ' + idx)"></span>
                        </div>
                    </template>
                </div>

                {{-- Tutup kotak emas (digerakkan GSAP saat mengemas) --}}
                <div id="cabinet-gift-lid" aria-hidden="true">
                    <span class="cabinet-lid-moon"><x-icon name="moon" size="30" /></span>
                    <x-brand-logo size="lg" />
                    <span class="cabinet-lid-brand">Rumah Kain</span>
                    <span class="cabinet-lid-sub">Hampers Box · Rumah Kain Palembang</span>
                </div>
            </div>
        </div>

        {{-- Kolom kanan: kartu ringkasan / checkout / siap dikemas --}}
        <div class="boutique-card surface-linen-paper">
            {{-- ============ TAHAP COUNTER ============ --}}
            <div x-show="$store.rk.ui.cabinetStage === 'counter'">
                <div class="boutique-card-head">
                    <div>
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-[#a47b1f]">Ringkasan Hampers</p>
                        <h3 class="boutique-card-title">Paket 6 Pilihan</h3>
                    </div>
                    <button type="button" class="boutique-link-btn" @click="backToMachine()">← Ubah Isi Box</button>
                </div>

                {{-- Daftar kain dikelompokkan --}}
                <div class="boutique-recap-list">
                    <template x-for="group in $store.rk.cabinetGroupedItems" :key="group.fabric.slug">
                        <div class="boutique-recap-row">
                            <span
                                class="boutique-recap-swatch"
                                :style="window.rkPatterns ? window.rkPatterns.fabricBackgroundStyle(group.fabric) : {}"
                            >
                                <template x-if="group.fabric.image_url">
                                    <img :src="group.fabric.image_url" alt="" loading="lazy" x-on:error="$el.style.display = 'none'">
                                </template>
                            </span>
                            <span class="boutique-recap-name">
                                <span x-text="group.fabric.name"></span>
                                <small x-text="(group.fabric.short_label || '') + ' · ' + (group.fabric.sku || '')"></small>
                            </span>
                            <span class="boutique-recap-qty" x-text="group.count + '×'"></span>
                        </div>
                    </template>
                </div>

                <p class="mb-2 flex items-center justify-between gap-2 text-[10.5px] font-semibold text-[#5b453d]">
                    <span>Total kain</span>
                    <span class="font-mono-rk font-bold text-[#5a0f24]" x-text="($store.rk.quotes.cabinet?.formatted?.total_meters || '0,00 m') + ' · ' + ($store.rk.cabinetSelectedCount || 0) + '/' + ($store.rk.cabinetSlotsLimit || 6) + ' gulungan'"></span>
                </p>

                {{-- Penghematan paket --}}
                <div
                    class="boutique-savings"
                    x-show="$store.rk.cabinetIsComplete && (($store.rk.quotes.cabinet?.summary?.bundle_savings || 0) > 0)"
                    x-cloak
                >
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="sparkles" size="13" />
                        <span x-text="'Hemat ' + ($store.rk.quotes.cabinet?.formatted?.bundle_savings || 'Rp0') + ' dibanding eceran'"></span>
                    </span>
                    <span class="text-[9px] font-bold uppercase tracking-[0.08em] opacity-80">Paket</span>
                </div>

                {{-- Kode promo --}}
                <div class="rk-receipt-promo">
                    <template x-if="$store.rk.quotes.cabinet?.promo?.applied">
                        <div class="rk-receipt-promo-applied">
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="ticket" size="13" />
                                <span x-text="'Hemat ' + ($store.rk.quotes.cabinet?.formatted?.promo_discount || 'Rp0') + ' · ' + ($store.rk.quotes.cabinet?.promo?.code || '')"></span>
                            </span>
                            <button type="button" @click="$store.rk.clearPromo()" aria-label="Hapus kode promo" title="Hapus kode promo">
                                <x-icon name="x" size="13" />
                            </button>
                        </div>
                    </template>
                    <template x-if="!$store.rk.quotes.cabinet?.promo?.applied">
                        <form class="rk-receipt-promo-form" @submit.prevent="$store.rk.applyPromo()">
                            <input
                                type="text"
                                x-model="$store.rk.promoInput"
                                placeholder="Kode: HAMPERS75"
                                aria-label="Kode promo hampers"
                                autocomplete="off"
                                autocapitalize="characters"
                                spellcheck="false"
                            >
                            <button type="submit">Pakai</button>
                        </form>
                    </template>
                    <p
                        class="rk-receipt-promo-message"
                        x-show="!$store.rk.quotes.cabinet?.promo?.applied && $store.rk.quotes.cabinet?.promo?.message"
                        x-text="$store.rk.quotes.cabinet?.promo?.message"
                        x-cloak
                    ></p>
                </div>

                {{-- Metode pengambilan --}}
                <div class="checkout-segment mt-2.5" role="group" aria-label="Metode pengambilan hampers">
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

                <div class="mt-2" x-show="$store.rk.cabinet.delivery_method === 'delivery'" x-cloak>
                    <label for="cab-counter-city" class="checkout-field-label">Kota / Kabupaten Tujuan</label>
                    <input
                        id="cab-counter-city"
                        type="text"
                        class="rk-input"
                        placeholder="Contoh: Palembang"
                        autocomplete="address-level2"
                        :value="$store.rk.cabinet.city"
                        @input="$store.rk.setCabinetCity($event.target.value)"
                    >
                </div>

                {{-- Ringkasan angka --}}
                <div class="boutique-summary-rows mt-2.5">
                    <div class="row">
                        <span x-text="'Subtotal ' + ($store.rk.cabinetSelectedCount || 0) + ' gulungan'"></span>
                        <span x-text="$store.rk.quotes.cabinet?.formatted?.subtotal || 'Rp0'"></span>
                    </div>
                    <div class="row" x-show="($store.rk.quotes.cabinet?.summary?.promo_discount || 0) > 0" x-cloak>
                        <span x-text="'Promo ' + ($store.rk.quotes.cabinet?.promo?.code || '')"></span>
                        <span x-text="'− ' + ($store.rk.quotes.cabinet?.formatted?.promo_discount || 'Rp0')"></span>
                    </div>
                    <div class="row">
                        <span>Estimasi Ongkir</span>
                        <span x-text="$store.rk.quotes.cabinet?.formatted?.shipping_estimate || 'Rp0'"></span>
                    </div>
                    <div class="row total">
                        <span>TOTAL ESTIMASI</span>
                        <span x-text="$store.rk.quotes.cabinet?.formatted?.grand_total || 'Rp0'"></span>
                    </div>
                </div>

                <p class="mb-2 text-[10px] leading-snug text-[#8b746b]" x-show="!$store.rk.cabinetIsComplete" x-cloak>
                    Masih ada <strong x-text="(($store.rk.cabinetSlotsLimit || 6) - ($store.rk.cabinetSelectedCount || 0))"></strong> slot kosong. Kembali ke mesin lemari untuk menambah gulungan hingga 6/6.
                </p>

                <button
                    type="button"
                    class="brass-btn brass-btn--gold brass-btn--md brass-btn--block rk-btn-press"
                    :disabled="!$store.rk.cabinetIsComplete || $store.rk.ui.cabinetDropActive"
                    @click="packGiftBox()"
                >
                    <x-icon name="gift" size="16" />
                    KEMAS PESANAN SAYA
                </button>
            </div>

            {{-- ============ TAHAP PACKED ============ --}}
            <div x-show="$store.rk.ui.cabinetStage === 'packed'" x-cloak>
                <div class="boutique-card-head">
                    <div>
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-[#1f6b42]">Hampers Siap</p>
                        <h3 class="boutique-card-title">Pesanan Siap Dikemas</h3>
                    </div>
                    <x-icon name="check-circle" size="22" class="mt-1 text-[#1f6b42]" />
                </div>

                <p class="boutique-packed-text">
                    Kotak <strong x-text="$store.rk.currentCabinetBundle?.name || 'Hampers 6 Gulungan'"></strong> sudah tertutup rapi dengan
                    <span x-text="$store.rk.currentCabinetBundle?.packaging_label || 'kemasan eksklusif'"></span>.
                    Lanjutkan checkout untuk melengkapi data pengiriman dan menerima nota digital resmi.
                </p>

                <p class="mb-1.5 text-[9px] font-extrabold uppercase tracking-[0.14em] text-[#8b746b]">Isi Kotak</p>
                <div class="boutique-packed-list">
                    <template x-for="idx in 6" :key="idx">
                        <span class="boutique-packed-chip" x-text="$store.rk.cabinetFabricAt(idx - 1)?.short_label || $store.rk.cabinetFabricAt(idx - 1)?.name || ('Gulungan ' + idx)"></span>
                    </template>
                </div>

                <div class="mb-2.5 rounded-xl border border-[#5a0f24]/15 bg-white/60 px-3 py-2 text-[10.5px] leading-relaxed text-[#5b453d]">
                    <div class="flex items-center justify-between gap-2">
                        <span>Total estimasi</span>
                        <strong class="font-mono-rk text-[15px] text-[#5a0f24]" x-text="$store.rk.quotes.cabinet?.formatted?.grand_total || 'Rp0'"></strong>
                    </div>
                    <div class="flex items-center justify-between gap-2 text-[10px] text-[#8b746b]">
                        <span x-text="$store.rk.cabinet.delivery_method === 'pickup' ? 'Ambil di Butik' : ('Kirim ke ' + ($store.rk.cabinet.city || '—'))"></span>
                        <span x-text="($store.rk.quotes.cabinet?.formatted?.total_meters || '0,00 m') + ' kain'"></span>
                    </div>
                </div>

                <div class="boutique-packed-actions">
                    <button type="button" class="brass-btn brass-btn--gold brass-btn--md brass-btn--block rk-btn-press" @click="openCheckout()">
                        <x-icon name="message" size="16" />
                        Lanjut Checkout / WhatsApp
                    </button>
                    <button type="button" class="brass-btn brass-btn--outline brass-btn--sm brass-btn--block" @click="buildAnotherBox()">
                        <x-icon name="rotate-ccw" size="14" />
                        Rancang Box Lain
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
