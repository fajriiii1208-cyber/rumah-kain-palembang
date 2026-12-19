<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlyerCard;
use App\Models\FlyerSection;
use App\Models\StoreSetting;
use App\Services\FlyerService;
use App\Support\FlyerImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlyerController extends Controller
{
    public function __construct(private readonly FlyerService $flyer)
    {
    }

    public function index(): View
    {
        return view('admin.flyer.index', [
            'header' => $this->flyer->header(),
            'cards' => FlyerCard::query()->ordered()->get(),
            'sections' => FlyerSection::query()
                ->ordered()
                ->withCount([
                    'items',
                    'items as active_items_count' => static fn ($query) => $query->where('is_active', true),
                ])
                ->get(),
        ]);
    }

    public function updateHeader(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kicker' => ['nullable', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:120'],
            'date_range' => ['nullable', 'string', 'max:80'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:60'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'info_title' => ['nullable', 'string', 'max:100'],
            'info_text' => ['nullable', 'string', 'max:1000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_hero_image' => ['sometimes', 'boolean'],
        ], array_merge([
            'title.required' => 'Judul utama halaman kabar wajib diisi.',
            'title.max' => 'Judul utama maksimal 120 karakter.',
        ], FlyerImage::messages('hero_image', 'gambar header')));

        $map = [
            'flyer_kicker' => ['kicker', 'Label Kecil (Kicker)'],
            'flyer_title' => ['title', 'Judul Utama'],
            'flyer_date_range' => ['date_range', 'Rentang Tanggal / Edisi'],
            'flyer_subtitle' => ['subtitle', 'Subjudul'],
            'flyer_cta_text' => ['cta_text', 'Teks Tombol Utama'],
            'flyer_cta_url' => ['cta_url', 'Tautan Tombol Utama'],
            'flyer_info_title' => ['info_title', 'Judul Info Layanan'],
            'flyer_info_text' => ['info_text', 'Isi Info Layanan'],
        ];

        foreach ($map as $settingKey => [$field, $label]) {
            StoreSetting::setValue($settingKey, $validated[$field] ?? null, 'flyer', $label);
        }

        $currentPath = StoreSetting::getValue('flyer_hero_image_path');

        if ($request->hasFile('hero_image')) {
            FlyerImage::delete($currentPath);
            StoreSetting::setValue('flyer_hero_image_path', FlyerImage::store($request->file('hero_image'), 'flyer/hero'), 'flyer', 'Gambar Header Kabar');
        } elseif ($request->boolean('remove_hero_image')) {
            FlyerImage::delete($currentPath);
            StoreSetting::setValue('flyer_hero_image_path', null, 'flyer', 'Gambar Header Kabar');
        }

        return redirect()
            ->route('admin.flyer.index')
            ->with('status', 'Header halaman kabar berhasil diperbarui.');
    }
}
