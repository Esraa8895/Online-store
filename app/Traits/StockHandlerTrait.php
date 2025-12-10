<?php

namespace App\Traits;

use App\Models\Product;
use App\Models\Stock_Transaction;

trait StockHandlerTrait
{
    public function addStock(Product $product, $qty, $note = null)
    {
        $product->increment('stock_count', $qty);

        Stock_Transaction::create([
            'product_id' => $product->id,
            'type'       => 'IN',
            'quantity'   => $qty,
            'note'       => $note,
        ]);

        return $product->fresh();
    }

    public function removeStock(Product $product, $qty, $note = null)
    {
        if ($product->stock_count < $qty) {
            return false;
        }

        $product->decrement('stock_count', $qty);

        Stock_Transaction::create([
            'product_id' => $product->id,
            'type'       => 'OUT',
            'quantity'   => $qty,
            'note'       => $note,
        ]);

        return $product->fresh();
    }
}

