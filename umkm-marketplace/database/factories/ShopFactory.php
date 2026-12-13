<?php

namespace Database\Factories;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shop>
 */
class ShopFactory extends Factory
{
    protected $model = Shop::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create(['role' => 'penjual']),
            'name' => fake()->company().' Store',
            'slug' => fake()->unique()->slug(2).'-'.fake()->numerify('####'),
            'description' => fake()->sentence(),
            'address' => fake()->address(),
            'city' => fake()->city(),
            'postal_code' => fake()->numerify('#####'),
            'phone' => '0812'.fake()->numerify('########'),
        ];
    }
}
