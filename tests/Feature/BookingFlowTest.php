<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        return User::factory()->create(['role' => 'customer']);
    }

    private function makePackage(): Package
    {
        return Package::factory()->create(['price' => 10000000, 'tier' => 'gold']);
    }

    public function test_customer_can_create_booking_with_down_payment_records(): void
    {
        $customer = $this->customer();
        $package = $this->makePackage();

        $response = $this->actingAs($customer)->post('/customer/pesanan', [
            'package_id' => $package->id,
            'customer_name' => $customer->name,
            'phone' => '081234567890',
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'address' => 'Jl. Contoh No. 1',
            'location' => 'Gedung Pernikahan',
            'notes' => 'Tema floral',
        ]);

        $booking = Booking::first();

        $this->assertNotNull($booking);
        $response->assertRedirect(route('customer.payments.show', $booking));
        $this->assertSame('pending', $booking->status);
        $this->assertEquals(10000000, (int) $booking->total_amount);
        $this->assertEquals(5000000, (int) $booking->dp_amount);
        $this->assertEquals(5000000, (int) $booking->remaining_amount);
        $this->assertSame(2, $booking->payments()->count());
    }

    public function test_booking_rejects_past_wedding_date(): void
    {
        $customer = $this->customer();
        $package = $this->makePackage();

        $this->actingAs($customer)->post('/customer/pesanan', [
            'package_id' => $package->id,
            'customer_name' => $customer->name,
            'wedding_date' => now()->subDay()->toDateString(),
            'address' => 'Jl. Contoh',
            'location' => 'Gedung',
        ])->assertSessionHasErrors('wedding_date');

        $this->assertSame(0, Booking::count());
    }

    public function test_cannot_pay_final_installment_before_down_payment(): void
    {
        $customer = $this->customer();
        $package = $this->makePackage();

        $this->actingAs($customer)->post('/customer/pesanan', [
            'package_id' => $package->id,
            'customer_name' => $customer->name,
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'address' => 'Jl. Contoh',
            'location' => 'Gedung',
        ]);

        $booking = Booking::first();
        $booking->update(['status' => 'accepted']);
        $final = $booking->payments()->where('type', 'final')->first();

        $this->actingAs($customer)->post("/customer/pembayaran/{$booking->id}", [
            'payment_id' => $final->id,
            'method' => 'transfer',
        ])->assertSessionHas('error');

        $this->assertSame('unpaid', $final->fresh()->status);
    }

    public function test_customer_can_pay_down_payment_then_final(): void
    {
        $customer = $this->customer();
        $package = $this->makePackage();

        $this->actingAs($customer)->post('/customer/pesanan', [
            'package_id' => $package->id,
            'customer_name' => $customer->name,
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'address' => 'Jl. Contoh',
            'location' => 'Gedung',
        ]);

        $booking = Booking::first();
        $booking->update(['status' => 'accepted']);
        $dp = $booking->payments()->where('type', 'dp')->first();
        $final = $booking->payments()->where('type', 'final')->first();

        $this->actingAs($customer)->post("/customer/pembayaran/{$booking->id}", [
            'payment_id' => $dp->id,
            'method' => 'ewallet',
        ])->assertSessionHas('success');

        $this->assertSame('paid', $dp->fresh()->status);
        $this->assertNotNull($dp->fresh()->proof_code);

        $this->actingAs($customer)->post("/customer/pembayaran/{$booking->id}", [
            'payment_id' => $final->id,
            'method' => 'qris',
        ])->assertSessionHas('success');

        $this->assertSame('paid', $final->fresh()->status);
    }

    public function test_payment_only_allowed_after_vendor_accepts(): void
    {
        $customer = $this->customer();
        $package = $this->makePackage();

        $this->actingAs($customer)->post('/customer/pesanan', [
            'package_id' => $package->id,
            'customer_name' => $customer->name,
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'address' => 'Jl. Contoh',
            'location' => 'Gedung',
        ]);

        $booking = Booking::first(); // status pending
        $dp = $booking->payments()->where('type', 'dp')->first();

        $this->actingAs($customer)->post("/customer/pembayaran/{$booking->id}", [
            'payment_id' => $dp->id,
            'method' => 'transfer',
        ])->assertSessionHas('error');

        $this->assertSame('unpaid', $dp->fresh()->status);
    }

    public function test_vendor_can_accept_and_complete_booking(): void
    {
        $customer = $this->customer();
        $package = $this->makePackage();
        $vendorUser = $package->vendor->user;

        $this->actingAs($customer)->post('/customer/pesanan', [
            'package_id' => $package->id,
            'customer_name' => $customer->name,
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'address' => 'Jl. Contoh',
            'location' => 'Gedung',
        ]);

        $booking = Booking::first();

        $this->actingAs($vendorUser)
            ->post("/vendor-dashboard/pesanan/{$booking->id}/status", ['status' => 'accepted'])
            ->assertSessionHas('success');

        $this->assertSame('accepted', $booking->fresh()->status);

        $this->actingAs($vendorUser)
            ->post("/vendor-dashboard/pesanan/{$booking->id}/status", ['status' => 'completed'])
            ->assertSessionHas('success');

        $this->assertSame('completed', $booking->fresh()->status);
    }

    public function test_customer_can_review_completed_booking_and_vendor_rating_updates(): void
    {
        $customer = $this->customer();
        $package = $this->makePackage();

        $this->actingAs($customer)->post('/customer/pesanan', [
            'package_id' => $package->id,
            'customer_name' => $customer->name,
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'address' => 'Jl. Contoh',
            'location' => 'Gedung',
        ]);

        $booking = Booking::first();
        $booking->update(['status' => 'completed']);

        $this->actingAs($customer)->post("/customer/ulasan/{$booking->id}", [
            'rating' => 4,
            'comment' => 'Dekorasi bagus',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', [
            'booking_id' => $booking->id,
            'rating' => 4,
        ]);

        $vendor = $package->vendor->fresh();
        $this->assertEquals(4.0, (float) $vendor->rating);
        $this->assertSame(1, $vendor->total_reviews);
    }

    public function test_review_rejected_when_booking_not_completed(): void
    {
        $customer = $this->customer();
        $package = $this->makePackage();

        $this->actingAs($customer)->post('/customer/pesanan', [
            'package_id' => $package->id,
            'customer_name' => $customer->name,
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'address' => 'Jl. Contoh',
            'location' => 'Gedung',
        ]);

        $booking = Booking::first(); // status pending

        $this->actingAs($customer)->get("/customer/ulasan/{$booking->id}")
            ->assertRedirect(route('customer.bookings.show', $booking));

        $this->assertSame(0, Review::count());
    }

    public function test_customer_cannot_see_other_customers_booking(): void
    {
        $owner = $this->customer();
        $intruder = $this->customer();
        $package = $this->makePackage();

        $this->actingAs($owner)->post('/customer/pesanan', [
            'package_id' => $package->id,
            'customer_name' => $owner->name,
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'address' => 'Jl. Contoh',
            'location' => 'Gedung',
        ]);

        $booking = Booking::first();

        $this->actingAs($intruder)->get("/customer/pesanan/{$booking->id}")->assertForbidden();
        $this->actingAs($intruder)->get("/customer/pembayaran/{$booking->id}")->assertForbidden();
    }
}
