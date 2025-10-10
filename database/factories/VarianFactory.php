<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Varian>
 */
class VarianFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'size' => $this->faker->randomElement(['S', 'M', 'L', 'XL', 'XXL']),
            'color' => $this->faker->colorName(),
            'stock' => $this->faker->numberBetween(1, 1000),
            'price' => fake()->randomFloat(2, 1, 100000),
            'product_id' => \App\Models\Products::inRandomOrder()->first()->id ?? 1,
        ];
    }
}
