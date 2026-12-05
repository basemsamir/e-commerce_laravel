<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('auth', [HomeController::class, 'show_auth'])->name('home.auth')->middleware('guest');
Route::get('events', [HomeController::class, 'show_events'])->name('home.events');
Route::get('bestdeals', [HomeController::class, 'show_bestdeals'])->name('home.bestdeals');
Route::get('services', [HomeController::class, 'show_services'])->name('home.services');
Route::get('contactus', [HomeController::class, 'show_contactUS'])->name('home.contactus');
// Same URL as the GET route above, so route('home.contactus') works for the form too.
// (Route names must be unique for `php artisan route:cache`.)
Route::post('contactus', [HomeController::class, 'send_mail']);
Route::get('category/{id}', [HomeController::class, 'show_category'])->name('category.show');

// Authentication routes (provided by laravel/ui).
Route::auth();

Route::resource('product', ProductController::class);
Route::post('/', [ProductController::class, 'search_product'])->name('home.searchProduct');
Route::get('cart', [CartController::class, 'index'])->name('cart.index')->middleware('auth');
// Route::get('cart/add/{product_id}', [CartController::class, 'add'])->name('cart.add');
Route::get('cart/show', [CartController::class, 'show'])->name('cart.show');
