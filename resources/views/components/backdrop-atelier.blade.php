<div
    class="rk-backdrop fixed inset-0 -z-10 overflow-hidden pointer-events-none"
    :class="$store.rk.activeMode === 'cabinet' ? 'is-cabinet' : 'is-atelier'"
    aria-hidden="true"
>
    {{-- ============================ LATAR ATELIER ============================ --}}
    <div class="rk-backdrop-atelier absolute inset-0">
        {{-- Tulisan poster editorial raksasa --}}
        <div class="rk-backdrop-poster absolute left-1/2 top-[46%] -translate-x-1/2 -translate-y-1/2 text-[clamp(110px,19vw,250px)] whitespace-nowrap text-[#f3df9f] opacity-[0.045]">
            WASTRA
        </div>

        {{-- Motif SONGKET raksasa — kiri atas, isian terakota opasitas .22 --}}
        <svg
            class="absolute -left-14 -top-10 h-[330px] w-[330px] opacity-[0.22] lg:h-[430px] lg:w-[430px]"
            viewBox="0 0 400 400"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >
            <g fill="#b8532a">
                <path d="M200 8 310 118 200 228 90 118Z" />
                <path d="M200 58 266 124 200 190 134 124Z" fill="#c8643a" />
                <path d="M200 102 228 124 200 146 172 124Z" />
                <path d="M40 236 130 326 40 416 -50 326Z" />
                <path d="M360 236 450 326 360 416 270 326Z" />
                <path d="M118 300 160 342 118 384 76 342Z" />
                <path d="M282 300 324 342 282 384 240 342Z" />
                <circle cx="200" cy="246" r="10" />
                <circle cx="118" cy="36" r="8" />
                <circle cx="282" cy="36" r="8" />
                <circle cx="30" cy="130" r="7" />
                <circle cx="370" cy="130" r="7" />
            </g>
            <g stroke="#e08a5f" stroke-width="2" opacity="0.7">
                <path d="M200 8 310 118 200 228 90 118Z" />
                <path d="M200 58 266 124 200 190 134 124Z" />
                <path d="M0 124h400M200 0v240" stroke-dasharray="4 10" />
            </g>
        </svg>

        {{-- Motif JUMPUTAN raksasa — kanan bawah, garis emas opasitas .25 --}}
        <svg
            class="absolute -bottom-20 -right-16 h-[360px] w-[360px] opacity-[0.25] lg:h-[470px] lg:w-[470px]"
            viewBox="0 0 420 420"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >
            <g stroke="#d4af37" stroke-width="1.6">
                <circle cx="280" cy="260" r="168" />
                <circle cx="280" cy="260" r="140" stroke-dasharray="3 12" />
                <circle cx="280" cy="260" r="106" />
                <circle cx="280" cy="260" r="72" stroke-dasharray="2 9" />
                <circle cx="280" cy="260" r="38" />
                <circle cx="280" cy="260" r="12" fill="#e7c86e" fill-opacity="0.5" />
                <circle cx="140" cy="120" r="34" />
                <circle cx="140" cy="120" r="18" stroke-dasharray="2 6" />
                <circle cx="140" cy="120" r="5" fill="#e7c86e" fill-opacity="0.5" />
                <circle cx="392" cy="96" r="22" />
                <circle cx="392" cy="96" r="7" fill="#e7c86e" fill-opacity="0.5" />
                <circle cx="76" cy="286" r="16" />
                <circle cx="376" cy="400" r="40" />
                <circle cx="60" cy="60" r="14" />
                <circle cx="206" cy="44" r="8" fill="#d4af37" fill-opacity="0.45" />
                <circle cx="404" cy="210" r="10" fill="#d4af37" fill-opacity="0.45" />
                <circle cx="180" cy="390" r="9" fill="#d4af37" fill-opacity="0.45" />
            </g>
        </svg>

        {{-- Pola songket halus menutupi seluruh latar --}}
        <div class="rk-backdrop-songket absolute inset-0"></div>

        {{-- Garis editoral atas --}}
        <div class="rk-backdrop-topline absolute left-1/2 top-[70px] hidden -translate-x-1/2 items-center gap-3 whitespace-nowrap text-[10px] font-bold uppercase tracking-[0.42em] text-[#e7c86e]/55 lg:flex">
            <span class="inline-block h-px w-10 bg-[#e7c86e]/35"></span>
            Palembang · Heritage Wastra
            <span class="inline-block h-px w-10 bg-[#e7c86e]/35"></span>
        </div>
    </div>

    {{-- ============================ LATAR CABINET ============================ --}}
    <div class="rk-backdrop-cabinet absolute inset-0">
        {{-- Lampu gantung butik malam --}}
        <div class="absolute left-1/2 top-0 h-[440px] w-[760px] max-w-[110vw] -translate-x-1/2 -translate-y-1/3 rounded-full bg-[radial-gradient(closest-side,rgba(255,196,120,0.30),transparent)] blur-2xl"></div>
        <div class="absolute left-1/2 top-[62px] h-[3px] w-[120px] -translate-x-1/2 rounded-full bg-[#ffd89a]/70 shadow-[0_0_28px_10px_rgba(255,196,120,0.45)]"></div>

        {{-- Siluet bingkai etalase emas --}}
        <div class="rk-backdrop-frame absolute inset-x-[3%] bottom-[22px] top-[84px] rounded-[34px] border-2 border-[#d4af37]/20">
            <div class="absolute inset-[10px] rounded-[26px] border border-[#e7c86e]/10"></div>
            <div class="absolute left-1/2 top-0 h-full w-px -translate-x-1/2 bg-gradient-to-b from-[#e7c86e]/10 via-transparent to-transparent"></div>
            {{-- Engsel & kait etalase --}}
            <div class="absolute -left-[5px] top-[18%] h-10 w-[8px] rounded-full bg-[#d4af37]/25"></div>
            <div class="absolute -left-[5px] top-[68%] h-10 w-[8px] rounded-full bg-[#d4af37]/25"></div>
            <div class="absolute -right-[5px] top-[18%] h-10 w-[8px] rounded-full bg-[#d4af37]/25"></div>
            <div class="absolute -right-[5px] top-[68%] h-10 w-[8px] rounded-full bg-[#d4af37]/25"></div>
        </div>

        {{-- Pendar meja butik di bawah --}}
        <div class="absolute bottom-0 left-1/2 h-[240px] w-[820px] max-w-[110vw] -translate-x-1/2 translate-y-1/3 rounded-full bg-[radial-gradient(closest-side,rgba(255,180,110,0.16),transparent)] blur-2xl"></div>
    </div>

    {{-- Vignette & butiran film --}}
    <div class="rk-backdrop-vignette absolute inset-0"></div>
    <div class="grain-overlay absolute inset-0"></div>
</div>
