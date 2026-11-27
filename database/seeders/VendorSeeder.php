<?php

namespace Database\Seeders;

use App\Models\Decoration;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            [
                'name' => 'Auliia Decoration',
                'email' => 'vendor@auliia.id',
                'city' => 'Magelang',
                'description' => 'Jasa dekorasi pernikahan profesional di Magelang. Melayani dekorasi pelaminan, backdrop, entrance, dan dekorasi lengkap dari konsep hingga hari-H, dengan tim dekorasi berpengalaman dan survei lokasi gratis.',
                'verified' => true,
                'rating' => 4.80,
                'reviews' => 42,
            ],
        ];

        foreach ($vendors as $index => $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => 'password',
                'role' => 'vendor',
                'phone' => '0812345678'.($index + 10),
            ]);

            $vendor = Vendor::create([
                'user_id' => $user->id,
                'shop_name' => $data['name'],
                'description' => $data['description'],
                'city' => $data['city'],
                'phone' => $user->phone,
                'address' => $data['city'].', Indonesia',
                'is_verified' => $data['verified'],
                'rating' => $data['rating'],
                'total_reviews' => $data['reviews'],
            ]);

            $this->seedDecorations($vendor);
        }
    }

    private function seedDecorations(Vendor $vendor): void
    {
        $themes = ['minimalis', 'modern', 'tradisional', 'rustic', 'mewah'];
        $names = [
            'minimalis' => 'Pelaminan Minimalis Putih',
            'modern' => 'Backdrop Modern Geometris',
            'tradisional' => 'Gebyok Pelaminan Adat',
            'rustic' => 'Rustic Wooden Stage',
            'mewah' => 'Royal Gold Wedding Stage',
        ];

        foreach ($themes as $theme) {
            $basePrice = match ($theme) {
                'minimalis' => 4500000,
                'modern' => 6500000,
                'tradisional' => 8500000,
                'rustic' => 7500000,
                'mewah' => 15000000,
            };

            $category = match ($theme) {
                'modern' => 'lamaran',
                'rustic' => 'wisuda',
                default => 'pernikahan',
            };

            Decoration::create([
                'vendor_id' => $vendor->id,
                'name' => $names[$theme],
                'theme' => $theme,
                'category' => $category,
                'description' => 'Dekorasi tema '.$theme.' lengkap dengan pelaminan, backdrop, karpet, vas bunga, dan pencahayaan. Harga sudah termasuk survei lokasi dan bongkar-pasang.',
                'price' => $basePrice,
                'image' => null,
                'is_popular' => in_array($theme, ['modern', 'rustic', 'mewah'], true),
            ]);
        }
    }
}
