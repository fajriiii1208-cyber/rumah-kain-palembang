<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\FlyerCard;
use App\Models\FlyerItem;
use App\Models\FlyerSection;
use App\Models\StoreSetting;
use App\Services\FlyerService;
use Illuminate\Database\Seeder;

class FlyerSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedHeaderSettings();
        $this->seedCards();
        $this->seedSections();
    }

    private function seedHeaderSettings(): void
    {
        $labels = [
            'flyer_kicker' => 'Label Kecil (Kicker)',
            'flyer_title' => 'Judul Utama',
            'flyer_date_range' => 'Rentang Tanggal / Edisi',
            'flyer_subtitle' => 'Subjudul',
            'flyer_cta_text' => 'Teks Tombol Utama',
            'flyer_cta_url' => 'Tautan Tombol Utama',
            'flyer_info_title' => 'Judul Info Layanan',
            'flyer_info_text' => 'Isi Info Layanan',
        ];

        foreach ($labels as $key => $label) {
            StoreSetting::query()->firstOrCreate(
                ['key' => $key],
                [
                    'value' => FlyerService::SETTING_DEFAULTS[$key] ?? '',
                    'group' => 'flyer',
                    'label' => $label,
                ],
            );
        }
    }

    private function seedCards(): void
    {
        $cards = [
            [
                'size' => 'large',
                'badge_text' => 'Promo Akhir Tahun',
                'badge_tone' => 'red',
                'title' => 'Diskon Akhir Tahun',
                'subtitle' => 'Potongan spesial untuk wastra pilihan hingga akhir edisi.',
                'link_url' => '/?mode=atelier&promo=AKHIRTAHUN',
                'sort_order' => 10,
            ],
            [
                'size' => 'large',
                'badge_text' => 'Koleksi Terbatas',
                'badge_tone' => 'gold',
                'title' => 'Songket & Tenun Pilihan',
                'subtitle' => 'Motif klasik dan kontemporer dari para perajin Palembang.',
                'link_url' => '#seksi-songket-terbaru',
                'sort_order' => 20,
            ],
            [
                'size' => 'large',
                'badge_text' => 'Paket Hadiah',
                'badge_tone' => 'red',
                'title' => 'Hampers Wastra Istimewa',
                'subtitle' => 'Enam gulungan kain pilihan dalam kotak hadiah premium.',
                'link_url' => '/?mode=cabinet',
                'sort_order' => 30,
            ],
            [
                'size' => 'small',
                'badge_text' => 'Wastra Pilihan',
                'badge_tone' => 'black',
                'title' => 'Songket Palembang',
                'subtitle' => 'Tenun benang emas khas Palembang.',
                'link_url' => '#seksi-songket-terbaru',
                'sort_order' => 40,
            ],
            [
                'size' => 'small',
                'badge_text' => 'Promo Akhir Tahun',
                'badge_tone' => 'red',
                'title' => 'Hemat hingga 10%',
                'subtitle' => 'Gunakan kode AKHIRTAHUN di Meja Rancang.',
                'link_url' => '/?mode=atelier&promo=AKHIRTAHUN',
                'sort_order' => 50,
            ],
            [
                'size' => 'small',
                'badge_text' => 'Busana Siap Pakai',
                'badge_tone' => 'green',
                'title' => 'Busana Koleksi',
                'subtitle' => 'Gamis, tunik, jaket, hingga kemeja panel.',
                'link_url' => '#seksi-busana-pilihan',
                'sort_order' => 60,
            ],
            [
                'size' => 'small',
                'badge_text' => 'Koleksi Baru',
                'badge_tone' => 'blue',
                'title' => 'Tenun Terbaru',
                'subtitle' => 'Warna segar untuk busana sehari-hari.',
                'link_url' => '#seksi-jumputan-warna',
                'sort_order' => 70,
            ],
            [
                'size' => 'small',
                'badge_text' => 'Hampers',
                'badge_tone' => 'gold',
                'title' => 'Lemari Hampers',
                'subtitle' => 'Susun sendiri kombinasi kain hadiah.',
                'link_url' => '/?mode=cabinet',
                'sort_order' => 80,
            ],
            [
                'size' => 'small',
                'badge_text' => 'Jumputan',
                'badge_tone' => 'green',
                'title' => 'Warna Lembut',
                'subtitle' => 'Ikat-celup dusty rose dan kopi gambir.',
                'link_url' => '#seksi-jumputan-warna',
                'sort_order' => 90,
            ],
            [
                'size' => 'small',
                'badge_text' => 'Rancang Sendiri',
                'badge_tone' => 'black',
                'title' => 'Meja Rancang',
                'subtitle' => 'Pilih busana, kain, warna, dan panel.',
                'link_url' => '/?mode=atelier',
                'sort_order' => 100,
            ],
            [
                'size' => 'small',
                'badge_text' => 'Terbatas',
                'badge_tone' => 'red',
                'title' => 'Koleksi Klasik',
                'subtitle' => 'Hitam limar emas untuk acara malam.',
                'link_url' => '#seksi-songket-terbaru',
                'sort_order' => 110,
            ],
        ];

        foreach ($cards as $card) {
            FlyerCard::query()->firstOrCreate(
                ['title' => $card['title']],
                array_merge($card, [
                    'image_path' => null,
                    'is_active' => true,
                ]),
            );
        }
    }

    private function seedSections(): void
    {
        $sections = [
            [
                'anchor' => 'promo-akhir-tahun',
                'nav_label' => 'Promo Akhir Tahun',
                'badge_text' => 'Penawaran Spesial',
                'badge_tone' => 'red',
                'title' => 'Promo Akhir Tahun',
                'subtitle' => 'Potongan harga untuk wastra dan busana pilihan hingga akhir edisi.',
                'cta_text' => 'Lihat Semua',
                'cta_url' => '/?mode=atelier&promo=AKHIRTAHUN',
                'sort_order' => 10,
                'items' => [
                    ['name' => 'Songket WA Gambir Jumputan', 'meta' => 'Kain wastra · Songket jumputan', 'filter_label' => 'Kain Wastra', 'badge_text' => 'Promo', 'price' => 265000, 'compare_price' => 295000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=songket-wa-gambir-jumputan'],
                    ['name' => 'Songket Marun Benang Emas', 'meta' => 'Kain wastra · Songket', 'filter_label' => 'Kain Wastra', 'badge_text' => 'Promo', 'price' => 295000, 'compare_price' => 330000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=songket-marun-sriwijaya'],
                    ['name' => 'Gamis Bridesmaid Panel Asimetris', 'meta' => 'Busana · Gamis panel', 'filter_label' => 'Busana', 'badge_text' => 'Diskon Akhir Tahun', 'price' => 345000, 'compare_price' => 385000, 'price_note' => 'Estimasi jahit · 2,75 m kain', 'link_url' => '/?mode=atelier&g=gamis-bridesmaid-asimetris'],
                    ['name' => 'Jaket Kasual Pria Panel Tenun', 'meta' => 'Busana · Jaket pria', 'filter_label' => 'Busana', 'badge_text' => 'Diskon Akhir Tahun', 'price' => 385000, 'compare_price' => 425000, 'price_note' => 'Estimasi jahit · 2,25 m kain', 'link_url' => '/?mode=atelier&g=jaket-tenun-kasual'],
                    ['name' => 'Tenun Panel Krem Emas', 'meta' => 'Kain wastra · Tenun kombinasi', 'filter_label' => 'Kain Wastra', 'badge_text' => 'Promo', 'price' => 255000, 'compare_price' => 285000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=tenun-krem-emas-sogan'],
                ],
            ],
            [
                'anchor' => 'songket-terbaru',
                'nav_label' => 'Songket Terbaru',
                'badge_text' => 'Koleksi Baru',
                'badge_tone' => 'black',
                'title' => 'Songket & Tenun Terbaru',
                'subtitle' => 'Motif songket dan tenun pilihan dari para perajin Palembang.',
                'cta_text' => 'Jelajahi Songket',
                'cta_url' => '/?mode=atelier',
                'sort_order' => 20,
                'items' => [
                    ['name' => 'Songket Marun Benang Emas', 'meta' => 'Kain wastra · Songket', 'filter_label' => 'Songket', 'badge_text' => 'Terlaris', 'badge_tone' => 'black', 'price' => 295000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=songket-marun-sriwijaya'],
                    ['name' => 'Songket Magenta Aksen Emas', 'meta' => 'Kain wastra · Songket', 'filter_label' => 'Songket', 'badge_text' => 'Baru', 'badge_tone' => 'blue', 'price' => 285000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=songket-magenta-bunga-emas'],
                    ['name' => 'Songket Hitam Limar Emas', 'meta' => 'Kain wastra · Songket', 'filter_label' => 'Songket', 'badge_text' => null, 'price' => 305000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=songket-hitam-emas-limar'],
                    ['name' => 'Songket Biru Perak Panggung', 'meta' => 'Kain wastra · Songket', 'filter_label' => 'Songket', 'badge_text' => 'Eksklusif', 'badge_tone' => 'gold', 'price' => 310000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=songket-biru-perak-runway'],
                    ['name' => 'Tenun Panel Krem Emas', 'meta' => 'Kain wastra · Tenun', 'filter_label' => 'Tenun', 'badge_text' => 'Netral', 'badge_tone' => 'black', 'price' => 255000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=tenun-krem-emas-sogan'],
                    ['name' => 'Motif Indigo Ungu-Biru', 'meta' => 'Kain wastra · Motif modern', 'filter_label' => 'Tenun', 'badge_text' => 'Baru', 'badge_tone' => 'blue', 'price' => 270000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=songket-indigo-pelangi'],
                ],
            ],
            [
                'anchor' => 'busana-pilihan',
                'nav_label' => 'Busana Pilihan',
                'badge_text' => 'Busana',
                'badge_tone' => 'gold',
                'title' => 'Busana Siap Pakai',
                'subtitle' => 'Busana rancangan atelier yang bisa dipesan sesuai kain pilihan Anda.',
                'cta_text' => 'Mulai Merancang',
                'cta_url' => '/?mode=atelier',
                'sort_order' => 30,
                'items' => [
                    ['name' => 'Jaket Kasual Pria Panel Tenun', 'meta' => 'Busana · Jaket pria', 'filter_label' => 'Pria', 'badge_text' => 'Tren 2026', 'badge_tone' => 'blue', 'price' => 385000, 'price_note' => 'Estimasi jahit · 2,25 m kain', 'link_url' => '/?mode=atelier&g=jaket-tenun-kasual'],
                    ['name' => 'Kemeja Lengan Panjang Panel Songket', 'meta' => 'Busana · Kemeja pria', 'filter_label' => 'Pria', 'badge_text' => null, 'price' => 315000, 'price_note' => 'Estimasi jahit · 2 m kain', 'link_url' => '/?mode=atelier&g=kemeja-kondangan-pria'],
                    ['name' => 'Gamis Bridesmaid Panel Asimetris', 'meta' => 'Busana · Gamis wanita', 'filter_label' => 'Wanita', 'badge_text' => 'Favorit', 'badge_tone' => 'red', 'price' => 345000, 'price_note' => 'Estimasi jahit · 2,75 m kain', 'link_url' => '/?mode=atelier&g=gamis-bridesmaid-asimetris'],
                    ['name' => 'Setelan Tunik & Rok Color-Block', 'meta' => 'Busana · Tunik wanita', 'filter_label' => 'Wanita', 'badge_text' => 'Best Seller', 'badge_tone' => 'red', 'price' => 425000, 'price_note' => 'Estimasi jahit · 3 m kain', 'link_url' => '/?mode=atelier&g=tunik-rok-colorblock'],
                    ['name' => 'Blouse Struktur Heritage Runway', 'meta' => 'Busana · Blouse wanita', 'filter_label' => 'Wanita', 'badge_text' => 'Eksklusif', 'badge_tone' => 'gold', 'price' => 590000, 'price_note' => 'Estimasi jahit · 2,75 m kain', 'link_url' => '/?mode=atelier&g=busana-panggung-runway'],
                    ['name' => 'Paket Sarimbit Resepsi Pasangan', 'meta' => 'Busana · Sarimbit', 'filter_label' => 'Couple', 'badge_text' => 'Favorit Resepsi', 'badge_tone' => 'red', 'price' => 760000, 'price_note' => 'Paket 2 busana · 4,5 m kain', 'link_url' => '/?mode=atelier&g=sarimbit-resepsi-klasik'],
                ],
            ],
            [
                'anchor' => 'hampers-istimewa',
                'nav_label' => 'Hampers Istimewa',
                'badge_text' => 'Paket Hadiah',
                'badge_tone' => 'green',
                'title' => 'Hampers & Paket Hadiah',
                'subtitle' => 'Enam gulungan wastra pilihan dalam satu kotak hadiah premium.',
                'cta_text' => 'Susun Hampers',
                'cta_url' => '/?mode=cabinet',
                'sort_order' => 40,
                'items' => [
                    ['name' => 'Songket Marun Benang Emas', 'meta' => 'Isi hampers · Songket', 'filter_label' => 'Songket', 'badge_text' => 'Favorit', 'badge_tone' => 'red', 'price' => 295000, 'price_note' => 'Harga per gulungan · 2 m', 'link_url' => '/?mode=cabinet'],
                    ['name' => 'Songket WA Gambir Jumputan', 'meta' => 'Isi hampers · Songket jumputan', 'filter_label' => 'Songket', 'badge_text' => null, 'price' => 265000, 'price_note' => 'Harga per gulungan · 2 m', 'link_url' => '/?mode=cabinet'],
                    ['name' => 'Jumputan Dusty Rose Tenun', 'meta' => 'Isi hampers · Jumputan', 'filter_label' => 'Jumputan', 'badge_text' => 'Warna Lembut', 'badge_tone' => 'green', 'price' => 235000, 'price_note' => 'Harga per gulungan · 2 m', 'link_url' => '/?mode=cabinet'],
                    ['name' => 'Tenun Panel Krem Emas', 'meta' => 'Isi hampers · Tenun', 'filter_label' => 'Tenun', 'badge_text' => null, 'price' => 255000, 'price_note' => 'Harga per gulungan · 2 m', 'link_url' => '/?mode=cabinet'],
                ],
            ],
            [
                'anchor' => 'jumputan-warna',
                'nav_label' => 'Jumputan Warna',
                'badge_text' => 'Warna Lembut',
                'badge_tone' => 'blue',
                'title' => 'Koleksi Jumputan',
                'subtitle' => 'Warna-warna lembut jumputan yang nyaman untuk busana sehari-hari.',
                'cta_text' => 'Lihat Etalase',
                'cta_url' => '/',
                'sort_order' => 50,
                'items' => [
                    ['name' => 'Jumputan Gambir Cokelat Tua', 'meta' => 'Kain wastra · Jumputan', 'filter_label' => 'Jumputan', 'badge_text' => null, 'price' => 225000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=jumputan-gambir-kopi'],
                    ['name' => 'Jumputan Dusty Rose Tenun', 'meta' => 'Kain wastra · Jumputan', 'filter_label' => 'Jumputan', 'badge_text' => 'Favorit', 'badge_tone' => 'red', 'price' => 235000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=jumputan-rose-malam'],
                    ['name' => 'Songket WA Gambir Jumputan', 'meta' => 'Kain wastra · Songket jumputan', 'filter_label' => 'Jumputan', 'badge_text' => null, 'price' => 265000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=songket-wa-gambir-jumputan'],
                    ['name' => 'Motif Indigo Ungu-Biru', 'meta' => 'Kain wastra · Motif modern', 'filter_label' => 'Motif Modern', 'badge_text' => null, 'price' => 270000, 'price_note' => 'Harga per lembar · 2 m', 'link_url' => '/?mode=atelier&f=songket-indigo-pelangi'],
                ],
            ],
        ];

        foreach ($sections as $sectionData) {
            $items = $sectionData['items'];
            unset($sectionData['items']);

            $section = FlyerSection::query()->firstOrCreate(
                ['anchor' => $sectionData['anchor']],
                array_merge($sectionData, [
                    'is_active' => true,
                ]),
            );

            foreach ($items as $index => $item) {
                FlyerItem::query()->firstOrCreate(
                    [
                        'flyer_section_id' => $section->id,
                        'name' => $item['name'],
                    ],
                    array_merge($item, [
                        'badge_tone' => $item['badge_tone'] ?? 'red',
                        'image_path' => null,
                        'compare_price' => $item['compare_price'] ?? null,
                        'sort_order' => ($index + 1) * 10,
                        'is_active' => true,
                    ]),
                );
            }
        }
    }
}
