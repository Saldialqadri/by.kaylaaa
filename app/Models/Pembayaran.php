<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    public const METODE_QRIS = 'qris';

    public const METODE_TRANSFER = 'transfer_bank';

    public const METODE_COD = 'cod';

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';

    public const STATUS_LUNAS = 'lunas';

    public const STATUS_DITOLAK = 'ditolak';

    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id',
        'kode_pembayaran',
        'metode_pembayaran',
        'jumlah_bayar',
        'status_pembayaran',
        'bukti_bayar',
        'referensi_pembayaran',
        'tanggal_bayar',
        'verified_by',
        'verified_at',
        'catatan_verifikasi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'integer',
            'tanggal_bayar' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function metodeLabels(): array
    {
        return [
            self::METODE_QRIS => 'QRIS (Gopay / All Bank)',
            self::METODE_TRANSFER => 'Transfer Bank BCA / BRI / Mandiri',
            self::METODE_COD => 'COD (Bayar di Tempat - Makassar)',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statusLabels(): array
    {
        return [
            self::STATUS_MENUNGGU => 'Menunggu Pembayaran',
            self::STATUS_MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::STATUS_LUNAS => 'Lunas',
            self::STATUS_DITOLAK => 'Ditolak',
        ];
    }

    public function labelMetode(): string
    {
        return self::metodeLabels()[$this->metode_pembayaran] ?? strtoupper($this->metode_pembayaran);
    }

    public function labelStatus(): string
    {
        if ($this->metode_pembayaran === self::METODE_COD && $this->status_pembayaran !== self::STATUS_LUNAS) {
            return 'Bayar di Tempat (COD)';
        }

        return self::statusLabels()[$this->status_pembayaran] ?? ucfirst($this->status_pembayaran);
    }

    /**
     * @return BelongsTo<Pesanan, $this>
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
