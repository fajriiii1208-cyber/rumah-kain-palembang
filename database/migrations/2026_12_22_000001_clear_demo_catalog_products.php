<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Daftar kain contoh yang sebelumnya diisi otomatis oleh CatalogSeeder.
     *
     * @var list<string>
     */
    private array $fabricSlugs = [
        'songket-wa-gambir-jumputan',
        'songket-marun-sriwijaya',
        'jumputan-gambir-kopi',
        'tenun-krem-emas-sogan',
        'songket-magenta-bunga-emas',
        'songket-indigo-pelangi',
        'songket-biru-perak-runway',
        'jumputan-rose-malam',
        'songket-hitam-emas-limar',
    ];

    /**
     * Daftar model busana contoh yang sebelumnya diisi otomatis oleh CatalogSeeder.
     *
     * @var list<string>
     */
    private array $garmentSlugs = [
        'jaket-tenun-kasual',
        'gamis-bridesmaid-asimetris',
        'tunik-rok-colorblock',
        'sarimbit-resepsi-klasik',
        'busana-panggung-runway',
        'kemeja-kondangan-pria',
    ];

    public function up(): void
    {
        // Katalog kain & busana dikosongkan agar penjual mengisi sendiri lewat Panel Penjual.
        // order_items.fabric_id memakai nullOnDelete sehingga riwayat pesanan tetap aman.
        DB::table('fabrics')->whereIn('slug', $this->fabricSlugs)->delete();
        DB::table('garment_styles')->whereIn('slug', $this->garmentSlugs)->delete();
    }

    public function down(): void
    {
        // Data contoh sengaja tidak dikembalikan; gunakan DemoCatalogSeeder untuk pengujian.
    }
};
