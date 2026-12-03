<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailKeranjang extends Model
{
    use HasFactory;

    protected $table = 'detail_keranjang';

    protected $fillable = [
        'keranjang_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'catatan_item',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Keranjang, $this>
     */
    public function keranjang(): BelongsTo
    {
        return $this->belongsTo(Keranjang::class, 'keranjang_id');
    }

    /**
     * @return BelongsTo<Produk, $this>
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function subtotal(): int
    {
        return $this->jumlah * $this->harga_satuan;
    }
}
