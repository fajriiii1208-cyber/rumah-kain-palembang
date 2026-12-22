# RUMAH KAIN PALEMBANG — Atelier Wastra Interaktif

Aplikasi web full-stack Laravel untuk **Rumah Kain Palembang**: konfigurator wastra interaktif dua mode dengan pengalaman taktil seperti butik fisik, nota digital resmi, integrasi WhatsApp, panel pembeli untuk melacak pesanan, halaman **Kabar & Brosur Mingguan** ala *monthly news* yang seluruh konten & gambarnya dapat disunting penjual, dan panel penjual lengkap.

- **Mode 1 — Meja Rancang Busana (`atelier`)**: roda pilihan vertikal, baki kayu-marun 6 kompartemen berperspektif, ilustrasi busana SVG prosedural, koreografi GSAP alat penempat kain, nota live berkode batang, animasi penutupan hardbox marun-emas, dan modal checkout.
- **Mode 2 — Lemari Hampers (`cabinet`)**: lemari pajangan butik berbaut kuningan, jendela kaca reflektif dengan drum carousel 3-slot (9 gulungan kain), panel kontrol kenop & tuas tarik, counter LED `0/6 → 6/6`, baki 6 slot dengan fisika jatuh gravitasi, transisi ke meja butik malam, tutup kotak emas, lalu checkout paket.

Semua audio (7 cue) disintesis prosedural lewat Web Audio API — tanpa file MP3/WAV eksternal. Seluruh harga dihitung di server dalam Rupiah bulat.

---

## 1. Teknologi

| Lapisan | Teknologi |
| --- | --- |
| Backend | PHP 8.4.1+ (diuji pada 8.4) · Laravel 13 · SQLite (skema portabel MySQL) |
| Frontend | Blade · Alpine.js 3 + `@alpinejs/persist` · GSAP 3 · Tailwind CSS v4 (`@tailwindcss/vite`) · Vite · Lucide |
| Database | 19 migrasi (11 tabel domain + `is_admin` pada `users`, Kabar, pembeli, pembersihan katalog contoh) · model domain + `User`/`Buyer` · seeder idempoten |
| Keamanan | Middleware `SecurityHeaders`, middleware `admin`, rate limit API, halaman panel penjual `noindex` |
| Pengujian | PHPUnit (`PricingApiTest`, `OrderCheckoutTest`, `AdminAccessTest`, `BuyerPanelTest`, `KabarTest`, `CatalogManagementTest`) |

---

## 2. Kebutuhan Sistem

- PHP **8.4.1+** (mengikuti `composer.lock`) dengan ekstensi `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `gd` (disarankan untuk unggah gambar)
- Git
- Composer 2
- Node.js 20+ dan npm
- Tidak wajib MySQL — default memakai `database/database.sqlite`

---

## 3. Clone & Menjalankan Proyek (untuk Kolaborator)

Repo: <https://github.com/fajriiii1208-cyber/rumah-kain-palembang>

File berikut **tidak ikut** di repo (sudah di-ignore dan dibuat otomatis di komputer masing-masing): `.env`, `vendor/`, `node_modules/`, `public/build/`, `public/storage`, dan `database/database.sqlite`.

```powershell
# 1) Clone repo
git clone https://github.com/fajriiii1208-cyber/rumah-kain-palembang.git
cd rumah-kain-palembang

# 2) Dependensi PHP & JS
composer install
npm install

# 3) Lingkungan
copy .env.example .env          # macOS/Linux: cp .env.example .env
php artisan key:generate

# 4) Database SQLite + data awal (idempoten)
New-Item database\database.sqlite -Force   # macOS/Linux: touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link

# 5) Build aset frontend
npm run build

# 6) Jalankan server lokal
php artisan serve
```

Buka `http://127.0.0.1:8000`. Ada dua panel:
- **Panel Pembeli** — `http://127.0.0.1:8000/pembeli` (wajib masuk/daftar akun pembeli; lacak pesanan, riwayat pesanan akun, koleksi wastra)
- **Panel Penjual** — `http://127.0.0.1:8000/penjual` (login: `admin@rumahkainpalembang.test` / `RumahKain#2026`)

