<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Wedding', 'description' => 'Dekorasi pernikahan lengkap: pelaminan, backdrop, dan area resepsi.'],
            ['name' => 'Lamaran', 'description' => 'Dekorasi lamaran dan seserahan dengan nuansa hangat.'],
            ['name' => 'Akad', 'description' => 'Dekorasi akad nikah yang khidmat dan sederhana.'],
            ['name' => 'Resepsi', 'description' => 'Dekorasi area resepsi, meja tamu, dan entrance.'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => Str::slug($category['name'])],
                $category + ['slug' => Str::slug($category['name'])]
            );
        }
    }
}
