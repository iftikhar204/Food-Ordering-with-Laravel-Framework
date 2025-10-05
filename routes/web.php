<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;
// use Illuminate\Support\Facades\Session; // No longer needed here directly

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

// Removed the problematic middleware definition.
// The cart count update for navigation will now be handled by a View Composer.

// Frontend Routes
Route::get('/', [FoodController::class, 'home'])->name('home');
Route::get('/menu', [FoodController::class, 'menu'])->name('menu');
Route::get('/contact', [FoodController::class, 'contact'])->name('contact');
Route::post('/contact', [FoodController::class, 'submitContactForm'])->name('contact.submit');

// Cart & Checkout Routes
Route::get('/cart', [CartController::class, 'cart'])->name('cart');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'updateCartQuantity'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::post('/place-order', [CartController::class, 'placeOrder'])->name('place.order');
Route::get('/order-confirmation/{order}', [CartController::class, 'orderConfirmation'])->name('order.confirmation');
Route::get('/my-orders', [CartController::class, 'showOrders'])->name('orders.index');
Route::post('/order/{order}/cancel', [CartController::class, 'cancelOrder'])->name('order.cancel');
Route::delete('/order/{order}/delete', [CartController::class, 'deleteOrder'])->name('order.delete');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.submit'); // Keep the name as 'contact.submit'
// Authentication Routes (uncomment if you add Laravel Auth, e.g., Breeze or Jetstream)
// Auth::routes();
