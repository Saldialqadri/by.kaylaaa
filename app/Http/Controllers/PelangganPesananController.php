<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitPembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Support\ImageHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PelangganPesananController extends Controller
{
    public function index(Request $request): View
    {
        $pelanggan = Auth::user()->pelanggan;

        $query = Pesanan::query()
            ->with(['detailPesanan.produk.fotoProduk', 'pembayaran'])
            ->where('pelanggan_id', $pelanggan->id)
            ->latest('tanggal_pesanan');

        if ($request->filled('status')) {
            $query->where('status_pesanan', (string) $request->input('status'));
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where('kode_pesanan', 'like', "%{$search}%");
        }

        $pesananList = $query->paginate(10)->withQueryString();

        $summary = [
            'total' => Pesanan::query()->where('pelanggan_id', $pelanggan->id)->count(),
            'menunggu' => Pesanan::query()->where('pelanggan_id', $pelanggan->id)->where('status_pesanan', Pesanan::STATUS_MENUNGGU_PEMBAYARAN)->count(),
            'diproses' => Pesanan::query()->where('pelanggan_id', $pelanggan->id)->whereIn('status_pesanan', [Pesanan::STATUS_DIPROSES, Pesanan::STATUS_DIKIRIM])->count(),
            'selesai' => Pesanan::query()->where('pelanggan_id', $pelanggan->id)->where('status_pesanan', Pesanan::STATUS_SELESAI)->count(),
        ];

        return view('storefront.pesanan-index', compact('pesananList', 'summary'));
    }

    public function show(Pesanan $pesanan): View
    {
        $this->authorizeOwner($pesanan);
        $pesanan->load(['detailPesanan.produk.fotoProduk', 'pembayaran', 'penjual', 'pelanggan']);

        return view('storefront.pesanan-detail', compact('pesanan'));
    }

    public function submitPembayaran(SubmitPembayaranRequest $request, Pesanan $pesanan): RedirectResponse
    {
        $this->authorizeOwner($pesanan);
        $pesanan->loadMissing('pembayaran');

        if ($pesanan->status_pesanan === Pesanan::STATUS_DIBATALKAN) {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat dibayar.');
        }

        if ($pesanan->pembayaran->status_pembayaran === Pembayaran::STATUS_LUNAS) {
            return back()->with('error', 'Pembayaran untuk pesanan ini sudah lunas.');
        }

        $dataUri = ImageHelper::toDataUri($request->file('bukti_bayar'));

        $pesanan->pembayaran->update([
            'bukti_bayar' => $dataUri,
            'referensi_pembayaran' => $request->validated('referensi_pembayaran'),
            'status_pembayaran' => Pembayaran::STATUS_MENUNGGU_VERIFIKASI,
            'tanggal_bayar' => now(),
            'catatan_verifikasi' => null,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil dikirim.');
    }

    public function cancel(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $this->authorizeOwner($pesanan);
        $pesanan->loadMissing('pembayaran');

        if ($pesanan->pembayaran?->metode_pembayaran !== Pembayaran::METODE_COD) {
            return back()->with('error', 'Pembatalan pesanan hanya berlaku untuk metode pembayaran COD.');
        }

        if (! in_array($pesanan->status_pesanan, [Pesanan::STATUS_MENUNGGU_PEMBAYARAN, Pesanan::STATUS_DIPROSES], true)) {
            return back()->with('error', 'Pesanan COD hanya dapat dibatalkan sebelum dikirim.');
        }

        $validated = $request->validate([
            'alasan_pembatalan' => ['nullable', 'string', 'max:500'],
        ]);
        $alasan = trim((string) ($validated['alasan_pembatalan'] ?? ''));

        DB::transaction(function () use ($pesanan, $alasan): void {
            $pesanan->load('detailPesanan.produk');
            foreach ($pesanan->detailPesanan as $detail) {
                if ($detail->produk !== null) {
                    $detail->produk->increment('stok', $detail->jumlah);
                    if ($detail->produk->jumlah_terjual >= $detail->jumlah) {
                        $detail->produk->decrement('jumlah_terjual', $detail->jumlah);
                    }
                }
            }

            $pesanan->update([
                'status_pesanan' => Pesanan::STATUS_DIBATALKAN,
            ]);

            if ($pesanan->pembayaran !== null) {
                $pesanan->pembayaran->update([
                    'status_pembayaran' => Pembayaran::STATUS_DITOLAK,
                    'catatan_verifikasi' => '[Dibatalkan oleh Pelanggan] Alasan: ' . ($alasan !== '' ? $alasan : 'Tidak ada keterangan'),
                ]);
            }
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function invoice(Pesanan $pesanan): View
    {
        $this->authorizeOwner($pesanan);
        $pesanan->load(['detailPesanan.produk', 'pembayaran', 'penjual', 'pelanggan']);

        return view('shared.invoice', compact('pesanan'));
    }

    private function authorizeOwner(Pesanan $pesanan): void
    {
        $pelanggan = Auth::user()->pelanggan;
        if ($pelanggan === null || $pesanan->pelanggan_id !== $pelanggan->id) {
            abort(403, 'Anda tidak berhak mengakses pesanan ini.');
        }
    }
}
