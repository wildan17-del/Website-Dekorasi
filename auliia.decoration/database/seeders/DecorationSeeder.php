<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Decoration;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DecorationSeeder extends Seeder
{
    public function run(): void
    {
        $decorations = [
            [
                'category' => 'Wedding',
                'name' => 'Paket Wedding Elegant White',
                'image' => 'decorations/wedding-elegant.jpg',
                'price' => 12500000,
                'dp_percent' => 30,
                'is_recommended' => true,
                'description' => "Backdrop putih dengan rangkaian bunga segar, kursi pelaminan ukir, standing flower, dan lampu gantung.\n\nSudah termasuk pemasangan dan pembongkaran tim dekorasi. Cocok untuk resepsi indoor dengan kapasitas hingga 500 tamu.",
            ],
            [
                'category' => 'Wedding',
                'name' => 'Paket Wedding Adat Jawa',
                'image' => 'decorations/wedding-adat.jpg',
                'price' => 15000000,
                'dp_percent' => 30,
                'is_recommended' => true,
                'description' => "Pelaminan adat Jawa dengan ukiran kayu jati, bunga melati, gantungan melati, dan kursi pelaminan klasik.\n\nTermasuk hiasan janur dan dekorasi area masuk tamu.",
            ],
            [
                'category' => 'Lamaran',
                'name' => 'Paket Lamaran Pastel Floral',
                'image' => 'decorations/lamaran-pastel.jpg',
                'price' => 6500000,
                'dp_percent' => 30,
                'is_recommended' => true,
                'description' => "Backdrop pastel dengan bunga segar peach dan pink, dekorasi meja seserahan, serta lampu hangat.\n\nTermasuk penataan ruang keluarga atau gedung kecil hingga 100 tamu.",
            ],
            [
                'category' => 'Lamaran',
                'name' => 'Paket Lamaran Pink Blossom',
                'image' => 'decorations/lamaran-pink.jpg',
                'price' => 5000000,
                'dp_percent' => 25,
                'is_recommended' => false,
                'description' => "Backdrop bunga pink dan ungu dengan dua kursi tamu, cocok untuk lamaran sederhana namun tetap cantik.\n\nTermasuk pemasangan H-1 sebelum acara.",
            ],
            [
                'category' => 'Akad',
                'name' => 'Paket Akad Nikah White Blue',
                'image' => 'decorations/akad-white.jpg',
                'price' => 8000000,
                'dp_percent' => 30,
                'is_recommended' => true,
                'description' => "Dekorasi akad nikah bernuansa putih biru: backdrop bunga, meja akad, kursi tamu, dan karpet.\n\nTermasuk penataan area wudhu dan tenda jika akad dilakukan di rumah.",
            ],
            [
                'category' => 'Resepsi',
                'name' => 'Paket Resepsi Classic White',
                'image' => 'decorations/resepsi-classic.jpg',
                'price' => 10000000,
                'dp_percent' => 30,
                'is_recommended' => false,
                'description' => "Dekorasi resepsi klasik putih dengan panel backdrop, chandelier, meja tamu, dan jalur entrance berbunga.\n\nCocok untuk gedung serbaguna maupun ballroom hotel.",
            ],
        ];

        foreach ($decorations as $item) {
            $category = Category::where('slug', Str::slug($item['category']))->first();
            if (! $category) {
                continue;
            }

            $image = $item['image'];
            if (! file_exists(storage_path('app/public/'.$image))) {
                $image = null;
            }

            Decoration::firstOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'dp_percent' => $item['dp_percent'],
                    'image' => $image,
                    'is_recommended' => $item['is_recommended'],
                    'is_active' => true,
                ]
            );
        }
    }
}
