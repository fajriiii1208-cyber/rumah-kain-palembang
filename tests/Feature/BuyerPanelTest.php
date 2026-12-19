<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyerPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->travelTo(Carbon::create(2026, 12, 17, 10, 0, 0, 'Asia/Jakarta'));
    }

    /**
     * @return array<string, mixed>
     */
    private function createOrder(): array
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

    public function test_panel_pembeli_dapat_diakses_publik_dan_memuat_etalase(): void
    {
        $response = $this->get('/pembeli');

        $response->assertOk()
            ->assertSee('Panel Pembeli')
            ->assertSee('Lacak Pesanan')
            ->assertSee('Pesanan Anda')
            ->assertSee('Meja Rancang Busana')
            ->assertSee('Lemari Hampers')
            ->assertSee('Wastra Pilihan')
            ->assertSee('Songket WA Gambir Jumputan')
            ->assertSee('Jaket Kasual Pria Panel Tenun')
            ->assertSee('rk_buyer_orders', false)
            ->assertSee('action="'.route('buyer.track').'"', false)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        // Etalase publik mengarah ke Panel Pembeli, bukan memajang alamat Panel Penjual.
        $this->get('/')
            ->assertOk()
            ->assertSee(route('buyer.dashboard'), false)
            ->assertDontSee('/penjual', false)
            ->assertDontSee('/admin', false);
    }

    public function test_pembeli_dapat_melacak_pesanan_dengan_kode_dan_nomor_whatsapp(): void
    {
        $created = $this->createOrder();
        $order = Order::query()->where('order_code', $created['order_code'])->firstOrFail();

        // Format nomor apa pun yang dinormalisasi ke 62... tetap cocok.
        foreach (['0812-3456-7890', '+62 812 3456 7890', '81234567890'] as $phone) {
            $this->post('/pembeli/lacak', [
                'order_code' => strtolower($order->order_code),
                'customer_phone' => $phone,
            ])->assertOk()
                ->assertSee('Siti Rahma')
                ->assertSee($order->order_code)
                ->assertSee('Menunggu Konfirmasi')
                ->assertSee(format_idr((int) $order->grand_total))
                ->assertSee(route('receipt.show', $order->order_code), false)
                ->assertDontSee('Pesanan tidak ditemukan');
        }
    }

    public function test_pelacakan_menolak_nomor_salah_atau_kode_tidak_dikenal_tanpa_membocorkan_data(): void
    {
        $created = $this->createOrder();

        $this->post('/pembeli/lacak', [
            'order_code' => $created['order_code'],
            'customer_phone' => '0812-0000-0000',
        ])->assertOk()
            ->assertSee('Pesanan tidak ditemukan')
            ->assertDontSee('Siti Rahma');

        $this->post('/pembeli/lacak', [
            'order_code' => 'RKP-000000-ZZZZ',
            'customer_phone' => '0812-3456-7890',
        ])->assertOk()
            ->assertSee('Pesanan tidak ditemukan')
            ->assertDontSee('Siti Rahma');
    }

    public function test_form_pelacakan_wajib_diisi(): void
    {
        $this->from('/pembeli')
            ->post('/pembeli/lacak', ['order_code' => '', 'customer_phone' => ''])
            ->assertRedirect('/pembeli')
            ->assertSessionHasErrors(['order_code', 'customer_phone']);
    }
}
