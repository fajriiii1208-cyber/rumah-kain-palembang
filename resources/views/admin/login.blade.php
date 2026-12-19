<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#2a0712">
    <title>Masuk Panel Penjual â€” Rumah Kain Palembang</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cpath d='M32 3 58 13v20c0 14-11 23.5-26 29C17 56.5 6 47 6 33V13L32 3Z' fill='%232a0712' stroke='%23d4af37' stroke-width='3'/%3E%3Cpath d='M32 16 46 29H18L32 16Z' fill='%23e7c86e'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        body.admin-login {
            min-height: 100dvh;
            background:
                radial-gradient(60% 50% at 15% 10%, rgba(184, 83, 42, 0.28), transparent 60%),
                radial-gradient(55% 50% at 85% 90%, rgba(212, 175, 55, 0.16), transparent 60%),
                linear-gradient(160deg, #2a0712 0%, #3b0816 50%, #1a040b 100%);
            color: #fbf0cf;
        }
        .admin-login-card {
            background: linear-gradient(180deg, rgba(251, 247, 241, 0.98), rgba(246, 239, 230, 0.98));
            border: 1px solid rgba(212, 175, 55, 0.5);
            box-shadow: 0 34px 80px -30px rgba(0, 0, 0, 0.75), inset 0 1px 0 rgba(255, 255, 255, 0.8);
        }
    </style>
</head>
<body class="admin-login antialiased">
    <main class="flex min-h-dvh items-center justify-center px-4 py-10">
        <div class="w-full max-w-[420px]">
            <div class="mb-6 flex flex-col items-center text-center">
                <x-brand-logo size="lg" />
                <p class="mt-3 text-[10px] font-extrabold uppercase tracking-[0.26em] text-[#e7c86e]">Rumah Kain Palembang</p>
                <h1 class="mt-1 text-3xl font-black text-[#fbf0cf]" style="font-family: var(--font-display);">Panel Penjual</h1>
            </div>

            <div class="admin-login-card rounded-[26px] p-6 sm:p-7">
                <h2 class="text-xl font-black text-[#3b0816]" style="font-family: var(--font-display);">Masuk Pengelola</h2>
                <p class="mt-1 text-[12px] leading-relaxed text-[#8b746b]">Kelola pesanan, katalog kain wastra, model busana, kode promo, dan pengaturan toko.</p>

                @if (session('status'))
                    <div class="mt-4 flex items-start gap-2 rounded-2xl border border-emerald-600/25 bg-emerald-50 px-3.5 py-2.5 text-[12px] font-semibold text-emerald-900" role="status">
                        <x-icon name="check-circle" size="16" class="mt-0.5 text-emerald-700" />
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 flex items-start gap-2 rounded-2xl border border-red-600/25 bg-red-50 px-3.5 py-2.5 text-[12px] text-red-900" role="alert">
                        <x-icon name="alert" size="16" class="mt-0.5 text-red-700" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-5 space-y-4" novalidate>
                    @csrf

                    <div>
                        <label for="admin-email" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Email Admin</label>
                        <input
                            id="admin-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="admin@rumahkainpalembang.test"
                            class="rk-input @error('email') !border-red-500 @enderror"
                        >
                    </div>

                    <div>
                        <label for="admin-password" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Kata Sandi</label>
                        <input
                            id="admin-password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="â€¢â€¢â€¢â€¢â€¢â€¢â€¢â€¢â€¢â€¢"
                            class="rk-input @error('password') !border-red-500 @enderror"
                        >
                    </div>

                    <label for="admin-remember" class="flex cursor-pointer items-center gap-2 text-[12px] font-semibold text-[#5b453d]">
                        <input id="admin-remember" type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                        Ingat sesi saya di perangkat ini
                    </label>

                    <button type="submit" class="brass-btn brass-btn--gold brass-btn--lg brass-btn--block rk-btn-press">
                        <x-icon name="lock" size="16" />
                        Masuk ke Panel Penjual
                    </button>
                </form>

                <div class="mt-5 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-3 text-[11px] leading-relaxed text-[#5b453d]">
                    <p class="font-extrabold uppercase tracking-[0.1em] text-[#a47b1f]">Akun demo seeder</p>
                    <p class="mt-1 font-mono-rk text-[11px] text-[#3b0816]">admin@rumahkainpalembang.test</p>
                    <p class="font-mono-rk text-[11px] text-[#3b0816]">RumahKain#2026</p>
                </div>
            </div>

            <div class="mt-5 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#e7c86e] hover:text-[#fbf0cf]">
                    <x-icon name="arrow-left" size="14" />
                    Kembali ke Etalase Publik
                </a>
            </div>
        </div>
    </main>
</body>
</html>
