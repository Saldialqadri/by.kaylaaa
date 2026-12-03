<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Keranjang extends Model
{
    use HasFactory;

    protected $table = 'keranjang';

    protected $fillable = [
        'pelanggan_id',
        'catatan',
    ];

    /**
     * @return BelongsTo<Pelanggan, $this>
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    /**
     * @return HasMany<DetailKeranjang, $this>
     */
    public function detailKeranjang(): HasMany
    {
        return $this->hasMany(DetailKeranjang::class, 'keranjang_id');
    }

    public function totalItem(): int
    {
        return (int) $this->detailKeranjang->sum('jumlah');
    }

    public function subtotal(): int
    {
        return (int) $this->detailKeranjang->sum(function (DetailKeranjang $item): int {
            return $item->jumlah * $item->harga_satuan;
        });
    }
}
