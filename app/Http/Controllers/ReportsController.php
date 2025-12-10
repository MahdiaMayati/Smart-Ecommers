<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ReportsController extends Controller

{
 public function lowStockProductsReport()
    {
        $products = Product::whereColumn('quantity', '<', 'min_stock')
                             ->orderBy('quantity', 'asc')
                             ->get([
                                 'id',
                                 'name',
                                 'quantity',
                                 'min_stock'
                             ]);

        return response()->json([
            'message' => 'Products currently below their minimum stock threshold.',
            'low_stock_products' => $products,
        ]);
    }



     public function lowStockReport()
    {

                $lowStockThreshold = 100;

        $products = Product::where('quantity', '<=', $lowStockThreshold)
                             ->orderBy('quantity', 'asc')
                             ->get([
                                 'id',
                                 'name',
                                 'quantity',
                                 'min_stock'
                             ]);

        $lowStock = $products->filter(fn ($p) => $p->quantity > 0);
        $outOfStock = $products->filter(fn ($p) => $p->quantity === 0);

        return response()->json([
            'low_stock_threshold' => $lowStockThreshold,
            'low_stock_products' => $lowStock, // كمية بين 1 و 100
            'out_of_stock_products' => $outOfStock, // كمية = 0
        ]);
    }

      public function getMovementHistory(Product $product ,$id)
    {
           $product = Product::findOrFail($id);

        $history = $product->movements()
                             ->with('user')
                             ->orderBy('created_at', 'desc')
                             ->get();

        return response()->json([
            'product' => $product->name,
            'history' => $history,
        ]);
    }


}
