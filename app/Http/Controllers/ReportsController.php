<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockTransaction;


class ReportsController extends Controller
{
public function stockLevels()
{
    $products = Product::select('id', 'name', 'stock_count', 'min_stock')
                ->paginate(10);

    return response()->json([
        'report_type' => 'current_stock_levels',
        'data' => $products
    ]);
}


  public function lowOrOutOfStock()
{
    $products = Product::whereColumn('stock_count', '<=', 'min_stock')
                        ->select('id', 'name', 'stock_count', 'min_stock')
                        ->get();

    return response()->json([
        'report_type' => 'low_or_out_of_stock',
        'data' => $products
    ]);
}


    public function productHistory(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $product = Product::with('stockTransactions')->findOrFail($request->product_id);

        return response()->json([
            'report_type' => 'product_stock_history',
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'current_stock' => $product->stock_count
            ],
            'history' => $product->stockTransactions->sortByDesc('created_at')->values()
        ]);
    }
}
