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
        Schema::create('penjual', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nama_toko', 120);
            $table->string('slug', 140)->unique();
            $table->text('deskripsi')->nullable();
            $table->text('alamat_toko');
            $table->string('kota', 100)->default('Makassar');
            $table->string('no_whatsapp', 30);
            $table->string('logo_toko', 255)->nullable();
            $table->string('qris_image', 255)->nullable();
            $table->string('nama_merchant_qris', 150)->nullable();
            $table->string('nmid_qris', 80)->nullable();
            $table->string('status_verifikasi', 30)->default('terverifikasi');
            $table->timestamps();
        });

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nama_lengkap', 120);
            $table->string('no_telepon', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('kode_pos', 15)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('penjual');
    }
};
