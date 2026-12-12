# Smart Campus Services (Laravel 11/12)

Folder ini adalah *overlay* untuk proyek Laravel baru (tanpa vendor/).

## Instalasi
```bash
composer create-project laravel/laravel smart-campus
# salin isi folder ini ke dalam proyek (timpa bootstrap/app.php, routes/web.php, app/Models/User.php,
# database/seeders/DatabaseSeeder.php). Hapus migration users bawaan TIDAK perlu.
```
Tambahkan di `.env`:
```
OPENWEATHER_API_KEY=isi_api_key_anda   # gratis di openweathermap.org
CAMPUS_CITY=Surabaya
MAIL_MAILER=log                        # email tercatat di storage/logs/laravel.log
```
Lalu:
```bash
php artisan migrate --seed
php artisan serve
```
Akun demo (password `password`): admin@campus.test, dosen@campus.test, mhs@campus.test

## Pemetaan ke soal
| Soal | Implementasi |
|---|---|
| a. Auth + peran | AuthController, RoleMiddleware (`role:admin,dosen`) |
| b. Pengajuan surat + status + notifikasi | LetterRequestController, AppNotification (in-app) + Mail |
| c. API eksternal | WeatherService (OpenWeather), PaymentSandboxService (simulasi sandbox) |
| d. Dashboard per peran | DashboardController + dashboard.blade.php |
| e. Cari & filter | `LetterRequest::scopeFilter` |
| f. Responsif | Tailwind CDN, grid/overflow-x |
