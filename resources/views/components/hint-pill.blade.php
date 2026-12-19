<button
    type="button"
    class="rk-hint-pill"
    x-data="{ show: (() => { try { return localStorage.getItem('rk_hint_dismissed') !== '1'; } catch (e) { return true; } })() }"
    x-show="show && $store.rk.activeMode === 'atelier'"
    x-cloak
    @click="show = false; try { localStorage.setItem('rk_hint_dismissed', '1'); } catch (e) {}"
    title="Klik untuk menutup petunjuk"
>
    <x-icon name="sparkles" size="14" class="text-[#e7c86e]" />
    <span>Gulir trackpad di roda kiri atau tekan 1 / 2 untuk ganti mode</span>
    <x-icon name="x" size="12" class="ml-1 opacity-60" />
</button>
