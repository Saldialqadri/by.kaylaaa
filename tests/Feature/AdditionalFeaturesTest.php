<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\Ulasan;
use App\Models\User;
use App\Support\Format;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdditionalFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_wishlist_toggle_and_newsletter_subscription_work(): void
    {
        $pelanggan = User::query()->where('email', 'pelanggan@kaylaacraft.id')->firstOrFail();
        $produk = Produk::query()->where('kode_produk', 'BK-006')->firstOrFail();

        $this->actingAs($pelanggan)
            ->post(route('wishlist.toggle', $produk))
            ->assertRedirect();

        $this->assertDatabaseHas('wishlist', [
            'pelanggan_id' => $pelanggan->pelanggan->id,
            'produk_id' => $produk->id,
        ]);

        $this->actingAs($pelanggan)
            ->get(route('wishlist.index'))
            ->assertStatus(200)
            ->assertSee($produk->nama_produk);

        $this->post(route('newsletter.subscribe'), [
            'email' => 'baru@example.com',
        ])->assertRedirect();

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'baru@example.com',
        ]);
    }

    public function test_admin_can_moderate_reviews_and_manage_users(): void
    {
        $admin = User::query()->where('email', 'admin@kaylaacraft.id')->firstOrFail();
        $ulasan = Ulasan::query()->firstOrFail();
        $targetUser = User::query()->where('email', 'andi.pratama@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('dashboard.ulasan.toggle', $ulasan))
            ->assertRedirect();

        $this->assertFalse($ulasan->fresh()->is_approved);

        $this->actingAs($admin)
            ->patch(route('dashboard.pengguna.update', $targetUser), [
                'role_id' => $targetUser->role_id,
                'is_active' => 0,
            ])->assertRedirect();

        $this->assertFalse($targetUser->fresh()->is_active);
    }

    public function test_rupiah_formatter_formats_indonesian_currency(): void
    {
        $this->assertSame('Rp 150.000', Format::rupiah(150000));
        $this->assertSame('Rp 0', Format::rupiah(null));
    }
}
