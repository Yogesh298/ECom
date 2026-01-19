<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\StoreController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\AuthController;

/*
|--------------------------------------------------------------------------
| Storefront Routes (Public)
|--------------------------------------------------------------------------
*/
Route::get('/', [StoreController::class, 'home'])->name('store.home');
Route::get('/categories', [StoreController::class, 'categories'])->name('store.categories');
Route::get('/category/{slug}', [StoreController::class, 'category'])->name('store.category');
Route::get('/product/{slug}', [StoreController::class, 'product'])->name('store.product');

Route::get('/cart', [CartController::class, 'index'])->name('store.cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('store.cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('store.cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('store.cart.remove');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('store.login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('store.register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('store.logout');

// Protected Checkout Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [CartController::class, 'checkout'])->name('store.checkout');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->name('store.checkout.process');
    Route::get('/checkout/success', [CartController::class, 'checkoutSuccess'])->name('store.checkout.success');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes (Breeze - Blade)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('web.dashboard');
    })->name('dashboard');
});


/*
|--------------------------------------------------------------------------
| Breeze routes file
|--------------------------------------------------------------------------
*/
// require __DIR__ . '/auth.php';
require __DIR__.'/settings.php';
