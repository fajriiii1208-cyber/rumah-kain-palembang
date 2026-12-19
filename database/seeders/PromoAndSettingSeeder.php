<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\PromoCode;
use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class PromoAndSettingSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'code' => 'AKHIRTAHUN',
                'title' => 'Diskon Akhir Tahun 10%',
                'description' => 'Potongan 10% untuk semua rancangan, maksimal Rp250.000.',
                'discount_type' => 'percent',
                'discount_value' => 10,
                'min_subtotal' => 400000,
                'max_discount' => 250000,
                'applies_to_mode' => 'all',
                'usage_limit' => null,
                'used_count' => 0,
                'starts_at' => '2026-12-01 00:00:00',
                'ends_at' => '2027-01-15 23:59:59',
                'is_active' => true,
            ],
            [
                'code' => 'SARIMBIT50',
                'title' => 'Potongan Sarimbit Rp50.000',
                'description' => 'Potongan langsung Rp50.000 untuk Mode Meja Rancang minimal belanja Rp650.000.',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'min_subtotal' => 650000,
                'max_discount' => null,
                'applies_to_mode' => 'atelier',
                'usage_limit' => null,
                'used_count' => 0,
                'starts_at' => '2026-01-01 00:00:00',
                'ends_at' => '2027-12-31 23:59:59',
                'is_active' => true,
            ],
            [
                'code' => 'HAMPERS75',
                'title' => 'Hemat Hampers 6 Gulungan',
                'description' => 'Potongan langsung Rp75.000 untuk Lemari Hampers 6 Gulungan minimal Rp1.200.000.',
                'discount_type' => 'fixed',
                'discount_value' => 75000,
                'min_subtotal' => 1200000,
                'max_discount' => null,
                'applies_to_mode' => 'cabinet',
                'usage_limit' => null,
                'used_count' => 0,
                'starts_at' => '2026-01-01 00:00:00',
                'ends_at' => '2027-12-31 23:59:59',
                'is_active' => true,
            ],
        ];

        foreach ($promos as $promo) {
            PromoCode::query()->updateOrCreate(
                ['code' => $promo['code']],
                $promo,
            );
        }

        $settings = [
            ['key' => 'store_name', 'value' => config('rumahkain.store_name'), 'group' => 'brand', 'label' => 'Nama Toko'],
            ['key' => 'instagram_handle', 'value' => config('rumahkain.instagram_handle'), 'group' => 'brand', 'label' => 'Akun Instagram'],
            ['key' => 'whatsapp_number', 'value' => config('rumahkain.whatsapp_number'), 'group' => 'contact', 'label' => 'Nomor WhatsApp Toko'],
            ['key' => 'store_city', 'value' => config('rumahkain.city'), 'group' => 'contact', 'label' => 'Kota Toko'],
            ['key' => 'pickup_address', 'value' => 'Butik Rumah Kain Palembang (atur alamat lengkap via Panel Admin)', 'group' => 'contact', 'label' => 'Alamat Butik (Ambil di Butik)'],
            ['key' => 'pickup_hours', 'value' => 'Senin–Sabtu, 09.00–20.00 WIB', 'group' => 'contact', 'label' => 'Jam Operasional Butik'],
            ['key' => 'promo_banner_text', 'value' => 'Disc akhir tahun · Gunakan kode AKHIRTAHUN untuk potongan 10%', 'group' => 'promo', 'label' => 'Teks Pita Promo'],
            ['key' => 'price_disclaimer', 'value' => 'Harga katalog adalah estimasi awal dan dapat diperbarui melalui Panel Admin.', 'group' => 'general', 'label' => 'Catatan Harga'],
        ];

        foreach ($settings as $setting) {
            StoreSetting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting,
            );
        }
    }
}
