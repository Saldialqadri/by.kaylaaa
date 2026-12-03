<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penjual extends Model
{
    use HasFactory;

    protected $table = 'penjual';

    protected $fillable = [
        'user_id',
        'nama_toko',
        'slug',
        'deskripsi',
        'alamat_toko',
        'kota',
        'no_whatsapp',
        'logo_toko',
        'qris_image',
        'nama_merchant_qris',
        'nmid_qris',
        'status_verifikasi',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany<Produk, $this>
     */
    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'penjual_id');
    }

    /**
     * @return HasMany<Pesanan, $this>
     */
    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'penjual_id');
    }
}
