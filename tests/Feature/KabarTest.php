<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Buyer;
use App\Models\FlyerCard;
use App\Models\FlyerItem;
use App\Models\FlyerSection;
use App\Models\StoreSetting;
use App\Models\User;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KabarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->seed(DemoCatalogSeeder::class);
    }

    private function admin(): User
    {
        return User::query()->where('email', config('rumahkain.admin_email'))->firstOrFail();
    }

    public function test_halaman_kabar_publik_menampilkan_semua_bagian_dengan_gambar_kosong(): void
    {
        $response = $this->get('/kabar');

        $response->assertOk()
            ->assertSee('Kabar Mingguan')
            ->assertSee('Temukan Pilihan Minggu Ini')
            ->assertSee('Edisi Minggu Ini')
            ->assertSee('Layanan &amp; Pengiriman', false)
            ->assertSee('Diskon Akhir Tahun')
            ->assertSee('Songket Palembang')
            ->assertSee('Hampers Wastra Istimewa')
            ->assertSee('Promo Akhir Tahun')
            ->assertSee('Songket &amp; Tenun Terbaru', false)
            ->assertSee('Busana Siap Pakai')
            ->assertSee('Hampers &amp; Paket Hadiah', false)
            ->assertSee('Koleksi Jumputan')
            ->assertSee('id="seksi-promo-akhir-tahun"', false)
            ->assertSee('id="seksi-songket-terbaru"', false)
            ->assertSee('id="seksi-busana-pilihan"', false)
            ->assertSee('id="seksi-hampers-istimewa"', false)
            ->assertSee('id="seksi-jumputan-warna"', false)
            ->assertSee('href="#seksi-promo-akhir-tahun"', false)
            ->assertSee('data-kb-anchor-link="seksi-promo-akhir-tahun"', false)
            ->assertSee('Songket WA Gambir Jumputan')
            ->assertSee('Gamis Bridesmaid Panel Asimetris')
            ->assertSee(format_idr(265000))
            ->assertSee(format_idr(295000))
            ->assertSee(format_idr(330000))
            ->assertSee('kb-product__compare', false)
            ->assertSee('data-kb-filter="all"', false)
            ->assertSee('data-kb-filter="Kain Wastra"', false)
            ->assertSee('data-kb-filter="Wanita"', false)
            ->assertSee('kb-ph', false)
            ->assertSee('Foto segera hadir')
            ->assertSee('https://wa.me/', false)
            ->assertSee('https://instagram.com/', false)
            ->assertSee(route('buyer.dashboard'), false)
            ->assertSee(route('home', ['mode' => 'atelier']), false)
            ->assertSee(route('home', ['mode' => 'cabinet']), false)
            ->assertDontSee('kb-card__img', false)
            ->assertDontSee('kb-product__img', false)
            ->assertDontSee('/penjual', false)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        // Semua gambar bawaan kosong.
        $this->assertSame(0, FlyerCard::query()->whereNotNull('image_path')->count());
        $this->assertSame(0, FlyerItem::query()->whereNotNull('image_path')->count());
        $this->assertNull(StoreSetting::getValue('flyer_hero_image_path'));
    }

    public function test_etalase_dan_panel_pembeli_tertaut_ke_kabar(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('kabar.show'), false)
            ->assertDontSee('/penjual', false);

        $buyer = Buyer::query()->create([
            'name' => 'Pembeli Kabar',
            'email' => 'pembeli-kabar@example.test',
            'phone' => '6281299001122',
            'password' => 'RahasiaKuat123',
        ]);

        $this->actingAs($buyer, 'buyer')
            ->get('/pembeli')
            ->assertOk()
            ->assertSee(route('kabar.show'), false)
            ->assertSee('Kabar &amp; Brosur Mingguan', false)
            ->assertSee('Kabar');
    }

    public function test_admin_dapat_memperbarui_header_termasuk_unggah_ganti_dan_hapus_gambar_hero(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->get('/penjual/kabar')
            ->assertOk()
            ->assertSee('Header Halaman Kabar')
            ->assertSee('Kartu Sorotan')
            ->assertSee('Bagian Rak Belanja')
            ->assertSee('Kabar &amp; Brosur', false);

        $this->put('/penjual/kabar/header', [
            'kicker' => 'Edisi Spesial',
            'title' => 'Pesta Wastra Akhir Tahun',
            'date_range' => '18 – 31 Desember 2026',
            'subtitle' => 'Pilihan songket terbaik untuk musim perayaan.',
            'cta_text' => 'Lihat Promo',
            'cta_url' => '/?mode=atelier&promo=AKHIRTAHUN',
            'info_title' => 'Cara Pesan',
            'info_text' => "Pilih kain di Meja Rancang.\nKonfirmasi via WhatsApp.",
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 1200, 600),
        ])->assertRedirect(route('admin.flyer.index'))->assertSessionHas('status');

        $this->assertSame('Pesta Wastra Akhir Tahun', StoreSetting::getValue('flyer_title'));
        $this->assertSame('Edisi Spesial', StoreSetting::getValue('flyer_kicker'));
        $this->assertSame('/?mode=atelier&promo=AKHIRTAHUN', StoreSetting::getValue('flyer_cta_url'));

        $heroPath = StoreSetting::getValue('flyer_hero_image_path');
        $this->assertNotNull($heroPath);
        $this->assertStringStartsWith('flyer/hero/', $heroPath);
        Storage::disk('public')->assertExists($heroPath);

        $this->get('/kabar')
            ->assertOk()
            ->assertSee('Pesta Wastra Akhir Tahun')
            ->assertSee('Edisi Spesial')
            ->assertSee('18 – 31 Desember 2026')
            ->assertSee('Lihat Promo')
            ->assertSee('Cara Pesan')
            ->assertSee('kb-hero--image', false)
            ->assertSee($heroPath, false);

        // Ganti gambar hero → berkas lama dihapus.
        $this->put('/penjual/kabar/header', [
            'title' => 'Pesta Wastra Akhir Tahun',
            'hero_image' => UploadedFile::fake()->image('hero-baru.png', 800, 400),
        ])->assertRedirect(route('admin.flyer.index'));

        $newHeroPath = StoreSetting::getValue('flyer_hero_image_path');
        $this->assertNotNull($newHeroPath);
        $this->assertNotSame($heroPath, $newHeroPath);
        Storage::disk('public')->assertMissing($heroPath);
        Storage::disk('public')->assertExists($newHeroPath);

        // Kolom yang dikosongkan tetap kosong di halaman publik (tidak kembali ke bawaan).
        $this->get('/kabar')
            ->assertOk()
            ->assertDontSee('Edisi Spesial')
            ->assertDontSee('Cara Pesan');

        // Hapus gambar hero.
        $this->put('/penjual/kabar/header', [
            'title' => 'Pesta Wastra Akhir Tahun',
            'remove_hero_image' => '1',
        ])->assertRedirect(route('admin.flyer.index'));

        $this->assertNull(StoreSetting::getValue('flyer_hero_image_path'));
        Storage::disk('public')->assertMissing($newHeroPath);
    }

    public function test_validasi_header_dan_unggahan_gambar_tidak_valid(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $before = StoreSetting::getValue('flyer_title');

        $this->from('/penjual/kabar')
            ->put('/penjual/kabar/header', [
                'title' => '',
                'hero_image' => UploadedFile::fake()->create('brosur.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect('/penjual/kabar')
            ->assertSessionHasErrors(['title', 'hero_image']);

        $this->assertSame($before, StoreSetting::getValue('flyer_title'));
        $this->assertNull(StoreSetting::getValue('flyer_hero_image_path'));
    }

    public function test_admin_dapat_mengelola_kartu_sorotan_dengan_gambar(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->get('/penjual/kabar/kartu/tambah')
            ->assertOk()
            ->assertSee('Isi Kartu')
            ->assertSee('name="title"', false);

        $this->post('/penjual/kabar/kartu', [
            'size' => 'large',
            'title' => 'Kartu Uji Coba',
            'subtitle' => 'Subjudul kartu uji coba.',
            'badge_text' => 'Baru',
            'badge_tone' => 'green',
            'link_url' => '#seksi-promo-akhir-tahun',
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('kartu.jpg', 600, 450),
        ])->assertRedirect();

        $card = FlyerCard::query()->where('title', 'Kartu Uji Coba')->firstOrFail();
        $firstPath = $card->image_path;
        $this->assertNotNull($firstPath);
        $this->assertStringStartsWith('flyer/cards/', $firstPath);
        Storage::disk('public')->assertExists($firstPath);
        $this->assertSame(120, $card->sort_order);

        $this->get('/kabar')
            ->assertOk()
            ->assertSee('Kartu Uji Coba')
            ->assertSee('Subjudul kartu uji coba.')
            ->assertSee('kb-badge--green', false)
            ->assertSee($card->image_url, false);

        $this->get('/penjual/kabar/kartu/'.$card->id.'/edit')
            ->assertOk()
            ->assertSee('Kartu Uji Coba')
            ->assertSee('remove_image', false);

        // Perbarui + ganti gambar.
        $this->put('/penjual/kabar/kartu/'.$card->id, [
            'size' => 'small',
            'title' => 'Kartu Uji Coba Diperbarui',
            'badge_text' => 'Promo',
            'badge_tone' => 'blue',
            'link_url' => 'https://example.com/promo',
            'sort_order' => 5,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('kartu-baru.png', 500, 500),
        ])->assertRedirect(route('admin.flyer.cards.edit', $card))->assertSessionHas('status');

        $card->refresh();
        $secondPath = $card->image_path;
        $this->assertSame('Kartu Uji Coba Diperbarui', $card->title);
        $this->assertSame('small', $card->size);
        $this->assertSame('blue', $card->badge_tone);
        $this->assertSame(5, $card->sort_order);
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        $this->get('/kabar')
            ->assertOk()
            ->assertSee('Kartu Uji Coba Diperbarui')
            ->assertSee('target="_blank"', false)
            ->assertDontSee('Kartu Uji Coba<', false);

        // Hapus gambar tanpa menghapus kartu.
        $this->put('/penjual/kabar/kartu/'.$card->id, [
            'size' => 'small',
            'title' => 'Kartu Uji Coba Diperbarui',
            'badge_tone' => 'blue',
            'remove_image' => '1',
            'is_active' => '1',
        ])->assertRedirect(route('admin.flyer.cards.edit', $card));

        $this->assertNull($card->fresh()->image_path);
        Storage::disk('public')->assertMissing($secondPath);

        // Urutan naik/turun.
        $this->post('/penjual/kabar/kartu/'.$card->id.'/urutkan', ['direction' => 'down'])
            ->assertRedirect(route('admin.flyer.index'));
        $this->assertSame(20, $card->fresh()->sort_order);

        // Hapus kartu beserta gambarnya.
        $this->put('/penjual/kabar/kartu/'.$card->id, [
            'size' => 'small',
            'title' => 'Kartu Uji Coba Diperbarui',
            'badge_tone' => 'blue',
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('kartu-hapus.jpg', 400, 400),
        ]);
        $deletePath = $card->fresh()->image_path;
        $this->assertNotNull($deletePath);
        Storage::disk('public')->assertExists($deletePath);

        $this->delete('/penjual/kabar/kartu/'.$card->id)
            ->assertRedirect(route('admin.flyer.index'))
            ->assertSessionHas('status');

        $this->assertNull(FlyerCard::query()->find($card->id));
        Storage::disk('public')->assertMissing($deletePath);
        $this->get('/kabar')->assertOk()->assertDontSee('Kartu Uji Coba Diperbarui');
    }

    public function test_validasi_kartu_kartu_tidak_valid_ditolak(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $count = FlyerCard::query()->count();

        $this->from('/penjual/kabar/kartu/tambah')
            ->post('/penjual/kabar/kartu', [
                'size' => 'raksasa',
                'title' => '',
                'badge_tone' => 'ungu',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['size', 'title', 'badge_tone', 'image']);

        $this->assertSame($count, FlyerCard::query()->count());
    }

    public function test_admin_dapat_mengelola_bagian_dan_item_termasuk_filter_harga_dan_urutan(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->get('/penjual/kabar/bagian/tambah')
            ->assertOk()
            ->assertSee('Identitas Bagian')
            ->assertSee('name="title"', false);

        // Slug otomatis dari judul + penomoran bila bentrok dengan data seed.
        $this->post('/penjual/kabar/bagian', [
            'title' => 'Promo Akhir Tahun',
            'nav_label' => 'Promo',
            'badge_text' => 'Spesial',
            'badge_tone' => 'red',
            'subtitle' => 'Subjudul bagian uji coba.',
            'cta_text' => 'Lihat Semua',
            'cta_url' => '/?mode=atelier',
            'is_active' => '1',
        ])->assertRedirect();

        $section = FlyerSection::query()->where('nav_label', 'Promo')->firstOrFail();
        $this->assertSame('promo-akhir-tahun-2', $section->anchor);
        $this->assertSame('seksi-promo-akhir-tahun-2', $section->dom_id);

        // Buat bagian kedua dengan anchor eksplisit.
        $this->post('/penjual/kabar/bagian', [
            'title' => 'Koleksi Uji',
            'anchor' => 'Koleksi Uji Spesial',
            'badge_tone' => 'gold',
            'is_active' => '1',
        ])->assertRedirect();

        $second = FlyerSection::query()->where('title', 'Koleksi Uji')->firstOrFail();
        $this->assertSame('koleksi-uji-spesial', $second->anchor);

        $this->get('/penjual/kabar/bagian/'.$second->id.'/edit')
            ->assertOk()
            ->assertSee('Koleksi Uji')
            ->assertSee('Tambah Item')
            ->assertSee('Belum ada item di bagian ini');

        // Form tambah item menampilkan pilihan isi cepat dari katalog.
        $this->get('/penjual/kabar/bagian/'.$second->id.'/item/tambah')
            ->assertOk()
            ->assertSee('Isi Cepat dari Katalog')
            ->assertSee('data-kb-catalog-select', false)
            ->assertSee('Kain · Songket WA Gambir Jumputan')
            ->assertSee('Busana · Jaket Kasual Pria Panel Tenun');

        // Tambah dua item: satu dengan diskon (harga coret > harga), satu tanpa diskon.
        $this->post('/penjual/kabar/bagian/'.$second->id.'/item', [
            'name' => 'Item Diskon',
            'meta' => 'Kain wastra · Uji',
            'filter_label' => 'Wanita',
            'badge_text' => 'Hemat',
            'badge_tone' => 'red',
            'price' => 150000,
            'compare_price' => 200000,
            'price_note' => 'Harga per lembar',
            'link_url' => '/?mode=atelier',
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('item.jpg', 400, 500),
        ])->assertRedirect(route('admin.flyer.sections.edit', $second))->assertSessionHas('status');

        $this->post('/penjual/kabar/bagian/'.$second->id.'/item', [
            'name' => 'Item Normal',
            'filter_label' => 'Pria',
            'price' => 100000,
            'compare_price' => 90000,
            'is_active' => '1',
        ])->assertRedirect(route('admin.flyer.sections.edit', $second));

        $items = $second->items()->get();
        $this->assertCount(2, $items);
        $diskon = $items->firstWhere('name', 'Item Diskon');
        $normal = $items->firstWhere('name', 'Item Normal');
        $this->assertSame(150000, $diskon->price);
        $this->assertSame(200000, $diskon->compare_price);
        $this->assertSame(100000, $normal->price);
        $firstImage = $diskon->image_path;
        $this->assertNotNull($firstImage);
        $this->assertStringStartsWith('flyer/items/', $firstImage);
        Storage::disk('public')->assertExists($firstImage);

        // Halaman publik memuat bagian, item, filter, dan harga terformat.
        $this->get('/kabar')
            ->assertOk()
            ->assertSee('id="seksi-koleksi-uji-spesial"', false)
            ->assertSee('Koleksi Uji')
            ->assertSee('Subjudul bagian uji coba.')
            ->assertSee('Item Diskon')
            ->assertSee('Item Normal')
            ->assertSee(format_idr(150000))
            ->assertSee(format_idr(200000))
            ->assertSee(format_idr(100000))
            ->assertSee('data-kb-filter="Wanita"', false)
            ->assertSee('data-kb-filter="Pria"', false)
            ->assertDontSee(format_idr(90000))
            ->assertSee('Harga per lembar')
            ->assertSee($diskon->image_url, false);

        // Urutkan item: naikkan item normal ke posisi pertama.
        $this->post('/penjual/kabar/bagian/'.$second->id.'/item/'.$normal->id.'/urutkan', ['direction' => 'up'])
            ->assertRedirect(route('admin.flyer.sections.edit', $second));
        $this->assertSame(10, $normal->fresh()->sort_order);
        $this->assertSame(20, $diskon->fresh()->sort_order);

        // Perbarui item: ganti gambar dan kosongkan harga coret.
        $this->put('/penjual/kabar/bagian/'.$second->id.'/item/'.$diskon->id, [
            'name' => 'Item Diskon Revisi',
            'filter_label' => 'Wanita',
            'badge_text' => 'Promo',
            'badge_tone' => 'green',
            'price' => 140000,
            'link_url' => '/?mode=cabinet',
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('item-baru.png', 400, 500),
        ])->assertRedirect(route('admin.flyer.sections.edit', $second))->assertSessionHas('status');

        $diskon->refresh();
        $secondImage = $diskon->image_path;
        $this->assertSame('Item Diskon Revisi', $diskon->name);
        $this->assertSame(140000, $diskon->price);
        $this->assertNull($diskon->compare_price);
        $this->assertNotSame($firstImage, $secondImage);
        Storage::disk('public')->assertMissing($firstImage);
        Storage::disk('public')->assertExists($secondImage);

        // Item tidak bisa diakses lewat bagian lain.
        $this->get('/penjual/kabar/bagian/'.$section->id.'/item/'.$diskon->id.'/edit')->assertNotFound();
        $this->delete('/penjual/kabar/bagian/'.$section->id.'/item/'.$diskon->id)->assertNotFound();

        // Hapus item → gambarnya ikut terhapus.
        $this->delete('/penjual/kabar/bagian/'.$second->id.'/item/'.$diskon->id)
            ->assertRedirect(route('admin.flyer.sections.edit', $second));
        $this->assertNull(FlyerItem::query()->find($diskon->id));
        Storage::disk('public')->assertMissing($secondImage);

        // Hapus bagian → seluruh item dan gambarnya ikut terhapus.
        $this->put('/penjual/kabar/bagian/'.$second->id.'/item/'.$normal->id, [
            'name' => 'Item Normal',
            'price' => 100000,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('normal.jpg', 300, 300),
        ]);
        $normalImage = $normal->fresh()->image_path;
        $this->assertNotNull($normalImage);
        Storage::disk('public')->assertExists($normalImage);

        $this->delete('/penjual/kabar/bagian/'.$second->id)
            ->assertRedirect(route('admin.flyer.index'))
            ->assertSessionHas('status');

        $this->assertNull(FlyerSection::query()->find($second->id));
        $this->assertNull(FlyerItem::query()->find($normal->id));
        Storage::disk('public')->assertMissing($normalImage);
        $this->get('/kabar')->assertOk()->assertDontSee('Koleksi Uji');
    }

    public function test_urutan_bagian_dan_konten_nonaktif_tersembunyi_dari_publik(): void
    {
        $this->actingAs($this->admin());

        $sections = FlyerSection::query()->ordered()->get();
        $first = $sections->first();
        $second = $sections->get(1);

        $this->post('/penjual/kabar/bagian/'.$second->id.'/urutkan', ['direction' => 'up'])
            ->assertRedirect(route('admin.flyer.index'));
        $this->assertSame(10, $second->fresh()->sort_order);
        $this->assertSame(20, $first->fresh()->sort_order);

        $this->post('/penjual/kabar/bagian/'.$first->id.'/urutkan', ['direction' => 'up'])
            ->assertRedirect(route('admin.flyer.index'));
        $this->assertSame(10, $first->fresh()->sort_order);

        $card = FlyerCard::query()->where('title', 'Songket Palembang')->firstOrFail();
        $this->put('/penjual/kabar/kartu/'.$card->id, [
            'size' => $card->size,
            'title' => $card->title,
            'badge_tone' => $card->badge_tone,
            'is_active' => '0',
        ])->assertRedirect(route('admin.flyer.cards.edit', $card));
        $this->assertFalse($card->fresh()->is_active);

        $hiddenSection = FlyerSection::query()->where('anchor', 'jumputan-warna')->firstOrFail();
        $this->put('/penjual/kabar/bagian/'.$hiddenSection->id, [
            'title' => $hiddenSection->title,
            'badge_tone' => 'blue',
            'is_active' => '0',
        ])->assertRedirect(route('admin.flyer.sections.edit', $hiddenSection));

        $section = FlyerSection::query()->where('anchor', 'songket-terbaru')->firstOrFail();
        $item = $section->items()->where('name', 'Songket Magenta Aksen Emas')->firstOrFail();
        $this->put('/penjual/kabar/bagian/'.$section->id.'/item/'.$item->id, [
            'name' => $item->name,
            'price' => $item->price,
            'is_active' => '0',
        ])->assertRedirect(route('admin.flyer.sections.edit', $section));

        $this->get('/kabar')
            ->assertOk()
            ->assertDontSee('Songket Palembang')
            ->assertDontSee('Koleksi Jumputan')
            ->assertDontSee('id="seksi-jumputan-warna"', false)
            ->assertDontSee('data-kb-anchor-link="seksi-jumputan-warna"', false)
            ->assertDontSee('Songket Magenta Aksen Emas');
    }

    public function test_validasi_bagian_dan_item_tidak_valid_ditolak(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $section = FlyerSection::query()->firstOrFail();
        $sectionCount = FlyerSection::query()->count();
        $itemCount = FlyerItem::query()->count();

        $this->from('/penjual/kabar/bagian/tambah')
            ->post('/penjual/kabar/bagian', [
                'title' => '',
                'badge_tone' => 'pelangi',
            ])
            ->assertSessionHasErrors(['title', 'badge_tone']);

        $this->assertSame($sectionCount, FlyerSection::query()->count());

        $this->from('/penjual/kabar/bagian/'.$section->id.'/item/tambah')
            ->post('/penjual/kabar/bagian/'.$section->id.'/item', [
                'name' => '',
                'price' => 'seratus ribu',
                'compare_price' => -5,
                'badge_tone' => 'pelangi',
                'image' => UploadedFile::fake()->create('item.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['name', 'price', 'compare_price', 'badge_tone', 'image']);

        $this->assertSame($itemCount, FlyerItem::query()->count());
    }

    public function test_tamu_diarahkan_ke_login_dan_bukan_admin_mendapat_403(): void
    {
        foreach ([
            '/penjual/kabar',
            '/penjual/kabar/kartu/tambah',
            '/penjual/kabar/bagian/tambah',
        ] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }

        $this->put('/penjual/kabar/header', ['title' => 'Rebut'])->assertRedirect(route('admin.login'));
        $this->post('/penjual/kabar/kartu', ['title' => 'Rebut'])->assertRedirect(route('admin.login'));

        $customer = User::query()->create([
            'name' => 'Pelanggan Biasa',
            'email' => 'pelanggan-kabar@example.test',
            'password' => 'RahasiaSekali123',
            'is_admin' => false,
        ]);

        $this->actingAs($customer)->get('/penjual/kabar')->assertForbidden();
        $this->actingAs($customer)->put('/penjual/kabar/header', ['title' => 'Rebut'])->assertForbidden();
        $this->actingAs($customer)->post('/penjual/kabar/kartu', ['title' => 'Rebut'])->assertForbidden();

        $this->assertSame('Temukan Pilihan Minggu Ini', StoreSetting::getValue('flyer_title'));
        $this->assertNull(FlyerCard::query()->where('title', 'Rebut')->first());
    }
}
