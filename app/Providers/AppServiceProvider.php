<?php

namespace App\Providers;

use App\Models\KategoriProduk;
use App\Models\Keranjang;
use App\Models\Wishlist;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        Paginator::useTailwind();

        View::composer('*', function ($view): void {
            $request = request();

            if (! $request->attributes->has('shared_nav_categories')) {
                try {
                    $cats = Schema::hasTable('kategori_produk')
                        ? KategoriProduk::query()->where('is_active', true)->orderBy('urutan')->get()
                        : collect();
                } catch (\Throwable) {
                    $cats = collect();
                }
                $request->attributes->set('shared_nav_categories', $cats);
            }

            if (! $request->attributes->has('shared_header_counts')) {
                $cartCount = 0;
                $wishlistCount = 0;

                try {
                    if (Auth::check() && Schema::hasTable('pelanggan')) {
                        $pelanggan = Auth::user()->pelanggan;
                        if ($pelanggan !== null) {
                            $keranjang = Keranjang::query()
                                ->where('pelanggan_id', $pelanggan->id)
                                ->with('detailKeranjang')
                                ->first();
                            $cartCount = $keranjang ? $keranjang->totalItem() : 0;
                            $wishlistCount = Wishlist::query()
                                ->where('pelanggan_id', $pelanggan->id)
                                ->count();
                        }
                    }
                } catch (\Throwable) {
                    $cartCount = 0;
                    $wishlistCount = 0;
                }

                $request->attributes->set('shared_header_counts', [$cartCount, $wishlistCount]);
            }

            [$cartCount, $wishlistCount] = $request->attributes->get('shared_header_counts');

            $view->with([
                'navCategories' => $request->attributes->get('shared_nav_categories'),
                'globalCartCount' => $cartCount,
                'globalWishlistCount' => $wishlistCount,
            ]);
        });
    }
}