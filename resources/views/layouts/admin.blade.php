<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#2a0712">
    <title>@yield('title', 'Panel Penjual') — Rumah Kain Palembang</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cpath d='M32 3 58 13v20c0 14-11 23.5-26 29C17 56.5 6 47 6 33V13L32 3Z' fill='%232a0712' stroke='%23d4af37' stroke-width='3'/%3E%3Cpath d='M32 16 46 29H18L32 16Z' fill='%23e7c86e'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/admin.js'])

    <style>
        [x-cloak] { display: none !important; }
        .admin-shell { background: #f6efe6; color: #2b1b16; }
        .admin-sidebar {
            background: linear-gradient(180deg, #3b0816 0%, #2a0712 60%, #1a040b 100%);
            color: #fbf0cf;
        }
        .admin-nav-link {
            display: flex; align-items: center; gap: 0.65rem;
            padding: 0.62rem 0.85rem; border-radius: 0.8rem;
            font-size: 0.82rem; font-weight: 600; color: rgba(251, 240, 207, 0.78);
            border: 1px solid transparent; transition: background-color 160ms ease, color 160ms ease, border-color 160ms ease;
        }
        .admin-nav-link:hover { background: rgba(255, 247, 235, 0.08); color: #fbf0cf; }
        .admin-nav-link.is-active {
            background: linear-gradient(180deg, rgba(231, 200, 110, 0.22), rgba(212, 175, 55, 0.1));
            border-color: rgba(231, 200, 110, 0.45);
            color: #f3df9f;
        }
        .admin-card {
            background: #fbf7f1; border: 1px solid rgba(90, 15, 36, 0.12);
            border-radius: 1rem; box-shadow: 0 12px 28px -18px rgba(42, 7, 18, 0.35);
        }
        .admin-input {
            width: 100%; min-height: 42px; padding: 0.55rem 0.8rem;
            border-radius: 0.7rem; border: 1px solid rgba(90, 15, 36, 0.2);
            background: #fff; color: #2b1b16; font-size: 0.85rem;
        }
        .admin-input:focus { outline: 2px solid rgba(212, 175, 55, 0.55); outline-offset: 1px; border-color: #c29a3b; }
        .admin-label {
            display: block; font-size: 0.68rem; font-weight: 800; letter-spacing: 0.08em;
            text-transform: uppercase; color: #5b453d; margin-bottom: 0.3rem;
        }
        .admin-table th {
            text-align: left; font-size: 0.66rem; font-weight: 800; letter-spacing: 0.09em;
            text-transform: uppercase; color: #8b746b; padding: 0.7rem 0.85rem;
            border-bottom: 1px solid rgba(90, 15, 36, 0.12); white-space: nowrap;
        }
        .admin-table td {
            padding: 0.75rem 0.85rem; font-size: 0.82rem; vertical-align: top;
            border-bottom: 1px solid rgba(90, 15, 36, 0.07);
        }
        .admin-table tr:last-child td { border-bottom: 0; }
        .admin-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem;
            min-height: 40px; padding: 0.5rem 1rem; border-radius: 999px;
            font-size: 0.78rem; font-weight: 800; cursor: pointer; border: 1px solid transparent;
            transition: transform 120ms ease, filter 160ms ease, background-color 160ms ease;
        }
        .admin-btn:active { transform: translateY(1px) scale(0.99); }
        .admin-btn--gold {
            background: linear-gradient(180deg, #f3df9f, #d4af37 58%, #a47b1f);
            color: #2a0712; border-color: rgba(90, 15, 36, 0.35);
        }
        .admin-btn--ghost {
            background: rgba(90, 15, 36, 0.06); color: #5a0f24; border-color: rgba(90, 15, 36, 0.18);
        }
        .admin-btn--dark {
            background: linear-gradient(180deg, #6e1430, #3b0816); color: #f3df9f; border-color: rgba(212, 175, 55, 0.4);
        }
        .admin-mini-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.3rem;
            min-height: 32px; padding: 0.3rem 0.65rem; border-radius: 0.6rem;
            border: 1px solid rgba(90, 15, 36, 0.16); background: #fff; color: #5a0f24;
            font-size: 11px; font-weight: 800; cursor: pointer; white-space: nowrap;
            transition: background-color 140ms ease, border-color 140ms ease;
        }
        .admin-mini-btn:hover { background: #f6efe6; border-color: rgba(90, 15, 36, 0.3); }
        .admin-mini-btn:disabled { opacity: 0.35; cursor: not-allowed; }
        .admin-mini-btn--danger { color: #9b1c1c; border-color: rgba(155, 28, 28, 0.22); background: #fff7f7; }
        .admin-mini-btn--danger:hover { background: #feecec; border-color: rgba(155, 28, 28, 0.4); }
        @media (max-width: 1023px) {
            #admin-sidebar { transform: translateX(-100%); transition: transform 260ms ease; }
            #admin-sidebar.is-open { transform: translateX(0); }
            [data-admin-overlay] { opacity: 0; pointer-events: none; transition: opacity 240ms ease; }
            [data-admin-overlay].is-open { opacity: 1; pointer-events: auto; }
        }
        @media print {
            .admin-no-print { display: none !important; }
        }
    </style>
    @stack('head')
</head>
<body class="admin-shell antialiased">
    <div class="min-h-dvh lg:flex">
        {{-- Laci navigasi --}}
        <aside id="admin-sidebar" class="admin-sidebar fixed inset-y-0 left-0 z-50 flex w-[264px] flex-col lg:sticky lg:top-0 lg:h-dvh lg:translate-x-0">
            <div class="flex items-center gap-3 px-5 pb-4 pt-5">
                <x-brand-logo size="md" />
                <div class="min-w-0 leading-tight">
                    <p class="text-[17px] font-black text-[#fbf0cf]" style="font-family: var(--font-display);">Rumah Kain</p>
                    <p class="text-[9px] font-bold uppercase tracking-[0.2em] text-[#e7c86e]">Panel Penjual</p>
                </div>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-4" aria-label="Navigasi admin">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dasbor', 'icon' => 'dashboard'],
                        ['route' => 'admin.orders.index', 'pattern' => 'admin.orders.*', 'label' => 'Pesanan', 'icon' => 'receipt-text'],
                        ['route' => 'admin.fabrics.index', 'pattern' => 'admin.fabrics.*', 'label' => 'Kain Wastra', 'icon' => 'layers'],
                        ['route' => 'admin.garments.index', 'pattern' => 'admin.garments.*', 'label' => 'Model Busana', 'icon' => 'shirt'],
                        ['route' => 'admin.flyer.index', 'pattern' => 'admin.flyer.*', 'label' => 'Kabar & Brosur', 'icon' => 'newspaper'],
                        ['route' => 'admin.promos.index', 'pattern' => 'admin.promos.*', 'label' => 'Kode Promo', 'icon' => 'ticket'],
                        ['route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'label' => 'Pengaturan Toko', 'icon' => 'settings'],
                    ];
                @endphp
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="admin-nav-link {{ request()->routeIs($item['pattern']) ? 'is-active' : '' }}"
                    >
                        <x-icon :name="$item['icon']" size="17" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-[#e7c86e]/15 px-4 py-4">
                <a href="{{ route('home') }}" class="mb-3 flex items-center gap-2 text-[11px] font-bold text-[#e7c86e] hover:text-[#fbf0cf]" target="_blank" rel="noopener">
                    <x-icon name="external-link" size="13" />
                    Buka Etalase Publik
                </a>
                <div class="flex items-center justify-between gap-2 rounded-xl border border-[#e7c86e]/20 bg-black/20 px-3 py-2">
                    <div class="min-w-0">
                        <p class="truncate text-[11px] font-bold text-[#fbf0cf]">{{ auth()->user()?->name ?? 'Admin' }}</p>
                        <p class="truncate text-[9px] text-[#e7c86e]/70">{{ auth()->user()?->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-full border border-[#e7c86e]/30 text-[#f3df9f] hover:bg-white/10" title="Keluar" aria-label="Keluar dari Panel Penjual">
                            <x-icon name="log-out" size="14" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div data-admin-overlay class="fixed inset-0 z-40 bg-black/55 lg:hidden"></div>

        {{-- Konten utama --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex items-center gap-3 border-b border-[#5a0f24]/10 bg-[#fbf7f1]/90 px-4 py-3 backdrop-blur lg:px-8">
                <button
                    type="button"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-[#5a0f24]/15 bg-white text-[#5a0f24] lg:hidden"
                    data-admin-menu-toggle
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                >
                    <x-icon name="menu" size="18" />
                </button>
                <div class="min-w-0 flex-1">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#a47b1f]">@yield('eyebrow', 'Panel Penjual')</p>
                    <h1 class="truncate text-xl font-black text-[#3b0816] lg:text-2xl" style="font-family: var(--font-display);">@yield('title', 'Dasbor')</h1>
                </div>
                @yield('header-actions')
            </header>

            <main class="flex-1 px-4 py-5 lg:px-8 lg:py-7">
                @if (session('status'))
                    <div data-flash class="mb-5 flex items-start justify-between gap-3 rounded-2xl border border-emerald-600/30 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900" role="status">
                        <span class="flex items-start gap-2"><x-icon name="check-circle" size="18" class="mt-0.5 text-emerald-700" /> <span>{{ session('status') }}</span></span>
                        <button type="button" data-flash-close class="text-emerald-800/70 hover:text-emerald-900" aria-label="Tutup pesan">
                            <x-icon name="x" size="15" />
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-red-600/30 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
                        <p class="mb-1 flex items-center gap-2 font-bold"><x-icon name="alert" size="16" /> Periksa kembali isian berikut:</p>
                        <ul class="ml-6 list-disc space-y-0.5 text-[13px]">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-[#5a0f24]/10 px-4 py-4 text-center text-[11px] text-[#8b746b] lg:px-8">
                Rumah Kain Palembang · Panel Pengelolaan Katalog &amp; Pesanan
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
