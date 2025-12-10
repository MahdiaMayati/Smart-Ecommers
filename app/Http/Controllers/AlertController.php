<?php

namespace App\Http\Controllers;

use App\Models\Alert;

use Illuminate\Http\Request;

class AlertController extends Controller
{

    public function getActiveAlerts()
    {
    
        $activeAlerts = Alert::where('status', 'active')
                                  ->with('product:id,name,current_stock,min_stock')
                                  ->orderBy('created_at', 'desc')
                                  ->get();

        return response()->json([
            'status' => 'success',
            'count' => $activeAlerts->count(),
            'alerts' => $activeAlerts,
        ]);
    }
}

