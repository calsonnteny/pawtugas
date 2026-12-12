# point.md — Status Pengerjaan (handoff jika token habis)

## Konteks
Tugas Pemrograman Web: Laravel + API eksternal. Dua proyek: (1) Smart Campus Services, (2) UMKM Digital Marketplace.
Output wajib per proyek: aplikasi web, source code, laporan singkat (PDF). Catatan: tool "ponytails" tidak tersedia; sandbox tanpa internet (tidak bisa `composer install`), jadi kode dikirim sebagai overlay Laravel.

## Proyek 1 — Smart Campus Services: SELESAI (kode)
File: `smart-campus.zip` (lihat README.md di dalamnya untuk cara pasang).
- [x] a. Auth + peran admin/dosen/mahasiswa
- [x] b. Pengajuan surat + status (diajukan/diproses/disetujui/ditolak) + notifikasi in-app + email
- [x] c. OpenWeather (cache 30 mnt) + pembayaran sandbox (simulasi)
- [x] d. Dashboard per peran
- [x] e. Cari & filter
- [x] f. UI responsif (Tailwind CDN)
- [ ] Belum diuji jalan (tidak ada composer di sandbox) — jalankan `php artisan migrate --seed`, perbaiki bila ada error
- [ ] Laporan singkat PDF (arsitektur, alur proses, penggunaan API, hasil + screenshot)

## Proyek 2 — UMKM Digital Marketplace: BELUM DIMULAI
Rencana (urutan kerja):
1. Migration: users(role admin/penjual/pembeli), categories, products(foto, stok), carts/cart_items, orders/order_items(status, ongkir, resi), shops
2. Auth + RoleMiddleware (pakai ulang dari Proyek 1)
3. CRUD produk penjual (upload foto ke storage, kategori, stok)
4. Katalog + keranjang + checkout + pencatatan transaksi (kurangi stok dalam DB transaction)
5. API ongkir: RajaOngkir/Komerce (service + cache + fallback tarif simulasi)
6. API pembayaran sandbox (pakai ulang PaymentSandboxService) + tracking pengiriman (simulasi)
7. Dashboard penjual (omzet, produk terlaris, pesanan per status), dashboard admin
8. Laporan singkat PDF

## Langkah berikutnya
Kerjakan Proyek 2 mulai dari langkah 1, lalu buat laporan PDF kedua proyek.
