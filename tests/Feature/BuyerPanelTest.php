<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Buyer;
use App\Models\Order;
use Carbon\Carbon;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BuyerPanelTest extends TestCase
{
    use RefreshDatabase;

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
    private function orderPayload(array $overrides = []): array
    {
        return array_merge([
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
        ], $overrides);
    }

    private function createBuyer(array $overrides = []): Buyer
    {
        return Buyer::query()->create(array_merge([
            'name' => 'Siti Rahma',
            'email' => 'siti.rahma@example.test',
            'phone' => '6281234567890',
            'password' => 'RahasiaKuat123',
        ], $overrides));
    }

    public function test_tamu_diarahkan_ke_halaman_login_pembeli_dan_tidak_bisa_mengakses_panel(): void
    {
        $this->get('/pembeli')->assertRedirect(route('buyer.login'));

        $this->post('/pembeli/lacak', ['order_code' => 'RKP-202612-AB12', 'customer_phone' => '081234567890'])
            ->assertRedirect(route('buyer.login'));

        $this->get('/pembeli/login')
            ->assertOk()
            ->assertSee('Panel Pembeli')
            ->assertSee('Masuk ke Akun Pembeli')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false)
            ->assertSee('action="'.route('buyer.login.submit').'"', false)
            ->assertSee(route('buyer.register'), false)
            ->assertSee('noindex, nofollow', false)
            ->assertSee('name="robots"', false);

        $this->get('/pembeli/daftar')
            ->assertOk()
            ->assertSee('Buat Akun Pembeli')
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('action="'.route('buyer.register.submit').'"', false)
            ->assertSee(route('buyer.login'), false);

        // Etalase publik mengarah ke halaman masuk pembeli, bukan memajang alamat Panel Penjual.
        $this->get('/')
            ->assertOk()
            ->assertSee(route('buyer.login'), false)
            ->assertDontSee('/penjual', false)
            ->assertDontSee('/admin', false);
    }

    public function test_pembeli_bisa_mendaftar_akun_baru_dan_langsung_masuk(): void
    {
        $this->post('/pembeli/daftar', [
            'name' => 'Siti Rahma',
            'email' => 'Siti.Rahma@Example.Test',
            'phone' => '0812-3456-7890',
            'password' => 'RahasiaKuat123',
            'password_confirmation' => 'RahasiaKuat123',
        ])->assertRedirect(route('buyer.dashboard'))
            ->assertSessionHasNoErrors();

        $buyer = Buyer::query()->where('email', 'siti.rahma@example.test')->firstOrFail();
        $this->assertSame('Siti Rahma', $buyer->name);
        $this->assertSame('6281234567890', $buyer->phone);
        $this->assertTrue(Hash::check('RahasiaKuat123', $buyer->password));
        $this->assertNotSame('RahasiaKuat123', $buyer->password);
        $this->assertAuthenticatedAs($buyer, 'buyer');

        $this->get('/pembeli')
            ->assertOk()
            ->assertSee('Panel Pembeli')
            ->assertSee('Masuk sebagai Siti Rahma')
            ->assertSee('Pesanan Anda')
            ->assertSee('Wastra Pilihan')
            ->assertSee('Songket WA Gambir Jumputan')
            ->assertSee('Jaket Kasual Pria Panel Tenun')
            ->assertSee('Belum ada pesanan di akun ini')
            ->assertSee('action="'.route('buyer.track').'"', false)
            ->assertSee('action="'.route('buyer.logout').'"', false)
            ->assertDontSee('/penjual', false)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        // Pembeli yang sudah masuk tidak perlu melihat form login/daftar lagi.
        $this->get('/pembeli/login')->assertRedirect(route('buyer.dashboard'));
        $this->get('/pembeli/daftar')->assertRedirect(route('buyer.dashboard'));
    }

    public function test_pendaftaran_menolak_data_tidak_valid_dan_email_atau_nomor_duplikat(): void
    {
        $this->createBuyer();

        $this->from('/pembeli/daftar')->post('/pembeli/daftar', [
            'name' => '',
            'email' => 'bukan-email',
            'phone' => 'bukan-nomor',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])->assertRedirect('/pembeli/daftar')
            ->assertSessionHasErrors(['name', 'email', 'phone', 'password']);

        $this->from('/pembeli/daftar')->post('/pembeli/daftar', [
            'name' => 'Duplikat Email',
            'email' => 'SITI.RAHMA@example.test',
            'phone' => '0812-9999-8888',
            'password' => 'RahasiaKuat123',
            'password_confirmation' => 'RahasiaKuat123',
        ])->assertSessionHasErrors(['email']);

        $this->from('/pembeli/daftar')->post('/pembeli/daftar', [
            'name' => 'Duplikat Nomor',
            'email' => 'lain@example.test',
            'phone' => '0812-3456-7890',
            'password' => 'RahasiaKuat123',
            'password_confirmation' => 'RahasiaKuat123',
        ])->assertSessionHasErrors(['phone']);

        $this->from('/pembeli/daftar')->post('/pembeli/daftar', [
            'name' => 'Kata Sandi Pendek',
            'email' => 'pendek@example.test',
            'phone' => '0812-7777-6666',
            'password' => '1234567',
            'password_confirmation' => '1234567',
        ])->assertSessionHasErrors(['password']);

        $this->assertSame(1, Buyer::query()->count());
        $this->assertGuest('buyer');
    }

    public function test_pembeli_bisa_masuk_dan_keluar_dengan_aman(): void
    {
        $buyer = $this->createBuyer();

        $this->followingRedirects()
            ->from('/pembeli/login')
            ->post('/pembeli/login', [
                'email' => 'siti.rahma@example.test',
                'password' => 'KataSandiSalah123',
            ])->assertOk()
            ->assertSee('Email atau kata sandi tidak sesuai.')
            ->assertSee('Masuk ke Akun Pembeli');

        $this->assertGuest('buyer');

        $this->post('/pembeli/login', [
            'email' => 'SITI.RAHMA@example.test',
            'password' => 'RahasiaKuat123',
            'remember' => '1',
        ])->assertRedirect(route('buyer.dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertAuthenticatedAs($buyer, 'buyer');

        $this->get('/pembeli')
            ->assertOk()
            ->assertSee('Masuk sebagai Siti Rahma');

        $this->followingRedirects()
            ->post('/pembeli/logout')
            ->assertOk()
            ->assertSee('Anda telah keluar dari Panel Pembeli.')
            ->assertSee('Masuk ke Akun Pembeli');

        $this->assertGuest('buyer');
        $this->get('/pembeli')->assertRedirect(route('buyer.login'));
    }

    public function test_kredensial_admin_tidak_bisa_dipakai_untuk_masuk_panel_pembeli(): void
    {
        $this->from('/pembeli/login')->post('/pembeli/login', [
            'email' => (string) config('rumahkain.admin_email'),
            'password' => (string) config('rumahkain.admin_password'),
        ])->assertSessionHasErrors('email');

        $this->assertGuest('buyer');
        $this->assertDatabaseCount('buyers', 0);
    }

    public function test_pesanan_yang_dibuat_saat_masuk_akun_tertaut_dan_tampil_di_panel(): void
    {
        // Pesanan tamu (tanpa login) tidak tertaut ke akun siapa pun.
        $guest = $this->postJson('/api/orders', $this->orderPayload([
            'customer_name' => 'Tamu Undangan',
            'customer_phone' => '0812-0000-1111',
        ]))->assertCreated()->json();

        $guestOrder = Order::query()->where('order_code', $guest['order_code'])->firstOrFail();
        $this->assertNull($guestOrder->buyer_id);

        $buyer = $this->createBuyer();

        $this->post('/pembeli/login', [
            'email' => 'siti.rahma@example.test',
            'password' => 'RahasiaKuat123',
        ])->assertRedirect(route('buyer.dashboard'));

        $created = $this->postJson('/api/orders', $this->orderPayload([
            'customer_name' => 'Siti Rahma',
        ]))->assertCreated()->json();

        $order = Order::query()->where('order_code', $created['order_code'])->firstOrFail();
        $this->assertSame((int) $buyer->id, (int) $order->buyer_id);

        $this->get('/pembeli')
            ->assertOk()
            ->assertSee('Pesanan Anda')
            ->assertSee($order->order_code)
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee(format_idr((int) $order->grand_total))
            ->assertSee(route('receipt.show', $order->order_code), false)
            ->assertDontSee($guestOrder->order_code);
    }

    public function test_pembeli_hanya_bisa_melacak_pesanan_tamu_atau_pesanan_miliknya_sendiri(): void
    {
        $buyerA = $this->createBuyer([
            'name' => 'Andi Pembeli',
            'email' => 'andi@example.test',
            'phone' => '6281111111111',
        ]);
        $buyerB = $this->createBuyer([
            'name' => 'Budi Pembeli',
            'email' => 'budi@example.test',
            'phone' => '6282222222222',
        ]);

        // Pesanan tamu (buyer_id null).
        $guest = $this->postJson('/api/orders', $this->orderPayload([
            'customer_name' => 'Tamu Undangan',
            'customer_phone' => '0812-3456-7890',
        ]))->assertCreated()->json();
        $guestOrder = Order::query()->where('order_code', $guest['order_code'])->firstOrFail();
        $this->assertNull($guestOrder->buyer_id);

        // Pesanan milik pembeli B.
        $this->actingAs($buyerB, 'buyer');
        $orderBData = $this->postJson('/api/orders', $this->orderPayload([
            'customer_name' => 'Budi Pembeli',
            'customer_phone' => '0812-9999-0000',
        ]))->assertCreated()->json();
        $orderB = Order::query()->where('order_code', $orderBData['order_code'])->firstOrFail();
        $this->assertSame((int) $buyerB->id, (int) $orderB->buyer_id);

        // Pesanan milik pembeli A.
        $this->actingAs($buyerA, 'buyer');
        $orderAData = $this->postJson('/api/orders', $this->orderPayload([
            'customer_name' => 'Andi Pembeli',
            'customer_phone' => '0812-1111-2222',
        ]))->assertCreated()->json();
        $orderA = Order::query()->where('order_code', $orderAData['order_code'])->firstOrFail();
        $this->assertSame((int) $buyerA->id, (int) $orderA->buyer_id);

        $this->actingAs($buyerA, 'buyer');

        // Pesanan milik akun lain tidak boleh terlihat walau kode & nomor benar.
        $this->post('/pembeli/lacak', [
            'order_code' => $orderB->order_code,
            'customer_phone' => '0812-9999-0000',
        ])->assertOk()
            ->assertSee('Pesanan tidak ditemukan')
            ->assertDontSee('Budi Pembeli')
            ->assertDontSee(route('receipt.show', $orderB->order_code), false);

        // Pesanan milik sendiri tampil, dengan normalisasi format nomor.
        foreach (['0812-1111-2222', '+62 812 1111 2222', '81211112222'] as $phone) {
            $this->post('/pembeli/lacak', [
                'order_code' => strtolower($orderA->order_code),
                'customer_phone' => $phone,
            ])->assertOk()
                ->assertSee('Andi Pembeli')
                ->assertSee($orderA->order_code)
                ->assertSee('Menunggu Konfirmasi')
                ->assertSee(format_idr((int) $orderA->grand_total))
                ->assertSee(route('receipt.show', $orderA->order_code), false)
                ->assertDontSee('Pesanan tidak ditemukan');
        }

        // Pesanan tamu tetap bisa dilacak dengan kode + nomor WhatsApp yang dipakai.
        $this->post('/pembeli/lacak', [
            'order_code' => $guestOrder->order_code,
            'customer_phone' => '0812-3456-7890',
        ])->assertOk()
            ->assertSee('Tamu Undangan')
            ->assertSee($guestOrder->order_code)
            ->assertSee(route('receipt.show', $guestOrder->order_code), false)
            ->assertDontSee('Pesanan tidak ditemukan');

        // Nomor salah untuk pesanan tamu tetap ditolak dengan pesan seragam.
        $this->post('/pembeli/lacak', [
            'order_code' => $guestOrder->order_code,
            'customer_phone' => '0812-0000-0000',
        ])->assertOk()
            ->assertSee('Pesanan tidak ditemukan')
            ->assertDontSee('Tamu Undangan');
    }

    public function test_form_pelacakan_wajib_diisi(): void
    {
        $buyer = $this->createBuyer();

        $this->actingAs($buyer, 'buyer')
            ->from('/pembeli')
            ->post('/pembeli/lacak', ['order_code' => '', 'customer_phone' => ''])
            ->assertRedirect('/pembeli')
            ->assertSessionHasErrors(['order_code', 'customer_phone']);
    }
}
