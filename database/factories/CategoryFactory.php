<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement(['Kemeja', 'Celana', 'Kaos', 'Sepatu']);
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'path_gambar' => fake()->imageUrl(150, 150, 'categories', true),
        ];
    }
}
