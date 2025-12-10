<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $categories = Category::all();

        foreach ($categories as $category) {
            for ($i = 1; $i <= 5; $i++) {
                Product::create([
                    'name'        => $category->name . " Product $i",
                    'description' => "Description for $category->name Product $i",
                    'price'       => rand(10, 100),
                    'stock_count' => rand(0, 50),
                    'min_stock'   => 5,
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}
