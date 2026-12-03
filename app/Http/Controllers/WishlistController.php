<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $pelanggan = Auth::user()->pelanggan;
        $wishlistItems = Wishlist::query()
            ->with(['produk.fotoProduk', 'produk.kategori'])
            ->where('pelanggan_id', $pelanggan->id)
            ->latest()
            ->paginate(12);

        return view('storefront.wishlist', compact('wishlistItems'));
    }

    public function toggle(Produk $produk): RedirectResponse
    {
        $pelanggan = Auth::user()->pelanggan;

        $existing = Wishlist::query()
            ->where('pelanggan_id', $pelanggan->id)
            ->where('produk_id', $produk->id)
            ->first();

        if ($existing !== null) {
            $existing->delete();

            return back()->with('success', '"' . $produk->nama_produk . '" dihapus dari wishlist.');
        }

        Wishlist::query()->create([
            'pelanggan_id' => $pelanggan->id,
            'produk_id' => $produk->id,
        ]);

        return back()->with('success', '"' . $produk->nama_produk . '" disimpan ke wishlist.');
    }
}
