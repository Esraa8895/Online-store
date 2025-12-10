<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Stock_Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StockTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $products = Product::all();

        foreach ($products as $product) {
            $stockOps = rand(2, 5);

            for ($i = 0; $i < $stockOps; $i++) {
                $type = rand(0, 1) ? 'IN' : 'OUT';
                $qty = rand(1, 10);


                if ($type === 'OUT' && $qty > $product->stock_count) {
                    $type = 'IN';
                }

                if ($type === 'IN') {
                    $product->increment('stock_count', $qty);
                } else {
                    $product->decrement('stock_count', $qty);
                }

                Stock_Transaction::create([
                    'product_id' => $product->id,
                    'type'       => $type,
                    'quantity'   => $qty,
                    'note'       => "$type operation for seeding",
                ]);
            }
        }
    }
}
