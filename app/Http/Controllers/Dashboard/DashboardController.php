<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user()->loadMissing(['role', 'penjual']);
        $penjualId = $user->isPenjual() ? $user->penjual?->id : null;

        $pesananBase = Pesanan::query()->when($penjualId !== null, fn ($q) => $q->where('penjual_id', $penjualId));
        $produkBase = Produk::query()->when($penjualId !== null, fn ($q) => $q->where('penjual_id', $penjualId));

        $totalPendapatan = (int) Pembayaran::query()
            ->where('status_pembayaran', Pembayaran::STATUS_LUNAS)
            ->when($penjualId !== null, function ($q) use ($penjualId): void {
                $q->whereHas('pesanan', fn ($p) => $p->where('penjual_id', $penjualId));
            })
            ->sum('jumlah_bayar');

        $totalPesanan = (clone $pesananBase)->count();
        $pesananPerluVerifikasi = Pembayaran::query()
            ->where('status_pembayaran', Pembayaran::STATUS_MENUNGGU_VERIFIKASI)
            ->when($penjualId !== null, function ($q) use ($penjualId): void {
                $q->whereHas('pesanan', fn ($p) => $p->where('penjual_id', $penjualId));
            })
            ->count();

        $totalProdukAktif = (clone $produkBase)->where('is_active', true)->count();
        $totalPelanggan = Pelanggan::query()->count();
        $rataRating = round((float) (Ulasan::query()->where('is_approved', true)->avg('rating') ?: 4.9), 2);

        $pesananTerbaru = (clone $pesananBase)
            ->with(['pelanggan', 'pembayaran'])
            ->latest('tanggal_pesanan')
            ->take(6)
            ->get();

        $stokMenipis = (clone $produkBase)
            ->with('kategori')
            ->where('stok', '<=', 10)
            ->orderBy('stok')
            ->take(5)
            ->get();

        $statusBreakdown = (clone $pesananBase)
            ->select('status_pesanan', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status_pesanan')
            ->pluck('jumlah', 'status_pesanan')
            ->all();

        $kategoriStats = KategoriProduk::query()
            ->withCount(['produk' => fn ($q) => $q->when($penjualId !== null, fn ($s) => $s->where('penjual_id', $penjualId))])
            ->orderByDesc('produk_count')
            ->take(6)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'totalPendapatan',
            'totalPesanan',
            'pesananPerluVerifikasi',
            'totalProdukAktif',
            'totalPelanggan',
            'rataRating',
            'pesananTerbaru',
            'stokMenipis',
            'statusBreakdown',
            'kategoriStats'
        ));
    }
}
