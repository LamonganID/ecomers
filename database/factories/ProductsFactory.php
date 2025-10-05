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
        $category = Category::inRandomOrder()->first();
        $productNames = [
            'Kemeja' => ['Kemeja Formal', 'Kemeja Kasual', 'Kemeja Batik', 'Kemeja Polos'],
            'Celana' => ['Celana Jeans', 'Celana Chinos', 'Celana Pendek', 'Celana Panjang'],
            'Kaos' => ['Kaos Oblong', 'Kaos V-Neck', 'Kaos Polos', 'Kaos Bergambar'],
            'Sepatu' => ['Sepatu Sneakers', 'Sepatu Boots', 'Sepatu Formal', 'Sepatu Sport'],
        ];
        $name = fake()->randomElement($productNames[$category->name] ?? ['Produk']);
        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name) . '-' . fake()->unique()->numberBetween(1, 9999),
            'kodeproducts' => 'KD' . str_pad(fake()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'price' => fake()->randomFloat(2, 1, 100000),
            // 'stock' => fake()->numberBetween(1, 999),
            'description' => fake()->sentence(),
            'category_id' => $category->id,
        ];
    }
}