> Jika `php` di terminal masih versi lama (mis. XAMPP 8.2), panggil PHP 8.4 secara eksplisit. Contoh di Windows dengan Laravel Herd: `& "$env:USERPROFILE\.config\herd\bin\php84.bat" artisan serve`.

Untuk pengembangan dengan hot reload:

```powershell
npm run dev
# di terminal lain:
php artisan serve
```

### Alur kolaborasi

```powershell
git pull                                   # ambil perubahan terbaru
git checkout -b fitur/nama-fitur           # buat branch kerja
# ... kerjakan perubahan ...
git add .
git commit -m "Deskripsi perubahan"
git push -u origin fitur/nama-fitur        # lalu buka Pull Request di GitHub
```

- Setelah `git pull`, jalankan `composer install` / `npm install` bila `composer.lock` / `package-lock.json` berubah, lalu `php artisan migrate`.
- Jangan pernah commit `.env`, `database/database.sqlite`, atau data pribadi (sudah di-ignore oleh Git).
- Jalankan pengujian sebelum push: `php artisan test` (60 tes).

### Konfigurasi `.env` penting

```env
APP_NAME="Rumah Kain Palembang"
APP_ENV=local
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
DB_CONNECTION=sqlite
# DB_DATABASE=C:\absolute\path\database\database.sqlite  (opsional di Windows)

RK_ADMIN_EMAIL=admin@rumahkainpalembang.test
RK_ADMIN_PASSWORD=RumahKain#2026
RK_WHATSAPP_NUMBER=6281200000000
```

Seluruh nominal ongkir & akun admin default dapat diubah melalui `config/rumahkain.php` / variabel `RK_*`.

---

## 4. Akun & Data Awal

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Penjual (admin) | `admin@rumahkainpalembang.test` | `RumahKain#2026` |
| Pembeli | Daftar sendiri lewat `/pembeli/daftar` | Dipilih saat mendaftar (min. 8 karakter) |

Akun pembeli disimpan di tabel `buyers` terpisah dengan guard `buyer` (tidak bercampur dengan akun admin di tabel `users`), sehingga kredensial admin tidak dapat dipakai masuk ke Panel Pembeli.

Data seeder (dijalankan ulang dengan aman memakai `updateOrCreate`/`firstOrCreate`):

- **Katalog kain & busana sengaja kosong secara bawaan** — penjual mengisi sendiri nama, harga, stok, foto, dan ilustrasinya lewat Panel Penjual → **Kain Wastra** & **Model Busana**.
- Opsi struktural tetap terisi agar konfigurator siap dipakai: **6 warna pendamping**, **5 penempatan panel**, **4 paket pesanan**, **5 addon kemasan/aksesori/kartu**, **2 paket hampers** (`hampers-seragam-6` Rp1.450.000 dan `hampers-kado-6-ekonomis` Rp1.290.000), **3 kode promo**, **8 pengaturan toko**, serta konten awal halaman Kabar.
- Migrasi `2026_12_22_000001_clear_demo_catalog_products` menghapus baris kain & busana contoh dari database lama. Untuk pengujian otomatis, data contoh disediakan terpisah oleh `DemoCatalogSeeder` (tidak dipanggil `DatabaseSeeder`).

Kode promo bawaan (berlaku pada 17 Desember 2026):

| Kode | Jenis | Minimal | Catatan |
| --- | --- | --- | --- |
| `AKHIRTAHUN` | 10% (maks. Rp250.000) | Rp400.000 | Berlaku semua mode, 1 Des 2026 – 15 Jan 2027 |
| `SARIMBIT50` | Potongan tetap Rp50.000 | Rp650.000 | Khusus Meja Rancang |
| `HAMPERS75` | Potongan tetap Rp75.000 | Rp1.200.000 | Khusus Lemari Hampers |

---

## 5. Peta Rute

### Halaman publik

| Metode | URI | Nama | Keterangan |
| --- | --- | --- | --- |
| GET | `/` | `home` | Etalase interaktif (katalog di-hydrate via `window.__RK_CATALOG__`) |
| GET | `/kabar` | `kabar.show` | Kabar & Brosur Mingguan: hero, kartu sorotan, akordeon info, navigasi jangkar lengket, bagian produk bertab + rel horizontal, tautan kategori, tombol kembali ke atas |
| GET | `/nota/{order_code}` | `receipt.show` | Nota digital publik permanen + tombol WhatsApp, Cetak, Unduh PNG |

