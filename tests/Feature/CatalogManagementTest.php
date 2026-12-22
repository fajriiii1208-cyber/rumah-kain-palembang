<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\GarmentCategory;
use App\Models\Fabric;
use App\Models\GarmentStyle;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->travelTo(Carbon::create(2026, 12, 17, 10, 0, 0, 'Asia/Jakarta'));
    }

    private function admin(): User
    {
        return User::query()->where('email', config('rumahkain.admin_email'))->firstOrFail();
    }

    public function test_seed_bawaan_kosong_untuk_kain_dan_busana_tetapi_opsi_struktural_tetap_ada(): void
    {
        $this->assertDatabaseCount('fabrics', 0);
        $this->assertDatabaseCount('garment_styles', 0);

        $data = $this->getJson('/api/catalog')->assertOk()->json();

        $this->assertSame([], $data['garment_styles']);
        $this->assertSame([], $data['fabrics']);
        $this->assertSame([], $data['cabinet_fabrics']);
        $this->assertCount(6, $data['base_colors']);
        $this->assertCount(5, $data['panel_placements']);
        $this->assertCount(4, $data['order_packages']);
        $this->assertCount(5, $data['packaging_addons']);
        $this->assertCount(2, $data['cabinet_bundles']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Koleksi Wastra Segera Hadir')
            ->assertSee('Lihat Kabar Mingguan')
            ->assertDontSee('/penjual', false)
            ->assertDontSee('/admin', false);
    }

    public function test_halaman_daftar_kain_dan_busana_menampilkan_keadaan_kosong_saat_belum_ada_data(): void
    {
        $this->actingAs($this->admin());

        $this->get('/penjual/fabrics')
            ->assertOk()
            ->assertSee('Belum ada kain wastra')
            ->assertSee(route('admin.fabrics.create'), false);

        $this->get('/penjual/garments')
            ->assertOk()
            ->assertSee('Belum ada model busana')
            ->assertSee(route('admin.garments.create'), false);

        $this->get('/penjual/fabrics/create')
            ->assertOk()
            ->assertSee('Tambah Kain Wastra')
            ->assertSee('name="price_per_piece"', false)
            ->assertSee('name="origin_type"', false)
            ->assertSee('name="pattern_key"', false)
            ->assertSee('name="primary_hex"', false)
            ->assertSee('action="'.route('admin.fabrics.store').'"', false);

        $this->get('/penjual/garments/create')
            ->assertOk()
            ->assertSee('Tambah Model Busana')
            ->assertSee('name="base_price"', false)
            ->assertSee('name="category"', false)
            ->assertSee('name="svg_key"', false)
            ->assertSee('name="accent_hex"', false)
            ->assertSee('action="'.route('admin.garments.store').'"', false);
    }

    public function test_penjual_dapat_menambah_kain_dengan_slug_sku_dan_label_otomatis(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->post('/penjual/fabrics', [
            'name' => 'Songket Uji Coba',
            'origin_type' => 'songket',
            'price_per_piece' => 250000,
            'price_addon_atelier' => 40000,
            'stock_qty' => 12,
            'pattern_key' => 'sriwijaya_star',
            'primary_hex' => '#112233',
            'secondary_hex' => '#223344',
            'motif_hex' => '#d4af37',
            'cabinet_enabled' => '1',
            'is_active' => '1',
            'is_featured' => '1',
            'image' => UploadedFile::fake()->image('kain-baru.jpg', 300, 300),
        ])->assertRedirect()->assertSessionHas('status');

        $fabric = Fabric::query()->firstOrFail();

        $this->assertSame('songket-uji-coba', $fabric->slug);
        $this->assertSame('RKP-KW-001', $fabric->sku);
        $this->assertSame('Songket Uji Coba', $fabric->short_label);
        $this->assertSame('sriwijaya_star', $fabric->pattern_key);
        $this->assertSame('#112233', $fabric->primary_hex);
        $this->assertSame('#223344', $fabric->secondary_hex);
        $this->assertSame('#D4AF37', $fabric->motif_hex);
        $this->assertSame(2.0, (float) $fabric->meters_per_piece);
        $this->assertSame(115, $fabric->width_cm);
        $this->assertTrue($fabric->is_active);
        $this->assertTrue($fabric->cabinet_enabled);
        $this->assertTrue($fabric->is_featured);
        $this->assertNotNull($fabric->image_path);
        $this->assertStringStartsWith('fabrics/', $fabric->image_path);
        Storage::disk('public')->assertExists($fabric->image_path);

        // Nama sama → slug & SKU berikutnya otomatis.
        $this->post('/penjual/fabrics', [
            'name' => 'Songket Uji Coba',
            'price_per_piece' => 300000,
            'price_addon_atelier' => 0,
            'stock_qty' => 5,
            'is_active' => '1',
        ])->assertRedirect();

        $second = Fabric::query()->where('sku', 'RKP-KW-002')->firstOrFail();
        $this->assertSame('songket-uji-coba-2', $second->slug);
        $this->assertSame('songket', $second->origin_type);
        $this->assertSame('gambir_diamond', $second->pattern_key);
        $this->assertFalse($second->cabinet_enabled);
        $this->assertFalse($second->is_featured);

        $this->getJson('/api/catalog')
            ->assertOk()
            ->assertJsonCount(2, 'fabrics')
            ->assertJsonPath('fabrics.0.slug', 'songket-uji-coba')
            ->assertJsonPath('fabrics.1.slug', 'songket-uji-coba-2');
    }

    public function test_penjual_dapat_menambah_busana_dengan_kategori_dan_ilustrasi_otomatis(): void
    {
        $this->actingAs($this->admin());

        $this->post('/penjual/garments', [
            'name' => 'Gamis Uji Coba',
            'category' => 'wanita',
            'occasion' => 'kondangan',
            'description' => 'Deskripsi busana uji coba.',
            'base_price' => 350000,
            'base_meters' => 2.5,
            'accent_hex' => '#1a2b3c',
            'is_active' => '1',
        ])->assertRedirect()->assertSessionHas('status');

        $garment = GarmentStyle::query()->firstOrFail();

        $this->assertSame('gamis-uji-coba', $garment->slug);
        $this->assertSame('Gamis Uji Coba', $garment->short_label);
        $this->assertSame(GarmentCategory::WANITA, $garment->category);
        $this->assertSame('kondangan', $garment->occasion);
        $this->assertSame('gamis_asymmetric', $garment->svg_key);
        $this->assertSame('Deskripsi busana uji coba.', $garment->description);
        $this->assertSame(350000, $garment->base_price);
        $this->assertSame(2.5, (float) $garment->base_meters);
        $this->assertSame('#1A2B3C', $garment->accent_hex);
        $this->assertTrue($garment->is_active);

        // Kategori pria tanpa svg_key → ilustrasi kemeja pria.
        $this->post('/penjual/garments', [
            'name' => 'Kemeja Uji Coba',
            'category' => 'pria',
            'base_price' => 300000,
            'base_meters' => 2.0,
            'accent_hex' => '#B8532A',
            'is_active' => '1',
        ])->assertRedirect();

        $shirt = GarmentStyle::query()->where('slug', 'kemeja-uji-coba')->firstOrFail();
        $this->assertSame('shirt_men', $shirt->svg_key);
        $this->assertSame('kasual', $shirt->occasion);

        $this->getJson('/api/catalog')
            ->assertOk()
            ->assertJsonCount(2, 'garment_styles')
            ->assertJsonPath('garment_styles.0.slug', 'gamis-uji-coba');
    }

    public function test_validasi_penambahan_kain_dan_busana_menolak_data_tidak_valid(): void
    {
        $this->actingAs($this->admin());

        $this->from('/penjual/fabrics/create')
            ->post('/penjual/fabrics', [
                'name' => '',
                'origin_type' => 'alien',
                'price_per_piece' => -10,
                'price_addon_atelier' => 'gratis',
                'stock_qty' => 100001,
                'pattern_key' => 'pola-tidak-ada',
                'primary_hex' => 'merah',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['name', 'origin_type', 'price_per_piece', 'price_addon_atelier', 'stock_qty', 'pattern_key', 'primary_hex', 'image']);

        $this->from('/penjual/garments/create')
            ->post('/penjual/garments', [
                'name' => '',
                'category' => 'alien',
                'base_price' => -10,
                'base_meters' => 0.1,
                'svg_key' => 'ilustrasi-tidak-ada',
                'accent_hex' => 'merah',
            ])
            ->assertSessionHasErrors(['name', 'category', 'base_price', 'base_meters', 'svg_key', 'accent_hex']);

        $this->assertDatabaseCount('fabrics', 0);
        $this->assertDatabaseCount('garment_styles', 0);
    }

    public function test_penjual_dapat_menghapus_kain_dan_busana_beserta_fotonya(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->post('/penjual/fabrics', [
            'name' => 'Kain Untuk Dihapus',
            'price_per_piece' => 100000,
            'price_addon_atelier' => 0,
            'stock_qty' => 1,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('hapus.jpg', 200, 200),
        ])->assertRedirect();

        $fabric = Fabric::query()->firstOrFail();
        $fabricImage = $fabric->image_path;

        $this->delete('/penjual/fabrics/'.$fabric->id)
            ->assertRedirect(route('admin.fabrics.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseCount('fabrics', 0);
        Storage::disk('public')->assertMissing($fabricImage);

        $this->post('/penjual/garments', [
            'name' => 'Busana Untuk Dihapus',
            'base_price' => 100000,
            'base_meters' => 2.0,
            'accent_hex' => '#5A0F24',
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('hapus-busana.jpg', 200, 200),
        ])->assertRedirect();

        $garment = GarmentStyle::query()->firstOrFail();
        $garmentImage = $garment->image_path;

        $this->delete('/penjual/garments/'.$garment->id)
            ->assertRedirect(route('admin.garments.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseCount('garment_styles', 0);
        Storage::disk('public')->assertMissing($garmentImage);
    }

    public function test_setelah_penjual_mengisi_kain_dan_busana_etalase_serta_kutipan_kembali_berfungsi(): void
    {
        $this->actingAs($this->admin());

        $this->post('/penjual/fabrics', [
            'name' => 'Songket Isian Penjual',
            'price_per_piece' => 275000,
            'price_addon_atelier' => 50000,
            'stock_qty' => 8,
            'cabinet_enabled' => '1',
            'is_active' => '1',
        ])->assertRedirect();

        $this->post('/penjual/garments', [
            'name' => 'Gamis Isian Penjual',
            'category' => 'wanita',
            'base_price' => 365000,
            'base_meters' => 2.5,
            'accent_hex' => '#5A0F24',
            'is_active' => '1',
        ])->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Koleksi Wastra Segera Hadir')
            ->assertSee('window.__RK_CATALOG__', false)
            ->assertSee('Songket Isian Penjual')
            ->assertSee('Gamis Isian Penjual');

        $this->postJson('/api/quote/atelier', [
            'garment_style_slug' => 'gamis-isian-penjual',
            'fabric_slug' => 'songket-isian-penjual',
            'base_color_slug' => 'terakota-gambir',
            'panel_placement_slug' => 'panel-dada-jaket',
            'order_package_slug' => 'kain-satuan',
            'packaging_addon_slugs' => ['hardbox-marun-emas'],
            'delivery_method' => 'pickup',
            'city' => null,
            'promo_code' => null,
        ])->assertOk()
            ->assertJsonPath('is_complete', true)
            ->assertJsonPath('summary.grand_total', 440000);
    }
}
