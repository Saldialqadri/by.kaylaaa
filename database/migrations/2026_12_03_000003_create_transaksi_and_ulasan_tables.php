<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('keranjang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->unique()->constrained('pelanggan')->cascadeOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_keranjang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keranjang_id')->constrained('keranjang')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->unsignedInteger('jumlah')->default(1);
            $table->unsignedBigInteger('harga_satuan');
            $table->string('catatan_item', 255)->nullable();
            $table->timestamps();

            $table->unique(['keranjang_id', 'produk_id']);
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 40)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $table->foreignId('penjual_id')->constrained('penjual')->restrictOnDelete();
            $table->string('nama_penerima', 120);
            $table->string('telepon_penerima', 30);
            $table->text('alamat_pengiriman');
            $table->string('kota_pengiriman', 100);
            $table->text('catatan_pembeli')->nullable();
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('ongkir')->default(0);
            $table->unsignedBigInteger('diskon')->default(0);
            $table->unsignedBigInteger('total_harga');
            $table->string('status_pesanan', 30)->default('menunggu_pembayaran');
            $table->timestamp('tanggal_pesanan')->useCurrent();
            $table->timestamps();

            $table->index(['pelanggan_id', 'status_pesanan']);
            $table->index(['penjual_id', 'status_pesanan']);
            $table->index('tanggal_pesanan');
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->restrictOnDelete();
            $table->string('nama_produk_snapshot', 180);
            $table->unsignedInteger('jumlah');
            $table->unsignedBigInteger('harga_satuan');
            $table->unsignedBigInteger('subtotal');
            $table->string('catatan_item', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan')->cascadeOnDelete();
            $table->string('kode_pembayaran', 40)->unique();
            $table->string('metode_pembayaran', 30);
            $table->unsignedBigInteger('jumlah_bayar');
            $table->string('status_pembayaran', 30)->default('menunggu');
            $table->string('bukti_bayar', 255)->nullable();
            $table->string('referensi_pembayaran', 100)->nullable();
            $table->timestamp('tanggal_bayar')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
        });

        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $table->foreignId('pesanan_id')->nullable()->constrained('pesanan')->nullOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('komentar');
            $table->boolean('is_verified_purchase')->default(false);
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });

        Schema::create('wishlist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['pelanggan_id', 'produk_id']);
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email', 150)->unique();
            $table->timestamp('subscribed_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('wishlist');
        Schema::dropIfExists('ulasan');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('detail_keranjang');
        Schema::dropIfExists('keranjang');
    }
};
