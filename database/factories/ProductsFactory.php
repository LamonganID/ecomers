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
        $name = fake()->word();
        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name) . '-' . fake()->unique()->numberBetween(1, 9999),
            'kodeproducts' => 'KD' . str_pad(fake()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'price' => fake()->randomFloat(2, 1, 100000),
            'description' => fake()->sentence(),
            'category_id' => Category::inRandomOrder()->first()->id ?? 1,
        ];
    }
}
