{{-- Lapisan pena pemindai kode batang (dikendalikan closing-sequence.js) --}}
<div id="atelier-scanner-layer" class="barcode-scanner-layer" aria-hidden="true">
    <div class="scan-beam-line"></div>
    <div class="scanner-pen">
        <svg viewBox="0 0 150 88" width="150" height="88" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="rk-pen-body" x1="22" y1="30" x2="130" y2="66" gradientUnits="userSpaceOnUse">
                    <stop offset="0" stop-color="#fbf0cf" />
                    <stop offset="0.45" stop-color="#e7c86e" />
                    <stop offset="1" stop-color="#a47b1f" />
                </linearGradient>
                <linearGradient id="rk-pen-dark" x1="18" y1="34" x2="74" y2="60" gradientUnits="userSpaceOnUse">
                    <stop offset="0" stop-color="#5a0f24" />
                    <stop offset="1" stop-color="#2a0712" />
                </linearGradient>
            </defs>
            {{-- Badan pena --}}
            <path d="M26 40 L104 22 C114 20 124 26 128 36 L132 48 C134 54 130 60 124 62 L104 66 L34 56 C24 54 20 46 26 40 Z" fill="url(#rk-pen-dark)" stroke="#e7c86e" stroke-width="2.2" stroke-linejoin="round" />
            {{-- Selubung kuningan --}}
            <path d="M70 30 L112 22 L118 44 L76 52 Z" fill="url(#rk-pen-body)" stroke="#7a5a1c" stroke-width="1.4" stroke-linejoin="round" />
            {{-- Jendela pemindai --}}
            <rect x="84" y="31" width="20" height="8" rx="4" transform="rotate(-12 84 31)" fill="#240611" stroke="#f3df9f" stroke-width="1.2" />
            <circle cx="90" cy="35" r="2.2" fill="#7df0a8" />
            {{-- Lensa ujung depan --}}
            <path d="M124 48 L141 54 L124 62 Z" fill="#1b040d" stroke="#e7c86e" stroke-width="2" stroke-linejoin="round" />
            <circle cx="134" cy="55" r="3.2" fill="#7df0a8" />
            <circle cx="134" cy="55" r="6" stroke="#7df0a8" stroke-opacity="0.45" stroke-width="1.5" />
            {{-- Tombol & kabel --}}
            <circle cx="48" cy="43" r="5" fill="#e7c86e" stroke="#7a5a1c" stroke-width="1.5" />
            <circle cx="62" cy="41" r="3.4" fill="#c8643a" stroke="#7a5a1c" stroke-width="1.2" />
            <path d="M26 40 C14 46 8 62 14 76 C20 86 34 84 40 76" stroke="#2a0712" stroke-width="5" stroke-linecap="round" />
            <path d="M26 40 C14 46 8 62 14 76 C20 86 34 84 40 76" stroke="#a47b1f" stroke-width="1.5" stroke-linecap="round" />
            {{-- Kilau --}}
            <path d="M34 46 L98 31" stroke="#ffffff" stroke-opacity="0.35" stroke-width="1.6" stroke-linecap="round" />
        </svg>
    </div>
</div>
