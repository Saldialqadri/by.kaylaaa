<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUlasanRequest;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function store(StoreUlasanRequest $request, Produk $produk): RedirectResponse
    {
        $pelanggan = Auth::user()->pelanggan;
        $validated = $request->validated();

        $matchingOrder = Pesanan::query()
            ->where('pelanggan_id', $pelanggan->id)
            ->whereIn('status_pesanan', [Pesanan::STATUS_SELESAI, Pesanan::STATUS_DIPROSES, Pesanan::STATUS_DIKIRIM])
            ->whereHas('detailPesanan', function ($q) use ($produk): void {
                $q->where('produk_id', $produk->id);
            })
            ->latest('tanggal_pesanan')
            ->first();

        Ulasan::query()->updateOrCreate(
            [
                'produk_id' => $produk->id,
                'pelanggan_id' => $pelanggan->id,
            ],
            [
                'pesanan_id' => $matchingOrder?->id,
                'rating' => (int) $validated['rating'],
                'komentar' => $validated['komentar'],
                'is_verified_purchase' => $matchingOrder !== null,
                'is_approved' => true,
            ]
        );

        $produk->recalculateRating();

        return back()->with('success', 'Terima kasih! Ulasan Anda untuk "' . $produk->nama_produk . '" telah disimpan.');
    }
}
