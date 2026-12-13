# point.md — Status Pengerjaan (final, 12 Desember 2026)

## Proyek 1 — Smart Campus Services: SELESAI (kode, runtime, PDF)
File: `smart-campus/` (overlay Laravel; lihat `smart-campus/README.md`)

- [x] a. Auth + peran admin/dosen/mahasiswa
- [x] b. Pengajuan surat + status (diajukan/diproses/disetujui/ditolak) + notifikasi in-app + email
- [x] c. OpenWeather (cache 30 mnt) + pembayaran sandbox (simulasi)
- [x] d. Dashboard per peran
- [x] e. Cari & filter
- [x] f. UI responsif (Tailwind CDN)
- [x] Diuji jalan: overlay dipasang ke Laravel fresh, `php artisan migrate --seed` berhasil, login 302, `/dashboard`, `/letters`, `/letters/create`, `/notifications` 200, `POST /letters` 302 ke detail
- [x] Laporan PDF: `laporan-smart-campus.pdf` (6 halaman)

## Proyek 2 — UMKM Digital Marketplace: SELESAI
File: `umkm-marketplace/` (source + overlay `umkm-marketplace.zip`)

- [x] 1. Migration: users(role), shops, categories, products(foto/stok), carts/cart_items, orders/order_items(status/ongkir/resi), order_status_histories
- [x] 2. Auth + RoleMiddleware (dipakai ulang pola Proyek 1, alias `role`)
- [x] 3. CRUD produk penjual (upload foto `storage/app/public/products`, kategori, stok, aktif/nonaktif)
- [x] 4. Katalog + keranjang + checkout per toko + kurangi stok dalam `DB::transaction` (`lockForUpdate`, rollback saat stok kurang)
- [x] 5. API ongkir RajaOngkir (service + cache 30 menit + fallback tarif simulasi)
- [x] 6. API pembayaran sandbox (pakai ulang `PaymentSandboxService`) + tracking/resi simulasi + halaman `/track`
- [x] 7. Dashboard penjual (omzet, produk terlaris, pesanan per status, stok rendah) & dashboard admin
- [x] 8. Laporan singkat PDF
- [x] Tes otomatis: `php artisan test` → **13 passed, 64 assertions**; overlay diuji ulang di proyek Laravel fresh → **13/13 pass**
- [x] Laporan PDF: `laporan-umkm-marketplace.pdf` (13 halaman, termasuk 8 screenshot)
- [x] Source code: `umkm-marketplace.zip` (71 file, overlay + README; tanpa vendor/.env/database)
- [ ] Opsional (bukan kewajiban): kunci RajaOngkir nyata dan gateway pembayaran produksi

## Deliverables
- `/home/calson/Downloads/pawtugas/smart-campus/` — overlay Proyek 1 + `README.md`
- `/home/calson/Downloads/pawtugas/umkm-marketplace/` — source Proyek 2 (full, dengan vendor untuk local run)
- `/home/calson/Downloads/pawtugas/umkm-marketplace.zip` — overlay Proyek 2 (71 file, 78 KB)
- `/home/calson/Downloads/pawtugas/laporan-smart-campus.pdf`
- `/home/calson/Downloads/pawtugas/laporan-umkm-marketplace.pdf`
- `/home/calson/Downloads/pawtugas/umkm-marketplace/docs/screenshots/` — screenshot JPG untuk laporan

## Cara jalan Proyek 2
```bash
cd /home/calson/Downloads/pawtugas/umkm-marketplace
php artisan migrate --seed   # database/database.sqlite sudah siap; atau migrate fresh
php artisan serve --port=8001
# akun demo password: password
# admin@umkm.test, budi@umkm.test, selena@umkm.test, ayu@umkm.test, dani@umkm.test
```
Kalau memakai `umkm-marketplace.zip`: create project Laravel baru, salin isi zip, `composer install`, `php artisan migrate --seed`, `php artisan storage:link`, `php artisan serve`.

## Catatan
- Sandbox awal menyatakan tanpa internet/composer, tetapi di lingkungan ini Composer/internet tersedia; karena itu Proyek 2 dibuat sebagai Laravel 13 sungguhan dan diuji (bukan sekadar kode statis).
- Default: ongkir dan pembayaran simulasi. Isi `RAJAONGKIR_API_KEY` + `ONGKIR_SIMULATE=false` untuk ongkir nyata; ganti `PaymentSandboxService` untuk gateway nyata.
- `laporan-umkm-marketplace.pdf` dibuat dengan Dompdf dan gambar JPG (GD tidak tersedia di sandbox); laporan Proyek 1 dibuat tanpa gambar.
