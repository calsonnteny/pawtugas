# UMKM Digital Marketplace (Laravel)

Aplikasi pasar digital untuk UMKM: katalog produk, keranjang, checkout per toko, ongkir API
(RajaOngkir) dengan cache dan tarif simulasi, pembayaran sandbox, tracking pengiriman,
dashboard penjual/admin, dan autentikasi berbasis peran (admin/penjual/pembeli).

Folder ini adalah **overlay** untuk proyek Laravel baru (tanpa `vendor/`).

## Fitur pemetaan kebutuhan

| Kebutuhan | Implementasi |
|---|---|
| Migration users/categories/products/carts/orders/order_items/shops | `database/migrations/2026_01_02_*` |
| Auth + RoleMiddleware | `AuthController`, `app/Http/Middleware/RoleMiddleware` (alias `role`), `bootstrap/app.php` |
| CRUD produk penjual + upload foto | `SellerProductController` + `storage/app/public/products` |
| Katalog, keranjang, checkout, kurangi stok dalam DB transaction | `CatalogController`, `CartController`, `CheckoutController` (`DB::transaction` + `lockForUpdate`) |
| API ongkir RajaOngkir + cache 30 menit + fallback simulasi | `app/Services/OngkirService` + `config/ongkir.php` |
| API pembayaran sandbox + tracking simulasi | `PaymentSandboxService` (dipakai ulang), `TrackingService` |
| Dashboard penjual & admin | `SellerDashboardController`, `AdminDashboardController` |
| Laporan PDF | `../laporan-umkm-marketplace.pdf` |

## Instalasi

```bash
composer create-project laravel/laravel umkm-marketplace
# salin isi folder ini ke dalam proyek (app/, routes/web.php, resources/,
# database/migrations, database/seeders, database/factories, config/ongkir.php,
# bootstrap/app.php, public/images/placeholder.svg)
cd umkm-marketplace
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Jika memakai MySQL, sesuaikan `DB_*` di `.env`. SQLite sudah siap default.

Akun demo (password `password`):

- `admin@umkm.test` — admin
- `budi@umkm.test` — penjual (Kopi Nusantara, Bandung)
- `selena@umkm.test` — penjual (Batik Karya, Yogyakarta)
- `ayu@umkm.test` — penjual (Lembayung Ceramics, Singapadu)
- `dani@umkm.test`, `dewi@umkm.test`, `fitri@umkm.test` — pembeli

Registrasi umum juga tersedia; pilih **Penjual** untuk otomatis membuat toko.

## API ongkir

`OngkirService` memanggil RajaOngkir Starter (`/starter/cost`) jika `RAJAONGKIR_API_KEY` diisi
dan `ONGKIR_SIMULATE=false`. Hasil di-cache 30 menit (`ONGKIR_CACHE_MINUTES`). Tanpa API key,
saat API gagal, atau bila simulasi aktif, aplikasi memakai tarif simulasi deterministik
(berbasis berat, zona asal-tujuan, dan regular/express). Isi `.env`:

```env
RAJAONGKIR_API_KEY=...
ONGKIR_SIMULATE=false
ONGKIR_CACHE_MINUTES=30
```

Contoh memakai service:

```php
$rate = app(App\Services\OngkirService::class)->estimate('Bandung', 'Yogyakarta', 2000);
// ['carrier' => '...', 'service' => '...', 'cost' => 123000, 'etas' => '2-4 hari', 'source' => 'rajaongkir|simulasi']
```

## Pembayaran

`PaymentSandboxService::charge()` mengembalikan `settlement` + `transaction_id`
atau `failed` (bisa disimulasikan tombol “Simulasikan gagal” di halaman pesanan).
Ganti isi method ini dengan `Http::post()` ke sandbox gateway nyata bila diperlukan.

## Alur checkout (inti transaksi)

1. Keranjang dipisahkan per `shop_id` (satu checkout bisa memesan dari banyak toko).
2. Dalam satu `DB::transaction`, setiap produk di-`lockForUpdate` dan dicek stok/aktivanya.
3. Order + order_item dibuat per toko, stok dikurangi, riwayat status dibuat.
4. Jika satu produk kurang stok, seluruh transaksi di-rollback (tidak ada order/setengah stok).
5. Setelah checkout status `pending`/`unpaid`; pembayar lewat `orders.pay` menjadi `processing`.

## Tes

```bash
php artisan test
```

Terdiri dari test alur keranjang/checkout, rollback stok, upload foto produk, isolasi
antarpenjual, pembayaran sandbox, hak akses admin, pencarian katalog, fallback ongkir,
dan smoke test halaman per peran.

## Struktur utama

```
app/Http/Controllers/     Auth, Catalog, Cart, Checkout, Order, Seller*, Admin*, Tracking
app/Http/Middleware/      RoleMiddleware
app/Services/             OngkirService, PaymentSandboxService, TrackingService
app/Models/               User, Shop, Category, Product, Cart, CartItem, Order, OrderItem, ...
database/migrations/      9 migration (role, shops, categories, products, carts, items, orders, ...)
database/seeders/         Data demo 3 toko, 12 produk, 5 pesanan
resources/views/          Blade + Tailwind CDN (layout, katalog, keranjang, checkout, pesanan,
                         dashboard penjual/admin, form produk, tracking)
routes/web.php            Web routes + middleware role
config/ongkir.php         Konfigurasi provider/key/cache/simulasi
```
