<?php

namespace Tests\Feature;

use App\Models\BlockedDate;
use App\Models\Category;
use App\Models\Decoration;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function makeDecoration(array $attributes = []): Decoration
    {
        $category = Category::firstOrCreate(
            ['slug' => 'wedding'],
            ['name' => 'Wedding', 'description' => 'Dekorasi pernikahan']
        );

        return Decoration::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Paket Wedding Test',
            'description' => 'Deskripsi paket dekorasi untuk pengujian.',
            'price' => 10000000,
            'dp_percent' => 30,
            'is_active' => true,
        ], $attributes));
    }

    public function test_home_page_displays_recommended_decorations(): void
    {
        $this->makeDecoration(['is_recommended' => true]);

        $this->get('/')->assertOk()->assertSee('Paket Wedding Test');
    }

    public function test_katalog_can_be_filtered_by_category_and_price(): void
    {
        $this->makeDecoration();

        $this->get('/dekorasi?kategori=wedding&harga_max=20000000')->assertOk()->assertSee('Paket Wedding Test');
        $this->get('/dekorasi?harga_max=100')->assertOk()->assertDontSee('Paket Wedding Test');
    }

    public function test_detail_page_uses_slug_and_hides_inactive_decoration(): void
    {
        $decoration = $this->makeDecoration();

        $this->get('/dekorasi/'.$decoration->slug)->assertOk()->assertSee('Paket Wedding Test');

        $decoration->update(['is_active' => false]);

        $this->get('/dekorasi/'.$decoration->slug)->assertNotFound();
    }

    public function test_category_route_redirects_to_filtered_katalog(): void
    {
        $this->makeDecoration();

        $this->get('/kategori/wedding')->assertRedirect(route('decorations.index', ['kategori' => 'wedding']));
    }

    public function test_date_availability_api(): void
    {
        $this->makeDecoration();

        $free = now()->addDays(40)->toDateString();
        $this->getJson('/api/cek-tanggal?date='.$free)
            ->assertOk()
            ->assertJsonPath('available', true);

        // Diblokir admin
        BlockedDate::create(['date' => now()->addDays(41)->toDateString(), 'reason' => 'libur']);
        $this->getJson('/api/cek-tanggal?date='.now()->addDays(41)->toDateString())
            ->assertOk()
            ->assertJsonPath('available', false);

        // Terkunci pesanan lain
        $user = User::factory()->create();
        $decoration = $this->makeDecoration();
        $booked = now()->addDays(42)->toDateString();
        Order::create([
            'order_code' => 'ORD-TEST-001',
            'user_id' => $user->id,
            'decoration_id' => $decoration->id,
            'event_date' => $booked,
            'event_location' => 'Magelang',
            'total_price' => $decoration->price,
            'dp_amount' => $decoration->dp_amount,
            'status' => 'dikonfirmasi',
        ]);

        $this->getJson('/api/cek-tanggal?date='.$booked)
            ->assertOk()
            ->assertJsonPath('available', false);
    }

    public function test_date_availability_api_requires_date(): void
    {
        $this->getJson('/api/cek-tanggal')->assertStatus(422);
    }
}
