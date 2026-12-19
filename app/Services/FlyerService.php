<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\FlyerCard;
use App\Models\FlyerSection;
use App\Models\StoreSetting;
use Illuminate\Support\Facades\Storage;

class FlyerService
{
    /**
     * Kunci pengaturan halaman kabar di tabel store_settings (grup "flyer").
     *
     * @var list<string>
     */
    public const SETTING_KEYS = [
        'flyer_kicker',
        'flyer_title',
        'flyer_date_range',
        'flyer_subtitle',
        'flyer_cta_text',
        'flyer_cta_url',
        'flyer_info_title',
        'flyer_info_text',
        'flyer_hero_image_path',
    ];

    /**
     * Nilai bawaan bila kunci belum pernah disimpan penjual.
     *
     * @var array<string, string>
     */
    public const SETTING_DEFAULTS = [
        'flyer_kicker' => 'Kabar Mingguan',
        'flyer_title' => 'Temukan Pilihan Minggu Ini',
        'flyer_date_range' => 'Edisi Minggu Ini',
        'flyer_subtitle' => 'Racikan wastra, busana, dan paket hadiah pilihan dari Rumah Kain Palembang.',
        'flyer_cta_text' => 'Mulai Merancang',
        'flyer_cta_url' => '/?mode=atelier',
        'flyer_info_title' => 'Layanan & Pengiriman',
        'flyer_info_text' => "Pesanan dirancang lewat Meja Rancang atau Lemari Hampers, lalu dikonfirmasi melalui WhatsApp.\nPengiriman tersedia ke seluruh Indonesia atau ambil langsung di butik Palembang.",
        'flyer_hero_image_path' => '',
    ];

    /**
     * @var list<string>
     */
    private const STORE_KEYS = [
        'store_name',
        'whatsapp_number',
        'instagram_handle',
        'store_city',
        'pickup_address',
        'pickup_hours',
    ];

    /**
     * Pengaturan header halaman kabar (sudah digabung dengan nilai bawaan).
     *
     * @return array<string, string|null>
     */
    public function header(): array
    {
        $saved = StoreSetting::query()
            ->whereIn('key', self::SETTING_KEYS)
            ->pluck('value', 'key');

        $header = [];

        foreach (self::SETTING_DEFAULTS as $key => $default) {
            $header[$key] = $saved->has($key)
                ? (string) ($saved->get($key) ?? '')
                : $default;
        }

        $header['hero_image_url'] = $this->publicImageUrl($header['flyer_hero_image_path']);

        return $header;
    }

    /**
     * Identitas toko untuk header & footer halaman kabar.
     *
     * @return array<string, string>
     */
    public function storeInfo(): array
    {
        $saved = StoreSetting::query()
            ->whereIn('key', self::STORE_KEYS)
            ->pluck('value', 'key');

        $value = static function (string $key, string $default) use ($saved): string {
            $stored = $saved->get($key);

            return filled($stored) ? (string) $stored : $default;
        };

        return [
            'store_name' => $value('store_name', (string) config('rumahkain.store_name')),
            'whatsapp_number' => $value('whatsapp_number', (string) config('rumahkain.whatsapp_number')),
            'instagram_handle' => $value('instagram_handle', (string) config('rumahkain.instagram_handle')),
            'store_city' => $value('store_city', (string) config('rumahkain.city')),
            'pickup_address' => $value('pickup_address', 'Butik Rumah Kain Palembang'),
            'pickup_hours' => $value('pickup_hours', 'Senin–Sabtu, 09.00–20.00 WIB'),
        ];
    }

    /**
     * Data lengkap halaman publik /kabar: header, identitas toko, kartu sorotan, dan bagian rak belanja.
     *
     * @return array<string, mixed>
     */
    public function getPublicData(): array
    {
        $cards = FlyerCard::query()->active()->ordered()->get();

        $sections = FlyerSection::query()
            ->active()
            ->ordered()
            ->with(['items' => static function ($query): void {
                $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
            }])
            ->get();

        return [
            'header' => $this->header(),
            'store' => $this->storeInfo(),
            'largeCards' => $cards->where('size', 'large')->values(),
            'smallCards' => $cards->where('size', 'small')->values(),
            'sections' => $sections,
        ];
    }

    private function publicImageUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        $disk = Storage::disk('public');

        return $disk->exists($path) ? $disk->url($path) : null;
    }
}
