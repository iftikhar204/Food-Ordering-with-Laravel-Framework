<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            ['name' => 'Burger', 'description' => 'Delicious beef burger', 'price' => 5.99, 'image' => 'burger.jpg', 'category' => 'Fast Food'],
            ['name' => 'Pizza', 'description' => 'Cheesy pizza with toppings', 'price' => 8.99, 'image' => 'pizza.jpg', 'category' => 'Fast Food'],
            ['name' => 'Salad', 'description' => 'Healthy mixed salad', 'price' => 4.50, 'image' => 'salad.jpg', 'category' => 'Healthy'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}

