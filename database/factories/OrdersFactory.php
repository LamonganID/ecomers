<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Orders>
 */
class OrdersFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? 1,
            'total_amount' => fake()->randomFloat(2, 10, 10000),
            'shipping_method' => fake()->randomElement(['standard', 'express', 'overnight']),
            'shipping_cost' => fake()->randomFloat(2, 5, 100),
            'status' => fake()->randomElement(['pending', 'processing', 'completed', 'cancelled', 'delivered', 'shipped','delivered']),
        ];
    }
}
