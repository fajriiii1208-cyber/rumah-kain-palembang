<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BaseColor;
use App\Models\CabinetBundle;
use App\Models\Fabric;
use App\Models\GarmentStyle;
use App\Models\OrderPackage;
use App\Models\PackagingAddon;
use App\Models\PanelPlacement;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedGarmentStyles();
        $this->seedFabrics();
        $this->seedBaseColors();
        $this->seedPanelPlacements();
        $this->seedOrderPackages();
        $this->seedPackagingAddons();
        $this->seedCabinetBundles();
    }

    private function seedGarmentStyles(): void
    {
        $items = [
            [
                'slug' => 'jaket-tenun-kasual',
                'name' => 'Jaket Kasual Pria Panel Tenun',
                'short_label' => 'Jaket Pria',
                'category' => 'pria',
                'occasion' => 'kasual',
                'description' => 'Jaket kasual pria berkerah rapi dengan panel tenun songket di dada kiri-kanan dan kelim bawah. Potongan relaxed modern, cocok untuk acara santai, kopi sore, hingga tampil beda di akhir pekan.',
                'base_price' => 385000,
                'base_meters' => 2.25,
                'svg_key' => 'jacket_men',
                'accent_hex' => '#6A4428',
                'badge_text' => 'Tren 2026',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'slug' => 'gamis-bridesmaid-asimetris',
                'name' => 'Gamis Bridesmaid Panel Asimetris',
                'short_label' => 'Gamis Panel',
                'category' => 'wanita',
                'occasion' => 'bridesmaid',
                'description' => 'Gamis panjang dengan potongan panel diagonal asimetris dan aksen koin emas di tepinya. Ringan, anggun, dan serasi dipakai rombongan bridesmaid dengan warna dusty pink maupun marun.',
                'base_price' => 345000,
                'base_meters' => 2.75,
                'svg_key' => 'gamis_asymmetric',
                'accent_hex' => '#D89A9E',
                'badge_text' => 'Disc akhir tahun',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'slug' => 'tunik-rok-colorblock',
                'name' => 'Setelan Tunik & Rok Color-Block',
                'short_label' => 'Tunik Set',
                'category' => 'wanita',
                'occasion' => 'kondangan',
                'description' => 'Setelan tunik dan rok panjang dengan pembagian dua warna tegas serta lajur motif tenun di bagian rok. Tampil percaya diri untuk kondangan, arisan keluarga, hingga acara kantor.',
                'base_price' => 425000,
                'base_meters' => 3.00,
                'svg_key' => 'tunic_colorblock',
                'accent_hex' => '#9B1B64',
                'badge_text' => 'Best Seller',
                'sort_order' => 3,
                'is_featured' => true,
            ],
            [
                'slug' => 'sarimbit-resepsi-klasik',
                'name' => 'Paket Sarimbit Resepsi Pasangan',
                'short_label' => 'Sarimbit',
                'category' => 'couple',
                'occasion' => 'kondangan',
                'description' => 'Paket sarimbit resepsi untuk pasangan: kemeja pria dan kebaya-tunik wanita dalam satu komposisi motif yang serasi. Pilihan favorit untuk resepsi pernikahan, tunangan, dan acara keluarga besar.',
                'base_price' => 760000,
                'base_meters' => 4.50,
                'svg_key' => 'sarimbit_pair',
                'accent_hex' => '#B8532A',
                'badge_text' => 'Favorit Resepsi',
                'sort_order' => 4,
                'is_featured' => true,
            ],
            [
                'slug' => 'busana-panggung-runway',
                'name' => 'Blouse Struktur Heritage Runway',
                'short_label' => 'Runway Top',
                'category' => 'wanita',
                'occasion' => 'runway',
                'description' => 'Blouse berstruktur dengan kerah lebar dramatis dan rok panggung heritage. Dibuat untuk panggung peragaan, gala dinner, dan momen istimewa yang menuntut siluet berani.',
                'base_price' => 590000,
                'base_meters' => 2.75,
                'svg_key' => 'runway_structured',
                'accent_hex' => '#6A8BAE',
                'badge_text' => 'Koleksi Eksklusif',
                'sort_order' => 5,
                'is_featured' => false,
            ],
            [
                'slug' => 'kemeja-kondangan-pria',
                'name' => 'Kemeja Lengan Panjang Panel Songket',
                'short_label' => 'Kemeja Pria',
                'category' => 'pria',
                'occasion' => 'kondangan',
                'description' => 'Kemeja lengan panjang pria dengan lajur panel songket vertikal di sisi dada. Rapi untuk kondangan, pengantin pria, hingga seragam keluarga dengan kesan berwibawa.',
                'base_price' => 315000,
                'base_meters' => 2.00,
                'svg_key' => 'shirt_men',
                'accent_hex' => '#B8532A',
                'badge_text' => null,
                'sort_order' => 6,
                'is_featured' => false,
            ],
        ];

        foreach ($items as $item) {
            GarmentStyle::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'image_path' => null,
                    'is_active' => true,
                ]),
            );
        }
    }

    private function seedFabrics(): void
    {
        $items = [
            [
                'cabinet_slot_order' => 1,
                'slug' => 'songket-wa-gambir-jumputan',
                'sku' => 'RKP-KW-001',
                'name' => 'Songket WA Gambir Jumputan',
                'short_label' => 'WA Gambir',
                'origin_type' => 'songket_jumputan',
                'primary_hex' => '#B8532A',
                'secondary_hex' => '#9E3E1D',
                'motif_hex' => '#F3DF9F',
                'price_per_piece' => 265000,
                'price_addon_atelier' => 45000,
                'pattern_key' => 'gambir_diamond',
                'is_featured' => true,
                'story_note' => 'Belah ketupat gambir berpadu titik jumputan krem-emas di atas terakota hangat khas Palembang.',
                'description' => 'Perpaduan songket benang emas dan jumputan gambir dengan motif belah ketupat geometris. Warna terakota hangat memberi kesan hangat dan bersahaja untuk busana kasual maupun kondangan.',
            ],
            [
                'cabinet_slot_order' => 2,
                'slug' => 'songket-marun-sriwijaya',
                'sku' => 'RKP-KW-002',
                'name' => 'Songket Marun Benang Emas',
                'short_label' => 'Marun Emas',
                'origin_type' => 'songket',
                'primary_hex' => '#5A0F24',
                'secondary_hex' => '#3B0716',
                'motif_hex' => '#D4AF37',
                'price_per_piece' => 295000,
                'price_addon_atelier' => 75000,
                'pattern_key' => 'sriwijaya_star',
                'is_featured' => true,
                'story_note' => 'Bintang delapan Sriwijaya berbingkai garis tenun emas di atas marun dalam yang berwibawa.',
                'description' => 'Songket marun dengan ornamen bintang delapan Sriwijaya dan benang emas yang berkilau lembut. Pilihan utama untuk busana resepsi, sarimbit, dan acara adat yang megah.',
            ],
            [
                'cabinet_slot_order' => 3,
                'slug' => 'jumputan-gambir-kopi',
                'sku' => 'RKP-KW-003',
                'name' => 'Jumputan Gambir Cokelat Tua',
                'short_label' => 'Gambir Kopi',
                'origin_type' => 'jumputan',
                'primary_hex' => '#4D2C20',
                'secondary_hex' => '#2E1810',
                'motif_hex' => '#DFC78D',
                'price_per_piece' => 225000,
                'price_addon_atelier' => 0,
                'pattern_key' => 'jumputan_dot',
                'is_featured' => false,
                'story_note' => 'Gugusan titik ikat-celup konsentris organik bernuansa kopi dan gambir yang tenang.',
                'description' => 'Jumputan ikat-celup dengan gugusan titik konsentris organik berwarna cokelat tua dan krem keemasan. Cocok untuk busana pria, jaket, dan kemeja dengan karakter kalem.',
            ],
            [
                'cabinet_slot_order' => 4,
                'slug' => 'tenun-krem-emas-sogan',
                'sku' => 'RKP-KW-004',
                'name' => 'Tenun Panel Krem Emas',
                'short_label' => 'Krem Emas',
                'origin_type' => 'tenun_kombinasi',
                'primary_hex' => '#C9A46B',
                'secondary_hex' => '#6A4428',
                'motif_hex' => '#FBF7F1',
                'price_per_piece' => 255000,
                'price_addon_atelier' => 35000,
                'pattern_key' => 'chevron_gold',
                'is_featured' => true,
                'story_note' => 'Jalur zig-zag tumpal tenun krem dan sogan yang klasik, lembut dipadukan warna apa pun.',
                'description' => 'Tenun kombinasi krem keemasan dengan jalur zig-zag tumpal dan sogan cokelat. Netral, elegan, dan mudah dipadukan dengan warna kain polos apa pun.',
            ],
            [
                'cabinet_slot_order' => 5,
                'slug' => 'songket-magenta-bunga-emas',
                'sku' => 'RKP-KW-005',
                'name' => 'Songket Magenta Aksen Emas',
                'short_label' => 'Magenta Emas',
                'origin_type' => 'songket',
                'primary_hex' => '#9B1B64',
                'secondary_hex' => '#6E0F46',
                'motif_hex' => '#E7C86E',
                'price_per_piece' => 285000,
                'price_addon_atelier' => 65000,
                'pattern_key' => 'magenta_wave',
                'is_featured' => true,
                'story_note' => 'Baris berlian berirama khas kain kondangan magenta dengan aksen emas yang memukau.',
                'description' => 'Songket magenta dengan baris motif berlian berirama dan aksen emas. Menghadirkan kesan mewah dan ceria untuk tunik, gamis, maupun busana panggung.',
            ],
            [
                'cabinet_slot_order' => 6,
                'slug' => 'songket-indigo-pelangi',
                'sku' => 'RKP-KW-006',
                'name' => 'Motif Indigo Ungu-Biru',
                'short_label' => 'Indigo Motif',
                'origin_type' => 'motif_modern',
                'primary_hex' => '#3E4A89',
                'secondary_hex' => '#28305E',
                'motif_hex' => '#D89A9E',
                'price_per_piece' => 270000,
                'price_addon_atelier' => 50000,
                'pattern_key' => 'indigo_lattice',
                'is_featured' => false,
                'story_note' => 'Jala diagonal ungu-biru dengan bunga kecil dusty rose yang modern dan romantis.',
                'description' => 'Motif modern indigo ungu-biru dengan jala diagonal dan aksen bunga kecil dusty rose. Segar untuk busana kerja, seragam komunitas, dan tampilan sehari-hari.',
            ],
            [
                'cabinet_slot_order' => 7,
                'slug' => 'songket-biru-perak-runway',
                'sku' => 'RKP-KW-007',
                'name' => 'Songket Biru Perak Panggung',
                'short_label' => 'Biru Perak',
                'origin_type' => 'songket',
                'primary_hex' => '#6A8BAE',
                'secondary_hex' => '#3E5570',
                'motif_hex' => '#E5ECF4',
                'price_per_piece' => 310000,
                'price_addon_atelier' => 85000,
                'pattern_key' => 'runway_medallion',
                'is_featured' => false,
                'story_note' => 'Medali simetris biru-perak berbingkai rapi, berkilau dingin bak busana panggung.',
                'description' => 'Songket biru perak dengan medali simetris berbingkai rapi. Pilihan istimewa untuk blouse panggung, gala dinner, dan busana eksklusif.',
            ],
            [
                'cabinet_slot_order' => 8,
                'slug' => 'jumputan-rose-malam',
                'sku' => 'RKP-KW-008',
                'name' => 'Jumputan Dusty Rose Tenun',
                'short_label' => 'Dusty Rose',
                'origin_type' => 'jumputan',
                'primary_hex' => '#C98187',
                'secondary_hex' => '#8F4E54',
                'motif_hex' => '#F6EFE6',
                'price_per_piece' => 235000,
                'price_addon_atelier' => 20000,
                'pattern_key' => 'rose_tie_dye',
                'is_featured' => false,
                'story_note' => 'Ikat-celup lembut berlapis dusty pink dan krem, manis untuk seragam bridesmaid.',
                'description' => 'Jumputan dusty rose berlapis krem yang lembut. Sangat pas untuk gamis bridesmaid, tunik, dan seragam keluarga perempuan.',
            ],
            [
                'cabinet_slot_order' => 9,
                'slug' => 'songket-hitam-emas-limar',
                'sku' => 'RKP-KW-009',
                'name' => 'Songket Hitam Limar Emas',
                'short_label' => 'Hitam Limar',
                'origin_type' => 'songket',
                'primary_hex' => '#1E1818',
                'secondary_hex' => '#0F0B0B',
                'motif_hex' => '#D4AF37',
                'price_per_piece' => 305000,
                'price_addon_atelier' => 80000,
                'pattern_key' => 'limar_stripe',
                'is_featured' => false,
                'story_note' => 'Garis tenun emas sejajar di atas hitam pekat, elegan abadi untuk acara malam.',
                'description' => 'Songket hitam limar dengan garis tenun emas sejajar yang tegas. Elegan dan berkelas untuk busana malam, jaket formal, dan seragam acara penting.',
            ],
        ];

        foreach ($items as $item) {
            Fabric::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'meters_per_piece' => 2.00,
                    'width_cm' => 115,
                    'image_path' => null,
                    'cabinet_enabled' => true,
                    'stock_qty' => 24,
                    'is_active' => true,
                    'sort_order' => $item['cabinet_slot_order'],
                ]),
            );
        }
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
                'description' => 'Dua set busana serasi untuk pasangan dengan efisiensi meteran 1,9× dan diskon paket 8%.',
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
                'description' => 'Empat set busana seragam untuk bridesmaid atau keluarga dengan efisiensi meteran 3,75× dan diskon paket 12%.',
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
