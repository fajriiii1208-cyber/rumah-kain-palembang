<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Fabric;
use App\Models\PromoCode;
use Carbon\Carbon;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingApiTest extends TestCase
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
    private function atelierPayload(array $overrides = []): array
    {
        return array_merge([
            'garment_style_slug' => 'jaket-tenun-kasual',
            'fabric_slug' => 'songket-wa-gambir-jumputan',
            'base_color_slug' => 'terakota-gambir',
            'panel_placement_slug' => 'panel-dada-jaket',
            'order_package_slug' => 'kain-satuan',
            'packaging_addon_slugs' => ['hardbox-marun-emas'],
            'delivery_method' => 'delivery',
            'city' => 'Palembang',
            'promo_code' => 'AKHIRTAHUN',
        ], $overrides);
    }

    /**
     * @return array<string, mixed>
     */
    private function cabinetPayload(array $overrides = []): array
    {
        return array_merge([
            'cabinet_bundle_slug' => 'hampers-seragam-6',
            'fabric_slugs' => self::CABINET_SLUGS,
            'delivery_method' => 'delivery',
            'city' => 'Palembang',
            'promo_code' => 'AKHIRTAHUN',
        ], $overrides);
    }

    public function test_health_endpoint_mengembalikan_status_ok(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('timezone', 'Asia/Jakarta');
    }

    public function test_catalog_endpoint_mengembalikan_katalog_publik_lengkap(): void
    {
        $response = $this->getJson('/api/catalog')->assertOk();

        $response->assertJsonStructure([
            'garment_styles' => [['id', 'slug', 'name', 'base_price', 'base_price_formatted', 'svg_key', 'accent_hex', 'badge_text', 'short_label', 'image_url', 'category_label']],
            'fabrics' => [['id', 'slug', 'sku', 'name', 'short_label', 'origin_type', 'pattern_key', 'primary_hex', 'secondary_hex', 'motif_hex', 'price_per_piece', 'price_per_piece_formatted', 'price_addon_atelier', 'price_addon_atelier_formatted', 'image_url']],
            'cabinet_fabrics' => [['slug', 'name', 'price_per_piece_formatted']],
            'base_colors' => [['slug', 'name', 'price_delta', 'price_delta_formatted', 'hex_code', 'shadow_hex', 'ink_contrast_hex']],
            'panel_placements' => [['slug', 'name', 'price_delta_formatted', 'svg_overlay_key', 'short_label']],
            'order_packages' => [['slug', 'name', 'multiplier_sets', 'discount_percent', 'tailoring_fee_per_set_formatted', 'badge_text', 'requires_tailoring']],
            'packaging_addons' => [['slug', 'name', 'addon_type', 'price_formatted', 'box_color_hex', 'ribbon_hex', 'is_default']],
            'cabinet_bundles' => [['slug', 'name', 'bundle_price', 'bundle_price_formatted', 'compare_at_price_formatted', 'slots_count', 'packaging_label', 'pickup_location', 'is_default']],
            'settings' => ['store_name', 'whatsapp_number', 'pickup_address', 'promo_banner_text'],
        ]);

        $data = $response->json();

        $this->assertCount(6, $data['garment_styles']);
        $this->assertCount(9, $data['fabrics']);
        $this->assertCount(9, $data['cabinet_fabrics']);
        $this->assertCount(6, $data['base_colors']);
        $this->assertCount(5, $data['panel_placements']);
        $this->assertCount(4, $data['order_packages']);
        $this->assertCount(5, $data['packaging_addons']);
        $this->assertCount(2, $data['cabinet_bundles']);

        $this->assertSame('Rumah Kain Palembang', $data['settings']['store_name']);
        $this->assertSame('hampers-seragam-6', $data['cabinet_bundles'][0]['slug']);
        $this->assertSame('Rp1.450.000', $data['cabinet_bundles'][0]['bundle_price_formatted']);
        $this->assertSame('Rp1.690.000', $data['cabinet_bundles'][0]['compare_at_price_formatted']);
        $this->assertStringStartsWith('Rp', $data['garment_styles'][0]['base_price_formatted']);
        $this->assertStringStartsWith('Rp', $data['fabrics'][0]['price_per_piece_formatted']);
    }

    public function test_quote_atelier_menghitung_total_diskon_dan_ongkir_dengan_benar(): void
    {
        $response = $this->postJson('/api/quote/atelier', $this->atelierPayload());

        $response->assertOk()
            ->assertJsonPath('mode', 'atelier')
            ->assertJsonPath('is_complete', true)
            ->assertJsonPath('summary.subtotal', 455000)
            ->assertJsonPath('summary.package_discount', 0)
            ->assertJsonPath('summary.promo_discount', 45500)
            ->assertJsonPath('summary.packaging_fee', 0)
            ->assertJsonPath('summary.shipping_estimate', 15000)
            ->assertJsonPath('summary.grand_total', 424500)
            ->assertJsonPath('summary.total_meters', 2.5)
            ->assertJsonPath('summary.bundle_savings', 0)
            ->assertJsonPath('formatted.subtotal', 'Rp455.000')
            ->assertJsonPath('formatted.promo_discount', 'Rp45.500')
            ->assertJsonPath('formatted.grand_total', 'Rp424.500')
            ->assertJsonPath('formatted.total_meters', '2,50 m')
            ->assertJsonPath('formatted.shipping_estimate', 'Rp15.000')
            ->assertJsonPath('promo.applied', true)
            ->assertJsonPath('promo.code', 'AKHIRTAHUN')
            ->assertJsonPath('promo.discount_amount', 45500)
            ->assertJsonPath('delivery_method', 'delivery')
            ->assertJsonPath('city', 'Palembang');

        $data = $response->json();

        $this->assertMatchesRegularExpression('/^RKP-AT-[0-9A-F]{6}$/', $data['barcode_seed']);
        $this->assertCount(5, $data['receipt_lines']);

        $expectedRoles = ['garment', 'fabric', 'color', 'panel', 'addon'];
        foreach ($data['receipt_lines'] as $index => $line) {
            $this->assertSame($expectedRoles[$index], $line['item_role']);
            $this->assertSame($index + 1, $line['slot_index']);
            foreach (['label', 'detail_text', 'qty', 'unit_price', 'line_total', 'formatted_line_total', 'formatted_unit_price'] as $key) {
                $this->assertArrayHasKey($key, $line);
            }
            $this->assertIsInt($line['unit_price']);
            $this->assertIsInt($line['line_total']);
            $this->assertArrayHasKey('fabric_id', $line);
        }

        $this->assertSame(385000, $data['receipt_lines'][0]['line_total']);
        $this->assertSame(45000, $data['receipt_lines'][1]['line_total']);
        $this->assertSame(Fabric::query()->where('slug', 'songket-wa-gambir-jumputan')->value('id'), $data['receipt_lines'][1]['fabric_id']);

        // Invariant: grand_total = max(0, subtotal - promo + packaging + shipping)
        $summary = $data['summary'];
        $this->assertSame(
            max(0, $summary['subtotal'] - $summary['promo_discount'] + $summary['packaging_fee'] + $summary['shipping_estimate']),
            $summary['grand_total'],
        );
    }

    public function test_quote_atelier_paket_sarimbit_menerapkan_multiplier_diskon_dan_jasa_jahit(): void
    {
        // 2 set: (385000 + 45000 + 0 + 25000) * 2 = 910000; diskon 8% = 72800; subtotal = 837200
        $payload = $this->atelierPayload([
            'order_package_slug' => 'paket-sarimbit-couple',
            'promo_code' => null,
            'delivery_method' => 'pickup',
            'city' => null,
        ]);

        $response = $this->postJson('/api/quote/atelier', $payload)->assertOk();
        $data = $response->json();

        $this->assertSame(910000, $data['summary']['raw_garment_subtotal']);
        $this->assertSame(72800, $data['summary']['package_discount']);
        $this->assertSame(837200, $data['summary']['subtotal']);
        $this->assertSame(0, $data['summary']['shipping_estimate']);
        $this->assertSame(837200, $data['summary']['grand_total']);
        $this->assertSame(2, $data['summary']['sets']);
        $this->assertFalse($data['promo']['applied']);
        $this->assertSame('RKP-AT-', substr($data['barcode_seed'], 0, 7));

        // Kain + jasa jahit 1 set: 385000 + 45000 + 25000 + 195000 = 650000, pickup = 0 ongkir
        $tailored = $this->postJson('/api/quote/atelier', $this->atelierPayload([
            'order_package_slug' => 'set-jahit-eksklusif',
            'promo_code' => 'SARIMBIT50',
            'delivery_method' => 'pickup',
            'city' => null,
        ]))->assertOk()->json();

        $this->assertSame(195000, $tailored['summary']['tailoring_total']);
        $this->assertSame(650000, $tailored['summary']['subtotal']);
        $this->assertSame(50000, $tailored['summary']['promo_discount']);
        $this->assertSame(600000, $tailored['summary']['grand_total']);
        $this->assertTrue($tailored['promo']['applied']);
        $this->assertSame('SARIMBIT50', $tailored['promo']['code']);
        $this->assertContains('package', array_column($tailored['receipt_lines'], 'item_role'));
    }

    public function test_quote_atelier_tarif_ongkir_mengikuti_kota_tujuan(): void
    {
        foreach ([
            ['Palembang', 15000],
            ['Kota Palembang', 15000],
            ['Prabumulih', 25000],
            ['Lubuklinggau', 25000],
            ['Bandung', 38000],
        ] as [$city, $expectedShipping]) {
            $this->postJson('/api/quote/atelier', $this->atelierPayload([
                'promo_code' => null,
                'delivery_method' => 'delivery',
                'city' => $city,
            ]))->assertOk()->assertJsonPath('summary.shipping_estimate', $expectedShipping);
        }

        // Metode pickup selalu 0 ongkir meski kota diisi.
        $this->postJson('/api/quote/atelier', $this->atelierPayload([
            'promo_code' => null,
            'delivery_method' => 'pickup',
            'city' => 'Bandung',
        ]))->assertOk()->assertJsonPath('summary.shipping_estimate', 0);
    }

    public function test_quote_atelier_menolak_slug_tidak_valid_dengan_422(): void
    {
        $this->postJson('/api/quote/atelier', $this->atelierPayload([
            'garment_style_slug' => 'model-tidak-ada',
            'fabric_slug' => '',
        ]))->assertStatus(422)
            ->assertJsonValidationErrors(['garment_style_slug', 'fabric_slug']);
    }

    public function test_quote_atelier_addon_aksesori_dan_kemasan_non_default_dihitung_terpisah(): void
    {
        // 385000 + 45000 + 25000 = 455000 (busana) + 153000 (aksesori & kartu) = 608000 subtotal
        // Kemasan kayu 35000 masuk packaging_fee → grand_total 643000.
        $data = $this->postJson('/api/quote/atelier', $this->atelierPayload([
            'packaging_addon_slugs' => ['kotak-besek-songket', 'selendang-serasi', 'kartu-ucapan-kaligrafi'],
            'promo_code' => null,
            'delivery_method' => 'pickup',
            'city' => null,
        ]))->assertOk()->json();

        $this->assertSame(35000, $data['summary']['packaging_fee']);
        $this->assertSame(153000, $data['summary']['addons_total']);
        $this->assertSame(608000, $data['summary']['subtotal']);
        $this->assertSame(643000, $data['summary']['grand_total']);
        $this->assertSame('Rp35.000', $data['formatted']['packaging_fee']);
        $this->assertSame('Rp643.000', $data['formatted']['grand_total']);
        $this->assertCount(7, $data['receipt_lines']);
        $this->assertSame(643000, array_sum(array_column($data['receipt_lines'], 'line_total')));
        $addonLines = array_values(array_filter($data['receipt_lines'], fn ($line) => $line['item_role'] === 'addon'));
        $this->assertCount(3, $addonLines);
        $this->assertSame(['packaging', 'accessory', 'card'], array_column($addonLines, 'addon_type'));
        $this->assertSame(35000, $addonLines[0]['line_total']);
    }

    public function test_quote_cabinet_enam_gulungan_memakai_harga_paket_dan_hemat_eceran(): void
    {
        $response = $this->postJson('/api/quote/cabinet', $this->cabinetPayload());

        $response->assertOk()
            ->assertJsonPath('mode', 'cabinet')
            ->assertJsonPath('is_complete', true)
            ->assertJsonPath('summary.subtotal', 1450000)
            ->assertJsonPath('summary.bundle_savings', 145000)
            ->assertJsonPath('summary.retail_sum', 1595000)
            ->assertJsonPath('summary.promo_discount', 145000)
            ->assertJsonPath('summary.shipping_estimate', 15000)
            ->assertJsonPath('summary.grand_total', 1320000)
            ->assertJsonPath('summary.total_meters', 12)
            ->assertJsonPath('summary.selected_count', 6)
            ->assertJsonPath('summary.slots_required', 6)
            ->assertJsonPath('summary.bundle_price', 1450000)
            ->assertJsonPath('formatted.subtotal', 'Rp1.450.000')
            ->assertJsonPath('formatted.bundle_savings', 'Rp145.000')
            ->assertJsonPath('formatted.grand_total', 'Rp1.320.000')
            ->assertJsonPath('formatted.total_meters', '12,00 m')
            ->assertJsonPath('promo.applied', true)
            ->assertJsonPath('promo.code', 'AKHIRTAHUN')
            ->assertJsonPath('bundle.slug', 'hampers-seragam-6')
            ->assertJsonPath('bundle.slots_count', 6);

        $data = $response->json();

        $this->assertMatchesRegularExpression('/^RKP-CB-[0-9A-F]{6}$/', $data['barcode_seed']);
        $this->assertCount(7, $data['receipt_lines']);
        $this->assertSame('bundle_slot', $data['receipt_lines'][0]['item_role']);
        $this->assertSame('Termasuk', $data['receipt_lines'][0]['formatted_line_total']);
        $this->assertSame('bundle', $data['receipt_lines'][6]['item_role']);
        $this->assertSame(1450000, $data['receipt_lines'][6]['line_total']);
    }

    public function test_quote_cabinet_kurang_dari_enam_gulungan_belum_complete_dan_memakai_harga_eceran(): void
    {
        $three = [
            'songket-wa-gambir-jumputan', // 265000
            'songket-marun-sriwijaya',    // 295000
            'jumputan-gambir-kopi',       // 225000
        ]; // retail 785000

        $data = $this->postJson('/api/quote/cabinet', $this->cabinetPayload([
            'fabric_slugs' => $three,
            'delivery_method' => 'pickup',
            'city' => null,
            'promo_code' => null,
        ]))->assertOk()->json();

        $this->assertFalse($data['is_complete']);
        $this->assertSame(785000, $data['summary']['subtotal']);
        $this->assertSame(785000, $data['summary']['retail_sum']);
        $this->assertSame(0, $data['summary']['bundle_savings']);
        $this->assertSame(3, $data['summary']['selected_count']);
        $this->assertSame(0, $data['summary']['shipping_estimate']);
        $this->assertSame(785000, $data['summary']['grand_total']);
        $this->assertCount(3, $data['receipt_lines']);
        $this->assertSame(785000, array_sum(array_column($data['receipt_lines'], 'line_total')));
    }

    public function test_quote_cabinet_mengizinkan_gulungan_duplikat_dan_bundle_ekonomis(): void
    {
        // 6× kain yang sama: retail 6 × 265000 = 1590000, paket ekonomis 1290000 → hemat 300000
        $dupes = array_fill(0, 6, 'songket-wa-gambir-jumputan');

        $data = $this->postJson('/api/quote/cabinet', $this->cabinetPayload([
            'cabinet_bundle_slug' => 'hampers-kado-6-ekonomis',
            'fabric_slugs' => $dupes,
            'delivery_method' => 'delivery',
            'city' => 'Prabumulih',
            'promo_code' => 'HAMPERS75',
        ]))->assertOk()->json();

        $this->assertTrue($data['is_complete']);
        $this->assertSame(1290000, $data['summary']['subtotal']);
        $this->assertSame(1590000, $data['summary']['retail_sum']);
        $this->assertSame(300000, $data['summary']['bundle_savings']);
        $this->assertSame(75000, $data['summary']['promo_discount']);
        $this->assertSame(25000, $data['summary']['shipping_estimate']);
        $this->assertSame(1290000 - 75000 + 25000, $data['summary']['grand_total']);
        $this->assertSame('hampers-kado-6-ekonomis', $data['bundle']['slug']);
        $this->assertCount(6, array_filter($data['receipt_lines'], fn ($line) => $line['item_role'] === 'bundle_slot'));
    }

    public function test_quote_cabinet_menolak_lebih_dari_enam_gulungan_atau_kain_tidak_ada(): void
    {
        $this->postJson('/api/quote/cabinet', $this->cabinetPayload([
            'fabric_slugs' => array_merge(self::CABINET_SLUGS, ['songket-biru-perak-runway']),
        ]))->assertStatus(422)->assertJsonValidationErrors(['fabric_slugs']);

        $this->postJson('/api/quote/cabinet', $this->cabinetPayload([
            'fabric_slugs' => ['kain-fiktif'],
        ]))->assertStatus(422)->assertJsonValidationErrors(['fabric_slugs.0']);

        $this->postJson('/api/quote/cabinet', $this->cabinetPayload([
            'fabric_slugs' => [],
        ]))->assertStatus(422)->assertJsonValidationErrors(['fabric_slugs']);
    }

    public function test_promo_check_kode_dengan_spasi_tidak_dikenal_ditolak(): void
    {
        $response = $this->postJson('/api/promo/check', [
            'code' => 'akhir tahun',
            'mode' => 'cabinet',
            'subtotal' => 1450000,
        ])->assertOk();

        $response->assertJsonPath('applied', false)
            ->assertJsonPath('discount_amount', 0);
        $this->assertStringContainsString('tidak ditemukan', (string) $response->json('message'));
    }

    public function test_promo_check_kode_berhasil_dan_pesan_galat_jelas(): void
    {
        $this->postJson('/api/promo/check', [
            'code' => 'akhirtahun',
            'mode' => 'cabinet',
            'subtotal' => 1450000,
        ])->assertOk()
            ->assertJsonPath('applied', true)
            ->assertJsonPath('code', 'AKHIRTAHUN')
            ->assertJsonPath('discount_amount', 145000)
            ->assertJsonPath('discount_amount_formatted', 'Rp145.000');

        // Plafon maksimal diskon 250.000 (10% dari 3.000.000 = 300.000 → dipotong ke 250.000)
        $this->postJson('/api/promo/check', [
            'code' => 'AKHIRTAHUN',
            'mode' => 'atelier',
            'subtotal' => 3000000,
        ])->assertOk()
            ->assertJsonPath('applied', true)
            ->assertJsonPath('discount_amount', 250000);

        // Minimal belanja tidak terpenuhi (min 400.000)
        $tooSmall = $this->postJson('/api/promo/check', [
            'code' => 'AKHIRTAHUN',
            'mode' => 'atelier',
            'subtotal' => 100000,
        ])->assertOk();
        $tooSmall->assertJsonPath('applied', false)
            ->assertJsonPath('discount_amount', 0);
        $this->assertStringContainsString('Minimal belanja', (string) $tooSmall->json('message'));

        // Kode tidak dikenal
        $unknown = $this->postJson('/api/promo/check', [
            'code' => 'TIDAKADA',
            'mode' => 'atelier',
            'subtotal' => 500000,
        ])->assertOk();
        $unknown->assertJsonPath('applied', false)->assertJsonPath('discount_amount', 0);
        $this->assertStringContainsString('tidak ditemukan', (string) $unknown->json('message'));

        // Salah mode: SARIMBIT50 hanya untuk atelier
        $wrongMode = $this->postJson('/api/promo/check', [
            'code' => 'SARIMBIT50',
            'mode' => 'cabinet',
            'subtotal' => 1450000,
        ])->assertOk();
        $wrongMode->assertJsonPath('applied', false);
        $this->assertStringContainsString('hanya berlaku', (string) $wrongMode->json('message'));
    }

    public function test_promo_check_menolak_kuota_habis_dan_memvalidasi_input(): void
    {
        $promo = PromoCode::query()->where('code', 'AKHIRTAHUN')->firstOrFail();
        $promo->update(['usage_limit' => 5, 'used_count' => 5]);

        $exhausted = $this->postJson('/api/promo/check', [
            'code' => 'AKHIRTAHUN',
            'mode' => 'atelier',
            'subtotal' => 500000,
        ])->assertOk();
        $exhausted->assertJsonPath('applied', false)->assertJsonPath('discount_amount', 0);
        $this->assertStringContainsString('Kuota', (string) $exhausted->json('message'));

        $this->postJson('/api/promo/check', [
            'code' => '',
            'mode' => 'tidak-valid',
            'subtotal' => -5,
        ])->assertStatus(422)->assertJsonValidationErrors(['code', 'mode', 'subtotal']);
    }
}
