<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Package>
 */
class PackageFactory extends Factory
{
    protected $model = Package::class;

    public function definition(): array
    {
        return [
            'vendor_id' => Vendor::factory(),
            'name' => 'Paket '.fake()->randomElement(['Silver', 'Gold', 'Premium']),
            'tier' => fake()->randomElement(['silver', 'gold', 'premium']),
            'price' => fake()->numberBetween(5000000, 30000000),
            'description' => fake()->sentence(10),
            'facilities' => ['Dekorasi pelaminan', 'Bunga segar', 'Tim hari-H'],
        ];
    }
}
