<?php

require __DIR__.'/../vendor/autoload.php';

use Dompdf\Dompdf;

$shots = '/home/calson/Downloads/pawtugas/smart-campus/docs/screenshots';

function img(string $path): string
{
    if (! is_file($path)) {
        return '';
    }

    return 'data:image/jpeg;base64,'.base64_encode(file_get_contents($path));
}

$login = img("$shots/01-login.jpg");
$mhsDash = img("$shots/02-mahasiswa-dashboard.jpg");
$letters = img("$shots/03-letters-index.jpg");
$create = img("$shots/04-letter-create.jpg");
$detail = img("$shots/05-letter-detail.jpg");
$notifications = img("$shots/06-notifications.jpg");
$dosenDash = img("$shots/07-dosen-dashboard.jpg");
$adminDash = img("$shots/08-admin-dashboard.jpg");

$html = <<<'HTML'
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    @page {
        margin: 18mm 16mm 20mm 16mm;
        @bottom-center {
            content: "Smart Campus Services — Laporan Singkat | Halaman " counter(page) " / " counter(pages);
            font-size: 8pt;
            color: #64748b;
        }
    }
    body { font-family: DejaVu Sans, sans-serif; font-size: 9.5pt; line-height: 1.45; color: #1e293b; }
    h1 { font-size: 19pt; color: #4338ca; margin: 0 0 4mm 0; border-bottom: 2px solid #e0e7ff; padding-bottom: 2mm; }
    h2 { font-size: 13.5pt; color: #111827; margin: 7mm 0 2mm 0; }
    h3 { font-size: 11pt; color: #1f2937; margin: 5mm 0 1.5mm 0; }
    p { margin: 0 0 2.5mm 0; text-align: justify; }
    ul, ol { margin: 0 0 3mm 5mm; padding: 0; }
    li { margin: 0 0 1mm 0; }
    table { width: 100%; border-collapse: collapse; margin: 2mm 0 4mm 0; font-size: 8.5pt; }
    th { background: #eef2ff; color: #3730a3; text-align: left; padding: 2mm; border: 1px solid #c7d2fe; }
    td { padding: 2mm; border: 1px solid #cbd5e1; vertical-align: top; }
    tr:nth-child(even) td { background: #f8fafc; }
    .cover { text-align: center; padding-top: 55mm; }
    .cover .kicker { color: #059669; font-weight: bold; letter-spacing: 1px; font-size: 11pt; }
    .cover h1 { border: 0; font-size: 27pt; color: #111827; margin: 8mm 0 2mm 0; }
    .cover .sub { font-size: 13pt; color: #374151; }
    .cover .meta { margin-top: 45mm; font-size: 10pt; color: #4b5563; }
    .box { background: #eef2ff; border-left: 4px solid #4f46e5; padding: 3mm 4mm; margin: 3mm 0 4mm 0; }
    .box.green { background: #ecfdf5; border-left-color: #059669; }
    .box.warn { background: #fffbeb; border-left-color: #d97706; }
    code { font-family: DejaVu Sans Mono, monospace; font-size: 8pt; background: #f1f5f9; padding: 0.5mm 1mm; }
    pre { font-family: DejaVu Sans Mono, monospace; font-size: 7.5pt; background: #111827; color: #e5e7eb; padding: 3mm; white-space: pre-wrap; }
    pre code { background: none; color: inherit; padding: 0; }
    .small { font-size: 8pt; color: #4b5563; }
    .pagebreak { page-break-before: always; }
    .center { text-align: center; }
    .two { width: 100%; border: 0; }
    .two td { border: 0; padding: 0 3mm 0 0; vertical-align: top; }
    .shot { width: 100%; border: 1px solid #cbd5e1; margin: 1mm 0 1mm 0; }
    .caption { font-size: 8pt; color: #475569; margin: 0 0 4mm 0; }
</style>
</head>
<body>

<div class="cover">
    <div class="kicker">TUGAS PEMPROGRAMAN WEB</div>
    <h1>Smart Campus Services</h1>
    <div class="sub">Laporan Singkat Pengerjaan Proyek</div>
    <div class="meta">
        Laravel 13 &middot; PHP 8.3 &middot; SQLite/MySQL<br>
        Pengajuan surat, notifikasi, cuaca API, &amp; pembayaran sandbox<br><br>
        Nama: Calson Matthew Teny<br>
        NBI: 1462400176<br>
        14 Desember 2026
    </div>
</div>

<div class="pagebreak"></div>
<h1>1. Ringkasan Proyek</h1>

<p>Smart Campus Services adalah aplikasi web Laravel untuk layanan akademik kampus. Pengguna (mahasiswa, dosen, dan admin) dapat mengajukan surat (aktif kuliah, surat keterangan, surat rekomendasi dosen, dan legalisir dokumen), memantau status pengajuan, menerima notifikasi in-app, serta membayar biaya (jika ada) melalui simulasi pembayaran. Dashboard menampilkan statistik per peran, dan nama cuaca di header memakai API OpenWeather dengan cache.</p>

<p>Proyek ini memenuhi enam butir utama: (a) autentikasi dan peran admin/dosen/mahasiswa, (b) pengajuan surat + status + notifikasi in-app/email, (c) OpenWeather dan pembayaran sandbox, (d) dashboard per peran, (e) pencarian/filter, serta (f) UI responsif dengan Tailwind CDN.</p>

<div class="box green">
<strong>Verifikasi runtime:</strong> overlay dipasang ke proyek Laravel baru, <code>php artisan migrate --seed</code> berhasil, dan halaman <code>/dashboard</code>, <code>/letters</code>, <code>/letters/create</code>, serta <code>/notifications</code> merespons 200; pengajuan surat menghasilkan redirect ke halaman detail (302). Login berhasil (302 ke /dashboard).
</div>

<h1>2. Pemetaan Kebutuhan</h1>
<table>
<tr><th style="width:8%">No</th><th style="width:28%">Butir</th><th>Implementasi</th></tr>
<tr><td>a</td><td>Auth + peran</td><td><code>AuthController</code> (login/registrasi/logout), <code>User.role</code> (admin/dosen/mahasiswa), <code>RoleMiddleware</code> alias <code>role</code>, rute dibatasi per peran.</td></tr>
<tr><td>b</td><td>Pengajuan surat + status + notifikasi</td><td><code>LetterRequestController::store/updateStatus/pay</code>, model <code>LetterRequest</code>, <code>AppNotification</code> (in-app), mail status ke mahasiswa (MAIL_MAILER=log), status diajukan/diproses/disetujui/ditolak.</td></tr>
<tr><td>c</td><td>API eksternal + pembayaran</td><td><code>WeatherService</code> (OpenWeather, cache 30 menit, fallback null), <code>PaymentSandboxService</code> (sandbox settlement/failed) untuk biaya surat.</td></tr>
<tr><td>d</td><td>Dashboard per peran</td><td><code>DashboardController@index</code> + view <code>dashboard.blade.php</code>: statistik status, per tipe, 5 pengajuan terakhir; admin melihat distribusi peran dan omzet biaya.</td></tr>
<tr><td>e</td><td>Cari &amp; filter</td><td><code>LetterRequest::scopeFilter</code>: kata kunci pada tujuan/no referensi/nama/NIM, filter status &amp; tipe, paginasi.</td></tr>
<tr><td>f</td><td>UI responsif</td><td>Blade + Tailwind CDN, grid/warp flex, tabel/indikator; layout memuat cuaca dan jumlah notifikasi belum dibaca.</td></tr>
</table>

<h1>3. Arsitektur Aplikasi</h1>

<h2>3.1 Pola dan lapisan</h2>
<p>Aplikasi memakai MVC Laravel: <code>routes/web.php</code> → controller → model Eloquent → Blade. Service terpisah untuk kebutuhan luar (cuaca, pembayaran). Middleware <code>role</code> mendaftarkan <code>App\Http\Middleware\RoleMiddleware</code> di <code>bootstrap/app.php</code>.</p>

<table>
<tr><th style="width:24%">Lapis</th><th>Berkas / peran</th></tr>
<tr><td>Routing</td><td><code>routes/web.php</code>: auth, dashboard, surat (index/create/store/show/status/pay), notifikasi.</td></tr>
<tr><td>Controller</td><td><code>AuthController</code>, <code>LetterRequestController</code>, <code>NotificationController</code>, <code>DashboardController</code>.</td></tr>
<tr><td>Service</td><td><code>WeatherService</code> (OpenWeather + cache), <code>PaymentSandboxService</code> (simulasi gateway).</td></tr>
<tr><td>Model</td><td><code>User</code> (role, helper isAdmin/isDosen/isMahasiswa), <code>LetterRequest</code> (konstanta tipe/status, scope filter, needsPayment), <code>AppNotification</code>.</td></tr>
<tr><td>View</td><td><code>layouts/app.blade.php</code>, auth, dashboard, letters (create/index/show), notifications.</td></tr>
<tr><td>Database</td><td>Migrasi role pada users, letter_requests, app_notifications; seeder lima akun dan data contoh.</td></tr>
</table>

<h2>3.2 Alur pengajuan surat</h2>
<ol>
<li>Mahasiswa membuka <code>/letters/create</code>, memilih tipe, tujuan (khusus rekomendasi), dan keterangan.</li>
<li>Server memvalidasi tipe/purpose dan relasi dosen, menghitung biaya dari <code>config/campus.php</code>, lalu membuat surat dengan status <code>diajukan</code>.</li>
<li>Notifikasi in-app dibuat untuk dosen (jika ada) dan admin; tautan menuju halaman detail.</li>
<li>Dosen/admin memantau di daftar dan mengubah status (diproses/disetujui/ditolak) dengan catatan. Disetujui: nomor referensi otomatis, dosen hanya boleh menyetujui surat rekomendasi.</li>
<li>Mahasiswa melihat status/riwayat dan membayar biaya bila ada (sandbox).</li>
<li>Setiap perubahan status membuat notifikasi in-app dan mencoba email ke mahasiswa (tercatat di log bila mailer=log).</li>
</ol>

<div class="box">
<strong>Otorisasi:</strong> mahasiswa hanya melihat pengajuan miliknya; dosen hanya pengajuan yang ditugaskan ke dosen itu; admin melihat semua. Penyetujuan surat rekomendasi dibatasi dosen; mahasiswa tidak boleh mengubah status.
</div>

<h1>4. Data &amp; Logika Bisnis</h1>
<table>
<tr><th style="width:24%">Tabel / kolom</th><th>Peran</th></tr>
<tr><td><code>users</code></td><td>name, email unique, password hashed, <code>role</code>, <code>nim_nip</code>. Relasi ke pengajuan (user_id) dan dosen (dosen_id).</td></tr>
<tr><td><code>letter_requests</code></td><td>user_id, dosen_id nullable, type, purpose, status (default diajukan), admin_note, reference_no, fee, paid_at, payment_ref.</td></tr>
<tr><td><code>app_notifications</code></td><td>user_id, title, message, url, read_at; penanda notifikasi terbaca dan hitung unread.</td></tr>
</table>

<p>Tipe surat dan biaya: Surat Aktif Kuliah (Rp0), Surat Keterangan (Rp5.000), Surat Rekomendasi Dosen (Rp10.000), Legalisir Dokumen (Rp15.000). Status: diajukan, diproses, disetujui, ditolak. <code>needsPayment()</code> true bila biaya &gt; 0 dan belum paid.</p>

<p>Nomor referensi diisi saat disetujui dengan pola <code>{id}/KMP/{bulan}/{tahun}</code>, sehingga unik per pengajuan. Email status dikirim ke email pemilik pengajuan; pada penyetelan <code>MAIL_MAILER=log</code>, isi email tersimpan di <code>storage/logs/laravel.log</code>.</p>

<h1>5. API Eksternal &amp; Pembayaran Sandbox</h1>

<h2>5.1 OpenWeather</h2>
<p><code>WeatherService::current()</code> membaca <code>OPENWEATHER_API_KEY</code> dan <code>CAMPUS_CITY</code> (default Surabaya). Jika kunci kosong, kembalikan null (tanpa pemanggilan API). Jika ada, cache hasil 30 menit (1800 detik) dengan key <code>weather:city</code>; panggil <code>/api/weather</code>, baca suhu/kelembapan/deskripsi/icon, dan kembalikan null bila respons gagal atau exception. Header menampilkan cuaca + ikon bila tersedia; fallback diamankan karena null.</p>

<h2>5.2 Pembayaran sandbox</h2>
<p><code>PaymentSandboxService::charge($amount, $orderId)</code> mengembalikan <code>status=settlement</code> dengan <code>transaction_id</code> <code>SBX-...</code> (atau <code>failed</code> bila dimusulkan). <code>LetterRequestController::pay</code> memeriksa pemilik dan kebutuhan bayar, memanggil service, lalu menyimpan <code>paid_at</code>/<code>payment_ref</code>. Ganti isi method ini dengan <code>Http::post()</code> ke gateway nyata bila diperlukan.</p>

<h1>6. Dashboard, Pencarian &amp; UI</h1>
<p>Dashboard menhitung total dan per status untuk pengajuan milik mahasiswa atau dosen, distribusi per tipe, lima pengajuan terakhir, dan (admin) distribusi peran serta total biaya yang sudah dibayar. Halaman pengajuan memakai <code>scopeFilter</code>: kata kunci dicari pada purpose, reference_no, nama/NIM pemilik; filter status dan tipe; hasil dipaginasi 10 per halaman.</p>

<p>Layout memakai Tailwind CDN dan menginject <code>WeatherService</code>; badge/kolom responsif. Autentikasi memakai sesi Laravel, password di-hash, dan CSRF otomatis pada form.</p>

<h1>7. Instalasi &amp; Akun Demo</h1>
<pre><code>composer create-project laravel/laravel smart-campus
# salin isi overlay (app, resources, routes, database/migrations,
# database/seeders, bootstrap/app.php, config/campus.php) ke proyek
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan serve</code></pre>
<p>Tambahkan di <code>.env</code>:</p>
<pre><code>OPENWEATHER_API_KEY=kunci_anda
CAMPUS_CITY=Surabaya
MAIL_MAILER=log</code></pre>
<table>
<tr><th style="width:30%">Akun</th><th style="width:20%">Peran</th><th>Keterangan</th></tr>
<tr><td>admin@campus.test</td><td>admin</td><td>Semua pengajuan &amp; status</td></tr>
<tr><td>dosen@campus.test</td><td>dosen</td><td>Pengajuan yang ditugaskan; menyetujui rekomendasi</td></tr>
<tr><td>dosen2@campus.test</td><td>dosen</td><td>Akun dosen kedua untuk contoh distribusi</td></tr>
<tr><td>mhs@campus.test</td><td>mahasiswa</td><td>Mengajukan/memantau surat &amp; pembayaran</td></tr>
<tr><td>mhs2@campus.test</td><td>mahasiswa</td><td>Akun mahasiswa kedua untuk contoh data</td></tr>
</table>
<p class="small">Semua akun demo memakai password <code>password</code>.</p>

<h1>8. Pengujian &amp; Keterbatasan</h1>
<h2>8.1 Hasil verifikasi</h2>
<ul>
<li><code>php artisan migrate --seed</code>: 3 migrasi dan seeding berhasil (SQLite).</li>
<li>Login mahasiswa → 302 ke /dashboard; halaman dashboard, daftar pengajuan, form pengajuan, dan notifikasi → HTTP 200.</li>
<li>Pengajuan surat (POST /letters) → 302 ke halaman detail, membuat data dan notifikasi sesuai alur.</li>
<li>Keaksesan peran melalui middleware role; CSRF dan validasi server aktif.</li>
<li>Delapan tangkapan layar (login, dashboard mahasiswa/dosen/admin, daftar pengajuan, form, detail + bayar, notifikasi) disimpan di <code>smart-campus/docs/screenshots</code> dan disisipkan pada Bagian 9.</li>
</ul>
<p class="small">Catatan: proyek 1 belum punya suite PHPUnit yang ditulis terpisah; verifikasi utama adalah runtime/HTTP dan pengujian manual alur. (Bukti: proyek uji sementara saat pengerjaan.)</p>

<h2>8.2 Keterbatasan</h2>
<ul>
<li>OpenWeather meminta kunci API dan internet; tanpa kunci, cuaca tidak ditampilkan (fallback aman, bukan data cadangan).</li>
<li>Email dikirim via mailer log (bila MAIL_MAILER=log), bukan kirim nyata; untuk produksi gunakan SMTP/queue.</li>
<li>Pembayaran simulasi; belum ada webhook, refund, dan integrasi gateway nyata.</li>
<li>Belum ada notifikasi email untuk setiap aksi, manajemen pengguna, atau audit lengkap; Tailwind memakai CDN.</li>
</ul>

<div class="pagebreak"></div>
<h1>9. Tampilan Aplikasi</h1>
<p>Tangkapan layar dari aplikasi yang dijalankan lokal (<code>php artisan serve</code>) menggunakan akun demo dan data contoh pada <code>DatabaseSeeder</code>. Tampilan mencakup halaman masuk, dashboard mahasiswa, daftar pengajuan dengan filter, form pengajuan, detail surat beserta tombol bayar sandbox, notifikasi, dashboard dosen, dan dashboard admin.</p>
<table class="two">
<tr>
<td style="width:50%"><img class="shot" src="__LOGIN__" alt="Halaman masuk"><p class="caption">Gambar 1 — Halaman masuk (login) dengan peran admin/dosen/mahasiswa.</p></td>
<td style="width:50%"><img class="shot" src="__MHSDASH__" alt="Dashboard mahasiswa"><p class="caption">Gambar 2 — Dashboard mahasiswa: total dan status pengajuan, per jenis layanan, dan pengajuan terbaru.</p></td>
</tr>
<tr>
<td style="width:50%"><img class="shot" src="__LETTERS__" alt="Daftar pengajuan"><p class="caption">Gambar 3 — Daftar pengajuan mahasiswa dengan pencarian/filter status dan tipe.</p></td>
<td style="width:50%"><img class="shot" src="__CREATE__" alt="Form pengajuan"><p class="caption">Gambar 4 — Form ajukan surat: pilihan tipe, biaya, dosen (khusus rekomendasi), dan keperluan.</p></td>
</tr>
</table>
<div class="pagebreak"></div>
<table class="two">
<tr>
<td style="width:50%"><img class="shot" src="__DETAIL__" alt="Detail surat"><p class="caption">Gambar 5 — Detail surat berstatus Diproses, biaya Rp5.000, dan tombol bayar sandbox.</p></td>
<td style="width:50%"><img class="shot" src="__NOTIFICATIONS__" alt="Notifikasi"><p class="caption">Gambar 6 — Halaman notifikasi in-app dengan status pengajuan dan tombol tandai semua dibaca.</p></td>
</tr>
<tr>
<td style="width:50%"><img class="shot" src="__DOSENDASH__" alt="Dashboard dosen"><p class="caption">Gambar 7 — Dashboard dosen: pengajuan yang ditugaskan dan menunggu tinjauan.</p></td>
<td style="width:50%"><img class="shot" src="__ADMINDASH__" alt="Dashboard admin"><p class="caption">Gambar 8 — Dashboard admin: ringkasan seluruh pengajuan, distribusi peran, dan pendapatan sandbox.</p></td>
</tr>
</table>

<div class="pagebreak"></div>
<h1>10. Kesimpulan</h1>
<p>Smart Campus Services mengimplementasikan alur surat end-to-end (pengajuan, penetapan status, notifikasi in-app/email, pembayaran sandbox) serta integrasi cuaca dengan cache dan dashboard per peran. Runtime test menunjukkan instalasi, login, halaman, dan pengajuan berjalan. Pengembangan lanjutan yang paling penting adalah menambahkan suite otomatis, email nyata/queue, dan integrasi gateway pembayaran.</p>

<div class="box">
<strong>Lampiran:</strong> <code>routes/web.php</code>, <code>app/Http/Controllers/</code>, <code>app/Http/Middleware/RoleMiddleware.php</code>, <code>app/Services/</code> (Weather, PaymentSandbox), <code>app/Models/</code>, <code>database/migrations/</code>, <code>database/seeders/DatabaseSeeder.php</code>, <code>resources/views/</code>, <code>config/campus.php</code>.
</div>

</body>
</html>
HTML;

$html = str_replace(
    ['__LOGIN__', '__MHSDASH__', '__LETTERS__', '__CREATE__', '__DETAIL__', '__NOTIFICATIONS__', '__DOSENDASH__', '__ADMINDASH__'],
    [$login, $mhsDash, $letters, $create, $detail, $notifications, $dosenDash, $adminDash],
    $html
);

$pdf = new Dompdf();
$pdf->loadHtml($html, 'UTF-8');
$pdf->setPaper('A4', 'portrait');
$pdf->render();

$output = '/home/calson/Downloads/pawtugas/laporan-smart-campus.pdf';
file_put_contents($output, $pdf->output());

echo "written $output ".filesize($output)." bytes\n";
