<div
    class="rk-toast-wrap"
    x-show="$store.rk.ui.toast.visible"
    x-cloak
    aria-live="polite"
    aria-atomic="true"
>
    <div
        class="rk-toast"
        :class="{ 'is-success': $store.rk.ui.toast.tone === 'success', 'is-error': $store.rk.ui.toast.tone === 'error' }"
        role="status"
        @click="$store.rk.hideToast()"
    >
        <span class="rk-toast-dot" aria-hidden="true"></span>
        <span class="min-w-0 flex-1" x-text="$store.rk.ui.toast.text"></span>
        <button type="button" class="text-[#e7c86e]/70 hover:text-[#fbf0cf]" @click.stop="$store.rk.hideToast()" aria-label="Tutup notifikasi">
            <x-icon name="x" size="14" />
        </button>
    </div>
</div>
