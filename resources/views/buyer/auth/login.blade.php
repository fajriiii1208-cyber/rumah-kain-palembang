@extends('buyer.auth.layout')

@section('title', 'Masuk Panel Pembeli')
@section('heading', 'Panel Pembeli')

@section('form')
    <h2 class="text-xl font-black text-[#3b0816]" style="font-family: var(--font-display);">Masuk ke Akun Pembeli</h2>
    <p class="mt-1 text-[12px] leading-relaxed text-[#8b746b]">Masuk untuk melihat pesanan Anda, membuka nota digital, dan melanjutkan rancangan wastra.</p>

    <form method="POST" action="{{ route('buyer.login.submit') }}" class="mt-5 space-y-4" novalidate>
        @csrf

        <div>
            <label for="buyer-login-email" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Email</label>
            <input
                id="buyer-login-email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
                class="rk-input @error('email') !border-red-500 @enderror"
            >
        </div>

        <div>
            <label for="buyer-login-password" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Kata Sandi</label>
            <input
                id="buyer-login-password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••••"
                class="rk-input @error('password') !border-red-500 @enderror"
            >
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="buyer-login-remember" class="flex cursor-pointer items-center gap-2 text-[12px] font-semibold text-[#5b453d]">
                <input id="buyer-login-remember" type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-[#5a0f24]/30 accent-[#5a0f24]">
                Ingat sesi saya
            </label>
            <a href="{{ route('buyer.register') }}" class="text-[11.5px] font-bold text-[#5a0f24] underline decoration-dotted">Belum punya akun? Daftar</a>
        </div>

        <button type="submit" class="brass-btn brass-btn--gold brass-btn--lg brass-btn--block rk-btn-press">
            <x-icon name="lock" size="16" />
            Masuk ke Panel Pembeli
        </button>
    </form>

    <div class="mt-5 flex items-start gap-2 rounded-2xl border border-[#5a0f24]/10 bg-white/55 px-3.5 py-3 text-[11px] leading-relaxed text-[#5b453d]">
        <x-icon name="info" size="15" class="mt-0.5 shrink-0 text-[#a47b1f]" />
        <span>Panel Pembeli hanya dapat diakses setelah masuk. Jangan bagikan email dan kata sandi akun Anda kepada siapa pun.</span>
    </div>
@endsection
