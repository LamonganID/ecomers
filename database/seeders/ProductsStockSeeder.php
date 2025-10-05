<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Products;

class ProductsStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     // Update all existing products with random stock values
    //     $products = Products::all();

    //     foreach ($products as $product) {
    //         $product->update([
    //             'stock' => rand(0, 100) 
    //         ]);
    //     }

    //     $this->command->info('Updated stock for ' . $products->count() . ' products');
    // }
}