Halaman `/kabar` tampil dengan **semua slot gambar kosong** (placeholder elegan) sampai penjual mengunggah gambar dari Panel Penjual. Teks, tautan, kartu, bagian, dan item dibaca dari tabel `flyer_*` serta pengaturan `store_settings` grup `flyer` melalui `FlyerService`; hanya konten aktif yang ditampilkan ke pembeli.

### Panel Pembeli (`/pembeli`, wajib login akun pembeli)

| Metode | URI | Nama | Keterangan |
| --- | --- | --- | --- |
| GET | `/pembeli/login` | `buyer.login` | Halaman masuk akun pembeli (email + kata sandi, opsi ingat sesi) |
| POST | `/pembeli/login` | `buyer.login.submit` | Proses masuk via guard `buyer` (throttle 10/menit; pesan gagal seragam) |
| GET | `/pembeli/daftar` | `buyer.register` | Form pendaftaran akun pembeli |
| POST | `/pembeli/daftar` | `buyer.register.submit` | Buat akun (nama, email unik, nomor WhatsApp unik dinormalisasi `628...`, kata sandi min. 8 karakter + konfirmasi; throttle 6/menit) lalu langsung masuk |
| GET | `/pembeli` | `buyer.dashboard` | Ruang pembeli (wajib masuk): pintasan Meja Rancang & Lemari Hampers, lacak pesanan, **Pesanan Anda** dari akun, koleksi wastra pilihan |
| POST | `/pembeli/lacak` | `buyer.track` | Lacak pesanan dengan **kode pesanan + nomor WhatsApp pemesan** (wajib masuk, throttle 20/menit; pesan gagal seragam) |
| POST | `/pembeli/logout` | `buyer.logout` | Keluar dari Panel Pembeli (sesi & token CSRF diperbarui) |

Keamanan Panel Pembeli:
- Tamu yang membuka `/pembeli` atau mengirim form lacak diarahkan ke `/pembeli/login`; halaman login/daftar/pembeli bertanda `noindex, nofollow`.
- Kata sandi di-hash otomatis, email disimpan huruf kecil, nomor WhatsApp dinormalisasi dan unik; login memakai pesan gagal generik agar tidak membocorkan email terdaftar.
- Saat pembeli masuk lalu checkout lewat `/api/orders`, pesanan otomatis tertaut ke `orders.buyer_id`. Hanya pesanan milik akun tersebut yang tampil di "Pesanan Anda".
- Form Lacak Pesanan tetap tersedia untuk pesanan tamu (kode + nomor WhatsApp); pesanan yang tertaut ke akun pembeli lain selalu dianggap tidak ditemukan. Checkout tamu tetap diperbolehkan.

Etalase publik hanya menautkan ke halaman masuk Panel Pembeli; alamat Panel Penjual tidak dipromosikan di halaman publik.

### API JSON

| Metode | URI | Keterangan |
| --- | --- | --- |
| GET | `/api/health` | Status aplikasi & timezone |
| GET | `/api/catalog` | Katalog publik lengkap (field terformat) |
| POST | `/api/quote/atelier` | Kutipan Mode 1 (subtotal, diskon paket, promo, kemasan, ongkir, total, meter, baris nota, barcode seed) |
| POST | `/api/quote/cabinet` | Kutipan Mode 2 (harga paket saat 6/6, hemat eceran, promo, ongkir) |
| POST | `/api/promo/check` | Validasi kode promo untuk mode & subtotal tertentu |
| POST | `/api/orders` | Simpan pesanan nyata (harga selalu dihitung ulang di server), balas `201` + `order_code`, `receipt_url`, `whatsapp_url`. Memakai middleware `web` agar sesi pembeli terbaca; bila pembeli sedang masuk, pesanan tertaut ke `buyer_id` |

Rate limit: 60 permintaan/menit untuk endpoint kutipan & promo, 15 permintaan/menit untuk pembuatan pesanan.

### Panel Penjual (`/penjual`, wajib login `is_admin`)

