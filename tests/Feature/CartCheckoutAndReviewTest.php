<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CartCheckoutAndReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_pelanggan_can_add_to_cart_checkout_submit_payment_and_review(): void
    {
        $user = User::query()->where('email', 'pelanggan@kaylaacraft.id')->firstOrFail();
        $produk = Produk::query()->where('kode_produk', 'BK-003')->firstOrFail();
        $stokAwal = $produk->stok;

        $this->actingAs($user);

        // Add product to cart
        $this->post(route('keranjang.store'), [
            'produk_id' => $produk->id,
            'jumlah' => 2,
            'catatan_item' => 'Kartu ucapan selamat wisuda',
        ])->assertRedirect();

        // Checkout with QRIS
        $checkoutRes = $this->post(route('checkout.store'), [
            'nama_penerima' => 'Siti Rahma',
            'telepon_penerima' => '081241002001',
            'kota_pengiriman' => 'Makassar',
            'alamat_pengiriman' => 'Jl. Perintis Kemerdekaan KM 10 No. 5',
            'catatan_pembeli' => 'Kirim sore hari',
            'metode_pembayaran' => Pembayaran::METODE_QRIS,
        ]);

        $pesanan = Pesanan::query()->latest('id')->firstOrFail();
        $checkoutRes->assertRedirect(route('pelanggan.pesanan.show', $pesanan));
        $this->assertSame($stokAwal - 2, $produk->fresh()->stok);
        $this->assertNotNull($pesanan->pembayaran);
        $this->assertSame(Pembayaran::METODE_QRIS, $pesanan->pembayaran->metode_pembayaran);

        // Upload payment proof
        $file = UploadedFile::fake()->image('bukti-qris.jpg', 300, 300);
        $this->post(route('pelanggan.pesanan.pembayaran', $pesanan), [
            'referensi_pembayaran' => 'GOPAY-998877',
            'bukti_bayar' => $file,
        ])->assertRedirect();

        $this->assertSame(Pembayaran::STATUS_MENUNGGU_VERIFIKASI, $pesanan->pembayaran->fresh()->status_pembayaran);

        // Clean up uploaded test file
        $uploadedPath = public_path($pesanan->pembayaran->fresh()->bukti_bayar);
        if (file_exists($uploadedPath)) {
            @unlink($uploadedPath);
        }

        // Submit review for product
        $this->post(route('ulasan.store', $produk), [
            'rating' => 5,
            'komentar' => 'Buket wisudanya cantik sekali dan rapi!',
        ])->assertRedirect();

        $this->assertDatabaseHas('ulasan', [
            'produk_id' => $produk->id,
            'pelanggan_id' => $user->pelanggan->id,
            'rating' => 5,
        ]);

        // Invoice page renders cleanly
        $this->get(route('pelanggan.pesanan.invoice', $pesanan))
            ->assertStatus(200)
            ->assertSee($pesanan->kode_pesanan);
    }

    public function test_pelanggan_canceling_unpaid_order_restores_stock(): void
    {
        $user = User::query()->where('email', 'pelanggan@kaylaacraft.id')->firstOrFail();
        $produk = Produk::query()->where('kode_produk', 'BK-004')->firstOrFail();
        $stokAwal = $produk->stok;

        $this->actingAs($user);
        $this->post(route('keranjang.store'), ['produk_id' => $produk->id, 'jumlah' => 1]);
        $this->post(route('checkout.store'), [
            'nama_penerima' => 'Siti Rahma',
            'telepon_penerima' => '081241002001',
            'kota_pengiriman' => 'Makassar',
            'alamat_pengiriman' => 'Jl. Tamalanrea Blok A No. 8',
            'metode_pembayaran' => Pembayaran::METODE_TRANSFER,
        ]);

        $pesanan = Pesanan::query()->latest('id')->firstOrFail();
        $this->assertSame($stokAwal - 1, $produk->fresh()->stok);

        $this->post(route('pelanggan.pesanan.cancel', $pesanan))->assertRedirect();
        $this->assertSame(Pesanan::STATUS_DIBATALKAN, $pesanan->fresh()->status_pesanan);
        $this->assertSame($stokAwal, $produk->fresh()->stok);
    }
}
