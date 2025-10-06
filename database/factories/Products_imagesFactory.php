<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Products_images>
 */
class Products_imagesFactory extends Factory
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
            'product_id' => \App\Models\Products::inRandomOrder()->first()->id ?? 1,
            'image_path' => $this->faker->imageUrl(640, 480, 'products', true,'Faker'),
            'is_primary' => $this->faker->boolean(20),
        ];
    }
}
