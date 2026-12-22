<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Fabric;
use App\Models\GarmentStyle;
use App\Models\Order;
use App\Models\PromoCode;
use App\Models\StoreSetting;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->seed(DemoCatalogSeeder::class);
        $this->travelTo(Carbon::create(2026, 12, 17, 10, 0, 0, 'Asia/Jakarta'));
    }

    private function admin(): User
    {
        return User::query()->where('email', config('rumahkain.admin_email'))->firstOrFail();
    }

    /**
     * @return array<string, mixed>
     */
    private function createAtelierOrder(): array
    {
        return $this->postJson('/api/orders', [
            'mode' => 'atelier',
            'customer_name' => 'Siti Rahma',
            'customer_phone' => '0812-3456-7890',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Merdeka No. 10, Palembang',
            'city' => 'Palembang',
            'garment_style_slug' => 'jaket-tenun-kasual',
            'fabric_slug' => 'songket-wa-gambir-jumputan',
            'base_color_slug' => 'terakota-gambir',
            'panel_placement_slug' => 'panel-dada-jaket',
            'order_package_slug' => 'kain-satuan',
            'packaging_addon_slugs' => ['hardbox-marun-emas'],
            'promo_code' => 'AKHIRTAHUN',
        ])->assertCreated()->json();
    }

    public function test_tamu_yang_belum_masuk_diarahkan_ke_halaman_login_admin(): void
    {
        foreach (['/penjual', '/penjual/orders', '/penjual/fabrics', '/penjual/garments', '/penjual/promos', '/penjual/settings'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }

        $this->get('/penjual/login')
            ->assertOk()
            ->assertSee('Panel Penjual')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false)
            ->assertSee('action="'.route('admin.login.submit').'"', false);
    }

    public function test_pengguna_bukan_admin_mendapat_403_dan_tidak_bisa_login_admin(): void
    {
        $customer = User::query()->create([
            'name' => 'Pelanggan Biasa',
            'email' => 'pelanggan@example.test',
            'password' => 'RahasiaSekali123',
            'is_admin' => false,
        ]);

        // Kredensial benar tetapi bukan admin tetap ditolak saat login admin.
        $this->post('/penjual/login', [
            'email' => 'pelanggan@example.test',
            'password' => 'RahasiaSekali123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($customer)->get('/penjual')->assertForbidden();
        $this->actingAs($customer)->get('/penjual/orders')->assertForbidden();
        $this->actingAs($customer)->get('/penjual/fabrics')->assertForbidden();
        $this->actingAs($customer)->put('/penjual/settings', [])->assertForbidden();
    }

    public function test_admin_bisa_login_dan_logout(): void
    {
        $this->post('/penjual/login', [
            'email' => config('rumahkain.admin_email'),
            'password' => 'kata-sandi-salah',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/penjual/login', [
            'email' => config('rumahkain.admin_email'),
            'password' => config('rumahkain.admin_password'),
            'remember' => '1',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin());

        // Sudah login sebagai admin → halaman login dialihkan ke dasbor.
        $this->get('/penjual/login')->assertRedirect(route('admin.dashboard'));

        $this->get('/penjual')
            ->assertOk()
            ->assertSee('Dasbor')
            ->assertSee('Total Pesanan')
            ->assertSee('Estimasi Pendapatan');

        $this->post('/penjual/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
        $this->get('/penjual')->assertRedirect(route('admin.login'));
    }

    public function test_semua_halaman_admin_utama_dapat_diakses_admin(): void
    {
        $admin = $this->admin();
        $created = $this->createAtelierOrder();
        $order = Order::query()->where('order_code', $created['order_code'])->firstOrFail();
        $fabric = Fabric::query()->firstOrFail();
        $garment = GarmentStyle::query()->firstOrFail();

        $this->actingAs($admin);

        $this->get('/penjual')->assertOk()->assertSee('Pesanan Terbaru')->assertSee($order->order_code);

        $this->get('/penjual/orders')->assertOk()->assertSee($order->order_code)->assertSee('Siti Rahma');
        $this->get('/penjual/orders?status=pending')->assertOk()->assertSee($order->order_code);
        $this->get('/penjual/orders?status=completed')->assertOk()->assertSee('Tidak ada pesanan pada filter ini');
        $this->get('/penjual/orders/'.$order->id)->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Jaket Kasual Pria Panel Tenun')
            ->assertSee('Rp424.500')
            ->assertSee('AKHIRTAHUN')
            ->assertSee('/nota/'.$order->order_code, false);

        $this->get('/penjual/fabrics')->assertOk()->assertSee($fabric->name)->assertSee($fabric->sku);
        $this->get('/penjual/fabrics/'.$fabric->id.'/edit')->assertOk()->assertSee($fabric->name)->assertSee('name="price_per_piece"', false);
        $this->get('/penjual/garments')->assertOk()->assertSee($garment->name);
        $this->get('/penjual/garments/'.$garment->id.'/edit')->assertOk()->assertSee($garment->name)->assertSee('name="base_price"', false);
        $this->get('/penjual/promos')->assertOk()->assertSee('AKHIRTAHUN')->assertSee('HAMPERS75')->assertSee('SARIMBIT50');
        $this->get('/penjual/settings')->assertOk()->assertSee('Pengaturan Toko')->assertSee('Rumah Kain Palembang');
    }

    public function test_admin_dapat_memperbarui_status_pesanan_dan_nota_publik_ikut_berubah(): void
    {
        $created = $this->createAtelierOrder();
        $order = Order::query()->where('order_code', $created['order_code'])->firstOrFail();

        $this->actingAs($this->admin());

        $this->from('/penjual/orders/'.$order->id)
            ->patch('/penjual/orders/'.$order->id.'/status', ['status' => 'confirmed'])
            ->assertRedirect('/penjual/orders/'.$order->id)
            ->assertSessionHas('status');

        $this->assertSame(OrderStatus::CONFIRMED, $order->fresh()->status);

        $this->get('/nota/'.$order->order_code)->assertOk()->assertSee('Dikonfirmasi');

        $this->from('/penjual/orders/'.$order->id)
            ->patch('/penjual/orders/'.$order->id.'/status', ['status' => 'status-ngawur'])
            ->assertSessionHasErrors('status');

        $this->assertSame(OrderStatus::CONFIRMED, $order->fresh()->status);
    }

    public function test_admin_dapat_memperbarui_kain_termasuk_unggah_dan_hapus_foto(): void
    {
        Storage::fake('public');

        $fabric = Fabric::query()->where('slug', 'songket-wa-gambir-jumputan')->firstOrFail();
        $this->actingAs($this->admin());

        $payload = [
            'name' => 'Songket WA Gambir Jumputan Edisi Baru',
            'price_per_piece' => 275000,
            'price_addon_atelier' => 50000,
            'stock_qty' => 42,
            'cabinet_enabled' => '0',
            'cabinet_slot_order' => 7,
            'sort_order' => 3,
            'is_active' => '1',
            'is_featured' => '1',
        ];

        $this->put('/penjual/fabrics/'.$fabric->id, $payload)
            ->assertRedirect(route('admin.fabrics.edit', $fabric))
            ->assertSessionHas('status');

        $fabric->refresh();
        $this->assertSame('Songket WA Gambir Jumputan Edisi Baru', $fabric->name);
        $this->assertSame(275000, $fabric->price_per_piece);
        $this->assertSame(50000, $fabric->price_addon_atelier);
        $this->assertSame(42, $fabric->stock_qty);
        $this->assertFalse($fabric->cabinet_enabled);
        $this->assertSame(7, $fabric->cabinet_slot_order);
        $this->assertSame(3, $fabric->sort_order);
        $this->assertTrue($fabric->is_active);
        $this->assertTrue($fabric->is_featured);

        // Unggah foto baru
        $this->put('/penjual/fabrics/'.$fabric->id, array_merge($payload, [
            'image' => UploadedFile::fake()->image('kain-baru.jpg', 400, 300),
        ]))->assertRedirect(route('admin.fabrics.edit', $fabric));

        $fabric->refresh();
        $storedPath = $fabric->image_path;
        $this->assertNotNull($storedPath);
        $this->assertStringStartsWith('fabrics/', $storedPath);
        Storage::disk('public')->assertExists($storedPath);

        // Hapus foto
        $this->put('/penjual/fabrics/'.$fabric->id, array_merge($payload, [
            'remove_image' => '1',
        ]))->assertRedirect(route('admin.fabrics.edit', $fabric));

        $this->assertNull($fabric->fresh()->image_path);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_validasi_pembaruan_kain_menolak_data_tidak_valid(): void
    {
        $fabric = Fabric::query()->firstOrFail();
        $this->actingAs($this->admin());

        $this->from('/penjual/fabrics/'.$fabric->id.'/edit')
            ->put('/penjual/fabrics/'.$fabric->id, [
                'name' => '',
                'price_per_piece' => -10,
                'price_addon_atelier' => 'gratis',
                'stock_qty' => 100001,
                'cabinet_slot_order' => 12,
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['name', 'price_per_piece', 'price_addon_atelier', 'stock_qty', 'cabinet_slot_order', 'image']);

        $this->assertNotSame('', $fabric->fresh()->name);
    }

    public function test_admin_dapat_memperbarui_model_busana_dan_validasi_hex_aksen(): void
    {
        $garment = GarmentStyle::query()->where('slug', 'jaket-tenun-kasual')->firstOrFail();
        $this->actingAs($this->admin());

        $this->put('/penjual/garments/'.$garment->id, [
            'name' => 'Jaket Tenun Kasual Revisi',
            'base_price' => 399000,
            'base_meters' => 2.5,
            'badge_text' => 'Edisi Baru',
            'accent_hex' => '#1a2b3c',
            'sort_order' => 2,
            'is_active' => '1',
            'is_featured' => '0',
        ])->assertRedirect(route('admin.garments.edit', $garment))->assertSessionHas('status');

        $garment->refresh();
        $this->assertSame('Jaket Tenun Kasual Revisi', $garment->name);
        $this->assertSame(399000, $garment->base_price);
        $this->assertSame(2.5, (float) $garment->base_meters);
        $this->assertSame('Edisi Baru', $garment->badge_text);
        $this->assertSame('#1A2B3C', $garment->accent_hex);
        $this->assertSame(2, $garment->sort_order);
        $this->assertTrue($garment->is_active);
        $this->assertFalse($garment->is_featured);

        $this->from('/penjual/garments/'.$garment->id.'/edit')
            ->put('/penjual/garments/'.$garment->id, [
                'name' => 'Model',
                'base_price' => 100000,
                'base_meters' => 0.1,
                'accent_hex' => 'merah',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors(['base_meters', 'accent_hex']);

        $this->assertSame('#1A2B3C', $garment->fresh()->accent_hex);
    }

    public function test_admin_dapat_memperbarui_kode_promo_dan_pengaturan_toko(): void
    {
        $promo = PromoCode::query()->where('code', 'AKHIRTAHUN')->firstOrFail();
        $this->actingAs($this->admin());

        $this->put('/penjual/promos/'.$promo->id, [
            'title' => 'Diskon Akhir Tahun 15%',
            'description' => 'Potongan spesial akhir tahun untuk semua wastra.',
            'discount_type' => 'percent',
            'discount_value' => 15,
            'min_subtotal' => 500000,
            'max_discount' => 300000,
            'applies_to_mode' => 'all',
            'usage_limit' => 100,
            'starts_at' => '2026-12-01',
            'ends_at' => '2027-01-15',
            'is_active' => '1',
        ])->assertRedirect(route('admin.promos.index'))->assertSessionHas('status');

        $promo->refresh();
        $this->assertSame('Diskon Akhir Tahun 15%', $promo->title);
        $this->assertSame(15, $promo->discount_value);
        $this->assertSame(500000, $promo->min_subtotal);
        $this->assertSame(300000, $promo->max_discount);
        $this->assertSame(100, $promo->usage_limit);
        $this->assertTrue($promo->is_active);

        // Tanggal berakhir sebelum tanggal mulai ditolak.
        $this->from('/penjual/promos')
            ->put('/penjual/promos/'.$promo->id, [
                'title' => 'Promo Salah Tanggal',
                'description' => 'Deskripsi.',
                'discount_type' => 'fixed',
                'discount_value' => 10000,
                'min_subtotal' => 0,
                'applies_to_mode' => 'atelier',
                'starts_at' => '2026-12-10',
                'ends_at' => '2026-12-01',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('ends_at');

        $this->assertSame('Diskon Akhir Tahun 15%', $promo->fresh()->title);

        // Pengaturan toko
        $this->put('/penjual/settings', [
            'store_name' => 'Rumah Kain Palembang Heritage',
            'instagram_handle' => '@rumahkain.palembang',
            'whatsapp_number' => '62812-9999-8888',
            'store_city' => 'Palembang',
            'pickup_address' => 'Jl. Sudirman No. 88, Palembang',
            'pickup_hours' => 'Senin–Sabtu, 09.00–20.00 WIB',
            'promo_banner_text' => 'Promo akhir tahun sedang berlangsung',
            'price_disclaimer' => 'Harga estimasi.',
        ])->assertRedirect(route('admin.settings.index'))->assertSessionHas('status');

        $this->assertSame('Rumah Kain Palembang Heritage', StoreSetting::getValue('store_name'));
        $this->assertSame('62812-9999-8888', StoreSetting::getValue('whatsapp_number'));
        $this->assertSame('Jl. Sudirman No. 88, Palembang', StoreSetting::getValue('pickup_address'));
        $this->assertSame('Promo akhir tahun sedang berlangsung', StoreSetting::getValue('promo_banner_text'));

        $this->from('/penjual/settings')
            ->put('/penjual/settings', [
                'store_name' => 'Toko',
                'instagram_handle' => '@toko',
                'whatsapp_number' => 'bukan-nomor',
                'store_city' => 'Palembang',
                'pickup_address' => 'Alamat',
                'pickup_hours' => 'Jam',
            ])
            ->assertSessionHasErrors('whatsapp_number');

        $this->assertSame('Rumah Kain Palembang Heritage', StoreSetting::getValue('store_name'));
    }

    public function test_halaman_etalase_publik_memuat_katalog_dan_header_keamanan(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('window.__RK_CATALOG__', false)
            ->assertSee('rk-app', false)
            ->assertSee('Meja Rancang')
            ->assertSee('Lemari Hampers')
            ->assertSee('AKHIRTAHUN')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $this->getJson('/api/catalog')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_panel_internal_pengembang_tidak_dapat_ditemukan_lewat_rute_publik(): void
    {
        // Alamat lama & tebakan umum selalu 404, bahkan saat APP_ENV=local.
        $this->app['env'] = 'local';

        foreach (['/dev/tokens', '/dev', '/admin', '/panel-dev', '/internal'] as $url) {
            $this->get($url)->assertNotFound();
        }

        // Tanpa rahasia di .env, panel internal tidak pernah aktif.
        config(['rumahkain.internal_secret_path' => null]);
        $this->get('/studio/rahasia-uji')->assertNotFound();

        // Rahasia benar tetapi APP_ENV bukan local → tetap 404.
        config(['rumahkain.internal_secret_path' => 'studio/rahasia-uji']);
        $this->app['env'] = 'production';
        $this->get('/studio/rahasia-uji')->assertNotFound();

        // Hanya saat local + path rahasia cocok → tampil, dengan header noindex.
        $this->app['env'] = 'local';
        $this->get('/studio/rahasia-uji')
            ->assertOk()
            ->assertSee('Inspeksi Design Tokens')
            ->assertSee('Uji Cue Audio')
            ->assertSee('name="robots" content="noindex, nofollow, noarchive"', false)
            ->assertSee('data-audio-cue="tick"', false)
            ->assertSee('data-audio-cue="fabric_place"', false)
            ->assertSee('data-audio-cue="lever_pull"', false)
            ->assertSee('data-audio-cue="roll_drop"', false)
            ->assertSee('data-audio-cue="lid_close"', false)
            ->assertSee('data-audio-cue="stamp"', false)
            ->assertSee('data-audio-cue="checkout_chime"', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');

        $this->get('/studio/rahasia-salah')->assertNotFound();
    }
}
