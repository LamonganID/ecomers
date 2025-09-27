<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CartItems>
 */
class CartItemsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'cart_id' => \App\Models\Carts::inRandomOrder()->first()->id ?? 1,
            'product_id' => \App\Models\Products::inRandomOrder()->first()->id ?? 1,
            'varians_id' => \App\Models\Varian::inRandomOrder()->first()->id ?? 1,
            'quantity' => fake()->numberBetween(1, 5),
        ];
    }
}
