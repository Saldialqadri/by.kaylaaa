# Panduan Instalasi & Penggunaan Aplikasi — by.kaylaaa E.Craft

## 1. Persyaratan Sistem
- **PHP**: >= 8.3 (ekstensi `pdo_mysql` / `pdo_sqlite`, `gd`, `mbstring`, `openssl`, `fileinfo`)
- **Composer**: >= 2.x
- **Node.js & NPM**: Node >= 20.x
- **Database**: MySQL 8.x (Laragon) atau SQLite 3

---

## 2. Langkah Instalasi

```powershell
# 1. Masuk ke direktori proyek
cd C:\laragon\www\E-Commerce

# 2. Instal dependensi PHP & Node.js
composer install
npm install

# 3. Salin file konfigurasi lingkungan (jika belum ada)
copy .env.example .env
php artisan key:generate

# 4. Build aset Tailwind CSS & Vite
npm run build

# 5. Jalankan migrasi & seeder data awal
# (Jika menggunakan MySQL, ubah DB_CONNECTION=mysql di .env terlebih dahulu)
php artisan migrate:fresh --seed

# 6. Jalankan server lokal
php artisan serve
```
Buka browser dan kunjungi `http://127.0.0.1:8000` (atau `http://e-commerce.test` jika menggunakan Virtual Host Laragon).

---

## 3. Akun Demo Pengujian (Password semua akun: `password`)

| Peran | Email | Hak Akses Utama |
| :--- | :--- | :--- |
| **Admin** | `admin@kaylaacraft.id` | Akses penuh: Dashboard, CRUD Produk & Kategori, Verifikasi Pembayaran, Laporan & Ekspor CSV, Manajemen Pengguna/Role, Moderasi Ulasan |
| **Penjual** | `penjual@kaylaacraft.id` | Dashboard Toko `by.kaylaaa E.Craft`, CRUD Produk & Foto, Kelola Pesanan & Verifikasi Pembayaran, Laporan & Ekspor CSV |
| **Pelanggan** | `pelanggan@kaylaacraft.id` | Belanja Katalog, Wishlist, Keranjang, Checkout (QRIS / Transfer / COD), Upload Bukti Bayar, Cetak Invoice, Lacak Pesanan, Tulis Ulasan |

---

## 4. Panduan Penggunaan Berdasarkan Peran

### A. Pelanggan
1. **Jelajah Katalog**: Di halaman beranda (`/`), gunakan kolom pencarian, kategori lingkaran, atau tombol **Katalog** (`/katalog`) untuk menyaring berdasarkan kategori, rentang harga, produk promo, dan urutan harga/terlaris.
2. **Keranjang & Wishlist**: Klik tombol **Masuk** terlebih dahulu, lalu tekan tombol ikon keranjang atau hati pada kartu produk. Pada halaman `/keranjang`, Anda dapat mengubah jumlah item atau melihat estimasi gratis ongkir (minimal belanja Rp 150.000).
3. **Checkout & Pembayaran QRIS**:
   - Buka `/checkout`, lengkapi alamat pengiriman dan catatan kartu ucapan, lalu pilih metode pembayaran (**QRIS Gopay Merchant**, **Transfer Bank**, atau **COD**).
   - Setelah pesanan terbuat (`ORD-...`), pindai kode **QRIS Gopay Merchant** (`SALDI ALQADRI SYAM, HIBUR`) yang tampil pada halaman detail pesanan dan unggah tangkapan layar bukti bayar.
4. **Cetak Invoice & Lacak Pesanan**: Klik tombol **Cetak Invoice** untuk mencetak struk pesanan, atau buka menu **Lacak Pesanan** (`/lacak-pesanan`) dengan memasukkan kode pesanan.
5. **Tulis Ulasan**: Pada halaman detail produk (`/produk/{slug}`), berikan rating 1–5 bintang dan komentar. Rating rata-rata produk diperbarui otomatis.

### B. Penjual & Admin (`/dashboard`)
1. **Ringkasan Dashboard**: Melihat total pendapatan lunas, total pesanan, jumlah pembayaran yang perlu diverifikasi, grafik distribusi status pesanan, dan peringatan stok menipis ($\le 10$ pcs).
2. **CRUD Produk & Kategori**: Kelola kategori (`/dashboard/kategori`) dan produk beserta foto utama & galeri tambahan (`/dashboard/produk`). Validasi server otomatis memeriksa harga diskon tidak boleh melebihi harga normal.
3. **Verifikasi Pembayaran & Status Pesanan**: Buka `/dashboard/pesanan`, klik **Kelola** pada pesanan, periksa gambar bukti bayar, lalu klik **Setujui (Lunas)** atau perbarui status pengiriman (`Diproses` $\rightarrow$ `Dikirim` $\rightarrow$ `Selesai`).
4. **Laporan Penjualan & Ekspor**: Buka `/dashboard/laporan`, saring berdasarkan tanggal atau status, lalu klik **Ekspor CSV / Excel** untuk mengunduh rekap transaksi atau **Cetak Laporan** untuk versi cetak rapi.
5. **Khusus Admin**: Kelola peran & status aktif akun pengguna di `/dashboard/pengguna` serta moderasi ulasan pelanggan di `/dashboard/ulasan`.
