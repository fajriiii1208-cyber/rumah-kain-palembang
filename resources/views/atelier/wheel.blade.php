{{-- Roda pilihan taktil 6 tahap — dikendalikan oleh resources/js/atelier/wheel.js --}}
<div
    class="rk-wheel"
    x-data="atelierWheel"
    @keydown="onKeydown($event)"
    tabindex="0"
    role="group"
    aria-label="Roda pilihan rancangan — gunakan panah untuk memutar, Enter untuk memilih"
>
    {{-- Indikator 6 tahap --}}
    <div class="rk-wheel-steps" role="tablist" aria-label="Tahap rancangan">
        <template x-for="(s, i) in steps" :key="s.key">
            <button
                type="button"
                class="rk-step-dot"
                :class="{ 'is-active': stepIndex === i, 'is-complete': i < stepIndex }"
                @click="goToStep(i)"
                :title="s.label"
                :aria-label="'Tahap ' + (i + 1) + ': ' + s.label"
                :aria-current="stepIndex === i ? 'step' : null"
                x-text="i + 1"
            ></button>
        </template>
    </div>

    {{-- Bidang roda --}}
    <div
        class="rk-wheel-area"
        @wheel.prevent="onWheel($event)"
        @pointerdown="onPointerDown($event)"
        @pointermove="onPointerMove($event)"
        @pointerup="onPointerUp($event)"
        @pointercancel="onPointerUp($event)"
        @lostpointercapture="onPointerUp($event)"
    >
        <div class="rk-wheel-dial">
            {{-- Jarum penunjuk posisi aktif (0°) --}}
            <svg class="rk-wheel-needle" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M3 4.5 21 12 3 19.5 7 12Z" fill="#e7c86e" stroke="#7a5a1c" stroke-width="1.4" stroke-linejoin="round" />
                <path d="M3 4.5 21 12" stroke="#fbf0cf" stroke-width="1.2" stroke-linecap="round" />
            </svg>
        </div>

        {{-- Medali pilihan di sepanjang busur -75°..+75° --}}
        <template x-for="m in medallions" :key="step.key + '-' + m.item.slug">
            <button
                type="button"
                class="rk-wheel-medallion"
                :data-medallion-index="m.i"
                :class="{ 'is-active': m.offset === 0, 'is-far': m.far }"
                @click="pickAt(m.i)"
                :aria-label="m.item.name"
                :aria-pressed="(m.offset === 0 && isSelected(m.item)).toString()"
                :tabindex="m.offset === 0 ? 0 : -1"
            >
                {{-- Busana: logo siluet + foto opsional + lencana --}}
                <template x-if="step.key === 'garment'">
                    <span class="medallion-inner medallion-garment" :style="{ backgroundColor: m.item.accent_hex || '#5A0F24' }">
                        <template x-if="m.item.image_url">
                            <img :src="m.item.image_url" alt="" loading="lazy" x-on:error="$el.style.display = 'none'">
                        </template>
                        <template x-if="!m.item.image_url">
                            @include('atelier.partials.garment-medallion')
                        </template>
                        <template x-if="!m.item.image_url && !m.item.svg_key">
                            <span class="medallion-monogram" x-text="initialsFor(m.item)"></span>
                        </template>
                        <span class="medallion-sheen"></span>
                    </span>
                </template>

                {{-- Kain: motif wastra / foto --}}
                <template x-if="step.key === 'fabric'">
                    <span class="medallion-inner medallion-fabric" :style="fabricStyle(m.item)">
                        <template x-if="m.item.image_url">
                            <img :src="m.item.image_url" alt="" loading="lazy" x-on:error="$el.style.display = 'none'">
                        </template>
                        <span class="medallion-sheen"></span>
                    </span>
                </template>

                {{-- Warna pendamping: cuplikan warna --}}
                <template x-if="step.key === 'color'">
                    <span class="medallion-inner" :style="{ backgroundColor: m.item.hex_code, backgroundImage: 'linear-gradient(150deg, ' + m.item.hex_code + ', ' + m.item.shadow_hex + ')' }">
                        <span class="medallion-sheen"></span>
                    </span>
                </template>

                {{-- Penempatan motif: cetak biru panel --}}
                <template x-if="step.key === 'panel'">
                    <span class="medallion-inner medallion-panel">
                        <svg viewBox="0 0 60 60" fill="none" aria-hidden="true">
                            <path d="M19 8 L25 6 L30 11 L35 6 L41 8 L49 13 L46 24 L42 22 L43 46 H17 L18 22 L14 24 L11 13 Z" stroke="#e7c86e" stroke-width="1.6" fill="rgba(212,175,55,0.12)" />
                            <g fill="#e7c86e" opacity="0.9">
                                <path x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_chest_hem'" d="M20 15h20v5H20zM17 39h26v7H17z" />
                                <path x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_asymmetric'" d="M35 6 L47 12 L29 46 L19 46 Z" />
                                <rect x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_colorblock'" x="30" y="6" width="20" height="40" />
                                <rect x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_skirt_cuff'" x="25" y="6" width="9" height="40" />
                                <rect x-show="$store.rk.selectedPanel?.svg_overlay_key === 'overlay_runway_collar'" x="11" y="9" width="38" height="11" />
                            </g>
                        </svg>
                        <span class="medallion-sheen"></span>
                    </span>
                </template>

                {{-- Skala pesanan: set & diskon --}}
                <template x-if="step.key === 'package'">
                    <span class="medallion-inner medallion-package">
                        <span class="medallion-sets" x-text="(m.item.multiplier_sets || 1) + '×'"></span>
                        <span class="medallion-disc" x-text="(m.item.discount_percent || 0) > 0 ? 'Hemat ' + m.item.discount_percent + '%' : 'Satuan'"></span>
                    </span>
                </template>

                {{-- Kemasan & ekstra: kotak berpita + centang emas --}}
                <template x-if="step.key === 'addons'">
                    <span class="medallion-inner" :style="{ backgroundColor: m.item.box_color_hex || '#5A0F24', backgroundImage: 'linear-gradient(150deg, ' + (m.item.box_color_hex || '#5A0F24') + ', ' + (m.item.ribbon_hex || '#D4AF37') + ')' }">
                        <span class="medallion-ribbon medallion-ribbon--v" :style="{ backgroundColor: m.item.ribbon_hex || '#D4AF37' }"></span>
                        <span class="medallion-ribbon medallion-ribbon--h" :style="{ backgroundColor: m.item.ribbon_hex || '#D4AF37' }"></span>
                        <span class="medallion-sheen"></span>
                        <span class="medallion-check" x-show="isSelected(m.item)" x-cloak>✓</span>
                    </span>
                </template>
            </button>
        </template>

        {{-- Tombol panah atas / bawah --}}
        <div class="rk-wheel-arrows">
            <button type="button" class="rk-wheel-arrow" @click.stop="stepBy(-1)" aria-label="Pilihan sebelumnya" title="Sebelumnya">
                <x-icon name="chevron-up" size="15" />
            </button>
            <button type="button" class="rk-wheel-arrow" @click.stop="stepBy(1)" aria-label="Pilihan berikutnya" title="Berikutnya">
                <x-icon name="chevron-down" size="15" />
            </button>
        </div>

        {{-- Pil nama + harga pilihan aktif --}}
        <div class="rk-wheel-active-pill">
            <span x-text="activeItem?.short_label || activeItem?.name || 'Memuat…'"></span>
            <span class="pill-price" x-text="priceLabel(activeItem)"></span>
        </div>
    </div>

    {{-- Stiker miring judul tahap --}}
    <div class="rk-wheel-sticker" :class="step.key !== 'garment' ? 'tone-' + step.key : ''">
        <span class="sticker-hint" x-text="step.hint"></span>
        <span class="sticker-title" x-text="step.label"></span>
    </div>

    {{-- Navigasi tahap --}}
    <div class="rk-wheel-nav">
        <button type="button" @click="prevStep()" :disabled="stepIndex === 0">← Sebelumnya</button>
        <button
            type="button"
            class="is-primary"
            @click="nextStep()"
            x-text="stepIndex === steps.length - 1 ? 'Selesai & Tutup Box' : 'Lanjut Tahap →'"
        ></button>
    </div>
</div>
