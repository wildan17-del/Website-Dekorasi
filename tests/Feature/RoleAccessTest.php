<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/customer/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/vendor-dashboard/dashboard')->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_customer_cannot_access_vendor_dashboard(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get('/vendor-dashboard/dashboard')->assertForbidden();
    }

    public function test_vendor_cannot_access_customer_pages(): void
    {
        $vendor = User::factory()->create(['role' => 'vendor']);

        $this->actingAs($vendor)->get('/customer/pesanan')->assertForbidden();
        $this->actingAs($vendor)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_cannot_be_blocked_from_admin_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/vendors')->assertOk();
    }

    public function test_public_pages_are_accessible_for_guests(): void
    {
        $this->get('/')->assertOk();
        $this->get('/katalog')->assertOk();
        $this->get('/paket')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }
}
