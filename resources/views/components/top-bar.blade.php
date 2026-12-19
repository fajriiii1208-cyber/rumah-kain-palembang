<header class="rk-topbar">
    <div class="mx-auto grid h-14 w-full max-w-[1480px] grid-cols-[1fr_auto_1fr] items-center gap-2 px-3 lg:h-16 lg:px-6">
        {{-- Kiri: merek --}}
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5 justify-self-start" aria-label="Rumah Kain Palembang — beranda">
            <x-brand-logo size="sm" />
            <span class="hidden min-w-0 flex-col leading-none sm:flex">
                <span class="whitespace-nowrap text-[17px] font-black tracking-[-0.01em] text-[#fbf0cf] lg:text-[19px]" style="font-family: var(--font-display);">Rumah Kain</span>
                <span class="mt-0.5 text-[8px] font-bold uppercase tracking-[0.18em] text-[#e7c86e] lg:text-[8.5px]">Palembang</span>
            </span>
        </a>

        {{-- Tengah: sakelar mode taktil --}}
        <div class="justify-self-center">
            <div
                class="rk-mode-pill"
                :class="{ 'is-cabinet': $store.rk.activeMode === 'cabinet' }"
                role="tablist"
                aria-label="Pilih mode perancangan"
            >
                <span class="rk-mode-pill__indicator" aria-hidden="true"></span>
                <button
                    type="button"
                    role="tab"
                    class="rk-mode-pill__btn"
                    :class="{ 'is-active': $store.rk.activeMode === 'atelier' }"
                    :aria-selected="($store.rk.activeMode === 'atelier').toString()"
                    @click="$store.rk.setMode('atelier')"
                    title="Meja Rancang (1)"
                >
                    <x-icon name="scissors" size="14" />
                    <span class="hidden md:inline">Meja Rancang</span>
                    <span class="md:hidden">Rancang</span>
                </button>
                <button
                    type="button"
                    role="tab"
                    class="rk-mode-pill__btn"
                    :class="{ 'is-active': $store.rk.activeMode === 'cabinet' }"
                    :aria-selected="($store.rk.activeMode === 'cabinet').toString()"
                    @click="$store.rk.setMode('cabinet')"
                    title="Lemari Hampers (2)"
                >
                    <x-icon name="grid" size="14" />
                    <span class="hidden md:inline">Lemari Hampers</span>
                    <span class="md:hidden">Hampers</span>
                </button>
            </div>
        </div>

        {{-- Kanan: aksi cepat --}}
        <div class="flex items-center gap-1.5 justify-self-end lg:gap-2">
            <div class="hidden items-center gap-1.5 sm:flex">
                <button
                    type="button"
                    class="rk-icon-btn"
                    :disabled="!$store.rk.canUndo"
                    @click="$store.rk.undo()"
                    aria-label="Batalkan perubahan terakhir"
                    title="Batalkan (Ctrl+Z)"
                >
                    <x-icon name="undo" size="16" />
                </button>
                <button
                    type="button"
                    class="rk-icon-btn"
                    :disabled="!$store.rk.canRedo"
                    @click="$store.rk.redo()"
                    aria-label="Ulangi perubahan"
                    title="Ulangi (Ctrl+Shift+Z)"
                >
                    <x-icon name="redo" size="16" />
                </button>
            </div>

            <button
                type="button"
                class="rk-icon-btn"
                @click="$store.rk.copyShareUrl()"
                aria-label="Bagikan tautan rancangan"
                title="Bagikan tautan rancangan"
            >
                <x-icon name="share" size="15" />
                <span class="sr-only xl:not-sr-only xl:ml-1 xl:text-[11px] xl:font-bold">Bagikan</span>
            </button>

            <button
                type="button"
                class="rk-icon-btn"
                x-data="{ muted: false }"
                x-init="muted = Boolean(window.rkAudio && window.rkAudio.isMuted && window.rkAudio.isMuted());"
                @rk:audio-muted-changed.window="muted = Boolean($event.detail && $event.detail.muted);"
                @click="window.rkAudio && window.rkAudio.toggleMute && window.rkAudio.toggleMute();"
                :aria-label="muted ? 'Nyalakan suara' : 'Bisukan suara'"
                :title="muted ? 'Nyalakan suara (M)' : 'Bisukan suara (M)'"
                :aria-pressed="muted.toString()"
            >
                <x-icon name="volume-2" size="16" x-show="!muted" />
                <x-icon name="volume-x" size="16" x-show="muted" x-cloak />
            </button>

            <a
                href="{{ route('kabar.show') }}"
                class="rk-icon-btn"
                aria-label="Kabar & Brosur Mingguan"
                title="Kabar & Brosur Mingguan"
            >
                <x-icon name="newspaper" size="15" />
            </a>

            <a
                href="{{ \Illuminate\Support\Facades\Auth::guard('buyer')->check() ? route('buyer.dashboard') : route('buyer.login') }}"
                class="rk-icon-btn"
                aria-label="{{ \Illuminate\Support\Facades\Auth::guard('buyer')->check() ? 'Panel Pembeli' : 'Masuk Panel Pembeli' }}"
                title="{{ \Illuminate\Support\Facades\Auth::guard('buyer')->check() ? 'Panel Pembeli' : 'Masuk Panel Pembeli' }}"
            >
                <x-icon name="user" size="15" />
            </a>
        </div>
    </div>
</header>
