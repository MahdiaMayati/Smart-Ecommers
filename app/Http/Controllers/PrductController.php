<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PrductController extends Controller
{
 public function index()
{
    $products = Product::with('category:id,name')->get();
    return response()->json($products);
}


    public function inde(Request $request)
    {        $query = Product::with('category');

        if ($request->has('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }

        $products = $query->get();
        
        return response()->json($products);
    }
}
