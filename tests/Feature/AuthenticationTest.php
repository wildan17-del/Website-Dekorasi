<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_register_as_customer(): void
    {
        $response = $this->post('/register', [
            'name' => 'Calon Pengantin',
            'email' => 'pelanggan@contoh.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'customer',
            'phone' => '081234567890',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'pelanggan@contoh.id',
            'role' => 'customer',
        ]);
        $this->assertAuthenticated();
    }

    public function test_register_as_vendor_creates_vendor_profile(): void
    {
        $response = $this->post('/register', [
            'name' => 'Vendor Baru',
            'email' => 'vendorbaru@contoh.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'vendor',
        ]);

        $response->assertRedirect(route('vendor.dashboard'));

        $user = User::where('email', 'vendorbaru@contoh.id')->first();
        $this->assertNotNull($user);
        $this->assertDatabaseHas('vendors', [
            'user_id' => $user->id,
            'is_verified' => false,
        ]);
    }

    public function test_customer_can_login_and_is_redirected_to_their_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'masuk@contoh.id',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $response = $this->post('/login', [
            'email' => 'masuk@contoh.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_wrong_password_fails(): void
    {
        User::factory()->create([
            'email' => 'salah@contoh.id',
            'password' => 'password123',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'salah@contoh.id',
            'password' => 'bukan-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_invalidates_session(): void
    {
        $user = User::factory()->create(['role' => 'customer']);

        $this->actingAs($user)->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
