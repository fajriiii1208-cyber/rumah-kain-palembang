@php
    $selectSlot = "\$store.rk.setAtelierStep(%d); window.rkAudio && window.rkAudio.play && window.rkAudio.play('tick');";
@endphp

<div class="atelier-tray-perspective">
    <div id="atelier-tray-stage" class="atelier-tray-stage">
        {{-- Strip judul baki --}}
        <div class="tray-header-strip">
            <span>Meja Rancang · Rumah Kain Palembang</span>
            <span class="tray-ready">
                <span class="tray-ready-dot" :class="{ 'is-complete': Boolean($store.rk.quotes.atelier?.receipt_lines?.length) }"></span>
                <span x-text="($store.rk.quotes.atelier?.receipt_lines?.length || 0) + '/6 Komponen Siap'">6/6 Komponen Siap</span>
            </span>
        </div>

        <div class="heritage-tray-body surface-walnut-wood">
            {{-- Ornamen sudut kuningan --}}
            <span class="tray-corner tray-corner--tl" aria-hidden="true"></span>
            <span class="tray-corner tray-corner--tr" aria-hidden="true"></span>
            <span class="tray-corner tray-corner--bl" aria-hidden="true"></span>
            <span class="tray-corner tray-corner--br" aria-hidden="true"></span>

            <div class="tray-grid">
                {{-- ================= SLOT 0 · MODEL BUSANA ================= --}}
                <div
                    role="button"
                    tabindex="0"
                    class="tray-compartment tray-slot--0"
                    data-slot-index="0"
                    data-tray-slot="garment"
                    :class="{ 'is-active': $store.rk.ui.activeAtelierStep === 0 }"
                    @click="{{ sprintf($selectSlot, 0) }}"
                    @keydown.enter.prevent="{{ sprintf($selectSlot, 0) }}"
                    @keydown.space.prevent="{{ sprintf($selectSlot, 0) }}"
                    aria-label="Kompartemen 1: model busana"
                >
                    <span class="tray-slot-tag">
                        <span><span class="tag-num">01</span> · Busana</span>
                        <span x-show="$store.rk.ui.activeAtelierStep === 0" class="text-[#e7c86e]">●</span>
                    </span>
                    <div class="tray-slot-body">
                        <template x-if="!$store.rk.selectedGarment?.image_url">
                            <div class="garment-canvas">
                                @include('atelier.partials.garment-svg')
                            </div>
                        </template>
                        <template x-if="$store.rk.selectedGarment?.image_url">
                            <div class="garment-canvas">
                                <img
                                    class="garment-photo"
                                    :src="$store.rk.selectedGarment.image_url"
                                    :alt="$store.rk.selectedGarment.name"
                                    loading="lazy"
                                    x-on:error="$el.style.display = 'none'"
                                >
                            </div>
                        </template>
                        <div class="garment-slot-pills">
                            <span class="garment-chip" x-text="$store.rk.selectedGarment?.short_label || 'Busana'"></span>
                            <span class="garment-chip" x-text="$store.rk.selectedBaseColor?.short_label || 'Warna'"></span>
                        </div>
                    </div>
                    <span class="tray-slot-foot">
                        <span class="slot-name" x-text="$store.rk.selectedGarment?.short_label || 'Model Busana'"></span>
                        <span class="slot-price" x-text="$store.rk.selectedGarment?.base_price_formatted || '—'"></span>
                    </span>
                </div>

                {{-- ================= SLOT 1 · KAIN WASTRA ================= --}}
                <div
                    role="button"
                    tabindex="0"
                    class="tray-compartment tray-slot--1"
                    data-slot-index="1"
                    data-tray-slot="fabric"
                    :class="{ 'is-active': $store.rk.ui.activeAtelierStep === 1 }"
                    @click="{{ sprintf($selectSlot, 1) }}"
                    @keydown.enter.prevent="{{ sprintf($selectSlot, 1) }}"
                    @keydown.space.prevent="{{ sprintf($selectSlot, 1) }}"
                    aria-label="Kompartemen 2: kain wastra"
                >
                    <span class="tray-slot-tag">
                        <span><span class="tag-num">02</span> · Kain</span>
                        <span x-show="$store.rk.ui.activeAtelierStep === 1" class="text-[#e7c86e]">●</span>
                    </span>
                    <div class="tray-slot-body">
                        <div class="fabric-stack" :style="window.rkPatterns ? window.rkPatterns.fabricBackgroundStyle($store.rk.selectedFabric || {}) : {}">
                            <div class="fabric-fold fabric-fold--1" :style="window.rkPatterns ? window.rkPatterns.fabricBackgroundStyle($store.rk.selectedFabric || {}) : {}">
                                <template x-if="$store.rk.selectedFabric?.image_url">
                                    <img :src="$store.rk.selectedFabric.image_url" alt="" loading="lazy" x-on:error="$el.style.display = 'none'">
                                </template>
                            </div>
                            <div class="fabric-fold fabric-fold--2" :style="window.rkPatterns ? window.rkPatterns.fabricBackgroundStyle($store.rk.selectedFabric || {}) : {}"></div>
                            <div class="fabric-fold fabric-fold--3" :style="window.rkPatterns ? window.rkPatterns.fabricBackgroundStyle($store.rk.selectedFabric || {}) : {}"></div>
                        </div>
                        <span class="fabric-sku" x-text="$store.rk.selectedFabric?.sku || 'RKP-KW-000'"></span>
                    </div>
                    <span class="tray-slot-foot">
                        <span class="slot-name" x-text="$store.rk.selectedFabric?.short_label || 'Kain Wastra'"></span>
                        <span class="slot-price" x-text="$store.rk.selectedFabric?.price_per_piece_formatted || '—'"></span>
                    </span>
                </div>

                {{-- ================= SLOT 2 · WARNA PENDAMPING ================= --}}
                <div
                    role="button"
                    tabindex="0"
                    class="tray-compartment tray-slot--2"
                    data-slot-index="2"
                    data-tray-slot="color"
                    :class="{ 'is-active': $store.rk.ui.activeAtelierStep === 2 }"
                    @click="{{ sprintf($selectSlot, 2) }}"
                    @keydown.enter.prevent="{{ sprintf($selectSlot, 2) }}"
                    @keydown.space.prevent="{{ sprintf($selectSlot, 2) }}"
                    aria-label="Kompartemen 3: warna pendamping"
                >
                    <span class="tray-slot-tag">
                        <span><span class="tag-num">03</span> · Warna</span>
                        <span x-show="$store.rk.ui.activeAtelierStep === 2" class="text-[#e7c86e]">●</span>
                    </span>
                    <div class="tray-slot-body">
                        <div
                            class="drapery"
                            :style="{ backgroundColor: $store.rk.selectedBaseColor?.hex_code || '#5A0F24', backgroundImage: 'linear-gradient(150deg, ' + ($store.rk.selectedBaseColor?.hex_code || '#5A0F24') + ' 0%, ' + ($store.rk.selectedBaseColor?.shadow_hex || '#29040E') + ' 100%)' }"
                        ></div>
                        <span class="color-hex" x-text="$store.rk.selectedBaseColor?.hex_code || '#5A0F24'"></span>
                    </div>
                    <span class="tray-slot-foot">
                        <span class="slot-name" x-text="$store.rk.selectedBaseColor?.short_label || 'Warna'"></span>
                        <span
                            class="slot-price"
                            x-text="($store.rk.selectedBaseColor?.price_delta || 0) > 0 ? '+' + $store.rk.selectedBaseColor.price_delta_formatted : 'Termasuk'"
                        ></span>
                    </span>
                </div>

                {{-- ================= SLOT 3 · PENEMPATAN MOTIF ================= --}}
                <div
                    role="button"
                    tabindex="0"
                    class="tray-compartment tray-slot--3"
                    data-slot-index="3"
                    data-tray-slot="panel"
                    :class="{ 'is-active': $store.rk.ui.activeAtelierStep === 3 }"
                    @click="{{ sprintf($selectSlot, 3) }}"
                    @keydown.enter.prevent="{{ sprintf($selectSlot, 3) }}"
                    @keydown.space.prevent="{{ sprintf($selectSlot, 3) }}"
                    aria-label="Kompartemen 4: penempatan motif"
                >
                    <span class="tray-slot-tag">
                        <span><span class="tag-num">04</span> · Panel</span>
                        <span x-show="$store.rk.ui.activeAtelierStep === 3" class="text-[#e7c86e]">●</span>
                    </span>
                    <div class="tray-slot-body">
                        <div class="panel-blueprint">
                            <svg viewBox="0 0 120 100" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M38 14 L50 9 L60 19 L70 9 L82 14 L100 24 L93 46 L85 42 L87 90 L33 90 L35 42 L27 46 L20 24 Z" stroke="#e7c86e" stroke-width="2" fill="rgba(90,15,36,0.55)" stroke-linejoin="round" />
                                <path d="M60 19 V90 M35 56 H85" stroke="#e7c86e" stroke-width="1" stroke-dasharray="3 3" opacity="0.55" />
                                <g fill="#e7c86e" opacity="0.9">
                                    <g x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_chest_hem'">
                                        <rect x="38" y="28" width="44" height="11" rx="1.5" />
                                        <rect x="33" y="76" width="54" height="14" rx="1.5" />
                                    </g>
                                    <path x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_asymmetric'" d="M73 9 L100 24 L58 90 L36 90 Z" />
                                    <rect x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_colorblock'" x="60" y="8" width="42" height="82" />
                                    <rect x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_skirt_cuff'" x="51" y="8" width="18" height="82" />
                                    <rect x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_runway_collar'" x="20" y="10" width="80" height="24" rx="2" />
                                </g>
                            </svg>
                        </div>
                    </div>
                    <span class="tray-slot-foot">
                        <span class="slot-name" x-text="$store.rk.selectedPanel?.short_label || 'Panel'"></span>
                        <span
                            class="slot-price"
                            x-text="($store.rk.selectedPanel?.price_delta || 0) > 0 ? '+' + $store.rk.selectedPanel.price_delta_formatted : 'Termasuk'"
                        ></span>
                    </span>
                </div>

                {{-- ================= SLOT 4 · SKALA PESANAN ================= --}}
                <div
                    role="button"
                    tabindex="0"
                    class="tray-compartment tray-slot--4"
                    data-slot-index="4"
                    data-tray-slot="package"
                    :class="{ 'is-active': $store.rk.ui.activeAtelierStep === 4 }"
                    @click="{{ sprintf($selectSlot, 4) }}"
                    @keydown.enter.prevent="{{ sprintf($selectSlot, 4) }}"
                    @keydown.space.prevent="{{ sprintf($selectSlot, 4) }}"
                    aria-label="Kompartemen 5: skala pesanan"
                >
                    <span class="tray-slot-tag">
                        <span><span class="tag-num">05</span> · Paket</span>
                        <span x-show="$store.rk.ui.activeAtelierStep === 4" class="text-[#e7c86e]">●</span>
                    </span>
                    <div class="tray-slot-body">
                        <div class="package-stamp">
                            <span class="pkg-sets" x-text="($store.rk.selectedPackage?.multiplier_sets || 1) + '×'"></span>
                            <span
                                class="pkg-disc"
                                x-text="($store.rk.selectedPackage?.discount_percent || 0) > 0 ? 'Hemat ' + $store.rk.selectedPackage.discount_percent + '%' : 'Satuan'"
                            ></span>
                            <span
                                class="pkg-tailor"
                                x-text="$store.rk.selectedPackage?.requires_tailoring ? 'Termasuk jasa jahit' : 'Tanpa jasa jahit'"
                            ></span>
                        </div>
                    </div>
                    <span class="tray-slot-foot">
                        <span class="slot-name" x-text="$store.rk.selectedPackage?.short_label || 'Paket'"></span>
                        <span
                            class="slot-price"
                            x-text="$store.rk.selectedPackage?.requires_tailoring ? '+ ' + $store.rk.selectedPackage.tailoring_fee_per_set_formatted : 'Kain saja'"
                        ></span>
                    </span>
                </div>

                {{-- ================= SLOT 5 · KEMASAN & EKSTRA ================= --}}
                <div
                    role="button"
                    tabindex="0"
                    class="tray-compartment tray-slot--5"
                    data-slot-index="5"
                    data-tray-slot="addons"
                    :class="{ 'is-active': $store.rk.ui.activeAtelierStep === 5 }"
                    @click="{{ sprintf($selectSlot, 5) }}"
                    @keydown.enter.prevent="{{ sprintf($selectSlot, 5) }}"
                    @keydown.space.prevent="{{ sprintf($selectSlot, 5) }}"
                    aria-label="Kompartemen 6: kemasan dan ekstra"
                >
                    <span class="tray-slot-tag">
                        <span><span class="tag-num">06</span> · Kemasan</span>
                        <span x-show="$store.rk.ui.activeAtelierStep === 5" class="text-[#e7c86e]">●</span>
                    </span>
                    <div class="tray-slot-body">
                        <div class="flex w-full flex-col items-center gap-1.5">
                            <div class="addon-layout">
                                <div
                                    class="addon-mini"
                                    :style="{
                                        backgroundColor: ($store.rk.selectedPackagingAddon?.box_color_hex || '#5A0F24'),
                                        '--ribbon-color': ($store.rk.selectedPackagingAddon?.ribbon_hex || '#D4AF37')
                                    }"
                                ></div>
                                <div class="addon-meta">
                                    <span class="addon-label" x-text="$store.rk.selectedPackagingAddon?.short_label || 'Hardbox'"></span>
                                    <span class="text-[8px] font-bold uppercase tracking-[0.08em] text-[#e7c86e]" x-text="$store.rk.selectedAddons.length + ' item aktif'"></span>
                                </div>
                            </div>
                            <div class="addon-extras">
                                <template x-for="addon in $store.rk.selectedAddons.filter(a => a.addon_type !== 'packaging')" :key="addon.slug">
                                    <span class="addon-chip" x-text="addon.short_label"></span>
                                </template>
                            </div>
                        </div>
                    </div>
                    <span class="tray-slot-foot">
                        <span class="slot-name" x-text="$store.rk.selectedPackagingAddon?.short_label || 'Kemasan'"></span>
                        <span
                            class="slot-price"
                            x-text="($store.rk.selectedPackagingAddon?.price || 0) > 0 ? $store.rk.selectedPackagingAddon.price_formatted : 'Termasuk'"
                        ></span>
                    </span>
                </div>
            </div>
        </div>

        {{-- Overlay alat penempat kain (di atas kompartemen, di bawah tutup) --}}
        @include('atelier.partials.tailor-tool-overlay')
    </div>

    {{-- Tutup hardbox (z-index di atas segalanya di dalam baki) --}}
    @include('atelier.partials.hardbox-lid')
</div>
