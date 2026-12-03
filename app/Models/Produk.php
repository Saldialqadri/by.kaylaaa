<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'penjual_id',
        'kategori_id',
        'kode_produk',
        'nama_produk',
        'slug',
        'deskripsi',
        'spesifikasi',
        'harga',
        'harga_diskon',
        'persen_diskon',
        'stok',
        'berat_gram',
        'is_featured',
        'is_active',
        'rating_rata',
        'jumlah_ulasan',
        'jumlah_terjual',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'harga_diskon' => 'integer',
            'persen_diskon' => 'integer',
            'stok' => 'integer',
            'berat_gram' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'rating_rata' => 'float',
            'jumlah_ulasan' => 'integer',
            'jumlah_terjual' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Penjual, $this>
     */
    public function penjual(): BelongsTo
    {
        return $this->belongsTo(Penjual::class, 'penjual_id');
    }

    /**
     * @return BelongsTo<KategoriProduk, $this>
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id');
    }

    /**
     * @return HasMany<FotoProduk, $this>
     */
    public function fotoProduk(): HasMany
    {
        return $this->hasMany(FotoProduk::class, 'produk_id')->orderByDesc('is_utama')->orderBy('urutan');
    }

    /**
     * @return HasMany<Ulasan, $this>
     */
    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'produk_id')->latest();
    }

    /**
     * @return HasMany<DetailKeranjang, $this>
     */
    public function detailKeranjang(): HasMany
    {
        return $this->hasMany(DetailKeranjang::class, 'produk_id');
    }

    /**
     * @return HasMany<DetailPesanan, $this>
     */
    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'produk_id');
    }

    /**
     * @return HasMany<Wishlist, $this>
     */
    public function wishlist(): HasMany
    {
        return $this->hasMany(Wishlist::class, 'produk_id');
    }

    public function hargaEfektif(): int
    {
        if ($this->harga_diskon !== null && $this->harga_diskon > 0 && $this->harga_diskon < $this->harga) {
            return $this->harga_diskon;
        }

        return $this->harga;
    }

    public function fotoUtamaUrl(): string
    {
        $utama = $this->fotoProduk->firstWhere('is_utama', true) ?? $this->fotoProduk->first();

        if ($utama !== null) {
            return asset($utama->path_foto);
        }

        return asset('images/banners/katalog-buket.png');
    }

    public function recalculateRating(): void
    {
        $approved = $this->ulasan()->where('is_approved', true);
        $count = (clone $approved)->count();
        $avg = $count > 0 ? round((float) (clone $approved)->avg('rating'), 2) : 0.00;

        $this->forceFill([
            'rating_rata' => $avg,
            'jumlah_ulasan' => $count,
        ])->save();
    }
}
