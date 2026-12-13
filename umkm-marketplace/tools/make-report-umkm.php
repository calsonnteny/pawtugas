<?php

require __DIR__.'/../vendor/autoload.php';

use Dompdf\Dompdf;

$shots = __DIR__.'/../docs/screenshots';

function img(string $path): string
{
    if (! is_file($path)) {
        return '';
    }

    return 'data:image/png;base64,'.base64_encode(file_get_contents($path));
}

$catalog = img("$shots/01-catalog.jpg");
$checkout = img("$shots/04-checkout.jpg");
$order = img("$shots/10-order-detail.jpg");
$sellerDash = img("$shots/05-seller-dashboard.jpg");
$sellerProducts = img("$shots/06-seller-products.jpg");
$adminDash = img("$shots/07-admin-dashboard.jpg");
$adminOrders = img("$shots/08-admin-orders.jpg");
$ordersIndex = img("$shots/09-orders-index.jpg");

$html = <<<'HTML'
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    @page {
        margin: 18mm 16mm 20mm 16mm;
        @bottom-center {
            content: "UMKM Digital Marketplace — Laporan Singkat | Halaman " counter(page) " / " counter(pages);
            font-size: 8pt;
            color: #64748b;
        }
    }
    body { font-family: DejaVu Sans, sans-serif; font-size: 9.5pt; line-height: 1.45; color: #1e293b; }
    h1 { font-size: 19pt; color: #1d4ed8; margin: 0 0 4mm 0; border-bottom: 2px solid #dbeafe; padding-bottom: 2mm; }
    h2 { font-size: 13.5pt; color: #0f172a; margin: 7mm 0 2mm 0; }
    h3 { font-size: 11pt; color: #1e293b; margin: 5mm 0 1.5mm 0; }
    p { margin: 0 0 2.5mm 0; text-align: justify; }
    ul, ol { margin: 0 0 3mm 5mm; padding: 0; }
    li { margin: 0 0 1mm 0; }
    table { width: 100%; border-collapse: collapse; margin: 2mm 0 4mm 0; font-size: 8.5pt; }
    th { background: #eff6ff; color: #1e3a8a; text-align: left; padding: 2mm; border: 1px solid #bfdbfe; }
    td { padding: 2mm; border: 1px solid #cbd5e1; vertical-align: top; }
    tr:nth-child(even) td { background: #f8fafc; }
    .cover { text-align: center; padding-top: 55mm; }
    .cover .kicker { color: #059669; font-weight: bold; letter-spacing: 1px; font-size: 11pt; }
    .cover h1 { border: 0; font-size: 27pt; color: #0f172a; margin: 8mm 0 2mm 0; }
    .cover .sub { font-size: 13pt; color: #334155; }
    .cover .meta { margin-top: 45mm; font-size: 10pt; color: #475569; }
    .box { background: #eff6ff; border-left: 4px solid #2563eb; padding: 3mm 4mm; margin: 3mm 0 4mm 0; }
    .box.green { background: #ecfdf5; border-left-color: #059669; }
    .box.warn { background: #fffbeb; border-left-color: #d97706; }
    code { font-family: DejaVu Sans Mono, monospace; font-size: 8pt; background: #f1f5f9; padding: 0.5mm 1mm; }
    pre { font-family: DejaVu Sans Mono, monospace; font-size: 7.5pt; background: #0f172a; color: #e2e8f0; padding: 3mm; white-space: pre-wrap; }
    pre code { background: none; color: inherit; padding: 0; }
    .two { width: 100%; border: 0; }
    .two td { border: 0; padding: 0 3mm 0 0; vertical-align: top; }
    .shot { width: 100%; border: 1px solid #cbd5e1; margin: 1mm 0 1mm 0; }
    .caption { font-size: 8pt; color: #475569; margin: 0 0 4mm 0; }
    .small { font-size: 8pt; color: #475569; }
    .pagebreak { page-break-before: always; }
    .center { text-align: center; }
    .status { font-weight: bold; }
</style>
</head>
<body>

<div class="cover">
    <div class="kicker">TUGAS PEMPROGRAMAN WEB</div>
    <h1>UMKM Digital Marketplace</h1>
    <div class="sub">Laporan Singkat Pengerjaan Proyek</div>
    <div class="meta">
        Laravel 13 &middot; PHP 8.3 &middot; SQLite/MySQL<br>
        REST-style web app + API eksternal ongkir &amp; pembayaran simulasi<br><br>
        Nama: Calson Matthew Teny<br>
        NBI: 1462400176<br>
        12 Desember 2026
    </div>
</div>

<div class="pagebreak"></div>
<h1>1. Ringkasan Proyek</h1>

<p>UMKM Digital Marketplace adalah aplikasi web Laravel untuk memudahkan UMKM memasarkan produk dan konsumen membelanjakan produk secara online. Aplikasi memiliki tiga peran: <strong>admin</strong> (pengelola platform), <strong>penjual</strong> (pengelola toko dan produk), serta <strong>pembeli</strong> (pelanggan). Alur berjalan dari katalog, keranjang, checkout per toko, penghitungan ongkir, pembayaran sandbox, pengiriman, sampai penyelesaian pesanan.</p>

<p>Proyek ini juga membangun integrasi API eksternal: ongkir dari RajaOngkir dengan cache dan fallback tarif simulasi, serta simulasi gateway pembayaran. Pengiriman divisualisasikan melalui halaman tracking publik berdasarkan nomor resi.</p>

<div class="box green">
<strong>Hasil verifikasi:</strong> 13 test Feature pass dengan 64 assertion (<code>php artisan test</code>); halaman katalog, keranjang, checkout, detail pesanan, dashboard penjual, dan dashboard admin terverifikasi melalui HTTP/UX test serta menjalankan server lokal.
</div>

<h2>1.1 Cakupan fitur</h2>
<table>
<tr><th style="width:22%">Area</th><th>Kontribusi</th></tr>
<tr><td>Autentikasi &amp; peran</td><td>Login/registrasi, sesi, <code>RoleMiddleware</code>, pembatasan halaman dan tindakan menurut peran.</td></tr>
<tr><td>Produk &amp; toko</td><td>CRUD produk milik penjual, upload foto ke disk public, kategori, harga, stok, status aktif/비aktif.</td></tr>
<tr><td>Transaksi</td><td>Katalog + pencarian/filter, keranjang, checkout per toko, pengurangan stok dalam satu transaksi database, status pesanan.</td></tr>
<tr><td>API ongkir</td><td>RajaOngkir Cost API, cache 30 menit, fallback simulasi saat tanpa kunci/API gagal.</td></tr>
<tr><td>Pembayaran &amp; tracking</td><td>Payment sandbox (settlement/failed), status lunas/proses, resi, timeline tracking simulasi.</td></tr>
<tr><td>Dashboard</td><td>Omzet, produk terlaris, pesanan per status, stok rendah untuk penjual; ringkasan platform untuk admin.</td></tr>
</table>

<h1 class="pagebreak">2. Pemetaan Kebutuhan</h1>
<table>
<tr><th style="width:8%">No</th><th style="width:30%">Kebutuhan</th><th>Implementasi</th></tr>
<tr><td>1</td><td>Migration data</td><td><code>users(role)</code>, <code>shops</code>, <code>categories</code>, <code>products</code> (foto/stok), <code>carts</code>/<code>cart_items</code>, <code>orders</code>/<code>order_items</code> (status/ongkir/resi), <code>order_status_histories</code>.</td></tr>
<tr><td>2</td><td>Auth + RoleMiddleware</td><td><code>AuthController</code>, <code>RoleMiddleware</code> dialias <code>role</code> di <code>bootstrap/app.php</code>; rute seller/admin memakai <code>middleware('role:penjual')</code> / <code>role:admin</code>.</td></tr>
<tr><td>3</td><td>CRUD produk penjual</td><td><code>SellerProductController</code>: index/create/store/edit/update/destroy; upload <code>image</code> ke <code>storage/app/public/products</code>; validasi gambar &lt; 2MB; produk dengan riwayat pesanan dinonaktifkan, bukan dihapus.</td></tr>
<tr><td>4</td><td>Katalog, keranjang, checkout</td><td><code>CatalogController</code> (search/category/min-max/sort), <code>CartController</code>, <code>CheckoutController</code>; satu checkout dapat memesan dari beberapa toko dan dipecah per order, dengan pengurangan stok di dalam <code>DB::transaction</code> dan <code>lockForUpdate</code>.</td></tr>
<tr><td>5</td><td>API ongkir</td><td><code>OngkirService</code> memanggil RajaOngkir Cost, memakai cache 30 menit, dan beralih ke simulasi bila tanpa kunci/API gagal.</td></tr>
<tr><td>6</td><td>Pembayaran &amp; tracking</td><td><code>PaymentSandboxService</code> dipakai ulang; <code>TrackingService</code> membuat resi/timeline; halaman <code>/track?resi=...</code> publik.</td></tr>
<tr><td>7</td><td>Dashboard</td><td><code>SellerDashboardController</code> (omzet, produk terlaris, pesanan per status, stok rendah) dan <code>AdminDashboardController</code> (produk/pengguna/pesanan/omzet).</td></tr>
<tr><td>8</td><td>Laporan PDF</td><td>Dokumen ini, dibuat dengan Dompdf dari data kode dan hasil test.</td></tr>
</table>

<h1>3. Arsitektur Aplikasi</h1>

<h2>3.1 Pola dan lapisan</h2>
<p>Aplikasi memakai pola MVC Laravel: rute di <code>routes/web.php</code> → controller di <code>app/Http/Controllers</code> → model Eloquent di <code>app/Models</code> → view Blade di <code>resources/views</code>. Logika luar (ongkir/pembayaran/tracking) dipisah di <code>app/Services</code> sehingga controller tetap ringan dan service dapat diuji/diganti.</p>

<table>
<tr><th style="width:24%">Lapis</th><th>Berkas / peran</th></tr>
<tr><td>Routing</td><td><code>routes/web.php</code>: katalog, keranjang, checkout, pesanan, seller, admin, tracking; middleware <code>auth</code> dan <code>role</code>.</td></tr>
<tr><td>Controller</td><td>Validasi input, otorisasi sederhana, pemanggilan service/model, redirect dengan flash message.</td></tr>
<tr><td>Service</td><td><code>OngkirService</code> (API + cache + simulasi), <code>PaymentSandboxService</code> (sandbox), <code>TrackingService</code> (resi/timeline).</td></tr>
<tr><td>Model</td><td>Eloquent dengan relasi user–shop–products–orders–order_items; scoped query untuk katalog aktif dan pencarian.</td></tr>
<tr><td>View</td><td>Blade + Tailwind CDN; responsif dengan grid dan tabel yang bisa scroll di mobile.</td></tr>
<tr><td>Database</td><td>SQLite (development) atau MySQL; migrasi dan seeder terpisah.</td></tr>
</table>

<h2>3.2 Alur utama (checkout)</h2>
<ol>
<li>Pengguna membuka katalog, mencari/filter, lalu masuk ke keranjang.</li>
<li>Keranjang dikombinasikan per toko saat checkout; form alamat penerima divalidasi.</li>
<li>Satu <code>DB::transaction</code> berjalan: untuk setiap toko, produk di-lock, stok dicek, order + order_item dibuat, stok dikurangi, riwayat status ditulis.</li>
<li>Jika ada produk habis/ tidak aktif, exception me-rollback seluruh transaksi (tidak ada order separuh atau stok terambil).</li>
<li>Pesanan dibuat <code>pending/unpaid</code>. Pengguna membayar lewat sandbox; bila settlement, status menjadi <code>processing/paid</code>.</li>
<li>Penjual menandai terkirim (kurir/layanan/resi); pembeli menyelesaikan pesanan; admin dapat mengubah status.</li>
</ol>

<div class="box">
<strong>Keamanan transaksi:</strong> validasi server-side, CSRF otomatis Blade, pembatasan peran, otorisasi pemilik produk/pesanan, password di-hash, dan pengurangan stok bersamaan dengan pembuatan order dalam satu transaksi.
</div>

<h1 class="pagebreak">4. Akun, Peran &amp; Keamanan</h1>
<table>
<tr><th style="width:18%">Peran</th><th>Hak utama</th><th style="width:22%">Contoh akun demo</th></tr>
<tr><td>Admin</td><td>Lihat dashboard platform, semua pesanan, ubah status pesanan.</td><td>admin@umkm.test</td></tr>
<tr><td>Penjual</td><td>Kelola toko/produk (foto, kategori, harga, stok), lihat pesanan toko, tandai terkirim.</td><td>budi@umkm.test, selena@umkm.test, ayu@umkm.test</td></tr>
<tr><td>Pembeli</td><td>Belanja, keranjang, checkout, bayar sandbox, lacak/resi, batalkan pesanan pending, selesaikan pesanan.</td><td>dani@umkm.test, dewi@umkm.test, fitri@umkm.test</td></tr>
</table>
<p>Password demo: <code>password</code>. Registrasi publik hanya mengizinkan peran <code>pembeli</code> atau <code>penjual</code>; akun admin dibuat lewat seeder. Penjual yang mendaftar otomatis mendapat toko dengan nama „Nama Store”.</p>

<p>Otorisasi tidak hanya bergantung pada URL: <code>SellerProductController</code> memverifikasi pemilik produk, <code>OrderController</code> memverifikasi pemilik/penjual/admin, dan <code>SellerOrderController</code> memverifikasi bahwa order milik toko penjual. Validasi stok terjadi di server, bukan hanya di client.</p>

<h1>5. Skema Database Inti</h1>
<table>
<tr><th style="width:20%">Tabel</th><th>Fungsi &amp; relasi kunci</th></tr>
<tr><td><code>users</code></td><td>Profil, email unik, password hashed, kolom <code>role</code> (admin/penjual/pembeli).</td></tr>
<tr><td><code>shops</code></td><td>Toko milik satu user (<code>user_id</code> unique), nama/slug/alamat/kota/telepon.</td></tr>
<tr><td><code>categories</code></td><td>Kategori produk (slug unik).</td></tr>
<tr><td><code>products</code></td><td><code>shop_id</code>, <code>category_id</code>, harga/stok, <code>image_path</code>, <code>is_active</code>; indeks status/kategori.</td></tr>
<tr><td><code>carts</code> / <code>cart_items</code></td><td>Satu keranjang per user; item unik per produk dalam keranjang, menyimpan quantity.</td></tr>
<tr><td><code>orders</code></td><td><code>user_id</code> + <code>shop_id</code> (satu order per toko), kode unik, status pesanan, status pembayaran, subtotal/ongkir/total, alamat, kurir/resi, referensi pembayaran, tanggal paid/shipped/completed.</td></tr>
<tr><td><code>order_items</code></td><td>Snapshot <code>product_name</code>/<code>price</code>/<code>quantity</code>/<code>subtotal</code> sehingga riwayat harga tidak berubah saat produk diedit.</td></tr>
<tr><td><code>order_status_histories</code></td><td>Riwayat perubahan status (dari/mengapa/diubah siapa-catatan) untuk audit dan tracking.</td></tr>
</table>

<p>Ketergantungan database: order/order item dihapus beserta pesanan (cascade), produk dengan riwayat pesahan tidak dihapus permanen tetapi ditandai nonaktif. Semua mata uang disimpan sebagai integer Rupiah (tanpa desimal) untuk konsistensi.</p>

<h1>6. Alur Pembayaran &amp; Status Pesanan</h1>
<table>
<tr><th style="width:18%">Status</th><th>Arti</th><th>Aksi berikutnya</th></tr>
<tr><td>pending / unpaid</td><td>Checkout selesai, menunggu pembayaran</td><td>Pembeli membayar sandbox atau membatalkan</td></tr>
<tr><td>processing / paid</td><td>Pembayaran lunas, penjual menyiapkan</td><td>Penjual menandai terkirim</td></tr>
<tr><td>shipped</td><td>Sudah dikirim, resi tersedia</td><td>Pembeli menyelesaikan / admin pantau</td></tr>
<tr><td>completed</td><td>Pembeli menyelesaikan pesanan</td><td>Selesai</td></tr>
<tr><td>cancelled</td><td>Dibatalkan sebelum proses</td><td>Selesai (stok sudah terpotong saat checkout)</td></tr>
</table>
<p>Pembayaran memakai <code>PaymentSandboxService::charge($total, $order->code)</code>. Respons <code>settlement</code> menyimpan <code>payment_ref</code>, <code>paid_at</code>, mengubah status ke <code>processing</code>, dan menulis riwayat; respons <code>failed</code> menampilkan pesan error tanpa mengubah order. Halaman detail menawarkan tombol “Bayar dengan sandbox” dan “Simulasikan gagal” untuk menguji kedua jalur.</p>

<h1 class="pagebreak">7. Integrasi API Eksternal</h1>

<h2>7.1 Ongkir: RajaOngkir + cache + fallback simulasi</h2>
<p><code>OngkirService::estimate(origin, destination, weight, courier)</code> melakukan alur berikut:</p>
<ol>
<li>Jika kunci RajaOngkir diisi dan simulasi nonaktif, cek cache <code>ongkir:asal:tujuan:berat:ekspres:kunci</code> selama 30 menit.</li>
<li>Jika belum ada cache, panggil <code>GET https://api.rajaongkir.com/starter/cost</code> dengan key, origin, destination, weight, price=0.</li>
<li>Parse <code>rajaongkir.results[0].codes</code>, pilih opsi termurah (atau express bila diminta), kembalikan carrier/service/cost/etas/<source>rajaongkir</source>.</li>
<li>Jika tanpa kunci, simulasi aktif, respons gagal, atau requestException, gunakan <code>simulate()</code>: dasar 12.000 + berat × 1.200, tambahan zona berdasarkan hash asal–tujuan, dibulatkan ke ribuan terdekat. Source menandai <code>simulasi</code>.</li>
</ol>
<p>Karena sandbox tidak memakai kunci API nyata, checkout memakai tarif simulasi; saat kunci dan konfigurasi disiapkan, kode otomatis memakai RajaOngkir. Biaya ongkir dihitung per toko berdasarkan berat estimasi (500 gram per item per unit).</p>
<pre><code>$rate = app(OngkirService::class)->estimate('Bandung', 'Yogyakarta', 2000);
// ['carrier' => 'Simulasi', 'service' => 'Reguler',
//  'cost' => 36000, 'etas' => '2-4 hari', 'source' => 'simulasi']</code></pre>

<h2>7.2 Pembayaran sandbox</h2>
<p><code>PaymentSandboxService</code> mengembalikan <code>settlement</code> dengan <code>transaction_id</code> format <code>SBX-...</code>, atau <code>failed</code> bila dimusulkan. Kontraknya sengaja sama seperti gateway nyata, sehingga penggantian ke Midtrans/Xendit/sandbox lain hanya perlu mengubah isi <code>charge()</code> menjadi panggilan HTTP.</p>

<h2>7.3 Tracking simulasi</h2>
<p><code>TrackingService</code> menyusun timeline dari data order: dibuat → pembayaran diterima (jika ada) → dikirim ke kurir (jika ada resi/shipped_at) → dalam perjalanan → diterima (jika completed). Halaman <code>/track?resi=...</code> mencari order by tracking number dan menampilkan timeline plus estimasi tiba.</p>

<h1>8. Dashboard &amp; Metrik</h1>
<table>
<tr><th style="width:22%">Metrik</th><th>Definisi / sumber</th></tr>
<tr><td>Omzet penjual/admin</td><td>Jumlah <code>total</code> order dengan status processing/shipped/completed (pending dan cancelled tidak dihitung).</td></tr>
<tr><td>Produk terlaris</td><td>SUM(quantity) dari order_items yang order statusnya bukan pending/cancelled, di-group by nama produk.</td></tr>
<tr><td>Pesanan per status</td><td>COUNT orders di-group by status, ditampilkan sebagai batas progress.</td></tr>
<tr><td>Stok rendah</td><td>Produk dengan stock &lt; 5 (atau = 0) diurutkan naik.</td></tr>
<tr><td>Admin</td><td>Jumlah order/produk/user, omzet, distribusi status, produk terlaris, pesanan terakhir, daftar stok rendah.</td></tr>
</table>

<div class="pagebreak"></div>
<h1>9. Instalasi &amp; Akun Demo</h1>
<pre><code>composer create-project laravel/laravel umkm-marketplace
# salin file overlay (app, routes, resources, database/migrations,
# database/seeders, database/factories, config/ongkir.php,
# bootstrap/app.php, public/images/placeholder.svg) ke proyek
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve</code></pre>
<p>Isi <code>.env</code> bila ingin ongkir RajaOngkir nyata:</p>
<pre><code>RAJAONGKIR_API_KEY=kunci_anda
ONGKIR_SIMULATE=false
ONGKIR_CACHE_MINUTES=30</code></pre>
<table>
<tr><th style="width:28%">Akun</th><th style="width:18%">Peran</th><th>Keterangan</th></tr>
<tr><td>admin@umkm.test</td><td>admin</td><td>Dashboard admin &amp; manajemen status semua pesanan</td></tr>
<tr><td>budi@umkm.test</td><td>penjual</td><td>Kopi Nusantara (Bandung)</td></tr>
<tr><td>selena@umkm.test</td><td>penjual</td><td>Batik Karya (Yogyakarta)</td></tr>
<tr><td>ayu@umkm.test</td><td>penjual</td><td>Lembayung Ceramics (Singapadu)</td></tr>
<tr><td>dani@umkm.test</td><td>pembeli</td><td>Pembeli demo dengan riwayat pesanan</td></tr>
<tr><td>dewi@umkm.test / fitri@umkm.test</td><td>pembeli</td><td>Pembeli demo lain</td></tr>
</table>
<p class="small">Semua akun demo memakai password <code>password</code>. Seeder menciptakan 3 toko, 5 kategori, 12 produk, dan 5 pesanan contoh dengan status beragam (completed, shipped, processing, pending, cancelled).</p>

<h1>10. Pengujian &amp; Verifikasi</h1>
<h2>10.1 Test otomatis</h2>
<p>Perintah: <code>php artisan test</code>. Hasil akhir: <strong>13 passed, 64 assertions</strong>.</p>
<table>
<tr><th style="width:8%">#</th><th style="width:44%">Tes</th><th>Yang diverifikasi</th></tr>
<tr><td>1</td><td>guest is redirected to login for cart</td><td>Tamu tidak bisa membuka keranjang</td></tr>
<tr><td>2</td><td>checkout creates pending order and decrements stock</td><td>Order pending/unpaid, stok 5→3, cart kosong, total = subtotal + ongkir</td></tr>
<tr><td>3</td><td>checkout is rolled back when stock is insufficient</td><td>Tanpa order dan stok tidak berubah saat stok kurang</td></tr>
<tr><td>4</td><td>seller can create product with image</td><td>Upload gambar berhasil dan tersimpan di disk public</td></tr>
<tr><td>5</td><td>seller cannot edit product of another seller</td><td>403 untuk produk penjual lain</td></tr>
<tr><td>6</td><td>buyer can pay order with sandbox</td><td>Pending → processing/paid, payment_ref dan paid_at terisi</td></tr>
<tr><td>7</td><td>admin dashboard is only for admins</td><td>Pembeli 403, admin 200</td></tr>
<tr><td>8</td><td>catalog search filters products</td><td>Kata kunci hanya menampilkan produk cocok</td></tr>
<tr><td>9</td><td>ongkir service falls back to simulation</td><td>Source simulasi, biaya &amp; etas tidak kosong</td></tr>
<tr><td>10</td><td>dashboard pages render for each role</td><td>Halaman pembeli/penjual/admin + 404 tracking resi tidak ada</td></tr>
<tr><td>11</td><td>home redirects to catalog</td><td><code>/</code> → <code>/catalog</code></td></tr>
<tr><td>12</td><td>catalog is public</td><td>Katalog dapat diakses tamu (200)</td></tr>
</table>
<p class="small">Catatan: test #10 adalah smoke test multi-halaman; dua test ExampleTest sebelumnya (home redirect &amp; catalog publik) diganti agar sesuai alur aplikasi. Total 13 test.</p>

<h2>10.2 Verifikasi manual / HTTP</h2>
<ul>
<li>Server Laravel berjalan pada <code>http://localhost:8001</code>; <code>GET /catalog</code> → 200.</li>
<li>Alur checkout diuji dengan sesi nyata: login → keranjang → <code>POST /checkout</code> → 302 ke <code>/orders</code>; pesanan lalu <code>POST /orders/{id}/pay</code> → 302 ke detail pesanan dengan status <code>processing</code> dan referensi sandbox.</li>
<li>Halaman admin/penjual/login/orders/detail menghasilkan 200 saat login sesuai peran; akses admin oleh pembeli tertahan middleware role.</li>
<li>Transaksi rollback diuji dengan stok kurang: tidak ada order dan stok tidak berubah.</li>
</ul>

<h2>10.3 Screenshot</h2>
<table class="two">
<tr>
<td style="width:50%"><img class="shot" src="__CATALOG__" alt="Katalog"><p class="caption">Gambar 1 — Katalog produk dengan pencarian/filter.</p></td>
<td style="width:50%"><img class="shot" src="__CHECKOUT__" alt="Checkout"><p class="caption">Gambar 2 — Checkout: data penerima dan ringkasan per item.</p></td>
</tr>
</table>
<table class="two">
<tr>
<td style="width:50%"><img class="shot" src="__ORDER__" alt="Detail pesanan"><p class="caption">Gambar 3 — Detail pesanan status processing dan ringkasan bayar.</p></td>
<td style="width:50%"><img class="shot" src="__SELLERDASH__" alt="Dashboard penjual"><p class="caption">Gambar 4 — Dashboard penjual: omzet, status, produk terlaris, stok rendah.</p></td>
</tr>
</table>
<table class="two">
<tr>
<td style="width:50%"><img class="shot" src="__SELLERPRODUCTS__" alt="Produk penjual"><p class="caption">Gambar 5 — Manajemen produk milik penjual.</p></td>
<td style="width:50%"><img class="shot" src="__ADMINDASH__" alt="Dashboard admin"><p class="caption">Gambar 6 — Dashboard admin: metrik platform dan produk terlaris.</p></td>
</tr>
</table>
<table class="two">
<tr>
<td style="width:50%"><img class="shot" src="__ADMINORDERS__" alt="Semua pesanan"><p class="caption">Gambar 7 — Halaman semua pesanan untuk admin (filter status &amp; ubah status).</p></td>
<td style="width:50%"><img class="shot" src="__ORDERSINDEX__" alt="Pesanan saya"><p class="caption">Gambar 8 — Daftar pesanan pembeli dengan status dan status pembayaran.</p></td>
</tr>
</table>

<h1>11. Keterbatasan &amp; Pengembangan Lanjutan</h1>
<ul>
<li>Onkir nyata memerlukan kunci RajaOngkir dan koneksi internet; bila tidak tersedia, tarif simulasi dipakai (tetap valid untuk demo, bukan tarif resmi).</li>
<li>Pembayaran adalah simulasi sandbox; untuk produksi, ganti <code>PaymentSandboxService</code> dengan gateway nyata, webhook/verifikasi, dan refund.</li>
<li>Tracking bersifat simulasi berdasarkan status order; integrasi realisasi kurir memerlukan API resi/event pengiriman.</li>
<li>Belum ada email notifikasi transaksi, queue, audit penuh pengguna, manajemen kategori admin, dan upload multi-foto/desain produk.</li>
<li>Tailwind memakai CDN untuk mempermudah demo; untuk produksi sebaiknya build Tailwind via Vite.</li>
<li>Stok hanya di-fitur checkout; penggunaan bersama/concurrent rate masih bergantung pada transaksi database (lockForUpdate pada MySQL/PostgreSQL; SQLite serial).</li>
</ul>

<h1>12. Kesimpulan</h1>
<p>UMKM Digital Marketplace memenuhi alur belanja end-to-end: katalog/filter, keranjang, checkout per toko, ongkir dengan cache/fallback, pembayaran sandbox, pengiriman/tracking, dashboard penjual/admin, serta kontrol peran dan transaksi stok. Test otomatis (13/13) dan verifikasi HTTP/UX menunjukkan alur utama berjalan, termasuk kasus rollback stok. Sisa pekerjaan utama adalah penggantian simulasi pembayaran/tracking menjadi gateway dan kursi kurir nyata, serta penguatan notifikasi/audit untuk produksi.</p>

<div class="box">
<strong>Lampiran — struktur kode utama:</strong><br>
<code>routes/web.php</code> · <code>app/Http/Controllers/</code> (Auth, Catalog, Cart, Checkout, Order, Seller*, Admin*, Tracking) · <code>app/Http/Middleware/RoleMiddleware.php</code> · <code>app/Services/</code> (Ongkir, PaymentSandbox, Tracking) · <code>app/Models/</code> · <code>database/migrations/</code> · <code>database/seeders/DatabaseSeeder.php</code> · <code>resources/views/</code> · <code>config/ongkir.php</code> · <code>tests/Feature/</code>.
</div>

</body>
</html>
HTML;

$html = str_replace(
    ['__CATALOG__', '__CHECKOUT__', '__ORDER__', '__SELLERDASH__', '__SELLERPRODUCTS__', '__ADMINDASH__', '__ADMINORDERS__', '__ORDERSINDEX__'],
    [$catalog, $checkout, $order, $sellerDash, $sellerProducts, $adminDash, $adminOrders, $ordersIndex],
    $html
);

$pdf = new Dompdf();
$pdf->loadHtml($html, 'UTF-8');
$pdf->setPaper('A4', 'portrait');
$pdf->render();

$output = '/home/calson/Downloads/pawtugas/laporan-umkm-marketplace.pdf';
file_put_contents($output, $pdf->output());

echo "written $output ".filesize($output)." bytes\n";
