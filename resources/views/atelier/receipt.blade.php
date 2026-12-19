{{-- Nota spesifikasi live Meja Rancang (dipakai di kolom desktop & bottom sheet mobile) --}}
<div class="rk-receipt-col">
    <div class="rk-receipt-wrap">
        <div class="rk-receipt-paper">
            {{-- Kepala nota --}}
            <div class="rk-receipt-header">
                <div class="flex items-center gap-2.5">
                    <x-brand-logo size="sm" />
                    <div class="min-w-0">
                        <p class="rk-receipt-brand-title">RUMAH KAIN</p>
                        <p class="rk-receipt-brand-sub">{{ '@' }}rumahkain_palembang · Atelier Custom</p>
                    </div>
                </div>
                <span class="rk-receipt-quoting" x-show="$store.rk.ui.isQuoting" x-cloak>Menghitung…</span>
            </div>

            {{-- Baris item sesuai konfigurasi --}}
            <div class="rk-receipt-lines" :class="{ 'is-quoting': $store.rk.ui.isQuoting }">
                <template x-if="$store.rk.quotes.atelier?.receipt_lines?.length">
                    <div>
                        <template x-for="line in $store.rk.quotes.atelier.receipt_lines" :key="line.slot_index + '-' + line.item_role + '-' + line.label">
                            <div class="rk-receipt-line">
                                <div class="line-main">
                                    <span class="line-label" x-text="line.label"></span>
                                    <span class="line-detail" x-text="line.detail_text"></span>
                                </div>
                                <span class="line-amount" x-text="line.formatted_line_total"></span>
                            </div>
                        </template>
                    </div>
                </template>
                <template x-if="!$store.rk.quotes.atelier?.receipt_lines?.length">
                    <div class="space-y-2 py-1">
                        <div class="h-3 w-3/4 animate-pulse rounded bg-[#5b453d]/15"></div>
                        <div class="h-3 w-1/2 animate-pulse rounded bg-[#5b453d]/15"></div>
                        <div class="h-3 w-2/3 animate-pulse rounded bg-[#5b453d]/15"></div>
                    </div>
                </template>
            </div>

            {{-- Kode promo --}}
            <div class="rk-receipt-promo">
                <template x-if="$store.rk.quotes.atelier?.promo?.applied">
                    <div class="rk-receipt-promo-applied">
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="ticket" size="13" />
                            <span x-text="'Hemat ' + ($store.rk.quotes.atelier?.formatted?.promo_discount || 'Rp0')"></span>
                        </span>
                        <button type="button" @click="$store.rk.clearPromo()" aria-label="Hapus kode promo" title="Hapus kode promo">
                            <x-icon name="x" size="13" />
                        </button>
                    </div>
                </template>
                <template x-if="!$store.rk.quotes.atelier?.promo?.applied">
                    <form class="rk-receipt-promo-form" @submit.prevent="$store.rk.applyPromo()">
                        <input
                            type="text"
                            x-model="$store.rk.promoInput"
                            placeholder="Kode: AKHIRTAHUN"
                            aria-label="Kode promo"
                            autocomplete="off"
                            autocapitalize="characters"
                            spellcheck="false"
                        >
                        <button type="submit">Pakai</button>
                    </form>
                </template>
                <p
                    class="rk-receipt-promo-message"
                    x-show="!$store.rk.quotes.atelier?.promo?.applied && $store.rk.quotes.atelier?.promo?.message"
                    x-text="$store.rk.quotes.atelier?.promo?.message"
                    x-cloak
                ></p>
            </div>

            {{-- Ringkasan harga --}}
            <div class="rk-receipt-summary">
                <div class="rk-receipt-row">
                    <span>Total Kain</span>
                    <span class="val" x-text="$store.rk.quotes.atelier?.formatted?.total_meters || '0,00 m'"></span>
                </div>
                <div class="rk-receipt-row is-discount">
                    <span>Diskon Paket</span>
                    <span
                        class="val"
                        x-text="(($store.rk.quotes.atelier?.summary?.package_discount || 0) > 0 ? '− ' : '') + ($store.rk.quotes.atelier?.formatted?.package_discount || 'Rp0')"
                    ></span>
                </div>
                <div class="rk-receipt-row is-discount" x-show="($store.rk.quotes.atelier?.summary?.promo_discount || 0) > 0" x-cloak>
                    <span>Diskon Promo</span>
                    <span class="val" x-text="'− ' + ($store.rk.quotes.atelier?.formatted?.promo_discount || 'Rp0')"></span>
                </div>
                <div class="rk-receipt-row">
                    <span>Biaya Kemasan</span>
                    <span class="val" x-text="$store.rk.quotes.atelier?.formatted?.packaging_fee || 'Rp0'"></span>
                </div>
                <div class="rk-receipt-row">
                    <span>Estimasi Ongkir</span>
                    <span class="val" x-text="$store.rk.quotes.atelier?.formatted?.shipping_estimate || 'Rp0'"></span>
                </div>
            </div>

            {{-- Total estimasi --}}
            <div class="rk-receipt-total">
                <span class="total-label">TOTAL ESTIMASI</span>
                <span class="total-value" x-text="$store.rk.quotes.atelier?.formatted?.grand_total || 'Rp0'"></span>
            </div>

            {{-- Kode batang estetis --}}
            <div
                id="{{ $barcodeId ?? 'atelier-barcode-target' }}"
                class="rk-receipt-barcode"
                data-rk-barcode="RKP-AT-000000"
                :data-rk-barcode="$store.rk.quotes.atelier?.barcode_seed || 'RKP-AT-000000'"
                x-html="window.rkRenderBarcode ? window.rkRenderBarcode($store.rk.quotes.atelier?.barcode_seed || 'RKP-AT-000000', { height: 44, width: '100%' }) : ''"
            ></div>
            <p class="rk-receipt-barcode-code" x-text="$store.rk.quotes.atelier?.barcode_seed || 'RKP-AT-000000'"></p>

            {{-- Tombol utama --}}
            <button
                type="button"
                class="rk-receipt-cta brass-btn brass-btn--gold brass-btn--lg brass-btn--block rk-btn-press"
                @click="$store.rk.closeMobileSheet(); window.dispatchEvent(new CustomEvent('rk:atelier-trigger-checkout'));"
            >
                <x-icon name="shopping-bag" size="17" />
                TUTUP BOX &amp; PESAN
            </button>
        </div>
    </div>
</div>
