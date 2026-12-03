# by.kaylaaa E.Craft — Aplikasi E-Commerce Buket Hadiah (Laravel 13)

Aplikasi web e-commerce lengkap berbasis **Laravel 13 + Tailwind CSS v4 + Vite** untuk toko buket hadiah **by.kaylaaa E.Craft** (Makassar, Nipa-Nipa Antang), dibangun dengan tata letak modern yang responsif, desain estetis hijau hutan (*forest green*) dan krem hangat (*warm cream*), serta dukungan multi-peran (**Admin**, **Penjual**, **Pelanggan**).

## Fitur Utama
- **Etalase Storefront Responsif**: Top announcement bar, header pencarian & badge keranjang/wishlist, dropdown semua kategori, carousel hero banner, strip 8 kategori buket, grid *Pilihan Terbaik Untukmu*, 3 kartu promo, ulasan terverifikasi, newsletter, dan footer resmi.
- **Katalog, Pencarian, Filter & Pagination**: Pencarian kata kunci, filter kategori, filter harga min/maks, filter promo diskon, pengurutan (terlaris, terbaru, termurah, termahal, rating), dan pagination.
- **Keranjang, Wishlist, Checkout & QRIS Merchant**: Keranjang tersimpan di basis data, validasi stok real-time saat checkout dalam transaksi atomik, integrasi pembayaran **QRIS Gopay Merchant** (`SALDI ALQADRI SYAM, HIBUR` / NMID `ID1026496253760`), upload bukti bayar, lacak pesanan publik, dan invoice cetak.
- **Ulasan & Rating Otomatis**: Pelanggan dapat menulis ulasan & rating 1–5 bintang dengan penanda *Pembeli Terverifikasi* dan perhitungan ulang rata-rata rating produk otomatis.
- **Dashboard Admin & Penjual**: KPI ringkasan, grafik distribusi status pesanan & kategori, peringatan stok menipis, CRUD Kategori & Produk multi-foto dengan validasi server-side, verifikasi pembayaran, manajemen pengguna/role & moderasi ulasan (Admin), serta **Laporan Penjualan + Cetak + Ekspor CSV**.

## Dokumentasi Lengkap
- [Panduan Basis Data & Diagram ERD](docs/PANDUAN_DATABASE_DAN_ERD.md) — Penjelasan 13 tabel wajib + 2 tabel pendukung, relasi, dan Mermaid ERD.
- [Panduan Instalasi & Penggunaan](docs/PANDUAN_INSTALASI_DAN_PENGGUNAAN.md) — Langkah instalasi, akun demo, dan panduan tiap peran.

## Pengujian Otomatis
```powershell
php -d extension=pdo_sqlite -d extension=sqlite3 vendor/phpunit/phpunit/phpunit
```
