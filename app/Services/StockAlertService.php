<?php
namespace App\Services;
use App\Models\Alert;
use App\Models\Product;


class StockAlertService
{
    public static function checkAlerts(Product $product): void
    {
        $minStock     = $product->min_stock;
        $currentStock = $product->current_stock;

        $activeAlert = Alert::where('product_id', $product->id)
                                 ->where('status', 'active')
                                 ->first();


        if ($currentStock < $minStock) {
            if (!$activeAlert) {
                Alert::create([
                    'product_id'   => $product->id,
                    'threshold'    => $minStock,
                    'status'       => 'active',
                ]);
            }
        }

        elseif ($currentStock >= $minStock) {
            if ($activeAlert) {
                $activeAlert->update([
                    'status'      => 'resolved',
                    'resolved_at' => now(),
                ]);
            }
        }
    }
}

