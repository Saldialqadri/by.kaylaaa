<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use App\Models\NewsletterSubscriber;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Ulasan;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $kategoriList = KategoriProduk::query()
            ->where('is_active', true)
            ->orderBy('urutan')
            ->get();

        $topPicks = Produk::query()
            ->with(['kategori', 'fotoProduk'])
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('jumlah_terjual')
            ->take(5)
            ->get();

        $promoProducts = Produk::query()
            ->with(['kategori', 'fotoProduk'])
            ->where('is_active', true)
            ->where('persen_diskon', '>', 0)
            ->orderByDesc('persen_diskon')
            ->take(5)
            ->get();

        $reviews = Ulasan::query()
            ->with(['pelanggan', 'produk'])
            ->where('is_approved', true)
            ->where('rating', '>=', 4)
            ->latest()
            ->take(3)
            ->get();

        $avgRating = round((float) (Ulasan::query()->where('is_approved', true)->avg('rating') ?: 4.9), 1);
        $totalReviews = Ulasan::query()->where('is_approved', true)->count();

        $wishlistIds = $this->customerWishlistIds();

        return view('storefront.home', compact(
            'kategoriList',
            'topPicks',
            'promoProducts',
            'reviews',
            'avgRating',
            'totalReviews',
            'wishlistIds'
        ));
    }

    public function katalog(Request $request): View
    {
        $query = Produk::query()
            ->with(['kategori', 'fotoProduk', 'penjual'])
            ->where('is_active', true);

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($search): void {
                $sub->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('kode_produk', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $slug = (string) $request->input('kategori');
            $query->whereHas('kategori', function ($q) use ($slug): void {
                $q->where('slug', $slug);
            });
        }

        if ($request->boolean('promo')) {
            $query->where('persen_diskon', '>', 0);
        }

        if ($request->filled('min_harga') && is_numeric($request->input('min_harga'))) {
            $minHarga = (int) $request->input('min_harga');
            $query->whereRaw('COALESCE(harga_diskon, harga) >= ?', [$minHarga]);
        }

        if ($request->filled('max_harga') && is_numeric($request->input('max_harga'))) {
            $maxHarga = (int) $request->input('max_harga');
            $query->whereRaw('COALESCE(harga_diskon, harga) <= ?', [$maxHarga]);
        }

        if ($request->filled('min_rating') && is_numeric($request->input('min_rating'))) {
            $query->where('rating_rata', '>=', (float) $request->input('min_rating'));
        }

        $sort = (string) $request->input('sort', 'terlaris');
        match ($sort) {
            'termurah' => $query->orderByRaw('COALESCE(harga_diskon, harga) ASC'),
            'termahal' => $query->orderByRaw('COALESCE(harga_diskon, harga) DESC'),
            'terbaru' => $query->latest(),
            'rating' => $query->orderByDesc('rating_rata'),
            default => $query->orderByDesc('jumlah_terjual')->orderByDesc('is_featured'),
        };

        $produkList = $query->paginate(12)->withQueryString();
        $kategoriList = KategoriProduk::query()->where('is_active', true)->orderBy('urutan')->get();
        $wishlistIds = $this->customerWishlistIds();

        return view('storefront.katalog', compact('produkList', 'kategoriList', 'wishlistIds', 'sort'));
    }

    public function showProduk(string $slug): View
    {
        $produk = Produk::query()
            ->with(['kategori', 'fotoProduk', 'penjual'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $ulasanList = $produk->ulasan()
            ->with('pelanggan')
            ->where('is_approved', true)
            ->paginate(5);

        $relatedProduk = Produk::query()
            ->with(['kategori', 'fotoProduk'])
            ->where('is_active', true)
            ->where('id', '!=', $produk->id)
            ->where('kategori_id', $produk->kategori_id)
            ->take(4)
            ->get();

        $wishlistIds = $this->customerWishlistIds();

        return view('storefront.produk-detail', compact('produk', 'ulasanList', 'relatedProduk', 'wishlistIds'));
    }

    public function lacakPesanan(Request $request): View
    {
        $kode = trim((string) $request->input('kode', ''));
        $pesanan = null;
        $notFound = false;

        if ($kode !== '') {
            $pesanan = Pesanan::query()
                ->with(['detailPesanan.produk.fotoProduk', 'pembayaran', 'penjual'])
                ->where('kode_pesanan', $kode)
                ->first();

            if ($pesanan === null) {
                $notFound = true;
            }
        }

        return view('storefront.lacak-pesanan', compact('kode', 'pesanan', 'notFound'));
    }

    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ], [
            'email.required' => 'Alamat email wajib diisi untuk berlangganan.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        NewsletterSubscriber::query()->updateOrCreate(
            ['email' => strtolower($validated['email'])],
            ['subscribed_at' => now()]
        );

        return back()->with('success', 'Terima kasih! Email Anda telah terdaftar untuk info promo & koleksi buket terbaru.');
    }

    /**
     * @return array<int, int>
     */
    private function customerWishlistIds(): array
    {
        if (! Auth::check() || Auth::user()->pelanggan === null) {
            return [];
        }

        return Wishlist::query()
            ->where('pelanggan_id', Auth::user()->pelanggan->id)
            ->pluck('produk_id')
            ->all();
    }
}