| Metode | URI | Nama |
| --- | --- | --- |
| GET/POST | `/penjual/login` | `admin.login`, `admin.login.submit` (throttle 10/menit) |
| POST | `/penjual/logout` | `admin.logout` |
| GET | `/penjual` | `admin.dashboard` |
| GET | `/penjual/orders` · `/penjual/orders/{order}` | `admin.orders.index`, `admin.orders.show` |
| PATCH | `/penjual/orders/{order}/status` | `admin.orders.status` |
| GET | `/penjual/fabrics` · `/penjual/fabrics/create` · `/penjual/fabrics/{fabric}/edit` | `admin.fabrics.index`, `admin.fabrics.create`, `admin.fabrics.edit` |
| POST | `/penjual/fabrics` | `admin.fabrics.store` (slug, SKU `RKP-KW-###`, dan label pendek otomatis) |
| PUT | `/penjual/fabrics/{fabric}` | `admin.fabrics.update` (termasuk unggah/hapus foto) |
| DELETE | `/penjual/fabrics/{fabric}` | `admin.fabrics.destroy` (ikut menghapus foto tersimpan) |
| GET | `/penjual/garments` · `/penjual/garments/create` · `/penjual/garments/{garment}/edit` | `admin.garments.index`, `admin.garments.create`, `admin.garments.edit` |
| POST | `/penjual/garments` | `admin.garments.store` (slug & label pendek otomatis, ilustrasi SVG mengikuti kategori) |
| PUT | `/penjual/garments/{garment}` | `admin.garments.update` (termasuk unggah/hapus foto) |
| DELETE | `/penjual/garments/{garment}` | `admin.garments.destroy` (ikut menghapus foto tersimpan) |
| GET | `/penjual/promos` | `admin.promos.index` |
| PUT | `/penjual/promos/{promo}` | `admin.promos.update` |
| GET | `/penjual/settings` | `admin.settings.index` |
| PUT | `/penjual/settings` | `admin.settings.update` |
| GET | `/penjual/kabar` | `admin.flyer.index` (kelola Kabar & Brosur) |
| PUT | `/penjual/kabar/header` | `admin.flyer.header.update` (header, info, gambar hero) |
| GET/POST | `/penjual/kabar/kartu/tambah` · `/penjual/kabar/kartu` | `admin.flyer.cards.create`, `admin.flyer.cards.store` |
| GET/PUT/DELETE | `/penjual/kabar/kartu/{card}/edit` · `/penjual/kabar/kartu/{card}` | `admin.flyer.cards.edit`, `admin.flyer.cards.update`, `admin.flyer.cards.destroy` |
| POST | `/penjual/kabar/kartu/{card}/urutkan` | `admin.flyer.cards.move` (naik/turun urutan) |
| GET/POST | `/penjual/kabar/bagian/tambah` · `/penjual/kabar/bagian` | `admin.flyer.sections.create`, `admin.flyer.sections.store` |
| GET/PUT/DELETE | `/penjual/kabar/bagian/{section}/edit` · `/penjual/kabar/bagian/{section}` | `admin.flyer.sections.edit`, `admin.flyer.sections.update`, `admin.flyer.sections.destroy` |
| POST | `/penjual/kabar/bagian/{section}/urutkan` | `admin.flyer.sections.move` |
| GET/POST | `/penjual/kabar/bagian/{section}/item/tambah` · `/penjual/kabar/bagian/{section}/item` | `admin.flyer.items.create`, `admin.flyer.items.store` |
| GET/PUT/DELETE | `/penjual/kabar/bagian/{section}/item/{item}/edit` · `/penjual/kabar/bagian/{section}/item/{item}` | `admin.flyer.items.edit`, `admin.flyer.items.update`, `admin.flyer.items.destroy` |
| POST | `/penjual/kabar/bagian/{section}/item/{item}/urutkan` | `admin.flyer.items.move` |

Gambar Kabar (`jpg/jpeg/png/webp`, maks. 4 MB) disimpan di disk `public` pada folder `flyer/hero`, `flyer/cards`, dan `flyer/items`; berkas lama otomatis dihapus saat diganti/dihapus. Form item (tambah/sunting) memiliki **isi cepat** dari katalog kain/busana aktif yang disiapkan `FlyerItemController@catalogOptions`. Menghapus bagian ikut menghapus item beserta gambarnya.

