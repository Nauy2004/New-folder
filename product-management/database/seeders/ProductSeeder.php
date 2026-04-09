<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        $products = [
            [
                'name' => 'iPhone 15',
                'price' => 999.99,
                'quantity' => 10,
                'category_id' => $categories[0]->id,
            ],
            [
                'name' => 'T-Shirt',
                'price' => 19.99,
                'quantity' => 50,
                'category_id' => $categories[1]->id,
            ],
            [
                'name' => 'Laravel Book',
                'price' => 29.99,
                'quantity' => 20,
                'category_id' => $categories[2]->id,
            ],
            // Add more...
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
