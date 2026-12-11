<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesananManageController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user()->loadMissing(['role', 'penjual']);
        $penjualId = $user->isPenjual() ? $user->penjual?->id : null;

        $query = Pesanan::query()
            ->with(['pelanggan', 'pembayaran', 'detailPesanan'])
            ->when($penjualId !== null, fn ($q) => $q->where('penjual_id', $penjualId))
            ->latest('tanggal_pesanan');

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($search): void {
                $sub->where('kode_pesanan', 'like', "%{$search}%")
                    ->orWhere('nama_penerima', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status_pesanan')) {
            $query->where('status_pesanan', (string) $request->input('status_pesanan'));
        }

        if ($request->filled('status_pembayaran')) {
            $statusBayar = (string) $request->input('status_pembayaran');
            $query->whereHas('pembayaran', fn ($q) => $q->where('status_pembayaran', $statusBayar));
        }

        $pesananList = $query->paginate(12)->withQueryString();

        return view('dashboard.pesanan.index', compact('pesananList'));
    }

    public function show(Pesanan $pesanan): View
    {
        $this->authorizePesananAccess($pesanan);
        $pesanan->load(['pelanggan.user', 'penjual', 'detailPesanan.produk.fotoProduk', 'pembayaran.verifier']);

        return view('dashboard.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $this->authorizePesananAccess($pesanan);

        $validated = $request->validate([
            'status_pesanan' => ['required', Rule::in(array_keys(Pesanan::statusLabels()))],
            'alasan_pembatalan' => ['nullable', 'string', 'max:500'],
        ], [
            'status_pesanan.required' => 'Status pesanan wajib dipilih.',
            'status_pesanan.in' => 'Status pesanan tidak valid.',
        ]);

        $newStatus = $validated['status_pesanan'];
        $oldStatus = $pesanan->status_pesanan;
        $alasan = trim((string) ($validated['alasan_pembatalan'] ?? ''));

        if ($newStatus === Pesanan::STATUS_DIBATALKAN) {
            $pesanan->loadMissing('pembayaran');
            if ($pesanan->pembayaran?->metode_pembayaran !== Pembayaran::METODE_COD) {
                return back()->with('error', 'Pembatalan pesanan hanya berlaku untuk metode pembayaran COD.');
            }
        }

        DB::transaction(function () use ($pesanan, $newStatus, $oldStatus, $alasan): void {
            if ($newStatus === Pesanan::STATUS_DIBATALKAN && $oldStatus !== Pesanan::STATUS_DIBATALKAN) {
                $pesanan->load('detailPesanan.produk');
                foreach ($pesanan->detailPesanan as $detail) {
                    if ($detail->produk !== null) {
                        $detail->produk->increment('stok', $detail->jumlah);
                        if ($detail->produk->jumlah_terjual >= $detail->jumlah) {
                            $detail->produk->decrement('jumlah_terjual', $detail->jumlah);
                        }
                    }
                }
            }

            $pesanan->update(['status_pesanan' => $newStatus]);

            if ($newStatus === Pesanan::STATUS_DIBATALKAN) {
                $pesanan->loadMissing('pembayaran');
                if ($pesanan->pembayaran !== null) {
                    $actor = Auth::user()->isAdmin() ? 'Admin' : 'Penjual';
                    $pesanan->pembayaran->update([
                        'status_pembayaran' => Pembayaran::STATUS_DITOLAK,
                        'catatan_verifikasi' => '[Dibatalkan oleh ' . $actor . '] Alasan: ' . ($alasan !== '' ? $alasan : 'Tidak ada keterangan'),
                    ]);
                }
            }

            if ($newStatus === Pesanan::STATUS_SELESAI) {
                $pesanan->loadMissing('pembayaran');
                if ($pesanan->pembayaran !== null
                    && $pesanan->pembayaran->metode_pembayaran === Pembayaran::METODE_COD
                    && $pesanan->pembayaran->status_pembayaran !== Pembayaran::STATUS_LUNAS) {
                    $pesanan->pembayaran->update([
                        'status_pembayaran' => Pembayaran::STATUS_LUNAS,
                        'verified_by' => Auth::id(),
                        'verified_at' => now(),
                    ]);
                }
            }
        });

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function verifikasiPembayaran(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $this->authorizePesananAccess($pesanan);
        $pesanan->loadMissing('pembayaran');

        $validated = $request->validate([
            'status_pembayaran' => ['required', Rule::in([Pembayaran::STATUS_LUNAS, Pembayaran::STATUS_DITOLAK])],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ], [
            'status_pembayaran.required' => 'Keputusan verifikasi wajib dipilih.',
            'status_pembayaran.in' => 'Status verifikasi tidak valid.',
        ]);

        $pembayaran = $pesanan->pembayaran;
        if ($pembayaran === null) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        DB::transaction(function () use ($pembayaran, $pesanan, $validated): void {
            $pembayaran->update([
                'status_pembayaran' => $validated['status_pembayaran'],
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? null,
            ]);

            if (
                $validated['status_pembayaran'] === Pembayaran::STATUS_LUNAS
                && $pesanan->status_pesanan === Pesanan::STATUS_MENUNGGU_PEMBAYARAN
            ) {
                $pesanan->update(['status_pesanan' => Pesanan::STATUS_DIPROSES]);
            }
        });

        return back()->with('success', 'Verifikasi pembayaran berhasil disimpan.');
    }

    public function invoice(Pesanan $pesanan): View
    {
        $this->authorizePesananAccess($pesanan);
        $pesanan->load(['detailPesanan.produk', 'pembayaran', 'penjual', 'pelanggan']);

        return view('shared.invoice', compact('pesanan'));
    }

    private function authorizePesananAccess(Pesanan $pesanan): void
    {
        $user = Auth::user()->loadMissing(['role', 'penjual']);
        if ($user->isPenjual() && $user->penjual?->id !== $pesanan->penjual_id) {
            abort(403, 'Anda tidak berhak mengakses pesanan toko lain.');
        }
    }
}
