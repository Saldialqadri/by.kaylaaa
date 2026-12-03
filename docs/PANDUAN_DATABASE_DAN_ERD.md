# Panduan Basis Data & Diagram ERD — by.kaylaaa E.Craft

Dokumen ini menjelaskan rancangan basis data relasional untuk aplikasi e-commerce **by.kaylaaa E.Craft** yang dibangun menggunakan **Laravel 13 Eloquent ORM & Migrations**. Seluruh 13 tabel wajib telah diimplementasikan lengkap dengan relasi *Foreign Key*, *Index*, dan *Constraint* integritas referensial, ditambah 2 tabel pendukung (*wishlist* dan *newsletter_subscribers*) agar fitur antarmuka berjalan penuh.

---

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    ROLES ||--o{ USERS : "memiliki"
    USERS ||--o| PENJUAL : "profil penjual"
    USERS ||--o| PELANGGAN : "profil pelanggan"
    USERS ||--o{ PEMBAYARAN : "memverifikasi"

    PENJUAL ||--o{ PRODUK : "menjual"
    PENJUAL ||--o{ PESANAN : "menerima"

    KATEGORI_PRODUK ||--o{ PRODUK : "mengelompokkan"
    PRODUK ||--o{ FOTO_PRODUK : "memiliki"
    PRODUK ||--o{ DETAIL_KERANJANG : "masuk ke"
    PRODUK ||--o{ DETAIL_PESANAN : "dipesan di"
    PRODUK ||--o{ ULASAN : "mendapat"
    PRODUK ||--o{ WISHLIST : "disimpan di"

    PELANGGAN ||--o| KERANJANG : "memiliki"
    PELANGGAN ||--o{ PESANAN : "membuat"
    PELANGGAN ||--o{ ULASAN : "menulis"
    PELANGGAN ||--o{ WISHLIST : "menyimpan"

    KERANJANG ||--o{ DETAIL_KERANJANG : "berisi"

    PESANAN ||--o{ DETAIL_PESANAN : "memiliki"
    PESANAN ||--|| PEMBAYARAN : "dibayar dengan"
    PESANAN ||--o{ ULASAN : "terkait"

    ROLES {
        bigint id PK
        string nama_role
        string slug UK
        string deskripsi
    }

    USERS {
        bigint id PK
        bigint role_id FK
        string name
        string email UK
        string password
        string no_telepon
        boolean is_active
    }

    PENJUAL {
        bigint id PK
        bigint user_id FK
        string nama_toko
        string slug UK
        text alamat_toko
        string kota
        string no_whatsapp
        string qris_image
        string nama_merchant_qris
        string nmid_qris
    }

    PELANGGAN {
        bigint id PK
        bigint user_id FK
        string nama_lengkap
        string no_telepon
        text alamat
        string kota
        string kode_pos
    }

    KATEGORI_PRODUK {
        bigint id PK
        string nama_kategori
        string slug UK
        string ikon
        string warna_badge
        int urutan
        boolean is_active
    }

    PRODUK {
        bigint id PK
        bigint penjual_id FK
        bigint kategori_id FK
        string kode_produk UK
        string nama_produk
        string slug UK
        bigint harga
        bigint harga_diskon
        tinyint persen_diskon
        int stok
        decimal rating_rata
        int jumlah_terjual
    }

    FOTO_PRODUK {
        bigint id PK
        bigint produk_id FK
        string path_foto
        boolean is_utama
        int urutan
    }

    KERANJANG {
        bigint id PK
        bigint pelanggan_id FK
        text catatan
    }

    DETAIL_KERANJANG {
        bigint id PK
        bigint keranjang_id FK
        bigint produk_id FK
        int jumlah
        bigint harga_satuan
        string catatan_item
    }

    PESANAN {
        bigint id PK
        string kode_pesanan UK
        bigint pelanggan_id FK
        bigint penjual_id FK
        bigint subtotal
        bigint ongkir
        bigint total_harga
        string status_pesanan
        timestamp tanggal_pesanan
    }

    DETAIL_PESANAN {
        bigint id PK
        bigint pesanan_id FK
        bigint produk_id FK
        string nama_produk_snapshot
        int jumlah
        bigint harga_satuan
        bigint subtotal
    }

    PEMBAYARAN {
        bigint id PK
        bigint pesanan_id FK
        string kode_pembayaran UK
        string metode_pembayaran
        bigint jumlah_bayar
        string status_pembayaran
        string bukti_bayar
        bigint verified_by FK
    }

    ULASAN {
        bigint id PK
        bigint produk_id FK
        bigint pelanggan_id FK
        bigint pesanan_id FK
        tinyint rating
        text komentar
        boolean is_verified_purchase
        boolean is_approved
    }
```

---

## 2. Kamus Data Seluruh Tabel

### A. Tabel Wajib (13 Tabel)

1. **`roles`**
   - Menyimpan daftar peran akses: `admin` (Admin), `penjual` (Penjual), dan `pelanggan` (Pelanggan).
   - Kolom kunci: `id` (PK), `slug` (UNIQUE), `nama_role`, `deskripsi`.
2. **`users`**
   - Akun autentikasi utama sistem. Terhubung ke `roles` via `role_id` (`restrictOnDelete`).
   - Kolom kunci: `id` (PK), `role_id` (FK -> `roles.id`), `name`, `email` (UNIQUE), `password`, `no_telepon`, `is_active`.
3. **`penjual`**
   - Profil toko penjual (`by.kaylaaa E.Craft`), alamat toko, logo, dan informasi **QRIS Gopay Merchant** (`qris_image`, `nama_merchant_qris`, `nmid_qris`).
   - Relasi `1:1` dengan `users` via `user_id` (UNIQUE, `cascadeOnDelete`).
4. **`pelanggan`**
   - Profil pembeli termasuk nama lengkap, telepon, alamat pengiriman default, kota, dan kode pos.
   - Relasi `1:1` dengan `users` via `user_id` (UNIQUE, `cascadeOnDelete`).
5. **`kategori_produk`**
   - Kategori buket (Buket Uang, Buket Cokelat, Buket Wisuda, Buket Pernikahan, Buket Ulang Tahun, Buket Bunga, Buket Snack, Hampers & Keranjang).
   - Menyimpan `ikon`, `warna_badge`, dan `urutan` untuk tampilan strip kategori di beranda.
6. **`produk`**
   - Master katalog buket. Menyimpan `kode_produk` (UNIQUE), `slug` (UNIQUE), `harga`, `harga_diskon`, `persen_diskon`, `stok`, `berat_gram`, `rating_rata`, dan `jumlah_terjual`.
   - Relasi: `penjual_id` (FK -> `penjual.id`), `kategori_id` (FK -> `kategori_produk.id`).
7. **`foto_produk`**
   - Galeri multi-foto untuk setiap produk (`is_utama` menandai thumbnail utama, `urutan` mengatur urutan galeri).
   - Relasi: `produk_id` (FK -> `produk.id`, `cascadeOnDelete`).
8. **`keranjang`**
   - Keranjang aktif milik setiap pelanggan (`pelanggan_id` UNIQUE FK -> `pelanggan.id`).
9. **`detail_keranjang`**
   - Item produk di dalam keranjang beserta `jumlah`, `harga_satuan`, dan `catatan_item` (request kartu ucapan/warna wrap).
   - Unique composite key `(keranjang_id, produk_id)` mencegah duplikasi baris produk yang sama.
10. **`pesanan`**
    - Header transaksi checkout dengan nomor unik `kode_pesanan` (`ORD-YYYYMMDD-XXXXX`), alamat penerima, `subtotal`, `ongkir`, `diskon`, `total_harga`, dan `status_pesanan` (`menunggu_pembayaran`, `diproses`, `dikirim`, `selesai`, `dibatalkan`).
11. **`detail_pesanan`**
    - Snapshot item saat checkout (`nama_produk_snapshot`, `harga_satuan`, `jumlah`, `subtotal`) sehingga perubahan harga produk di masa depan tidak mengubah histori transaksi.
12. **`pembayaran`**
    - Data pembayaran `1:1` dengan `pesanan`: `kode_pembayaran`, `metode_pembayaran` (`qris`, `transfer_bank`, `cod`), `status_pembayaran` (`menunggu`, `menunggu_verifikasi`, `lunas`, `ditolak`), path `bukti_bayar`, `referensi_pembayaran`, serta audit verifikator (`verified_by` -> `users.id`, `verified_at`, `catatan_verifikasi`).
13. **`ulasan`**
    - Rating (1–5) dan komentar pelanggan terhadap produk. Otomatis menandai `is_verified_purchase = true` jika pelanggan pernah memesan produk tersebut, dan memperbarui kolom agregat `produk.rating_rata` serta `produk.jumlah_ulasan`.

### B. Tabel Pendukung Tambahan (2 Tabel)

14. **`wishlist`**
    - Menyimpan daftar produk favorit pelanggan (ikon hati pada kartu produk dan header). Unique composite `(pelanggan_id, produk_id)`.
15. **`newsletter_subscribers`**
    - Menyimpan email pelanggan yang berlangganan info promo dari banner *Tetap Terhubung* di halaman utama.

---

## 3. Panduan Migrasi & Penggunaan MySQL (Laragon) / SQLite

### Opsi A: Menggunakan MySQL (Rekomendasi Laragon)
1. Nyalakan service **MySQL** di Laragon.
2. Buat database baru bernama `ecommerce_kaylaaa` (melalui HeidiSQL / phpMyAdmin / terminal MySQL).
3. Sesuaikan file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecommerce_kaylaaa
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Jalankan migrasi dan seeder:
   ```powershell
   php artisan migrate:fresh --seed
   ```

### Opsi B: Menggunakan SQLite
1. Pastikan ekstensi `extension=pdo_sqlite` dan `extension=sqlite3` aktif di `php.ini` (atau jalankan CLI dengan flag `-d extension=pdo_sqlite -d extension=sqlite3`).
2. Pastikan `.env` menggunakan `DB_CONNECTION=sqlite`.
3. Jalankan:
   ```powershell
   php -d extension=pdo_sqlite -d extension=sqlite3 artisan migrate:fresh --seed
   ```
