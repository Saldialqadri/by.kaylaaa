-- ============================================================================
-- SKEMA DATABASE MYSQL — by.kaylaaa E.Craft (E-Commerce Buket Hadiah)
-- Charset: utf8mb4 | Engine: InnoDB
-- ============================================================================

-- 1. Buat Database & Pilih Database
CREATE DATABASE IF NOT EXISTS `ecommerce_kaylaaa`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ecommerce_kaylaaa`;

-- 2. Tabel `roles` (Peran Pengguna)
CREATE TABLE `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_role` VARCHAR(50) NOT NULL,
  `slug` VARCHAR(50) NOT NULL,
  `deskripsi` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel `users` (Akun Autentikasi)
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `no_telepon` VARCHAR(30) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel `penjual` (Profil Toko / Merchant)
CREATE TABLE `penjual` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `nama_toko` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) NOT NULL,
  `deskripsi` TEXT NULL,
  `alamat_toko` TEXT NOT NULL,
  `kota` VARCHAR(100) NOT NULL DEFAULT 'Makassar',
  `no_whatsapp` VARCHAR(30) NOT NULL,
  `logo_toko` VARCHAR(255) NULL,
  `qris_image` VARCHAR(255) NULL,
  `nama_merchant_qris` VARCHAR(150) NULL,
  `nmid_qris` VARCHAR(80) NULL,
  `status_verifikasi` VARCHAR(30) NOT NULL DEFAULT 'terverifikasi',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penjual_user_id_unique` (`user_id`),
  UNIQUE KEY `penjual_slug_unique` (`slug`),
  CONSTRAINT `penjual_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel `pelanggan` (Profil Pembeli)
CREATE TABLE `pelanggan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `nama_lengkap` VARCHAR(120) NOT NULL,
  `no_telepon` VARCHAR(30) NULL,
  `alamat` TEXT NULL,
  `kota` VARCHAR(100) NULL,
  `kode_pos` VARCHAR(15) NULL,
  `tanggal_lahir` DATE NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pelanggan_user_id_unique` (`user_id`),
  CONSTRAINT `pelanggan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel `kategori_produk`
CREATE TABLE `kategori_produk` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `deskripsi` TEXT NULL,
  `ikon` VARCHAR(60) NOT NULL DEFAULT 'gift',
  `warna_badge` VARCHAR(30) NOT NULL DEFAULT '#EEF2EE',
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_produk_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabel `produk`
CREATE TABLE `produk` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `penjual_id` BIGINT UNSIGNED NOT NULL,
  `kategori_id` BIGINT UNSIGNED NOT NULL,
  `kode_produk` VARCHAR(40) NOT NULL,
  `nama_produk` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(200) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `spesifikasi` TEXT NULL,
  `harga` BIGINT UNSIGNED NOT NULL,
  `harga_diskon` BIGINT UNSIGNED NULL,
  `persen_diskon` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `stok` INT UNSIGNED NOT NULL DEFAULT 0,
  `berat_gram` INT UNSIGNED NOT NULL DEFAULT 500,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `rating_rata` DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  `jumlah_ulasan` INT UNSIGNED NOT NULL DEFAULT 0,
  `jumlah_terjual` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `produk_kode_produk_unique` (`kode_produk`),
  UNIQUE KEY `produk_slug_unique` (`slug`),
  KEY `produk_kategori_id_is_active_index` (`kategori_id`, `is_active`),
  KEY `produk_penjual_id_is_active_index` (`penjual_id`, `is_active`),
  KEY `produk_is_featured_index` (`is_featured`),
  CONSTRAINT `produk_penjual_id_foreign` FOREIGN KEY (`penjual_id`) REFERENCES `penjual` (`id`) ON DELETE CASCADE,
  CONSTRAINT `produk_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_produk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabel `foto_produk`
CREATE TABLE `foto_produk` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `produk_id` BIGINT UNSIGNED NOT NULL,
  `path_foto` VARCHAR(255) NOT NULL,
  `alt_text` VARCHAR(180) NULL,
  `is_utama` TINYINT(1) NOT NULL DEFAULT 0,
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `foto_produk_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabel `keranjang`
CREATE TABLE `keranjang` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pelanggan_id` BIGINT UNSIGNED NOT NULL,
  `catatan` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `keranjang_pelanggan_id_unique` (`pelanggan_id`),
  CONSTRAINT `keranjang_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Tabel `detail_keranjang`
