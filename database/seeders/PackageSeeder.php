<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            'silver' => [
                'name' => 'Paket Silver',
                'price' => 7500000,
                'description' => 'Paket dasar untuk pernikahan sederhana namun tetap elegan.',
                'facilities' => [
                    'Dekorasi pelaminan 4x3 m',
                    'Backdrop dengan bunga sintetis',
                    'Karpet pelaminan',
                    '2 vas bunga meja',
                    'Survei lokasi 1x',
                ],
            ],
            'gold' => [
                'name' => 'Paket Gold',
                'price' => 15000000,
                'description' => 'Paket populer dengan dekorasi lengkap dan bunga segar.',
                'facilities' => [
                    'Dekorasi pelaminan 6x4 m',
                    'Backdrop custom + bunga segar',
                    'Karpet & standing flower',
                    'Dekorasi meja tamu (10 meja)',
                    'Gazebo/entrance arch',
                    'Survei lokasi 2x',
                    'Tim dekorasi hari-H',
                ],
            ],
            'premium' => [
                'name' => 'Paket Premium',
                'price' => 30000000,
                'description' => 'Paket mewah dengan konsep desain eksklusif dan bunga import.',
                'facilities' => [
                    'Dekorasi pelaminan 8x5 m custom',
                    'Bunga segar import (mawar, anggrek)',
                    'Backdrop premium + LED lighting',
                    'Dekorasi lengkap meja tamu & buffet',
                    'Entrance arch & waiting area',
                    'Konsultasi desain unlimited',
                    'Survei lokasi + meeting 3x',
                    'Tim dekorasi senior hari-H',
                ],
            ],
        ];

        $vendors = Vendor::where('is_verified', true)->get();

        foreach ($vendors as $vendor) {
            foreach ($templates as $tier => $template) {
                Package::create([
                    'vendor_id' => $vendor->id,
                    'name' => $template['name'],
                    'tier' => $tier,
                    'price' => $template['price'],
                    'description' => $template['description'],
                    'facilities' => $template['facilities'],
                ]);
            }
        }
    }
}
