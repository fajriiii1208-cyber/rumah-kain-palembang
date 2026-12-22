<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BaseColor;
use App\Models\CabinetBundle;
use App\Models\OrderPackage;
use App\Models\PackagingAddon;
use App\Models\PanelPlacement;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Hanya mengisi opsi struktural (warna, panel, paket, addon, bundle).
     * Kain wastra & model busana sengaja dikosongkan agar diisi sendiri oleh penjual.
     */
    public function run(): void
    {
        $this->seedBaseColors();
        $this->seedPanelPlacements();
        $this->seedOrderPackages();
        $this->seedPackagingAddons();
        $this->seedCabinetBundles();
    }
    private function seedBaseColors(): void
    {
        $items = [
            [
                'slug' => 'terakota-gambir',
                'name' => 'Terakota Gambir',
                'short_label' => 'Terakota',
                'hex_code' => '#B8532A',
                'shadow_hex' => '#7B2E14',
                'ink_contrast_hex' => '#FBF7F1',
                'swatch_family' => 'hangat',
                'price_delta' => 0,
                'sort_order' => 1,
            ],
            [
                'slug' => 'marun-heritage',
                'name' => 'Marun Heritage',
                'short_label' => 'Marun',
                'hex_code' => '#5A0F24',
                'shadow_hex' => '#29040E',
                'ink_contrast_hex' => '#FBF7F1',
                'swatch_family' => 'elegan',
                'price_delta' => 0,
                'sort_order' => 2,
            ],
            [
                'slug' => 'dusty-pink',
                'name' => 'Dusty Pink',
                'short_label' => 'Dusty Pink',
                'hex_code' => '#D89A9E',
                'shadow_hex' => '#9B6166',
                'ink_contrast_hex' => '#1C1311',
                'swatch_family' => 'pastel',
                'price_delta' => 0,
                'sort_order' => 3,
            ],
            [
                'slug' => 'cokelat-kayu',
                'name' => 'Cokelat Kayu',
                'short_label' => 'Cokelat',
                'hex_code' => '#6A4428',
                'shadow_hex' => '#3A2419',
                'ink_contrast_hex' => '#FBF7F1',
                'swatch_family' => 'hangat',
                'price_delta' => 0,
                'sort_order' => 4,
            ],
            [
                'slug' => 'magenta-anggun',
                'name' => 'Magenta Anggun',
                'short_label' => 'Magenta',
                'hex_code' => '#9B1B64',
                'shadow_hex' => '#600E3D',
                'ink_contrast_hex' => '#FBF7F1',
                'swatch_family' => 'elegan',
                'price_delta' => 15000,
                'sort_order' => 5,
            ],
            [
                'slug' => 'biru-perak-muda',
                'name' => 'Biru Perak',
                'short_label' => 'Biru Perak',
                'hex_code' => '#92ABC2',
                'shadow_hex' => '#586E84',
                'ink_contrast_hex' => '#1C1311',
                'swatch_family' => 'pastel',
                'price_delta' => 20000,
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            BaseColor::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_active' => true]),
            );
        }
    }

    private function seedPanelPlacements(): void
    {
        $items = [
            [
                'slug' => 'panel-dada-jaket',
                'name' => 'Panel Dada & Kelim Bawah',
                'short_label' => 'Dada & Kelim',
                'description' => 'Motif tenun ditempatkan pada panel dada kiri-kanan dan kelim bawah busana, memberi fokus pada area wajah dan kaki.',
                'compatible_categories' => ['pria', 'couple'],
                'extra_meters' => 0.25,
                'price_delta' => 25000,
                'svg_overlay_key' => 'overlay_chest_hem',
                'sort_order' => 1,
            ],
            [
                'slug' => 'panel-asimetris-vertikal',
                'name' => 'Potongan Vertikal Asimetris',
                'short_label' => 'Asimetris',
                'description' => 'Panel motif memotong diagonal dari bahu kanan ke kelim kiri untuk siluet dinamis dan modern.',
                'compatible_categories' => ['pria', 'wanita', 'couple'],
                'extra_meters' => 0.25,
                'price_delta' => 20000,
                'svg_overlay_key' => 'overlay_asymmetric',
                'sort_order' => 2,
            ],
            [
                'slug' => 'colorblock-belah-tengah',
                'name' => 'Color-Block Belah Tengah',
                'short_label' => 'Color-Block',
                'description' => 'Busana dibelah dua warna dengan satu sisi berpanel motif penuh, menciptakan kontras tegas nan elegan.',
                'compatible_categories' => ['wanita', 'couple'],
                'extra_meters' => 0.50,
                'price_delta' => 45000,
                'svg_overlay_key' => 'overlay_colorblock',
                'sort_order' => 3,
            ],
            [
                'slug' => 'aksen-rok-lajur',
                'name' => 'Aksen Lajur Rok & Manset',
                'short_label' => 'Lajur Rok',
                'description' => 'Lajur motif memanjang pada rok dan manset lengan, memberi aksen etnik yang lembut dan proporsional.',
                'compatible_categories' => ['wanita', 'couple', 'kain'],
                'extra_meters' => 0.35,
                'price_delta' => 30000,
                'svg_overlay_key' => 'overlay_skirt_cuff',
                'sort_order' => 4,
            ],
            [
                'slug' => 'bingkai-kerah-panggung',
                'name' => 'Bingkai Kerah Lebar Struktur',
                'short_label' => 'Kerah Panggung',
                'description' => 'Motif membingkai kerah lebar berstruktur dan bahu, menghadirkan kesan panggung yang dramatis.',
                'compatible_categories' => ['wanita'],
                'extra_meters' => 0.50,
                'price_delta' => 65000,
                'svg_overlay_key' => 'overlay_runway_collar',
                'sort_order' => 5,
            ],
        ];

        foreach ($items as $item) {
            PanelPlacement::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_active' => true]),
            );
        }
    }

    private function seedOrderPackages(): void
    {
        $items = [
            [
                'slug' => 'kain-satuan',
                'name' => 'Potongan Kain Satuan',
                'short_label' => 'Kain Satuan',
                'description' => 'Satu set potongan kain sesuai kebutuhan meteran. Tanpa jasa jahit, cocok bila Anda memiliki penjahit langganan sendiri.',
                'multiplier_sets' => 1,
                'meter_multiplier' => 1.00,
                'discount_percent' => 0,
                'tailoring_fee_per_set' => 0,
                'requires_tailoring' => false,
                'badge_text' => null,
                'sort_order' => 1,
            ],
            [
                'slug' => 'set-jahit-eksklusif',
                'name' => 'Kain + Jasa Pola & Jahit',
                'short_label' => 'Jahit Eksklusif',
                'description' => 'Kain wastra pilihan Anda ditambah jasa pembuatan pola dan jahit rapi oleh penjahit mitra Rumah Kain Palembang.',
                'multiplier_sets' => 1,
                'meter_multiplier' => 1.00,
                'discount_percent' => 0,
                'tailoring_fee_per_set' => 195000,
                'requires_tailoring' => true,
                'badge_text' => 'Siap Pakai',
                'sort_order' => 2,
            ],
            [
                'slug' => 'paket-sarimbit-couple',
                'name' => 'Paket Sarimbit Pasangan',
                'short_label' => 'Sarimbit Couple',
                'description' => 'Dua set busana serasi untuk pasangan dengan efisiensi meteran 1,9Ã— dan diskon paket 8%.',
                'multiplier_sets' => 2,
                'meter_multiplier' => 1.90,
                'discount_percent' => 8,
                'tailoring_fee_per_set' => 0,
                'requires_tailoring' => false,
                'badge_text' => 'Favorit Resepsi',
                'sort_order' => 3,
            ],
            [
                'slug' => 'paket-bridesmaid-keluarga',
                'name' => 'Paket Seragam / Bridesmaid 4 Set',
                'short_label' => 'Bridesmaid 4 Set',
                'description' => 'Empat set busana seragam untuk bridesmaid atau keluarga dengan efisiensi meteran 3,75Ã— dan diskon paket 12%.',
                'multiplier_sets' => 4,
                'meter_multiplier' => 3.75,
                'discount_percent' => 12,
                'tailoring_fee_per_set' => 0,
                'requires_tailoring' => false,
                'badge_text' => 'Disc akhir tahun',
                'sort_order' => 4,
            ],
        ];

        foreach ($items as $item) {
            OrderPackage::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_active' => true]),
            );
        }
    }

    private function seedPackagingAddons(): void
    {
        $items = [
            [
                'slug' => 'hardbox-marun-emas',
                'name' => 'Hardbox Marun Eksklusif Berpita Emas',
                'short_label' => 'Hardbox Marun',
                'addon_type' => 'packaging',
                'description' => 'Kotak keras marun dengan logo timbul dan pita silang emas. Kemasan default yang elegan untuk semua rancangan.',
                'price' => 0,
                'box_color_hex' => '#5A0F24',
                'ribbon_hex' => '#D4AF37',
                'svg_key' => 'box_maroon',
                'is_default' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'kotak-besek-songket',
                'name' => 'Box Kayu Hangat & Pita Terakota',
                'short_label' => 'Box Kayu',
                'addon_type' => 'packaging',
                'description' => 'Kotak kayu hangat berwarna cokelat tua dengan pita terakota, memberi kesan rustic heritage.',
                'price' => 35000,
                'box_color_hex' => '#3A2419',
                'ribbon_hex' => '#C8643A',
                'svg_key' => 'box_walnut',
                'is_default' => false,
                'sort_order' => 2,
            ],
            [
                'slug' => 'selendang-serasi',
                'name' => 'Tambah Selendang Jumputan Serasi',
                'short_label' => 'Selendang',
                'addon_type' => 'accessory',
                'description' => 'Selendang jumputan senada kain utama untuk melengkapi penampilan saat acara istimewa.',
                'price' => 135000,
                'box_color_hex' => '#5A0F24',
                'ribbon_hex' => '#D4AF37',
                'svg_key' => 'addon_shawl',
                'is_default' => false,
                'sort_order' => 3,
            ],
            [
                'slug' => 'bros-koin-emas',
                'name' => 'Aksen Kancing & Koin Emas (6 pcs)',
                'short_label' => 'Koin Emas',
                'addon_type' => 'accessory',
                'description' => 'Enam kancing koin emas untuk mempertegas detail kerah, manset, atau tepi panel busana.',
                'price' => 55000,
                'box_color_hex' => '#5A0F24',
                'ribbon_hex' => '#E7C86E',
                'svg_key' => 'addon_coins',
                'is_default' => false,
                'sort_order' => 4,
            ],
            [
                'slug' => 'kartu-ucapan-kaligrafi',
                'name' => 'Kartu Ucapan Linen & Segel Emas',
                'short_label' => 'Kartu Ucapan',
                'addon_type' => 'card',
                'description' => 'Kartu ucapan kertas linen dengan segel lilin emas, cocok untuk hadiah dan bingkisan istimewa.',
                'price' => 18000,
                'box_color_hex' => '#5A0F24',
                'ribbon_hex' => '#D4AF37',
                'svg_key' => 'addon_card',
                'is_default' => false,
                'sort_order' => 5,
            ],
        ];

        foreach ($items as $item) {
            PackagingAddon::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_active' => true]),
            );
        }
    }

    private function seedCabinetBundles(): void
    {
        $items = [
            [
                'slug' => 'hampers-seragam-6',
                'name' => 'Paket 6 Gulungan Wastra',
                'subtitle' => 'Pilih bebas 6 kombinasi Songket & Jumputan',
                'slots_count' => 6,
                'bundle_price' => 1450000,
                'compare_at_price' => 1690000,
                'packaging_label' => 'Hardbox Marun Eksklusif Berpita Emas',
                'pickup_location' => 'Butik Rumah Kain Palembang',
                'is_default' => true,
            ],
            [
                'slug' => 'hampers-kado-6-ekonomis',
                'name' => 'Hampers 6 Kain Seragam Hemat',
                'subtitle' => 'Pilihan ekonomis untuk suvenir & bridesmaid',
                'slots_count' => 6,
                'bundle_price' => 1290000,
                'compare_at_price' => 1470000,
                'packaging_label' => 'Box Kayu Hangat & Pita Terakota',
                'pickup_location' => 'Butik Rumah Kain Palembang',
                'is_default' => false,
            ],
        ];

        foreach ($items as $item) {
            CabinetBundle::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_active' => true]),
            );
        }
    }
}
