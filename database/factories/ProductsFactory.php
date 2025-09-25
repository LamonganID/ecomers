<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Products>
 */
class ProductsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'kodeproducts' => 'KD' . str_pad(fake()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'price' => fake()->randomFloat(2, 1, 100000),
            'description' => fake()->sentence(),
            'path_gambar' => 'https://via.placeholder.com/150',
            'category_id' => Category::inRandomOrder()->first()->id ?? 1,
        ];
    }
}
