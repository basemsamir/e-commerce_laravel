<?php

use App\Http\Controllers\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// The pages send the user's api_token in a "user_token" field (see config/auth.php).
Route::middleware('auth:api')->group(function () {
    Route::post('/cart/add', [CartController::class, 'store_item'])->name('api.cart.add');
    Route::delete('/cart/delete', [CartController::class, 'delete_item'])->name('api.cart.delete');
});
