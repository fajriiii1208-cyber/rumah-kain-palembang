{{-- Overlay alat penempat kain (dikendalikan oleh atelier/tailor-choreography.js) --}}
<div class="tailor-tool-layer" aria-hidden="true">
    <div class="tailor-tool-rig">
        <svg class="tailor-tongs" viewBox="0 0 158 104" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="rk-tongs-gold" x1="60" y1="16" x2="140" y2="90" gradientUnits="userSpaceOnUse">
                    <stop offset="0" stop-color="#fbf0cf" />
                    <stop offset="0.45" stop-color="#e7c86e" />
                    <stop offset="1" stop-color="#a47b1f" />
                </linearGradient>
            </defs>
            {{-- Lengan penjepit atas --}}
            <path d="M128 20 C112 26 96 38 84 52 C76 61 72 68 74 78" stroke="url(#rk-tongs-gold)" stroke-width="7" stroke-linecap="round" />
            {{-- Lengan penjepit bawah --}}
            <path d="M140 38 C122 40 104 48 90 60 C82 67 78 74 78 84" stroke="url(#rk-tongs-gold)" stroke-width="7" stroke-linecap="round" />
            {{-- Ujung capit --}}
            <path d="M74 78 L68 88" stroke="#fbf0cf" stroke-width="4.5" stroke-linecap="round" />
            <path d="M78 84 L76 94" stroke="#fbf0cf" stroke-width="4.5" stroke-linecap="round" />
            {{-- Poros & pegangan --}}
            <circle cx="128" cy="20" r="9" fill="#5a0f24" stroke="#e7c86e" stroke-width="2.5" />
            <circle cx="140" cy="38" r="9" fill="#5a0f24" stroke="#e7c86e" stroke-width="2.5" />
            <circle cx="128" cy="20" r="3" fill="#f3df9f" />
            <circle cx="140" cy="38" r="3" fill="#f3df9f" />
            <circle cx="104" cy="40" r="4" fill="#e7c86e" stroke="#7a5a1c" stroke-width="1.5" />
            {{-- Kilau logam --}}
            <path d="M120 26 C108 31 96 40 88 50" stroke="#ffffff" stroke-opacity="0.55" stroke-width="1.6" stroke-linecap="round" />
        </svg>
        <div class="tailor-swatch"></div>
    </div>
    <div class="tailor-ripple"></div>
</div>
