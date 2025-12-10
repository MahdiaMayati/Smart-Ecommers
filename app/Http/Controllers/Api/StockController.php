<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Product;
use App\Models\StocTransactions;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use App\Services\StockAlertService;
use Illuminate\Http\Request;

class StockController extends Controller
{

public function stockIn(Request $request, $id)
{

   $product = Product::findOrFail($id);

    $request->validate([
        'amount' => 'required|integer|min:1',
        'notes' => 'nullable|string',
    ]);

    $amount = $request->input('amount');
    $notes = $request->input('notes');

        DB::beginTransaction();
        try {
            $product->increment('quantity', $amount);

            $product->movements()->create([
                'user_id' => 1,
                'type' => 'add',
                'amount' => $amount,
                'current_quantity' => $product->quantity,
                'notes' => $notes,
            ]);

            \App\Services\StockAlertService::checkAlerts($product);
            DB::commit();

            return response()->json([
                'message' => 'Quantity increased and movement recorded successfully.',
                'new_quantity' => $product->quantity,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to process stock in.'], 500);
        }
    }

    public function stockOut(Request $request, $id)
    {
    $product = Product::findOrFail($id);

    $request->validate([
        'amount' => 'required|integer|min:1',
        'notes' => 'nullable|string',
    ]);

    $amount = $request->input('amount');
    $notes = $request->input('notes');

    if ($product->quantity < $amount) {
         throw \Illuminate\Validation\ValidationException::withMessages([
             'amount' => "الكمية المطلوبة ($amount) تتجاوز المخزون الحالي ($product->quantity).",
         ]);
    }

    DB::beginTransaction();

    try {
        $product->quantity = $product->quantity - $amount;

        $product->save();

        $product->movements()->create([
             'user_id' => 1,
             'type' => 'subtract',
             'amount' => $amount,
             'current_stock_after' => $product->quantity,
             'notes' => $notes,
        ]);

        DB::commit();

        return response()->json([
            'message' => 'Quantity decreased and movement recorded successfully.',
            'new_quantity' => $product->quantity,
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
    return response()->json([
            'message' => 'Failed to process stock out.',
            'error_details' => $e->getMessage()
        ], 500);    }
        }

        public function processMovement(Request $request)
         {

        $product = Product::findOrFail($request->product_id);

        $quantity = $request->input('quantity');

        $product->current_stock = $product->current_stock + $quantity;
        $product->save();

       StocTransactions::create([
        'product_id' => $product->id,
        'user_id' => auth()->id(),
        'type' => ($quantity > 0) ? 'add' : 'subtract',
        'amount' => abs($quantity),
        'current_stock_after' => $product->current_stock,
    ]);

        \App\Services\StockAlertService::checkAlerts($product);
        return response()->json(['message' => 'Movement processed successfully']);
    }

    private function handleStockAlerts(Product $product): void
    {
        $currentQuantity = $product->quantity;
        $minStock = $product->min_stock;
        $activeAlert = $product->alerts()
                                ->where('status', 'active')
                                ->first();
        if ($currentQuantity < $minStock) {

            if (!$activeAlert) {
                Alert::create([
                    'product_id' => $product->id,
                    'status' => 'active',
                    'triggered_at' => now(),
                ]);
            }
        }

        elseif ($currentQuantity >= $minStock) {
            if ($activeAlert) {
                $activeAlert->update([
                    'status' => 'resolved',
                    'resolved_at' => now(),
                ]);
            }
        }

    }

    public function currentAlerts()
    {
        $alerts = Alert::where('status', 'active')
                             ->with('product:id,name,quantity,min_stock')
                             ->latest('triggered_at')
                             ->get();

        return response()->json([
            'message' => 'Current active stock alerts.',
            'active_alerts' => $alerts,
        ]);
    }

    // 🛑 اختبار صارم: طباعة Input مباشرة
    // dd([
    //     'Input Method' => $request->getMethod(),
    //     'Input Headers' => $request->headers->get('Content-Type'),
    //     'All Request Data' => $request->all(),
    //     'Specific Amount Check (Input)' => $request->input('amount'),
    //     'Specific Amount Check (Post)' => $request->post('amount'),
    //     'Specific Amount Check (Query)' => $request->query('amount'),
    // ]);
        // التحقق من صحة المدخلات
        // $request->validate([
        //     'amount' => 'required|integer|min:1',
        //     'notes' => 'nullable|string',
        // ]);
}
