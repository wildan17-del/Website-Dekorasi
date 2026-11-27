<?php

namespace Tests\Feature;

use App\Models\Design;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VirtualDesignTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        return User::factory()->create(['role' => 'customer']);
    }

    public function test_customer_can_create_design(): void
    {
        $customer = $this->customer();

        $response = $this->actingAs($customer)->post('/customer/desain', [
            'title' => 'Pernikahan Minimalis',
            'theme' => 'minimalis',
            'color' => '#ffffff',
            'flowers' => 'Mawar Putih',
            'ornaments' => 'Lilin Klasik',
            'pelaminan' => 'Minimalis Modern',
            'notes' => 'Suasana bersih dan elegan',
        ]);

        $design = Design::first();

        $this->assertNotNull($design);
        $response->assertRedirect(route('customer.designs.show', $design));
        $this->assertSame('draft', $design->status);
        $this->assertSame($customer->id, $design->user_id);
    }

    public function test_design_validation_requires_all_choices(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer)->post('/customer/desain', [
            'title' => 'Tanpa Tema',
            'theme' => 'unknown-theme',
            'color' => '',
            'flowers' => '',
            'ornaments' => '',
            'pelaminan' => '',
        ])->assertSessionHasErrors(['theme', 'color', 'flowers', 'ornaments', 'pelaminan']);

        $this->assertSame(0, Design::count());
    }

    public function test_customer_can_send_design_to_verified_vendor(): void
    {
        $customer = $this->customer();
        $vendor = Vendor::factory()->create();

        $design = $customer->designs()->create([
            'title' => 'Konsep Floral',
            'theme' => 'modern',
            'color' => '#f8d7da',
            'flowers' => 'Anggrek',
            'ornaments' => 'Kain Sutra',
            'pelaminan' => 'Floral Arch',
            'status' => 'draft',
        ]);

        $this->actingAs($customer)
            ->post("/customer/desain/{$design->id}/kirim", ['vendor_id' => $vendor->id])
            ->assertSessionHas('success');

        $design->refresh();
        $this->assertSame('sent', $design->status);
        $this->assertSame($vendor->id, $design->vendor_id);
    }

    public function test_customer_cannot_delete_others_design(): void
    {
        $owner = $this->customer();
        $intruder = $this->customer();

        $design = $owner->designs()->create([
            'title' => 'Desain Orang Lain',
            'theme' => 'rustic',
            'color' => '#e8dcc0',
            'flowers' => 'Baby Breath',
            'ornaments' => 'Rangkaian Daun',
            'pelaminan' => 'Rustic Kayu',
        ]);

        $this->actingAs($intruder)->delete("/customer/desain/{$design->id}")->assertForbidden();
        $this->assertNotNull($design->fresh());
    }
}
