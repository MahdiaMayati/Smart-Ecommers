<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\Createalert;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return response()->json($products, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name',
            'quantity' => 'nullable|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

         $product = Product::create($request->all());
         return response()->json($product, 201);

    //  dd($request->all()) هنا لتفقد البيانات المرسلة
    //     dd($request->all());

    //     try {
    //     $product = Product::create($request->all());
    //     return response()->json($product, 201);
    // } catch (\Exception $e) {
    //     // إذا فشل، أظهر الخطأ الفعلي
    //     return response()->json([
    //         'message' => 'Failed to create product.',
    //         'error' => $e->getMessage() // سيعطينا رسالة الخطأ SQL الحقيقية
    //     ], 500);
    // }

    }
    public function show(Product $product)
    {
        return response()->json($product->load('category'), 200);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('products')->ignore($product->id)],
            'quantity' => 'nullable|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update($request->all());
        return response()->json($product, 200);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(null, 204);
    }
}
