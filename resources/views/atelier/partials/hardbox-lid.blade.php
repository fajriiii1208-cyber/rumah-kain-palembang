{{-- Tutup hardbox: muncul saat urutan penutupan box (atelier/closing-sequence.js) --}}
<div id="atelier-lid-anchor" class="atelier-lid-anchor" aria-hidden="true">
    <div
        class="hardbox-lid"
        :style="{
            backgroundColor: ($store.rk.selectedPackagingAddon?.box_color_hex || '#5A0F24'),
            backgroundImage: 'radial-gradient(circle at 50% 30%, rgba(231, 200, 110, 0.26), transparent 48%), repeating-linear-gradient(45deg, rgba(212, 175, 55, 0.07) 0 2px, transparent 2px 16px), linear-gradient(155deg, ' + ($store.rk.selectedPackagingAddon?.box_color_hex || '#5A0F24') + ' 0%, #1c040c 100%)'
        }"
    >
        <div class="hardbox-lid-ribbon-v" :style="{ backgroundColor: ($store.rk.selectedPackagingAddon?.ribbon_hex || '#D4AF37') }"></div>
        <div class="hardbox-lid-ribbon-h" :style="{ backgroundColor: ($store.rk.selectedPackagingAddon?.ribbon_hex || '#D4AF37') }"></div>

        <div class="hardbox-lid-emblem">
            <x-brand-logo size="md" />
            <span class="lid-title">RUMAH KAIN</span>
            <span class="lid-sub">Palembang · Hardbox Eksklusif</span>
        </div>
    </div>
</div>
