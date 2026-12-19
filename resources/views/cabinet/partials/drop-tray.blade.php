{{-- Baki penampung 2×3 (6 slot gulungan) + pita "kemas sekarang" saat penuh --}}
<div class="cabinet-drop-wrap">
    <div class="cabinet-drop-tray surface-velvet-dark">
        <div class="cabinet-drop-grid">
            <template x-for="idx in 6" :key="idx">
                <button
                    type="button"
                    class="cabinet-slot"
                    :class="{ 'is-filled': Boolean($store.rk.cabinetFabricAt(idx - 1)) }"
                    :data-cabinet-slot="idx - 1"
                    :aria-label="($store.rk.cabinetFabricAt(idx - 1)?.name || 'Slot ' + idx + ' kosong') + ($store.rk.cabinetFabricAt(idx - 1) ? ' · Klik untuk keluarkan' : '')"
                    :title="$store.rk.cabinetFabricAt(idx - 1) ? ($store.rk.cabinetFabricAt(idx - 1).name + ' · Klik untuk keluarkan') : 'Slot ' + idx + ' kosong'"
                    @click="$store.rk.cabinetFabricAt(idx - 1) && $store.rk.cabinetRemoveSlot(idx - 1)"
                >
                    <span class="cabinet-slot-num" x-show="!$store.rk.cabinetFabricAt(idx - 1)" x-text="String(idx).padStart(2, '0')"></span>

                    <template x-if="$store.rk.cabinetFabricAt(idx - 1)">
                        <div
                            class="cabinet-slot-roll"
                            :style="window.rkPatterns ? window.rkPatterns.fabricBackgroundStyle($store.rk.cabinetFabricAt(idx - 1) || {}) : {}"
                        >
                            <template x-if="$store.rk.cabinetFabricAt(idx - 1)?.image_url">
                                <img :src="$store.rk.cabinetFabricAt(idx - 1).image_url" alt="" loading="lazy" x-on:error="$el.style.display = 'none'">
                            </template>
                            <span class="cabinet-slot-roll-label" x-text="$store.rk.cabinetFabricAt(idx - 1)?.short_label || $store.rk.cabinetFabricAt(idx - 1)?.name"></span>
                        </div>
                    </template>

                    <span class="cabinet-slot-remove" x-show="Boolean($store.rk.cabinetFabricAt(idx - 1))" aria-hidden="true">×</span>
                </button>
            </template>
        </div>
    </div>

    {{-- Pita aksi saat kotak penuh --}}
    <div class="cabinet-full-ribbon" x-show="$store.rk.cabinetIsComplete" x-cloak>
        <span class="ribbon-text">
            <x-icon name="check-circle" size="14" />
            6/6 gulungan siap dikemas
        </span>
        <button type="button" @click="window.dispatchEvent(new CustomEvent('rk:cabinet-enter-counter'))">
            KEMAS SEKARANG →
        </button>
    </div>
</div>
