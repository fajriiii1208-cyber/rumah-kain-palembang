@extends('buyer.auth.layout')

@section('title', 'Daftar Akun Pembeli')
@section('heading', 'Panel Pembeli')

@section('form')
    <h2 class="text-xl font-black text-[#3b0816]" style="font-family: var(--font-display);">Buat Akun Pembeli</h2>
    <p class="mt-1 text-[12px] leading-relaxed text-[#8b746b]">Daftar gratis untuk menyimpan riwayat pesanan dan membuka kembali nota digital Anda dengan aman.</p>

    <form method="POST" action="{{ route('buyer.register.submit') }}" class="mt-5 space-y-4" novalidate>
        @csrf

        <div>
            <label for="buyer-register-name" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Nama Lengkap</label>
            <input
                id="buyer-register-name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Nama sesuai pesanan"
                class="rk-input @error('name') !border-red-500 @enderror"
            >
        </div>

        <div>
            <label for="buyer-register-email" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Email</label>
            <input
                id="buyer-register-email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="nama@email.com"
                class="rk-input @error('email') !border-red-500 @enderror"
            >
        </div>

        <div>
            <label for="buyer-register-phone" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Nomor WhatsApp</label>
            <input
                id="buyer-register-phone"
                type="tel"
                name="phone"
                value="{{ old('phone') }}"
                required
                autocomplete="tel"
                placeholder="0812-3456-7890"
                class="rk-input @error('phone') !border-red-500 @enderror"
            >
            <p class="mt-1 text-[10.5px] text-[#8b746b]">Dipakai untuk konfirmasi pesanan via WhatsApp.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="buyer-register-password" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Kata Sandi</label>
                <input
                    id="buyer-register-password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="rk-input @error('password') !border-red-500 @enderror"
                >
            </div>
            <div>
                <label for="buyer-register-password-confirmation" class="mb-1.5 block text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#5b453d]">Ulangi Kata Sandi</label>
                <input
                    id="buyer-register-password-confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi"
                    class="rk-input"
                >
            </div>
        </div>

        <button type="submit" class="brass-btn brass-btn--gold brass-btn--lg brass-btn--block rk-btn-press">
            <x-icon name="user" size="16" />
            Daftar &amp; Masuk
        </button>
    </form>

    <p class="mt-5 text-center text-[12px] font-semibold text-[#5b453d]">
        Sudah punya akun?
        <a href="{{ route('buyer.login') }}" class="font-bold text-[#5a0f24] underline decoration-dotted">Masuk di sini</a>
    </p>
@endsection
