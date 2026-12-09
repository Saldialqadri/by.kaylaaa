<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\DetailKeranjang;
use App\Models\DetailPesanan;
use App\Models\Keranjang;
use App\Models\Pembayaran;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function direct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'produk_id' => ['required', 'exists:produk,id'],
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:50'],
            'catatan_item' => ['nullable', 'string', 'max:255'],
        ]);

        $produk = Produk::query()->where('is_active', true)->findOrFail($validated['produk_id']);
        $qty = (int) ($validated['jumlah'] ?? 1);

        if ($produk->stok < $qty) {
            return back()->with('error', 'Maaf, stok produk "' . $produk->nama_produk . '" tidak mencukupi.');
        }

        $pelanggan = Auth::user()->pelanggan;
        $keranjang = Keranjang::query()->firstOrCreate(['pelanggan_id' => $pelanggan->id]);

        DetailKeranjang::query()->updateOrCreate(
            [
                'keranjang_id' => $keranjang->id,
                'produk_id' => $produk->id,
            ],
            [
                'jumlah' => $qty,
                'harga_satuan' => $produk->hargaEfektif(),
                'catatan_item' => $validated['catatan_item'] ?? null,
            ]
        );

        return redirect()->route('checkout.index');
    }
    public function index(): View|RedirectResponse
    {
        $pelanggan = Auth::user()->pelanggan;
        $keranjang = Keranjang::query()
            ->with(['detailKeranjang.produk.fotoProduk', 'detailKeranjang.produk.penjual'])
            ->where('pelanggan_id', $pelanggan->id)
            ->first();

        if ($keranjang === null || $keranjang->detailKeranjang->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $subtotal = $keranjang->subtotal();
        $ongkir = $subtotal >= 150000 ? 0 : 15000;
        $total = $subtotal + $ongkir;
        $penjual = $keranjang->detailKeranjang->first()?->produk?->penjual ?? Penjual::query()->first();

        return view('storefront.checkout', compact('pelanggan', 'keranjang', 'subtotal', 'ongkir', 'total', 'penjual'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $pelanggan = Auth::user()->pelanggan;

        $keranjang = Keranjang::query()
            ->with('detailKeranjang.produk')
            ->where('pelanggan_id', $pelanggan->id)
            ->first();

        if ($keranjang === null || $keranjang->detailKeranjang->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        if ($validated['metode_pembayaran'] === Pembayaran::METODE_COD
            && ! str_contains(strtolower($validated['kota_pengiriman']), 'makassar')) {
            return back()->withErrors([
                'metode_pembayaran' => 'Metode COD hanya berlaku untuk daerah Makassar.',
            ])->withInput();
        }

        $pesanan = DB::transaction(function () use ($validated, $pelanggan, $keranjang): ?Pesanan {
            $subtotal = 0;
            $lockedItems = [];

            foreach ($keranjang->detailKeranjang as $item) {
                $produk = Produk::query()->lockForUpdate()->find($item->produk_id);
                if ($produk === null || ! $produk->is_active || $produk->stok < $item->jumlah) {
                    return null;
                }
                $hargaSatuan = $produk->hargaEfektif();
                $subtotal += $hargaSatuan * $item->jumlah;
                $lockedItems[] = [
                    'produk' => $produk,
                    'jumlah' => $item->jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'catatan_item' => $item->catatan_item,
                ];
            }

            $ongkir = $subtotal >= 150000 ? 0 : 15000;
            $total = $subtotal + $ongkir;
            $penjualId = $lockedItems[0]['produk']->penjual_id;
            $kodePesanan = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            $pesanan = Pesanan::query()->create([
                'kode_pesanan' => $kodePesanan,
                'pelanggan_id' => $pelanggan->id,
                'penjual_id' => $penjualId,
                'nama_penerima' => $validated['nama_penerima'],
                'telepon_penerima' => $validated['telepon_penerima'],
                'alamat_pengiriman' => $validated['alamat_pengiriman'],
                'kota_pengiriman' => $validated['kota_pengiriman'],
                'catatan_pembeli' => $validated['catatan_pembeli'] ?? null,
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'diskon' => 0,
                'total_harga' => $total,
                'status_pesanan' => $validated['metode_pembayaran'] === Pembayaran::METODE_COD
                    ? Pesanan::STATUS_DIPROSES
                    : Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
                'tanggal_pesanan' => now(),
            ]);

            foreach ($lockedItems as $line) {
                DetailPesanan::query()->create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $line['produk']->id,
                    'nama_produk_snapshot' => $line['produk']->nama_produk,
                    'jumlah' => $line['jumlah'],
                    'harga_satuan' => $line['harga_satuan'],
                    'subtotal' => $line['harga_satuan'] * $line['jumlah'],
                    'catatan_item' => $line['catatan_item'],
                ]);

                $line['produk']->decrement('stok', $line['jumlah']);
                $line['produk']->increment('jumlah_terjual', $line['jumlah']);
            }

            $isCod = $validated['metode_pembayaran'] === Pembayaran::METODE_COD;

            Pembayaran::query()->create([
                'pesanan_id' => $pesanan->id,
                'kode_pembayaran' => 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'jumlah_bayar' => $total,
                'status_pembayaran' => Pembayaran::STATUS_MENUNGGU,
                'catatan_verifikasi' => $isCod ? 'COD (Bayar di Tempat) — dibayar saat pesanan diterima.' : null,
            ]);

            $keranjang->detailKeranjang()->delete();

            return $pesanan;
        });

        if ($pesanan === null) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Salah satu produk stoknya tidak mencukupi atau sedang tidak aktif.');
        }

        return redirect()
            ->route('pelanggan.pesanan.show', $pesanan)
            ->with('success', 'Pesanan ' . $pesanan->kode_pesanan . ' berhasil dibuat! Silakan selesaikan pembayaran.');
    }
}
