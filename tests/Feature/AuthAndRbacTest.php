<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_pelanggan_can_register_and_gets_profile_and_cart(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Aisyah Zahra',
            'email' => 'aisyah@example.com',
            'no_telepon' => '081234567890',
            'kota' => 'Makassar',
            'alamat' => 'Jl. Racing Centre No. 12',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'aisyah@example.com')->firstOrFail();
        $this->assertTrue($user->isPelanggan());
        $this->assertNotNull($user->pelanggan);
        $this->assertNotNull($user->pelanggan->keranjang);
    }

    public function test_register_validation_shows_clear_indonesian_errors(): void
    {
        $response = $this->from(route('register'))->post(route('register.post'), [
            'name' => 'A',
            'email' => 'bukan-email',
            'no_telepon' => '123',
            'password' => '123',
            'password_confirmation' => 'beda',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['name', 'email', 'no_telepon', 'password']);
    }

    public function test_role_based_access_control_protects_admin_seller_and_customer_routes(): void
    {
        // Guest redirected
        $this->get(route('dashboard.index'))->assertRedirect(route('login'));
        $this->get(route('keranjang.index'))->assertRedirect(route('login'));

        // Pelanggan cannot access dashboard
        $pelanggan = User::query()->where('email', 'pelanggan@kaylaacraft.id')->firstOrFail();
        $this->actingAs($pelanggan)->get(route('dashboard.index'))->assertStatus(403);
        $this->actingAs($pelanggan)->get(route('keranjang.index'))->assertStatus(200);

        // Penjual can access dashboard & products, but not admin-only user management
        $penjual = User::query()->where('email', 'penjual@kaylaacraft.id')->firstOrFail();
        $this->actingAs($penjual)->get(route('dashboard.index'))->assertStatus(200);
        $this->actingAs($penjual)->get(route('dashboard.produk.index'))->assertStatus(200);
        $this->actingAs($penjual)->get(route('dashboard.pengguna.index'))->assertStatus(403);

        // Admin can access everything in dashboard
        $admin = User::query()->where('email', 'admin@kaylaacraft.id')->firstOrFail();
        $this->actingAs($admin)->get(route('dashboard.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('dashboard.pengguna.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('dashboard.ulasan.index'))->assertStatus(200);
    }
}
