{{-- Penghitung LED: jumlah gulungan di dalam kotak, subtotal berjalan & 6 titik indikator --}}
<div class="cabinet-led-counter" :class="{ 'is-complete': $store.rk.cabinetIsComplete }" role="status" aria-live="polite">
    <div class="cabinet-led-main">
        <span class="cabinet-led-digits" x-text="($store.rk.cabinetSelectedCount || 0) + ' / ' + ($store.rk.cabinetSlotsLimit || 6)"></span>
        <span class="cabinet-led-route">
            <span>Subtotal</span>
            <strong x-text="$store.rk.quotes.cabinet?.formatted?.subtotal ?? 'Rp0'"></strong>
        </span>
    </div>

    <span class="cabinet-led-sub" x-text="$store.rk.cabinetIsComplete ? 'KOTAK PENUH · SIAP KEMAS' : 'di dalam kotak'"></span>

    <div class="cabinet-led-dots" aria-hidden="true">
        <template x-for="idx in 6" :key="idx">
            <span class="rk-led-dot" :class="{ 'is-on': (idx - 1) < ($store.rk.cabinetSelectedCount || 0) }"></span>
        </template>
    </div>
</div>