Form kain & busana di Panel Penjual memakai satu formulir untuk tambah dan sunting: penjual cukup mengisi nama serta harga (field lain punya nilai bawaan yang masuk akal) dan dapat melengkapi jenis kain, motif prosedural, warna, ukuran, deskripsi, foto, status tampil, hingga penempatan drum lemari. Bila katalog kain atau busana masih kosong, halaman publik `/` menampilkan panel ramah **"Koleksi Wastra Segera Hadir"** (tanpa memajang alamat Panel Penjual) dan frontend tidak mengirim kutipan yang pasti gagal.

Semua rute memakai controller class (tanpa closure) sehingga aman untuk `route:cache`. Semua alamat lain (termasuk alamat lama `/admin`) ditangani fallback `InternalStudioController` yang mengembalikan `404`.

---

## 6. Aturan Bisnis & Perhitungan

### Mode Atelier

```
single_set_base      = harga_busana + addon_kain_atelier + delta_warna + delta_panel
raw_garment_subtotal = single_set_base × multiplier_set
diskon_paket         = round(raw_garment_subtotal × discount_percent / 100)
tailoring_total      = (requires_tailoring ? tailoring_fee_per_set × sets : 0)
items_subtotal       = raw_garment_subtotal − diskon_paket + tailoring_total
subtotal             = items_subtotal + total_aksesori_dan_kartu
grand_total          = max(0, subtotal − diskon_promo + biaya_kemasan + estimasi_ongkir)
total_meters         = round((base_meters_busana + extra_meters_panel) × meter_multiplier_paket, 2)
```

- Hanya satu addon bertipe `packaging` yang dihitung; bila tidak dipilih, kemasan default (`hardbox-marun-emas`) otomatis dipakai.
- `receipt_lines` berisi baris `garment`, `fabric`, `color`, `panel`, `package` (jika ada jasa jahit), dan `addon`.

### Mode Cabinet (Hampers 6 Gulungan)

- Gulungan **boleh duplikat**; maksimal 6 slot.
- Bila tepat **6 gulungan** → `is_complete = true`, `subtotal = bundle_price`, `bundle_savings = max(0, retail_sum − bundle_price)`.
- Bila kurang dari 6 → `is_complete = false`, `subtotal = retail_sum` (harga eceran per gulungan), tanpa hemat paket.
- `POST /api/orders` mode `cabinet` menolak pesanan yang belum 6 gulungan dengan `422` (`"Paket hampers membutuhkan tepat 6 gulungan kain..."`).

### Ongkir (`config/rumahkain.php`)

| Metode / Kota | Estimasi |
| --- | --- |
| Ambil di butik (`pickup`) | Rp0 |
| Kota mengandung kata `palembang` | Rp15.000 |
| Kata kunci Sumatera Selatan (Prabumulih, Banyuasin, Ogan, Muara Enim, Lubuk Linggau, Lahat, Pagar Alam, Kayu Agung, Sumsel, Sumatera Selatan, dll.) | Rp25.000 |
| Lainnya / kosong | Rp38.000 |

### Kode Promo

- Persentase dihitung dari subtotal sebelum promo, dibatasi `max_discount` bila diisi.
- Validasi: aktif, dalam rentang `starts_at..ends_at`, kuota `usage_limit` belum habis, `applies_to_mode` cocok, dan `min_subtotal` terpenuhi.
- Saat pesanan berhasil dibuat dengan promo aktif, `promo_codes.used_count` bertambah di dalam transaksi database yang mengunci baris promo (`lockForUpdate`).
- Kode promo yang tidak valid saat checkout tidak menggagalkan pesanan — pesanan tersimpan tanpa diskon.

### Pesanan & Nota

- Kode pesanan: `RKP-YYYYMM-XXXX` (4 karakter alfanumerik acak, unik).
- Nomor WhatsApp pelanggan dinormalisasi ke format `62...` (`0812...`, `+62812...`, `812...` → `62812...`).
- `config_snapshot` menyimpan `mode`, `input`, `quote` (termasuk `receipt_lines`, `barcode_seed`, ringkasan terformat), dan `extras` — menjadi sumber permanen halaman `/nota/{order_code}` meski katalog/promo berubah.
- Status pesanan: `pending`, `confirmed`, `packing`, `shipped`, `completed`, `cancelled` (enum `App\Enums\OrderStatus`).

---

## 7. Struktur Proyek Penting

