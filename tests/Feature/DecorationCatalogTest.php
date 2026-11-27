<?php

namespace Tests\Feature;

use App\Models\Decoration;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DecorationCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function decoration(Vendor $vendor, string $name, string $category): Decoration
    {
        return Decoration::create([
            'vendor_id' => $vendor->id,
            'name' => $name,
            'theme' => 'minimalis',
            'category' => $category,
            'description' => 'Dekorasi '.$name,
            'price' => 5000000,
            'image' => null,
            'is_popular' => false,
        ]);
    }

    public function test_catalog_can_be_filtered_by_category(): void
    {
        $vendor = Vendor::factory()->create();
        $this->decoration($vendor, 'Pelaminan Akad', 'pernikahan');
        $this->decoration($vendor, 'Backdrop Lamaran', 'lamaran');
        $this->decoration($vendor, 'Stage Wisuda', 'wisuda');

        $this->get('/katalog?category=lamaran')
            ->assertOk()
            ->assertSee('Backdrop Lamaran')
            ->assertDontSee('Pelaminan Akad')
            ->assertDontSee('Stage Wisuda');
    }

    public function test_catalog_category_buttons_are_shown(): void
    {
        $this->get('/katalog')
            ->assertOk()
            ->assertSee('Pernikahan')
            ->assertSee('Lamaran')
            ->assertSee('Wisuda');
    }

    public function test_related_decorations_share_the_same_category(): void
    {
        $vendor = Vendor::factory()->create();
        $lamaran = $this->decoration($vendor, 'Backdrop Lamaran', 'lamaran');
        $this->decoration($vendor, 'Meja Lamaran', 'lamaran');
        $this->decoration($vendor, 'Pelaminan Akad', 'pernikahan');

        $this->get(route('decorations.show', $lamaran))
            ->assertOk()
            ->assertSee('Meja Lamaran')
            ->assertDontSee('Pelaminan Akad');
    }
}
