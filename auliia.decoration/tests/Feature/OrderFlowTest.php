<?php

namespace Tests\Feature;

use App\Models\BlockedDate;
use App\Models\Category;
use App\Models\Decoration;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Decoration $decoration;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $category = Category::create(['name' => 'Wedding', 'slug' => 'wedding']);
        $this->decoration = Decoration::create([
            'category_id' => $category->id,
            'name' => 'Paket Wedding Test',
            'slug' => 'paket-wedding-test',
            'description' => 'Deskripsi paket dekorasi untuk pengujian.',
            'price' => 10000000,
            'dp_percent' => 30,
            'is_active' => true,
        ]);
    }

    public function test_guest_cannot_open_order_form(): void
    {
        $this->get('/pesan/'.$this->decoration->slug)
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_sees_order_form(): void
    {
        $this->actingAs($this->user)
            ->get('/pesan/'.$this->decoration->slug)
            ->assertOk()
            ->assertSee('Form Pemesanan')
            ->assertSee('event_date');
    }

    public function test_user_can_place_order_on_available_date(): void
    {
        $date = now()->addDays(30)->toDateString();

        $response = $this->actingAs($this->user)->post('/pesan', [
            'decoration_id' => $this->decoration->id,
            'event_date' => $date,
            'event_location' => 'Gedung Serbaguna Magelang',
            'notes' => 'Acara pagi',
        ]);

        $order = Order::first();

        $this->assertNotNull($order);
        $this->assertSame('menunggu', $order->status);
        $this->assertSame($date, $order->event_date->format('Y-m-d'));
        $this->assertSame(3000000.0, (float) $order->dp_amount);
        $response->assertRedirect(route('orders.show', $order));
    }

    public function test_order_is_rejected_when_date_is_blocked(): void
    {
        $date = now()->addDays(35)->toDateString();
        BlockedDate::create(['date' => $date, 'reason' => 'libur']);

        $this->actingAs($this->user)->post('/pesan', [
            'decoration_id' => $this->decoration->id,
            'event_date' => $date,
            'event_location' => 'Magelang',
        ])->assertSessionHasErrors('event_date');

        $this->assertSame(0, Order::count());
    }

    public function test_order_is_rejected_when_date_already_locked_by_other_order(): void
    {
        $date = now()->addDays(36)->toDateString();
        $other = User::factory()->create();

        Order::create([
            'order_code' => 'ORD-20261130-001',
            'user_id' => $other->id,
            'decoration_id' => $this->decoration->id,
            'event_date' => $date,
            'event_location' => 'Magelang',
            'total_price' => $this->decoration->price,
            'dp_amount' => $this->decoration->dp_amount,
            'status' => 'dikonfirmasi',
        ]);

        $this->actingAs($this->user)->post('/pesan', [
            'decoration_id' => $this->decoration->id,
            'event_date' => $date,
            'event_location' => 'Magelang',
        ])->assertSessionHasErrors('event_date');
    }

    public function test_pending_order_does_not_lock_the_date(): void
    {
        $date = now()->addDays(37)->toDateString();

        $this->actingAs($this->user)->post('/pesan', [
            'decoration_id' => $this->decoration->id,
            'event_date' => $date,
            'event_location' => 'Magelang',
        ])->assertSessionHasNoErrors();

        // Pesanan status menunggu belum mengunci tanggal
        $this->assertTrue(Order::isDateAvailable($date));
    }

    public function test_user_cannot_see_other_users_order(): void
    {
        $owner = User::factory()->create();
        $order = Order::create([
            'order_code' => 'ORD-20261130-002',
            'user_id' => $owner->id,
            'decoration_id' => $this->decoration->id,
            'event_date' => now()->addDays(40)->toDateString(),
            'event_location' => 'Magelang',
            'total_price' => $this->decoration->price,
            'dp_amount' => $this->decoration->dp_amount,
            'status' => 'menunggu',
        ]);

        $this->actingAs($this->user)
            ->get('/pesanan-saya/'.$order->id)
            ->assertForbidden();

        $this->actingAs($owner)
            ->get('/pesanan-saya/'.$order->id)
            ->assertOk();
    }

    public function test_user_uploads_dp_proof_after_confirmation(): void
    {
        Storage::fake('public');

        $order = Order::create([
            'order_code' => 'ORD-20261130-003',
            'user_id' => $this->user->id,
            'decoration_id' => $this->decoration->id,
            'event_date' => now()->addDays(45)->toDateString(),
            'event_location' => 'Magelang',
            'total_price' => $this->decoration->price,
            'dp_amount' => $this->decoration->dp_amount,
            'status' => 'dikonfirmasi',
        ]);

        $response = $this->actingAs($this->user)->post('/pesanan-saya/'.$order->id.'/bayar', [
            'type' => 'dp',
            'proof_image' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'type' => 'dp',
            'status' => 'menunggu_verifikasi',
        ]);
        $this->assertSame(3000000.0, (float) Payment::first()->amount);
    }

    public function test_user_cannot_pay_before_order_is_confirmed(): void
    {
        $order = Order::create([
            'order_code' => 'ORD-20261130-004',
            'user_id' => $this->user->id,
            'decoration_id' => $this->decoration->id,
            'event_date' => now()->addDays(46)->toDateString(),
            'event_location' => 'Magelang',
            'total_price' => $this->decoration->price,
            'dp_amount' => $this->decoration->dp_amount,
            'status' => 'menunggu',
        ]);

        $this->actingAs($this->user)->post('/pesanan-saya/'.$order->id.'/bayar', [
            'type' => 'dp',
            'proof_image' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertSessionHas('error');

        $this->assertSame(0, Payment::count());
    }

    public function test_user_cannot_pay_someone_elses_order(): void
    {
        $owner = User::factory()->create();
        $order = Order::create([
            'order_code' => 'ORD-20261130-005',
            'user_id' => $owner->id,
            'decoration_id' => $this->decoration->id,
            'event_date' => now()->addDays(47)->toDateString(),
            'event_location' => 'Magelang',
            'total_price' => $this->decoration->price,
            'dp_amount' => $this->decoration->dp_amount,
            'status' => 'dikonfirmasi',
        ]);

        $this->actingAs($this->user)->post('/pesanan-saya/'.$order->id.'/bayar', [
            'type' => 'dp',
            'proof_image' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertForbidden();
    }
}