CREATE TABLE `detail_keranjang` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `keranjang_id` BIGINT UNSIGNED NOT NULL,
  `produk_id` BIGINT UNSIGNED NOT NULL,
  `jumlah` INT UNSIGNED NOT NULL DEFAULT 1,
  `harga_satuan` BIGINT UNSIGNED NOT NULL,
  `catatan_item` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `detail_keranjang_keranjang_id_produk_id_unique` (`keranjang_id`, `produk_id`),
  CONSTRAINT `detail_keranjang_keranjang_id_foreign` FOREIGN KEY (`keranjang_id`) REFERENCES `keranjang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detail_keranjang_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Tabel `pesanan`
CREATE TABLE `pesanan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_pesanan` VARCHAR(40) NOT NULL,
  `pelanggan_id` BIGINT UNSIGNED NOT NULL,
  `penjual_id` BIGINT UNSIGNED NOT NULL,
  `nama_penerima` VARCHAR(120) NOT NULL,
  `telepon_penerima` VARCHAR(30) NOT NULL,
  `alamat_pengiriman` TEXT NOT NULL,
  `kota_pengiriman` VARCHAR(100) NOT NULL,
  `catatan_pembeli` TEXT NULL,
  `subtotal` BIGINT UNSIGNED NOT NULL,
  `ongkir` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `diskon` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `total_harga` BIGINT UNSIGNED NOT NULL,
  `status_pesanan` VARCHAR(30) NOT NULL DEFAULT 'menunggu_pembayaran',
  `tanggal_pesanan` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesanan_kode_pesanan_unique` (`kode_pesanan`),
  KEY `pesanan_pelanggan_id_status_pesanan_index` (`pelanggan_id`, `status_pesanan`),
  KEY `pesanan_penjual_id_status_pesanan_index` (`penjual_id`, `status_pesanan`),
  KEY `pesanan_tanggal_pesanan_index` (`tanggal_pesanan`),
  CONSTRAINT `pesanan_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pesanan_penjual_id_foreign` FOREIGN KEY (`penjual_id`) REFERENCES `penjual` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Tabel `detail_pesanan`
CREATE TABLE `detail_pesanan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pesanan_id` BIGINT UNSIGNED NOT NULL,
  `produk_id` BIGINT UNSIGNED NOT NULL,
  `nama_produk_snapshot` VARCHAR(180) NOT NULL,
  `jumlah` INT UNSIGNED NOT NULL,
  `harga_satuan` BIGINT UNSIGNED NOT NULL,
  `subtotal` BIGINT UNSIGNED NOT NULL,
  `catatan_item` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `detail_pesanan_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detail_pesanan_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Tabel `pembayaran`
CREATE TABLE `pembayaran` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pesanan_id` BIGINT UNSIGNED NOT NULL,
  `kode_pembayaran` VARCHAR(40) NOT NULL,
  `metode_pembayaran` VARCHAR(30) NOT NULL,
  `jumlah_bayar` BIGINT UNSIGNED NOT NULL,
  `status_pembayaran` VARCHAR(30) NOT NULL DEFAULT 'menunggu',
  `bukti_bayar` VARCHAR(255) NULL,
  `referensi_pembayaran` VARCHAR(100) NULL,
  `tanggal_bayar` TIMESTAMP NULL DEFAULT NULL,
  `verified_by` BIGINT UNSIGNED NULL,
  `verified_at` TIMESTAMP NULL DEFAULT NULL,
  `catatan_verifikasi` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembayaran_pesanan_id_unique` (`pesanan_id`),
  UNIQUE KEY `pembayaran_kode_pembayaran_unique` (`kode_pembayaran`),
  CONSTRAINT `pembayaran_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pembayaran_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Tabel `ulasan`
CREATE TABLE `ulasan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `produk_id` BIGINT UNSIGNED NOT NULL,
  `pelanggan_id` BIGINT UNSIGNED NOT NULL,
  `pesanan_id` BIGINT UNSIGNED NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `komentar` TEXT NOT NULL,
  `is_verified_purchase` TINYINT(1) NOT NULL DEFAULT 0,
  `is_approved` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `ulasan_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Tabel Pendukung: `wishlist`
CREATE TABLE `wishlist` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pelanggan_id` BIGINT UNSIGNED NOT NULL,
  `produk_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlist_pelanggan_id_produk_id_unique` (`pelanggan_id`, `produk_id`),
  CONSTRAINT `wishlist_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlist_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Tabel Pendukung: `newsletter_subscribers`
CREATE TABLE `newsletter_subscribers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(150) NOT NULL,
  `subscribed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Tabel Sistem Laravel (Sessions, Password Reset, Cache)
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` BIGINT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` BIGINT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. Seed Dasar `roles` (opsional jika tidak pakai php artisan db:seed)
INSERT INTO `roles` (`nama_role`, `slug`, `deskripsi`, `created_at`, `updated_at`) VALUES
('Admin', 'admin', 'Administrator sistem dengan akses penuh', NOW(), NOW()),
('Penjual', 'penjual', 'Pemilik toko pengelola produk, pesanan, dan laporan', NOW(), NOW()),
('Pelanggan', 'pelanggan', 'Pembeli yang dapat memesan buket dan memberi ulasan', NOW(), NOW());
