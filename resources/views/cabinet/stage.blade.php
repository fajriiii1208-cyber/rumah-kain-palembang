{{-- Panggung Mode 2: Lemari Pajangan Butik (drum · kontrol · baki 6 slot · LED) --}}
<section class="cabinet-zone" aria-label="Lemari Hampers Wastra">
    {{-- Lapisan mesin lemari --}}
    <div class="cabinet-machine-layer" x-show="$store.rk.ui.cabinetStage === 'machine'">
        <div class="rk-cabinet-body">
            {{-- Paku keling kuningan di 4 sudut --}}
            <span class="cabinet-rivet cabinet-rivet--tl" aria-hidden="true"></span>
            <span class="cabinet-rivet cabinet-rivet--tr" aria-hidden="true"></span>
            <span class="cabinet-rivet cabinet-rivet--bl" aria-hidden="true"></span>
            <span class="cabinet-rivet cabinet-rivet--br" aria-hidden="true"></span>

            {{-- Kepala lemari: merek & pilihan paket --}}
            <div class="cabinet-header">
                <div class="cabinet-brand">
                    <x-brand-logo size="md" />
                    <div class="min-w-0">
                        <p class="cabinet-brand-title">Rumah Kain</p>
                        <p class="cabinet-brand-sub">Hampers Box</p>
                    </div>
                </div>

                <div class="cabinet-bundle-switch" role="group" aria-label="Pilih paket hampers">
                    <template x-for="bundle in ($store.rk.catalog?.cabinet_bundles || [])" :key="bundle.slug">
                        <button
                            type="button"
                            class="cabinet-bundle-btn"
                            :class="{ 'is-active': $store.rk.cabinet.cabinet_bundle_slug === bundle.slug }"
                            :aria-pressed="($store.rk.cabinet.cabinet_bundle_slug === bundle.slug).toString()"
                            @click="$store.rk.setCabinetBundle(bundle.slug)"
                        >
                            <span class="bundle-name" x-text="bundle.name"></span>
                            <span class="bundle-price">
                                <span x-text="bundle.bundle_price_formatted"></span>
                                <template x-if="bundle.compare_at_price_formatted">
                                    <span class="bundle-compare" x-text="bundle.compare_at_price_formatted"></span>
                                </template>
                            </span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Grid internal: jendela drum + panel kontrol / baki + LED --}}
            <div class="cabinet-grid">
                <div id="cabinet-window-slot">
                    @include('cabinet.partials.drum-window')
                </div>

                <div id="cabinet-control-slot">
                    @include('cabinet.partials.control-panel')
                </div>

                <div id="cabinet-tray-slot">
                    @include('cabinet.partials.drop-tray')
                </div>

                <div id="cabinet-counter-slot">
                    @include('cabinet.partials.led-counter')
                </div>
            </div>

            {{-- Kaki lemari --}}
            <div class="cabinet-footer">
                <div class="cabinet-louvers" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <p class="cabinet-footer-text">
                    Butik Rumah Kain Palembang · Pilih bebas 6 kombinasi Songket &amp; Jumputan
                </p>
            </div>

            {{-- Lapisan animasi gulungan terbang (drop-physics.js) --}}
            <div id="cabinet-drop-overlay" aria-hidden="true"></div>
        </div>
    </div>

    {{-- Lapisan meja butik malam (counter & packed) --}}
    @include('cabinet.partials.boutique-counter')
</section>
