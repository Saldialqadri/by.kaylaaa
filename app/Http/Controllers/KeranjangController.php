<?php

namespace App\Http\Controllers;

use App\Models\DetailKeranjang;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KeranjangController extends Controller
{
    public function index(): View
    {
        $keranjang = $this->getOrCreateKeranjang();
        $keranjang->load(['detailKeranjang.produk.fotoProduk', 'detailKeranjang.produk.kategori']);

        $subtotal = $keranjang->subtotal();
        $freeShippingMin = 150000;
        $ongkirEstimasi = ($subtotal === 0 || $subtotal >= $freeShippingMin) ? 0 : 15000;

        return view('storefront.keranjang', compact('keranjang', 'subtotal', 'freeShippingMin', 'ongkirEstimasi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'produk_id' => ['required', 'exists:produk,id'],
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:50'],
            'catatan_item' => ['nullable', 'string', 'max:255'],
        ], [
            'produk_id.required' => 'Produk tidak ditemukan.',
            'produk_id.exists' => 'Produk tidak tersedia.',
            'jumlah.integer' => 'Jumlah produk harus berupa angka.',
            'jumlah.min' => 'Minimal pembelian adalah 1 item.',
            'jumlah.max' => 'Maksimal 50 item per produk dalam sekali tambah.',
        ]);

        $produk = Produk::query()->where('is_active', true)->findOrFail($validated['produk_id']);
        $qty = (int) ($validated['jumlah'] ?? 1);

        if ($produk->stok < 1) {
            return back()->with('error', 'Maaf, stok produk "' . $produk->nama_produk . '" sedang habis.');
        }

        $keranjang = $this->getOrCreateKeranjang();
        $existing = DetailKeranjang::query()
            ->where('keranjang_id', $keranjang->id)
            ->where('produk_id', $produk->id)
            ->first();

        $targetQty = $existing ? $existing->jumlah + $qty : $qty;

        if ($targetQty > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok tersedia (' . $produk->stok . ' pcs).');
        }

        DetailKeranjang::query()->updateOrCreate(
            [
                'keranjang_id' => $keranjang->id,
                'produk_id' => $produk->id,
            ],
            [
                'jumlah' => $targetQty,
                'harga_satuan' => $produk->hargaEfektif(),
                'catatan_item' => $validated['catatan_item'] ?? $existing?->catatan_item,
            ]
        );

        return back()->with('success', '"' . $produk->nama_produk . '" berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, DetailKeranjang $detailKeranjang): RedirectResponse
    {
        $keranjang = $this->getOrCreateKeranjang();
        if ($detailKeranjang->keranjang_id !== $keranjang->id) {
            abort(403);
        }

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:50'],
            'catatan_item' => ['nullable', 'string', 'max:255'],
        ], [
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'jumlah.max' => 'Jumlah maksimal 50.',
        ]);

        $produk = $detailKeranjang->produk;
        if ($validated['jumlah'] > $produk->stok) {
            return back()->with('error', 'Stok "' . $produk->nama_produk . '" hanya tersisa ' . $produk->stok . ' pcs.');
        }

        $detailKeranjang->update([
            'jumlah' => (int) $validated['jumlah'],
            'harga_satuan' => $produk->hargaEfektif(),
            'catatan_item' => $validated['catatan_item'] ?? $detailKeranjang->catatan_item,
        ]);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function destroy(DetailKeranjang $detailKeranjang): RedirectResponse
    {
        $keranjang = $this->getOrCreateKeranjang();
        if ($detailKeranjang->keranjang_id !== $keranjang->id) {
            abort(403);
        }

        $detailKeranjang->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    private function getOrCreateKeranjang(): Keranjang
    {
        $pelanggan = Auth::user()->pelanggan;

        return Keranjang::query()->firstOrCreate([
            'pelanggan_id' => $pelanggan->id,
        ]);
    }
}
