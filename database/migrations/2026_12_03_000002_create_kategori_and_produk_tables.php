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
        Schema::create('kategori_produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100);
            $table->string('slug', 120)->unique();
            $table->text('deskripsi')->nullable();
            $table->string('ikon', 60)->default('gift');
            $table->string('warna_badge', 30)->default('#EEF2EE');
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penjual_id')->constrained('penjual')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori_produk')->restrictOnDelete();
            $table->string('kode_produk', 40)->unique();
            $table->string('nama_produk', 180);
            $table->string('slug', 200)->unique();
            $table->text('deskripsi');
            $table->text('spesifikasi')->nullable();
            $table->unsignedBigInteger('harga');
            $table->unsignedBigInteger('harga_diskon')->nullable();
            $table->unsignedTinyInteger('persen_diskon')->default(0);
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('berat_gram')->default(500);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->decimal('rating_rata', 3, 2)->default(0.00);
            $table->unsignedInteger('jumlah_ulasan')->default(0);
            $table->unsignedInteger('jumlah_terjual')->default(0);
            $table->timestamps();

            $table->index(['kategori_id', 'is_active']);
            $table->index(['penjual_id', 'is_active']);
            $table->index('is_featured');
        });

        Schema::create('foto_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->string('path_foto', 255);
            $table->string('alt_text', 180)->nullable();
            $table->boolean('is_utama')->default(false);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto_produk');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('kategori_produk');
    }
};
