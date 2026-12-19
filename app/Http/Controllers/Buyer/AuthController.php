<?php

declare(strict_types=1);

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
    ) {
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('buyer')->check()) {
            return redirect()->route('buyer.dashboard');
        }

        return view('buyer.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = Str::lower(trim((string) $credentials['email']));
        $remember = $request->boolean('remember');

        if (! Auth::guard('buyer')->attempt([
            'email' => $email,
            'password' => (string) $credentials['password'],
        ], $remember)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('buyer.dashboard'))
            ->with('status', 'Selamat datang kembali di Panel Pembeli.');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::guard('buyer')->check()) {
            return redirect()->route('buyer.dashboard');
        }

        return view('buyer.auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $payload = [
            'name' => trim((string) $request->input('name', '')),
            'email' => Str::lower(trim((string) $request->input('email', ''))),
            'phone' => $this->orderService->normalizePhone((string) $request->input('phone', '')),
            'password' => (string) $request->input('password', ''),
            'password_confirmation' => (string) $request->input('password_confirmation', ''),
        ];

        $validator = Validator::make($payload, [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('buyers', 'email')],
            'phone' => ['required', 'string', 'regex:/^628\d{7,12}$/', Rule::unique('buyers', 'phone')],
            'password' => ['required', 'string', 'min:8', 'max:100', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap terlalu panjang.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email terlalu panjang.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Nomor WhatsApp tidak valid. Contoh: 0812-3456-7890.',
            'phone.unique' => 'Nomor WhatsApp ini sudah terdaftar. Silakan masuk.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.max' => 'Kata sandi terlalu panjang.',
            'password.confirmed' => 'Ulangi kata sandi tidak cocok.',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $buyer = Buyer::query()->create([
            'name' => $payload['name'],
            'email' => $payload['email'],
            'phone' => $payload['phone'],
            'password' => $payload['password'],
        ]);

        Auth::guard('buyer')->login($buyer, true);
        $request->session()->regenerate();

        return redirect()->intended(route('buyer.dashboard'))
            ->with('status', 'Akun pembeli berhasil dibuat. Selamat datang, '.$buyer->name.'.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('buyer')->logout();

        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('buyer.login')
            ->with('status', 'Anda telah keluar dari Panel Pembeli.');
    }
}
