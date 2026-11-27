<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vendor>
 */
class VendorFactory extends Factory
{
    protected $model = Vendor::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'vendor']),
            'shop_name' => fake()->company().' Decor',
            'description' => fake()->sentence(12),
            'city' => fake()->city(),
            'phone' => fake()->numerify('08##########'),
            'address' => fake()->address(),
            'logo' => null,
            'is_verified' => true,
            'rating' => 0,
            'total_reviews' => 0,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['is_verified' => false]);
    }
}