```
app/
  Enums/                    OrderMode, OrderStatus, DeliveryMethod, DiscountType, GarmentCategory
  Http/Controllers/Api/     CatalogController, QuoteController, PromoController, OrderController, HealthController
  Http/Controllers/Admin/   Auth, Dashboard, Order, Fabric, Garment, Promo, Setting, Flyer, FlyerCard, FlyerSection, FlyerItem (Panel Penjual)
  Http/Controllers/Buyer/   AuthController (login, daftar, keluar akun pembeli)
  Http/Controllers/         HomeController, KabarController, OrderReceiptController, BuyerPanelController, InternalStudioController
  Http/Middleware/          EnsureUserIsAdmin, EnsureBuyerAuthenticated, SecurityHeaders
  Http/Requests/Api/        AtelierQuoteRequest, CabinetQuoteRequest, PromoCheckRequest, StoreOrderRequest
  Http/Resources/           7 resource katalog (field terformat)
  Models/                   Buyer, FlyerCard, FlyerSection, FlyerItem + model domain lain + User
  Services/                 PricingService, PromoService, CatalogService, OrderService, FlyerService
  Support/helpers.php       format_idr(), format_meters(), rk_now(), rk_link(), rk_link_is_external(), rk_whatsapp_url()
  Support/FlyerImage.php    helper unggah/hapus gambar Kabar
resources/
  css/                      tokens.css, atelier-tray.css, cabinet.css, app-shell.css, kabar.css, app.css
  js/core/                  api.js, store.js (Alpine $store.rk), audio.js, patterns.js, barcode.js, receipt-export.js
  js/atelier/               wheel.js, tailor-choreography.js, closing-sequence.js
  js/cabinet/               drum-carousel.js, controls.js, drop-physics.js, counter-scene.js
  js/app.js · admin.js      Entry point publik & panel admin
  views/
    layouts/                app.blade.php, admin.blade.php
    components/             icon, brand-logo, brass-button, gold-badge, promo-ribbon, backdrop-atelier,
                            top-bar, toast-banner, hint-pill
    atelier/                stage, wheel, tray, receipt, partials/*
    cabinet/                stage, partials/*
    checkout/               receipt-page.blade.php
    buyer/                  dashboard.blade.php (Panel Pembeli), auth/{layout,login,register}.blade.php
    kabar/                  show.blade.php + partials/{card,section,item}.blade.php (Kabar & Brosur Mingguan)
    admin/                  login, dashboard, orders/*, fabrics/*, garments/*, promos/*, settings/*,
                            flyer/* (index, cards/form, sections/*, items/form)
database/
  migrations/               19 migrasi
  seeders/                  CatalogSeeder (opsi struktural), DemoCatalogSeeder (khusus pengujian),
                            PromoAndSettingSeeder, AdminUserSeeder, FlyerSeeder
tests/Feature/              PricingApiTest, OrderCheckoutTest, AdminAccessTest, BuyerPanelTest, KabarTest,
                            CatalogManagementTest
```

### Mesin State Frontend (`resources/js/core/store.js`)

- Alpine store `$store.rk` menyimpan konfigurasi atelier & cabinet (tersinkron ke `localStorage` via `@alpinejs/persist`), `quotes` terformat, status promo, form checkout, riwayat undo/redo, dan status UI (toast, sheet mobile, tahap lemari, modal checkout).
- Katalog di-hydrate lewat `window.__RK_CATALOG__` di `home.blade.php`; bila tidak tersedia, store mengambil `GET /api/catalog`.
- Pintasan papan tuts global: `1` / `2` ganti mode · `Ctrl+Z` undo · `Ctrl+Shift+Z` / `Ctrl+Y` redo · `M` bisukan audio · `Esc` tutup lapisan teratas.

### 7 Cue Audio (`window.rkAudio.play(cue)`)

`tick` · `fabric_place` · `lever_pull` · `roll_drop` · `lid_close` · `stamp` · `checkout_chime`

Preferensi senyap disimpan di `localStorage` (`rk_audio_muted`).

---

## 8. Pengujian

```powershell
php artisan test
```

Mencakup:

