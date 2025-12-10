<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PrductController;
use App\Http\Controllers\ReportsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'

], function ($router) {
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/user-profile', [AuthController::class, 'userProfile']);

});

Route::middleware('api')->group(function () {

    Route::post('inventory/{id}/stock-in',[StockController::class, 'stockIn']);
    Route::post('inventory/{id}/stock-out',[StockController::class, 'stockOut']);
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
});

Route::get('inventory/low-stock-report', [ReportsController::class, 'lowStockReport']);
Route::get('inventory/low-stock-products', [ReportsController::class, 'lowStockProductsReport']);

Route::get('inventory/{id}/history', [ReportsController::class, 'getMovementHistory']);

Route::get('inventory/alerts', [StockController::class, 'currentAlerts']);

Route::get('stock-alerts/active', [AlertController::class, 'getActiveAlerts']);

Route::post('inventory/movement', [StockController::class,'processMovement']);

// Route::get('product', [PrductController::class, 'index']);
// Route::get('product', [PrductController::class, 'inde']);


