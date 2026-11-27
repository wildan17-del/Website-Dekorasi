<?php

namespace Tests\Feature;

use App\Models\Decoration;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDecorationManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_view_decoration_list(): void
    {
        $this->actingAs($this->admin())->get('/admin/dekorasi')->assertOk();
    }

    public function test_admin_can_create_decoration_with_uploaded_photo(): void
    {
        Storage::fake('public');
        $vendor = Vendor::factory()->create();
        $photo = UploadedFile::fake()->image('pelaminan.jpg', 800, 600);

        $response = $this->actingAs($this->admin())->post('/admin/dekorasi', [
            'vendor_id' => $vendor->id,
            'name' => 'Pelaminan Emas',
            'theme' => 'mewah',
            'description' => 'Dekorasi mewah dengan aksen emas',
            'price' => 25000000,
            'image' => $photo,
            'is_popular' => '1',
        ], ['Content-Type' => 'multipart/form-data']);

        $decoration = Decoration::first();

        $this->assertNotNull($decoration);
        $response->assertRedirect(route('admin.decorations.index'));
        $this->assertSame('Pelaminan Emas', $decoration->name);
        $this->assertTrue($decoration->is_popular);
        $this->assertNotNull($decoration->image);
        $this->assertStringStartsWith('decorations/', $decoration->image);
        Storage::disk('public')->assertExists($decoration->image);
        $this->assertStringContainsString('storage/decorations/', $decoration->imageUrl());
    }

    public function test_admin_can_create_decoration_without_photo(): void
    {
        $vendor = Vendor::factory()->create();

        $this->actingAs($this->admin())->post('/admin/dekorasi', [
            'vendor_id' => $vendor->id,
            'name' => 'Backdrop Minimalis',
            'theme' => 'minimalis',
            'price' => 4500000,
        ])->assertRedirect(route('admin.decorations.index'));

        $decoration = Decoration::first();
        $this->assertNull($decoration->image);
        $this->assertStringContainsString('dekor-minimalis.svg', $decoration->imageUrl());
    }

    public function test_admin_rejects_invalid_photo_upload(): void
    {
        $vendor = Vendor::factory()->create();
        $file = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $this->actingAs($this->admin())->post('/admin/dekorasi', [
            'vendor_id' => $vendor->id,
            'name' => 'Dekorasi Salah',
            'theme' => 'rustic',
            'price' => 1000000,
            'image' => $file,
        ], ['Content-Type' => 'multipart/form-data'])->assertSessionHasErrors('image');

        $this->assertSame(0, Decoration::count());
    }

    public function test_admin_can_replace_photo(): void
    {
        Storage::fake('public');
        $vendor = Vendor::factory()->create();
        $oldPhoto = UploadedFile::fake()->image('lama.jpg', 400, 300);

        $this->actingAs($this->admin())->post('/admin/dekorasi', [
            'vendor_id' => $vendor->id,
            'name' => 'Dekorasi Ganti Foto',
            'theme' => 'modern',
            'price' => 7000000,
            'image' => $oldPhoto,
        ], ['Content-Type' => 'multipart/form-data']);

        $decoration = Decoration::first();
        $oldPath = $decoration->image;
        Storage::disk('public')->assertExists($oldPath);

        $newPhoto = UploadedFile::fake()->image('baru.jpg', 500, 400);

        $this->actingAs($this->admin())->put("/admin/dekorasi/{$decoration->id}", [
            'vendor_id' => $vendor->id,
            'name' => 'Dekorasi Ganti Foto',
            'theme' => 'modern',
            'price' => 7500000,
            'image' => $newPhoto,
        ], ['Content-Type' => 'multipart/form-data'])->assertRedirect(route('admin.decorations.index'));

        $decoration->refresh();
        $this->assertNotEquals($oldPath, $decoration->image);
        Storage::disk('public')->assertExists($decoration->image);
        Storage::disk('public')->assertMissing($oldPath);
        $this->assertEquals(7500000, (int) $decoration->price);
    }

    public function test_admin_can_remove_photo(): void
    {
        Storage::fake('public');
        $vendor = Vendor::factory()->create();
        $photo = UploadedFile::fake()->image('hapus.jpg', 400, 300);

        $this->actingAs($this->admin())->post('/admin/dekorasi', [
            'vendor_id' => $vendor->id,
            'name' => 'Dekorasi Hapus Foto',
            'theme' => 'rustic',
            'price' => 6000000,
            'image' => $photo,
        ], ['Content-Type' => 'multipart/form-data']);

        $decoration = Decoration::first();
        $path = $decoration->image;

        $this->actingAs($this->admin())->put("/admin/dekorasi/{$decoration->id}", [
            'vendor_id' => $vendor->id,
            'name' => 'Dekorasi Hapus Foto',
            'theme' => 'rustic',
            'price' => 6000000,
            'remove_image' => '1',
        ])->assertRedirect(route('admin.decorations.index'));

        $this->assertNull($decoration->fresh()->image);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_vendor_can_upload_photo(): void
    {
        Storage::fake('public');
        $vendor = Vendor::factory()->create();
        $photo = UploadedFile::fake()->image('vendor-foto.jpg', 600, 400);

        $this->actingAs($vendor->user)->post('/vendor-dashboard/dekorasi', [
            'name' => 'Dekorasi Vendor',
            'theme' => 'tradisional',
            'price' => 9000000,
            'image' => $photo,
        ], ['Content-Type' => 'multipart/form-data'])->assertRedirect(route('vendor.decorations.index'));

        $decoration = Decoration::first();
        $this->assertNotNull($decoration->image);
        Storage::disk('public')->assertExists($decoration->image);
        $this->assertSame($vendor->id, $decoration->vendor_id);
    }

    public function test_guest_and_customer_cannot_create_decoration(): void
    {
        $this->post('/admin/dekorasi', [])->assertRedirect(route('login'));

        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->get('/admin/dekorasi/buat')->assertForbidden();
    }
}
