{{-- Jendela kaca & drum carousel 3-slot (gulir / geser / panah / klik samping) --}}
<div
    class="cabinet-glass-window surface-velvet-dark"
    x-data="cabinetDrum"
    tabindex="0"
    role="group"
    aria-label="Drum kain wastra — gulir atau tekan panah kiri dan kanan untuk memutar"
    @wheel.prevent="onWheel($event)"
    @pointerdown="onPointerDown($event)"
    @pointermove="onPointerMove($event)"
    @pointerup="onPointerUp($event)"
    @pointercancel="onPointerUp($event)"
    @keydown.left.prevent="rotate(-1)"
    @keydown.right.prevent="rotate(1)"
>
    <div class="cabinet-glass-reflections" aria-hidden="true"></div>
    <div class="cabinet-window-light" aria-hidden="true"></div>

    {{-- Panah penunjuk gulungan aktif --}}
    <div class="cabinet-active-pointer" aria-hidden="true">
        <svg width="22" height="16" viewBox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2 2h18L11 14 2 2Z" fill="currentColor" stroke="#5a0f24" stroke-width="1.2" stroke-linejoin="round" />
        </svg>
    </div>

    {{-- Rel drum: gulungan sebelumnya · aktif · berikutnya --}}
    <div class="cabinet-drum-track">
        {{-- Sebelumnya --}}
        <button
            type="button"
            class="cabinet-roll cabinet-roll--prev"
            @click="pickRoll(-1)"
            :aria-label="'Gulungan sebelumnya: ' + (rolls.prev?.name || '')"
            :disabled="!rolls.prev"
        >
            <div class="cabinet-roll-body" :style="window.rkPatterns ? window.rkPatterns.fabricBackgroundStyle(rolls.prev || {}) : {}">
                <template x-if="rolls.prev?.image_url">
                    <img :src="rolls.prev.image_url" alt="" loading="lazy" x-on:error="$el.style.display = 'none'">
                </template>
                <div class="cabinet-roll-shade" aria-hidden="true"></div>
                <div class="cabinet-roll-spiral" aria-hidden="true"></div>
            </div>
            <div class="cabinet-roll-pedestal" aria-hidden="true"></div>
            <div class="cabinet-roll-label">
                <span class="roll-name" x-text="rolls.prev?.short_label || rolls.prev?.name || '—'"></span>
                <span class="roll-price" x-text="rolls.prev?.price_per_piece_formatted || ''"></span>
            </div>
        </button>

        {{-- Aktif --}}
        <button
            type="button"
            class="cabinet-roll cabinet-roll--active"
            data-drum-active-roll
            aria-current="true"
            :aria-label="'Gulungan aktif: ' + (rolls.active?.name || '')"
        >
            <div class="cabinet-roll-body" :style="window.rkPatterns ? window.rkPatterns.fabricBackgroundStyle(rolls.active || {}) : {}">
                <template x-if="rolls.active?.image_url">
                    <img :src="rolls.active.image_url" alt="" loading="lazy" x-on:error="$el.style.display = 'none'">
                </template>
                <div class="cabinet-roll-shade" aria-hidden="true"></div>
                <div class="cabinet-roll-spiral" aria-hidden="true"></div>
            </div>
            <div class="cabinet-roll-pedestal" aria-hidden="true"></div>
            <div class="cabinet-roll-label">
                <span class="roll-name" x-text="rolls.active?.short_label || rolls.active?.name || '—'"></span>
                <span class="roll-price" x-text="rolls.active?.price_per_piece_formatted || ''"></span>
            </div>
        </button>

        {{-- Berikutnya --}}
        <button
            type="button"
            class="cabinet-roll cabinet-roll--next"
            @click="pickRoll(1)"
            :aria-label="'Gulungan berikutnya: ' + (rolls.next?.name || '')"
            :disabled="!rolls.next"
        >
            <div class="cabinet-roll-body" :style="window.rkPatterns ? window.rkPatterns.fabricBackgroundStyle(rolls.next || {}) : {}">
                <template x-if="rolls.next?.image_url">
                    <img :src="rolls.next.image_url" alt="" loading="lazy" x-on:error="$el.style.display = 'none'">
                </template>
                <div class="cabinet-roll-shade" aria-hidden="true"></div>
                <div class="cabinet-roll-spiral" aria-hidden="true"></div>
            </div>
            <div class="cabinet-roll-pedestal" aria-hidden="true"></div>
            <div class="cabinet-roll-label">
                <span class="roll-name" x-text="rolls.next?.short_label || rolls.next?.name || '—'"></span>
                <span class="roll-price" x-text="rolls.next?.price_per_piece_formatted || ''"></span>
            </div>
        </button>
    </div>

    {{-- Tombol panah kiri / kanan --}}
    <button type="button" class="cabinet-drum-arrow cabinet-drum-arrow--left" @click="rotate(-1)" aria-label="Putar drum ke gulungan sebelumnya">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
    </button>
    <button type="button" class="cabinet-drum-arrow cabinet-drum-arrow--right" @click="rotate(1)" aria-label="Putar drum ke gulungan berikutnya">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
    </button>

    {{-- Keterangan jendela --}}
    <div class="cabinet-window-caption">
        <span>Drum Wastra · <span x-text="((rolls.activeIndex ?? 0) + 1) + '/' + (rk.cabinetFabrics.length || 0)"></span></span>
        <strong x-text="rolls.active?.name || 'Gulir untuk memutar drum'"></strong>
    </div>
</div>
