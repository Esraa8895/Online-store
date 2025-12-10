<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockRequest;
use App\Models\Product;
use App\Models\Stock_Transaction;
use App\Traits\StockHandlerTrait;
use App\Traits\AlertHandlerTrait;

class StockTransactionsController extends Controller
{
    use StockHandlerTrait, AlertHandlerTrait;

    public function stockIn(StockRequest $request)
    {
        $product = Product::findOrFail($request->product_id);

        $updatedProduct = $this->addStock($product, $request->quantity, $request->note);

        $this->closeAlertIfResolved($updatedProduct);

        return response()->json([
            'message' => 'Stock added successfully',
            'product' => $updatedProduct
        ]);
    }

    public function stockOut(StockRequest $request)
    {
        $product = Product::findOrFail($request->product_id);

        $updatedProduct = $this->removeStock($product, $request->quantity, $request->note);

        if (!$updatedProduct) {
            return response()->json([
                'message' => 'Cannot remove stock: quantity exceeds available stock.'
            ], 400);
        }

        $this->checkLowStock($updatedProduct);

        return response()->json([
            'message' => 'Stock removed successfully',
            'product' => $updatedProduct
        ]);
    }


    public function history($product_id)
    {
        $history = Stock_Transaction::where('product_id', $product_id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json([
            'product_id' => $product_id,
            'history'    => $history
        ]);
    }
}


