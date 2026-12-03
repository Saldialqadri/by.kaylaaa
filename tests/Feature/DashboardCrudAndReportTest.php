<?php

namespace Tests\Feature;

use App\Models\KategoriProduk;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DashboardCrudAndReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_penjual_can_crud_kategori_and_produk_with_validation(): void
    {
        $penjual = User::query()->where('email', 'penjual@kaylaacraft.id')->firstOrFail();
        $this->actingAs($penjual);

        // Create category
        $this->post(route('dashboard.kategori.store'), [
            'nama_kategori' => 'Buket Boneka Wisuda',
            'deskripsi' => 'Buket boneka lucu',
            'ikon' => 'gift',
            'warna_badge' => '#E8EFEA',
            'urutan' => 9,
            'is_active' => 1,
        ])->assertRedirect(route('dashboard.kategori.index'));

        $kategori = KategoriProduk::query()->where('slug', 'buket-boneka-wisuda')->firstOrFail();

        // Validation failure when promo price >= normal price
        $this->from(route('dashboard.produk.create'))->post(route('dashboard.produk.store'), [
            'kategori_id' => $kategori->id,
            'kode_produk' => 'BK-999',
            'nama_produk' => 'Buket Uji Validasi',
            'deskripsi' => 'Deskripsi buket uji validasi lengkap.',
            'harga' => 100000,
            'harga_diskon' => 120000,
            'stok' => 5,
            'berat_gram' => 500,
            'foto_utama' => UploadedFile::fake()->image('buket.png', 400, 400),
        ])->assertSessionHasErrors(['harga_diskon']);

        // Valid create product
        $this->post(route('dashboard.produk.store'), [
            'kategori_id' => $kategori->id,
            'kode_produk' => 'BK-999',
            'nama_produk' => 'Buket Boneka Mini Spesial',
            'deskripsi' => 'Buket boneka mini cantik untuk hadiah wisuda.',
            'harga' => 150000,
            'harga_diskon' => 120000,
            'stok' => 10,
            'berat_gram' => 500,
            'is_active' => 1,
            'foto_utama' => UploadedFile::fake()->image('buket-boneka.png', 400, 400),
        ])->assertRedirect(route('dashboard.produk.index'));

        $produk = Produk::query()->where('kode_produk', 'BK-999')->firstOrFail();
        $this->assertSame(20, $produk->persen_diskon);

        // Update product
        $this->put(route('dashboard.produk.update', $produk), [
            'kategori_id' => $kategori->id,
            'kode_produk' => 'BK-999',
            'nama_produk' => 'Buket Boneka Mini Updated',
            'deskripsi' => 'Buket boneka mini cantik untuk hadiah wisuda edisi terbaru.',
            'harga' => 150000,
            'harga_diskon' => null,
            'stok' => 15,
            'berat_gram' => 550,
            'is_active' => 1,
        ])->assertRedirect(route('dashboard.produk.index'));

        $this->assertSame('Buket Boneka Mini Updated', $produk->fresh()->nama_produk);

        // Delete uploaded file & product, then delete category
        foreach ($produk->fotoProduk as $f) {
            $path = public_path($f->path_foto);
            if (file_exists($path)) {
                @unlink($path);
            }
        }
        $this->delete(route('dashboard.produk.destroy', $produk))->assertRedirect(route('dashboard.produk.index'));
        $this->delete(route('dashboard.kategori.destroy', $kategori))->assertRedirect(route('dashboard.kategori.index'));
    }

    public function test_admin_can_verify_payment_update_order_and_export_report_csv(): void
    {
        $admin = User::query()->where('email', 'admin@kaylaacraft.id')->firstOrFail();
        $this->actingAs($admin);

        $pesanan = Pesanan::query()->where('kode_pesanan', 'ORD-20261203-004')->firstOrFail();

        $this->patch(route('dashboard.pesanan.pembayaran', $pesanan), [
            'status_pembayaran' => Pembayaran::STATUS_LUNAS,
            'catatan_verifikasi' => 'Dana QRIS sudah masuk rekening.',
        ])->assertRedirect();

        $this->assertSame(Pembayaran::STATUS_LUNAS, $pesanan->pembayaran->fresh()->status_pembayaran);
        $this->assertSame(Pesanan::STATUS_DIPROSES, $pesanan->fresh()->status_pesanan);

        $this->patch(route('dashboard.pesanan.status', $pesanan), [
            'status_pesanan' => Pesanan::STATUS_SELESAI,
        ])->assertRedirect();

        $this->assertSame(Pesanan::STATUS_SELESAI, $pesanan->fresh()->status_pesanan);

        // Report page & CSV export
        $this->get(route('dashboard.laporan.index'))
            ->assertStatus(200)
            ->assertSee('Laporan &amp; Rekap Data Penjualan', false);

        $csvRes = $this->get(route('dashboard.laporan.export'));
        $csvRes->assertStatus(200);
        $csvRes->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $content = $csvRes->streamedContent();
        $this->assertStringContainsString('ORD-20261203-004', $content);
    }
}
