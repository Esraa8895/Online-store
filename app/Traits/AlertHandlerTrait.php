<?php

namespace App\Traits;

use App\Models\Alert;

trait AlertHandlerTrait
{

    public function checkLowStock($product)
{
   if ($product->stock_count <= $product->min_stock) {
            Alert::create([
                'product_id' => $product->id,
                'message'    => 'Stock is low for product: ' . $product->name,
                'status'     => 'open',
                'opened_at'  => now(),
            ]);
        }

}

   public function closeAlertIfResolved($product)
{

    if ($product->stock_count >= $product->min_stock) {

        Alert::where('product_id', $product->id)
            ->where('status', 'open')
            ->update([
                'status'     => 'closed',
                'closed_at'  => now(),
            ]);
    }
}

}


