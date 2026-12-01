<?php

namespace Tests\Feature;

use App\Models\BlockedDate;
use App\Models\Category;
use App\Models\Decoration;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $user;

    private Decoration $decoration;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->user = User::factory()->create();

        $category = Category::create(['name' => 'Resepsi', 'slug' => 'resepsi']);
        $this->decoration = Decoration::create([
            'category_id' => $category->id,
            'name' => 'Paket Resepsi Test',
            'slug' => 'paket-resepsi-test',
            'description' => 'Deskripsi paket dekorasi untuk pengujian.',
            'price' => 8000000,
            'dp_percent' => 25,
            'is_active' => true,
        ]);
    }

    private function makeOrder(string $status = 'menunggu', ?string $date = null): Order
    {
        return Order::create([
            'order_code' => 'ORD-'.now()->format('Ymd').'-'.str_pad((string) (Order::count() + 1), 3, '0', STR_PAD_LEFT),
            'user_id' => $this->user->id,
            'decoration_id' => $this->decoration->id,
            'event_date' => $date ?? now()->addDays(30)->toDateString(),
            'event_location' => 'Magelang',
            'total_price' => $this->decoration->price,
            'dp_amount' => $this->decoration->dp_amount,
            'status' => $status,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_regular_user_gets_403(): void
    {
        $this->actingAs($this->user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_open_dashboard(): void
    {
        $this->makeOrder();

        $this->actingAs($this->admin)->get('/admin')->assertOk()->assertSee('Menunggu Konfirmasi');
    }

    public function test_admin_can_open_all_main_pages(): void
    {
        $this->actingAs($this->admin)->get('/admin/pesanan')->assertOk();
        $this->actingAs($this->admin)->get('/admin/pembayaran')->assertOk();
        $this->actingAs($this->admin)->get('/admin/jadwal')->assertOk();
        $this->actingAs($this->admin)->get('/admin/kategori')->assertOk();
        $this->actingAs($this->admin)->get('/admin/dekorasi')->assertOk();
        $this->actingAs($this->admin)->get('/admin/laporan')->assertOk();
    }

    public function test_admin_confirms_an_order_and_locks_the_date(): void
    {
        $order = $this->makeOrder();
        $date = $order->event_date->format('Y-m-d');

        $this->actingAs($this->admin)
            ->patch('/admin/pesanan/'.$order->id.'/terima')
            ->assertSessionHas('success');

        $this->assertSame('dikonfirmasi', $order->fresh()->status);
        $this->assertFalse(Order::isDateAvailable($date));
    }

    public function test_admin_cannot_confirm_two_orders_on_the_same_date(): void
    {
        $date = now()->addDays(31)->toDateString();
        $first = $this->makeOrder('menunggu', $date);
        $second = $this->makeOrder('menunggu', $date);

        $this->actingAs($this->admin)->patch('/admin/pesanan/'.$first->id.'/terima');
        $this->actingAs($this->admin)->patch('/admin/pesanan/'.$second->id.'/terima')
            ->assertSessionHas('error');

        $this->assertSame('dikonfirmasi', $first->fresh()->status);
        $this->assertSame('menunggu', $second->fresh()->status);
    }

    public function test_admin_rejects_order_with_reason(): void
    {
        $order = $this->makeOrder();

        $this->actingAs($this->admin)->patch('/admin/pesanan/'.$order->id.'/tolak', [
            'admin_note' => 'Jadwal bentrok',
        ])->assertSessionHas('success');

        $this->assertSame('batal', $order->fresh()->status);
        $this->assertSame('Jadwal bentrok', $order->fresh()->admin_note);

        // Menolak tanpa alasan ditolak validasi
        $other = $this->makeOrder();
        $this->actingAs($this->admin)->patch('/admin/pesanan/'.$other->id.'/tolak', [])
            ->assertSessionHasErrors('admin_note');
    }

    public function test_payment_verification_updates_order_status(): void
    {
        $order = $this->makeOrder('dikonfirmasi');
        $payment = Payment::create([
            'order_id' => $order->id,
            'type' => 'dp',
            'amount' => $order->dp_amount,
            'proof_image' => 'payments/bukti.jpg',
            'status' => 'menunggu_verifikasi',
        ]);

        $this->actingAs($this->admin)
            ->patch('/admin/pembayaran/'.$payment->id.'/verifikasi', ['action' => 'terima'])
            ->assertSessionHas('success');

        $this->assertSame('diterima', $payment->fresh()->status);
        $this->assertSame('dp_dibayar', $order->fresh()->status);

        // Pelunasan sampai lunas
        $pelunasan = Payment::create([
            'order_id' => $order->id,
            'type' => 'pelunasan',
            'amount' => (float) $order->total_price - (float) $order->dp_amount,
            'proof_image' => 'payments/bukti2.jpg',
            'status' => 'menunggu_verifikasi',
        ]);

        $this->actingAs($this->admin)
            ->patch('/admin/pembayaran/'.$pelunasan->id.'/verifikasi', ['action' => 'terima']);

        $this->assertSame('lunas', $order->fresh()->status);
    }

    public function test_admin_marks_finished_order_as_selesai(): void
    {
        $order = $this->makeOrder('lunas');

        $this->actingAs($this->admin)
            ->patch('/admin/pesanan/'.$order->id.'/selesai')
            ->assertSessionHas('success');

        $this->assertSame('selesai', $order->fresh()->status);
    }

    public function test_admin_can_block_and_unblock_dates(): void
    {
        $date = now()->addDays(60)->toDateString();

        $this->actingAs($this->admin)->post('/admin/jadwal/blokir', [
            'date' => $date,
            'reason' => 'libur',
        ])->assertSessionHas('success');

        $this->assertFalse(Order::isDateAvailable($date));

        $blocked = BlockedDate::whereDate('date', $date)->first();
        $this->actingAs($this->admin)
            ->delete('/admin/jadwal/blokir/'.$blocked->id)
            ->assertSessionHas('success');

        $this->assertTrue(Order::isDateAvailable($date));
    }

    public function test_admin_can_crud_category(): void
    {
        $this->actingAs($this->admin)->post('/admin/kategori', [
            'name' => 'Prewedding',
            'description' => 'Dekorasi sesi foto prewedding.',
        ])->assertSessionHas('success');

        $category = Category::where('slug', 'prewedding')->first();
        $this->assertNotNull($category);

        $this->actingAs($this->admin)->put('/admin/kategori/'.$category->id, [
            'name' => 'Prewedding Plus',
            'description' => 'Diubah.',
        ])->assertSessionHas('success');

        $this->assertSame('Prewedding Plus', $category->fresh()->name);

        $this->actingAs($this->admin)->delete('/admin/kategori/'.$category->id)
            ->assertSessionHas('success');
        $this->assertNull(Category::find($category->id));
    }
}
