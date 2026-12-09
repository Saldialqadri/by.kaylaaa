<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\KategoriController;
use App\Http\Controllers\Dashboard\LaporanController;
use App\Http\Controllers\Dashboard\PenggunaController;
use App\Http\Controllers\Dashboard\PesananManageController;
use App\Http\Controllers\Dashboard\ProdukController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PelangganPesananController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Storefront Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');
Route::get('/produk/{slug}', [HomeController::class, 'showProduk'])->name('produk.show');
Route::get('/lacak-pesanan', [HomeController::class, 'lacakPesanan'])->name('lacak-pesanan');
Route::post('/newsletter', [HomeController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');

// Auth Routes
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/keamanan', [AuthController::class, 'updateSecurity'])->name('profile.security');
});

// Pelanggan Routes
Route::middleware(['auth', 'role:pelanggan'])->group(function (): void {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::patch('/keranjang/{detailKeranjang}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{detailKeranjang}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{produk}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/langsung', [CheckoutController::class, 'direct'])->name('checkout.direct');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan-saya', [PelangganPesananController::class, 'index'])->name('pelanggan.pesanan.index');
    Route::get('/pesanan-saya/{pesanan}', [PelangganPesananController::class, 'show'])->name('pelanggan.pesanan.show');
    Route::post('/pesanan-saya/{pesanan}/pembayaran', [PelangganPesananController::class, 'submitPembayaran'])->name('pelanggan.pesanan.pembayaran');
    Route::post('/pesanan-saya/{pesanan}/batal', [PelangganPesananController::class, 'cancel'])->name('pelanggan.pesanan.cancel');
    Route::get('/pesanan-saya/{pesanan}/invoice', [PelangganPesananController::class, 'invoice'])->name('pelanggan.pesanan.invoice');

    Route::post('/produk/{produk}/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
});

// Admin & Penjual Dashboard Routes
Route::prefix('dashboard')
    ->name('dashboard.')
    ->middleware(['auth', 'role:admin,penjual'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        Route::resource('kategori', KategoriController::class)->except(['show']);
        Route::resource('produk', ProdukController::class)->except(['show']);

        Route::get('/pesanan', [PesananManageController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [PesananManageController::class, 'show'])->name('pesanan.show');
        Route::patch('/pesanan/{pesanan}/status', [PesananManageController::class, 'updateStatus'])->name('pesanan.status');
        Route::patch('/pesanan/{pesanan}/pembayaran', [PesananManageController::class, 'verifikasiPembayaran'])->name('pesanan.pembayaran');
        Route::get('/pesanan/{pesanan}/invoice', [PesananManageController::class, 'invoice'])->name('pesanan.invoice');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export');

        // Admin-only routes
        Route::middleware('role:admin')->group(function (): void {
            Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
            Route::patch('/pengguna/{user}', [PenggunaController::class, 'updateRoleStatus'])->name('pengguna.update');
            Route::delete('/pengguna/{user}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
            Route::get('/ulasan', [PenggunaController::class, 'ulasanIndex'])->name('ulasan.index');
            Route::patch('/ulasan/{ulasan}/toggle', [PenggunaController::class, 'toggleUlasan'])->name('ulasan.toggle');
            Route::delete('/ulasan/{ulasan}', [PenggunaController::class, 'destroyUlasan'])->name('ulasan.destroy');
        });
    });