- **`PricingApiTest`** — katalog publik, kutipan atelier (paket, diskon, jasa jahit, addon, ongkir per kota), kutipan cabinet (6 gulungan, kurang dari 6, duplikat, paket ekonomis), validasi 422, serta endpoint cek promo (valid, salah mode, min belanja, plafon, kuota habis).
- **`OrderCheckoutTest`** — checkout atelier & cabinet (`201`), penolakan cabinet belum 6 gulungan (`422`), harga dihitung ulang di server (nominal client diabaikan), kenaikan `used_count`, halaman nota digital `/nota/{order_code}` (JSON ekspor PNG, tombol WhatsApp/print, snapshot historis).
- **`AdminAccessTest`** — tamu diarahkan ke login Panel Penjual, non-admin `403`, login/logout admin, seluruh halaman panel penjual, pembaruan status pesanan, pembaruan kain & busana (validasi, unggah/hapus foto), promo, pengaturan toko, header keamanan, serta memastikan alamat lama `/admin` dan panel internal pengembang tidak dapat ditemukan lewat rute publik.
- **`BuyerPanelTest`** — tamu diarahkan ke login pembeli, pendaftaran akun baru (normalisasi nomor WhatsApp, hash kata sandi, validasi field & duplikat email/nomor), login/logout aman, kredensial admin ditolak di Panel Pembeli, pesanan yang dibuat saat masuk tertaut ke akun dan tampil di "Pesanan Anda" (pesanan tamu tidak ikut), pelacakan hanya untuk pesanan sendiri/pesanan tamu (pesanan akun lain dianggap tidak ditemukan), validasi form lacak, dan etalase publik menautkan ke halaman masuk pembeli tanpa memajang alamat Panel Penjual.
- **`KabarTest`** — Halaman `/kabar` tampil dengan gambar kosong dan seluruh konten awal, tautan WhatsApp/Instagram/eksternal aman, unggah/ganti/hapus gambar hero & kartu, validasi unggahan, CRUD kartu/bagian/item beserta urutan (`move`), gambar item, hapus beruntun (cascade) item saat bagian dihapus, filter tab kategori, format harga, isi cepat katalog, konten nonaktif tersembunyi dari publik, serta otorisasi tamu (redirect login) dan non-admin (`403`).
- **`CatalogManagementTest`** — seed bawaan kosong untuk kain & busana namun opsi struktural tersedia, halaman `/` menampilkan keadaan kosong ramah, halaman daftar/form tambah kain & busana, penambahan kain/busana dengan slug, SKU, label, dan ilustrasi otomatis, penanganan nama duplikat, validasi input tidak valid, hapus kain/busana beserta fotonya, serta alur penjual mengisi katalog lalu etalase dan kutipan atelier kembali berfungsi.

---

## 9. Build & Optimasi Produksi

```powershell
npm run build
composer prod:cache
```

`composer prod:cache` menjalankan `config:cache`, `route:cache`, dan `view:cache` — seluruh rute berbasis controller sehingga cache rute berjalan mulus.

Checklist produksi:

1. `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`.
2. Jalankan `php artisan migrate --force --seed` (atau tanpa seed di produksi), `php artisan storage:link`.
3. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis; arahkan document root web server ke folder `public/`.
4. Jalankan `composer prod:cache` (atau `php artisan optimize`) agar konfigurasi, rute, dan view ter-cache di produksi.
5. Atur `RK_ADMIN_EMAIL` / `RK_ADMIN_PASSWORD` sebelum menjalankan `AdminUserSeeder`; ganti kata sandi admin default.
6. Header keamanan (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`) aktif untuk semua respons.

Untuk kembali ke pengembangan setelah cache produksi:

```powershell
php artisan optimize:clear
```

---

## 10. Catatan

- Semua nominal disimpan sebagai integer Rupiah; helper `format_idr()` menghasilkan format `Rp1.450.000` dan `format_meters()` menghasilkan `4,75 m`.
- Zona waktu aplikasi `Asia/Jakarta`; helper `rk_now()` mengembalikan waktu Jakarta.
- Unggahan foto kain/busana disimpan di disk `public` (`storage/app/public/fabrics|garments`) dan otomatis dipakai etalase; bila kosong, tampilan memakai motif/ilustrasi SVG prosedural.
- Proyek tidak membutuhkan koneksi internet saat runtime selain pemuatan font Google Fonts; audio, motif, dan barcode seluruhnya dihasilkan di sisi klien.
