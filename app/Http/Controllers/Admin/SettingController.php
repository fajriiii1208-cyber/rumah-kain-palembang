<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const EDITABLE_KEYS = [
        'store_name',
        'instagram_handle',
        'whatsapp_number',
        'store_city',
        'pickup_address',
        'pickup_hours',
        'promo_banner_text',
        'price_disclaimer',
    ];

    public function index(): View
    {
        $settings = StoreSetting::query()->whereIn('key', self::EDITABLE_KEYS)->orderBy('id')->get()->keyBy('key');

        return view('admin.settings.index', [
            'settings' => $settings,
            'keys' => self::EDITABLE_KEYS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'instagram_handle' => ['required', 'string', 'max:80'],
            'whatsapp_number' => ['required', 'string', 'max:24', 'regex:/^[0-9+\-\s]{8,24}$/'],
            'store_city' => ['required', 'string', 'max:80'],
            'pickup_address' => ['required', 'string', 'max:500'],
            'pickup_hours' => ['required', 'string', 'max:120'],
            'promo_banner_text' => ['nullable', 'string', 'max:255'],
            'price_disclaimer' => ['nullable', 'string', 'max:255'],
        ], [
            'whatsapp_number.regex' => 'Nomor WhatsApp toko hanya boleh berisi angka, spasi, tanda hubung, atau awalan + (contoh 6281200000000).',
        ]);

        foreach (self::EDITABLE_KEYS as $key) {
            $existing = StoreSetting::query()->where('key', $key)->first();
            StoreSetting::setValue(
                $key,
                $validated[$key] ?? '',
                $existing?->group ?? 'general',
                $existing?->label,
            );
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('status', 'Pengaturan toko berhasil disimpan.');
    }
}
