<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->filteredQuery($request);

        $allFiltered = (clone $query)->with(['pelanggan', 'pembayaran', 'detailPesanan'])->get();

        $totalOmzetLunas = $allFiltered
            ->filter(fn (Pesanan $p): bool => $p->pembayaran?->status_pembayaran === Pembayaran::STATUS_LUNAS)
            ->sum('total_harga');

        $totalTransaksi = $allFiltered->count();
        $transaksiLunas = $allFiltered
            ->filter(fn (Pesanan $p): bool => $p->pembayaran?->status_pembayaran === Pembayaran::STATUS_LUNAS)
            ->count();
        $totalItemTerjual = $allFiltered
            ->where('status_pesanan', '!=', Pesanan::STATUS_DIBATALKAN)
            ->sum(fn (Pesanan $p): int => (int) $p->detailPesanan->sum('jumlah'));
        $rataNilaiOrder = $transaksiLunas > 0 ? (int) round($totalOmzetLunas / $transaksiLunas) : 0;

        $pesananIds = $allFiltered->pluck('id')->all();
        $topProduk = DetailPesanan::query()
            ->select(
                'produk_id',
                'nama_produk_snapshot',
                DB::raw('SUM(jumlah) as total_qty'),
                DB::raw('SUM(subtotal) as total_omzet')
            )
            ->whereIn('pesanan_id', $pesananIds === [] ? [0] : $pesananIds)
            ->groupBy('produk_id', 'nama_produk_snapshot')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $metodeRekap = $allFiltered
            ->groupBy(fn (Pesanan $p): string => $p->pembayaran?->metode_pembayaran ?? 'lainnya')
            ->map(function ($group): array {
                return [
                    'jumlah' => $group->count(),
                    'total' => $group->sum('total_harga'),
                ];
            });

        $transaksiList = $query->with(['pelanggan', 'pembayaran', 'detailPesanan'])
            ->latest('tanggal_pesanan')
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.laporan.index', compact(
            'transaksiList',
            'totalOmzetLunas',
            'totalTransaksi',
            'transaksiLunas',
            'totalItemTerjual',
            'rataNilaiOrder',
            'topProduk',
            'metodeRekap'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rows = $this->filteredQuery($request)
            ->with(['pelanggan', 'pembayaran', 'detailPesanan'])
            ->latest('tanggal_pesanan')
            ->get();

        $filename = 'laporan-penjualan-' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Excel opens Indonesian characters cleanly
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Kode Pesanan',
                'Tanggal',
                'Pelanggan',
                'Penerima',
                'Kota',
                'Jumlah Item',
                'Subtotal (Rp)',
                'Ongkir (Rp)',
                'Total Harga (Rp)',
                'Status Pesanan',
                'Metode Pembayaran',
                'Status Pembayaran',
            ], ';');

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->kode_pesanan,
                    $row->tanggal_pesanan?->format('Y-m-d H:i') ?? '',
                    $row->pelanggan?->nama_lengkap ?? '-',
                    $row->nama_penerima,
                    $row->kota_pengiriman,
                    $row->detailPesanan->sum('jumlah'),
                    $row->subtotal,
                    $row->ongkir,
                    $row->total_harga,
                    $row->labelStatus(),
                    $row->pembayaran?->labelMetode() ?? '-',
                    $row->pembayaran?->labelStatus() ?? '-',
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return Builder<Pesanan>
     */
    private function filteredQuery(Request $request): Builder
    {
        $user = Auth::user()->loadMissing(['role', 'penjual']);
        $penjualId = $user->isPenjual() ? $user->penjual?->id : null;

        $query = Pesanan::query()->when($penjualId !== null, fn ($q) => $q->where('penjual_id', $penjualId));

        if ($request->filled('bulan')) {
            $bulan = (string) $request->input('bulan');
            if (preg_match('/^\d{4}-\d{2}$/', $bulan) === 1) {
                [$tahun, $bln] = explode('-', $bulan);
                $query->whereYear('tanggal_pesanan', (int) $tahun)
                    ->whereMonth('tanggal_pesanan', (int) $bln);
            }
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pesanan', '>=', (string) $request->input('dari'));
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pesanan', '<=', (string) $request->input('sampai'));
        }

        if ($request->filled('status_pesanan')) {
            $query->where('status_pesanan', (string) $request->input('status_pesanan'));
        }

        if ($request->filled('status_pembayaran')) {
            $statusBayar = (string) $request->input('status_pembayaran');
            $query->whereHas('pembayaran', fn ($q) => $q->where('status_pembayaran', $statusBayar));
        }

        return $query;
    }
}
