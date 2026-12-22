<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Fabric;
use App\Models\Order;
use App\Models\PromoCode;
use Carbon\Carbon;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private const CABINET_SLUGS = [
        'songket-wa-gambir-jumputan',
        'songket-marun-sriwijaya',
        'jumputan-gambir-kopi',
        'tenun-krem-emas-sogan',
        'songket-magenta-bunga-emas',
        'songket-indigo-pelangi',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->seed(DemoCatalogSeeder::class);
        $this->travelTo(Carbon::create(2026, 12, 17, 10, 0, 0, 'Asia/Jakarta'));
    }

    /**
     * @return array<string, mixed>
     */
    private function atelierOrderPayload(array $overrides = []): array
    {
        return array_merge([
            'mode' => 'atelier',
            'customer_name' => 'Siti Rahma',
            'customer_phone' => '0812-3456-7890',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Merdeka No. 10, Palembang',
            'city' => 'Palembang',
            'notes' => 'Tolong bungkus dengan pita emas.',
            'garment_style_slug' => 'jaket-tenun-kasual',
            'fabric_slug' => 'songket-wa-gambir-jumputan',
            'base_color_slug' => 'terakota-gambir',
            'panel_placement_slug' => 'panel-dada-jaket',
            'order_package_slug' => 'kain-satuan',
            'packaging_addon_slugs' => ['hardbox-marun-emas'],
            'promo_code' => 'AKHIRTAHUN',
        ], $overrides);
    }

    /**
     * @return array<string, mixed>
     */
    private function cabinetOrderPayload(array $overrides = []): array
    {
        return array_merge([
            'mode' => 'cabinet',
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '+62 813 1111 2222',
            'delivery_method' => 'pickup',
            'notes' => 'Diambil sore hari.',
            'cabinet_bundle_slug' => 'hampers-seragam-6',
            'fabric_slugs' => self::CABINET_SLUGS,
            'promo_code' => 'HAMPERS75',
        ], $overrides);
    }

    public function test_checkout_atelier_membuat_pesanan_201_menyimpan_snapshot_dan_menaikkan_pemakaian_promo(): void
    {
        $promo = PromoCode::query()->where('code', 'AKHIRTAHUN')->firstOrFail();
        $this->assertSame(0, $promo->used_count);

        $response = $this->postJson('/api/orders', $this->atelierOrderPayload());

        $response->assertCreated()
            ->assertJsonPath('mode', 'atelier')
            ->assertJsonPath('status', 'pending')
            ->assertJsonPath('status_label', 'Menunggu Konfirmasi')
            ->assertJsonPath('subtotal', 455000)
            ->assertJsonPath('discount_amount', 45500)
            ->assertJsonPath('packaging_fee', 0)
            ->assertJsonPath('shipping_estimate', 15000)
            ->assertJsonPath('grand_total', 424500)
            ->assertJsonPath('grand_total_formatted', 'Rp424.500')
            ->assertJsonPath('total_meters', 2.5);

        $data = $response->json();
        $orderCode = $data['order_code'];

        $this->assertMatchesRegularExpression('/^RKP-202612-[A-Z2-9]{4}$/', $orderCode);
        $this->assertSame(url('/nota/'.$orderCode), $data['receipt_url']);
        $this->assertStringStartsWith('https://wa.me/6281200000000?text=', $data['whatsapp_url']);
        $this->assertStringContainsString(rawurlencode($orderCode), $data['whatsapp_url']);

        $order = Order::query()->where('order_code', $orderCode)->firstOrFail();
        $this->assertSame('atelier', $order->mode->value);
        $this->assertSame(OrderStatus::PENDING, $order->status);
        $this->assertSame('Siti Rahma', $order->customer_name);
        $this->assertSame('6281234567890', $order->customer_phone);
        $this->assertSame('delivery', $order->delivery_method->value);
        $this->assertSame('Jl. Merdeka No. 10, Palembang', $order->shipping_address);
        $this->assertSame('Palembang', $order->city);
        $this->assertSame('Tolong bungkus dengan pita emas.', $order->notes);
        $this->assertSame(455000, $order->subtotal);
        $this->assertSame(45500, $order->discount_amount);
        $this->assertSame(0, $order->packaging_fee);
        $this->assertSame(15000, $order->shipping_estimate);
        $this->assertSame(424500, $order->grand_total);
        $this->assertSame($promo->id, $order->promo_code_id);
        $this->assertSame('AKHIRTAHUN', $order->promo_code_snapshot);
        $this->assertNull($order->cabinet_bundle_id);

        $snapshot = $order->config_snapshot;
        $this->assertIsArray($snapshot);
        $this->assertSame('atelier', $snapshot['mode']);
        $this->assertSame('jaket-tenun-kasual', $snapshot['input']['garment_style_slug']);
        $this->assertSame(424500, $snapshot['quote']['summary']['grand_total']);
        $this->assertSame('RKP-AT-', substr($snapshot['quote']['barcode_seed'], 0, 7));

        $this->assertSame(5, $order->items()->count());
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'item_role' => 'garment',
            'line_total' => 385000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'item_role' => 'fabric',
            'fabric_id' => Fabric::query()->where('slug', 'songket-wa-gambir-jumputan')->value('id'),
        ]);

        $this->assertSame(1, $promo->fresh()->used_count);
    }

    public function test_checkout_cabinet_dengan_tiga_gulungan_ditolak_422_tanpa_mengubah_database(): void
    {
        $response = $this->postJson('/api/orders', $this->cabinetOrderPayload([
            'fabric_slugs' => array_slice(self::CABINET_SLUGS, 0, 3),
        ]));

        $response->assertStatus(422)->assertJsonValidationErrors(['fabric_slugs']);
        $this->assertStringContainsString('tepat 6 gulungan', (string) $response->json('errors.fabric_slugs.0'));

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertSame(0, PromoCode::query()->where('code', 'HAMPERS75')->value('used_count'));
    }

    public function test_checkout_cabinet_enam_gulungan_berhasil_menyimpan_bundle_dan_item_terkait(): void
    {
        $promo = PromoCode::query()->where('code', 'HAMPERS75')->firstOrFail();

        $response = $this->postJson('/api/orders', $this->cabinetOrderPayload());

        $response->assertCreated()
            ->assertJsonPath('mode', 'cabinet')
            ->assertJsonPath('status', 'pending')
            ->assertJsonPath('subtotal', 1450000)
            ->assertJsonPath('discount_amount', 75000)
            ->assertJsonPath('packaging_fee', 0)
            ->assertJsonPath('shipping_estimate', 0)
            ->assertJsonPath('grand_total', 1375000)
            ->assertJsonPath('grand_total_formatted', 'Rp1.375.000')
            ->assertJsonPath('total_meters', 12);

        $data = $response->json();
        $order = Order::query()->where('order_code', $data['order_code'])->firstOrFail();

        $this->assertSame('cabinet', $order->mode->value);
        $this->assertSame('6281311112222', $order->customer_phone);
        $this->assertSame('pickup', $order->delivery_method->value);
        $this->assertSame($promo->id, $order->promo_code_id);
        $this->assertNotNull($order->cabinet_bundle_id);
        $this->assertSame('hampers-seragam-6', $order->cabinetBundle?->slug);
        $this->assertSame(7, $order->items()->count());
        $this->assertSame(6, $order->items()->where('item_role', 'bundle_slot')->count());
        $this->assertSame(1, $order->items()->where('item_role', 'bundle')->count());
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'item_role' => 'bundle',
            'line_total' => 1450000,
        ]);
        $this->assertSame(1, $promo->fresh()->used_count);

        $snapshot = $order->config_snapshot;
        $this->assertTrue($snapshot['quote']['is_complete']);
        $this->assertSame(145000, $snapshot['quote']['summary']['bundle_savings']);
        $this->assertSame(self::CABINET_SLUGS, $snapshot['input']['fabric_slugs']);
    }

    public function test_checkout_menghitung_ulang_harga_di_server_dan_mengabaikan_nominal_dari_client(): void
    {
        // Klien mencoba memalsukan nominal total menjadi Rp1.
        $response = $this->postJson('/api/orders', $this->atelierOrderPayload([
            'subtotal' => 1,
            'discount_amount' => 999999,
            'grand_total' => 1,
            'shipping_estimate' => 0,
            'total_meters' => 0.01,
            'price_per_piece' => 1,
        ]));

        $response->assertCreated()
            ->assertJsonPath('subtotal', 455000)
            ->assertJsonPath('discount_amount', 45500)
            ->assertJsonPath('shipping_estimate', 15000)
            ->assertJsonPath('grand_total', 424500)
            ->assertJsonPath('total_meters', 2.5);

        $order = Order::query()->where('order_code', $response->json('order_code'))->firstOrFail();
        $this->assertSame(424500, $order->grand_total);
        $this->assertSame(455000, $order->subtotal);
    }

    public function test_checkout_dengan_kode_promo_tidak_valid_tetap_tersimpan_tanpa_diskon(): void
    {
        $response = $this->postJson('/api/orders', $this->atelierOrderPayload([
            'promo_code' => 'NGARANG',
        ]));

        $response->assertCreated()
            ->assertJsonPath('subtotal', 455000)
            ->assertJsonPath('discount_amount', 0)
            ->assertJsonPath('grand_total', 470000);

        $order = Order::query()->where('order_code', $response->json('order_code'))->firstOrFail();
        $this->assertNull($order->promo_code_id);
        $this->assertNull($order->promo_code_snapshot);
        $this->assertFalse($order->config_snapshot['quote']['promo']['applied']);
    }

    public function test_checkout_menolak_input_pelanggan_dan_alamat_yang_tidak_valid(): void
    {
        $this->postJson('/api/orders', $this->atelierOrderPayload([
            'customer_name' => '',
            'customer_phone' => 'abc',
        ]))->assertStatus(422)->assertJsonValidationErrors(['customer_name', 'customer_phone']);

        // Kirim ekspedisi tanpa alamat & kota
        $this->postJson('/api/orders', $this->atelierOrderPayload([
            'shipping_address' => null,
            'city' => null,
        ]))->assertStatus(422)->assertJsonValidationErrors(['shipping_address', 'city']);

        // Mode tidak dikenal
        $this->postJson('/api/orders', [
            'mode' => 'lainnya',
            'customer_name' => 'Tamu',
            'customer_phone' => '081234567890',
        ])->assertStatus(422)->assertJsonValidationErrors(['mode']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_halaman_nota_digital_publik_menampilkan_snapshot_pesanan_dan_tombol_ekspor(): void
    {
        $created = $this->postJson('/api/orders', $this->atelierOrderPayload())->assertCreated()->json();
        $code = $created['order_code'];

        $response = $this->get('/nota/'.$code);

        $response->assertOk()
            ->assertSee($code)
            ->assertSee('RUMAH KAIN PALEMBANG')
            ->assertSee('Siti Rahma')
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee('Rp424.500')
            ->assertSee('AKHIRTAHUN')
            ->assertSee('data-export-receipt', false)
            ->assertSee('rk-receipt-data', false)
            ->assertSee('window.print()', false)
            ->assertSee('https://wa.me/6281200000000?text=', false)
            ->assertSee('Jaket Kasual Pria Panel Tenun');

        // Kode huruf kecil tetap ditemukan (controller meng-uppercase parameter).
        $this->get('/nota/'.strtolower($code))->assertOk()->assertSee($code);

        // Halaman memuat data JSON untuk ekspor PNG.
        $html = $response->getContent();
        $this->assertMatchesRegularExpression('/<script type="application\/json" id="rk-receipt-data">(.*?)<\/script>/s', $html);
        preg_match('/<script type="application\/json" id="rk-receipt-data">(.*?)<\/script>/s', $html, $matches);
        $receiptData = json_decode($matches[1], true);
        $this->assertIsArray($receiptData);
        $this->assertSame($code, $receiptData['order_code']);
        $this->assertSame('Siti Rahma', $receiptData['customer_name']);
        $this->assertSame('Rp424.500', $receiptData['grand_total_formatted']);
        $this->assertSame('Rp455.000', $receiptData['subtotal_formatted']);
        $this->assertSame('Rp45.500', $receiptData['discount_amount_formatted']);
        $this->assertSame('2,50 m', $receiptData['total_meters']);
        $this->assertSame('AKHIRTAHUN', $receiptData['promo_code']);
        $this->assertSame('atelier', $receiptData['mode']);
        $this->assertCount(5, $receiptData['items']);
        $this->assertArrayHasKey('formatted_line_total', $receiptData['items'][0]);

        $this->get('/nota/RKP-202612-ZZZZ')->assertNotFound();
    }

    public function test_nota_tetap_menampilkan_harga_historis_meski_katalog_dan_promo_berubah(): void
    {
        $created = $this->postJson('/api/orders', $this->cabinetOrderPayload())->assertCreated()->json();
        $code = $created['order_code'];

        // Setelah pesanan dibuat: harga kain naik, judul promo berubah, promo dinonaktifkan.
        Fabric::query()->where('slug', 'songket-wa-gambir-jumputan')->update(['price_per_piece' => 999000]);
        PromoCode::query()->where('code', 'HAMPERS75')->update(['title' => 'Judul Baru', 'is_active' => false]);

        $this->get('/nota/'.$code)
            ->assertOk()
            ->assertSee('Rp1.375.000')
            ->assertSee('Rp1.450.000')
            ->assertSee('HAMPERS75')
            ->assertDontSee('Rp999.000');
    }
}
