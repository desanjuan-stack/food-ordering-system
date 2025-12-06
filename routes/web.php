<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Middleware\IsAdmin;

// ---------------- User Routes ----------------
Route::get('/', [FoodController::class, 'index'])->name('home');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------------- Order Modal (NEW) ----------------
// This loads the modal using PHP (no javascript needed)
Route::get('/order-modal/{id}', [OrderController::class, 'orderModal'])
    ->name('order.modal');

// ---------------- Buy Now (NEW) ----------------
// Redirects directly to checkout page
Route::get('/buy-now/{id}', [OrderController::class, 'buyNow'])
    ->name('buy.now');

// ---------------- Protected Order Routes ----------------
Route::middleware('auth')->group(function () {

    Route::get('/checkout/{id}', [OrderController::class, 'checkout'])
         ->name('order.checkout');

    Route::post('/order/{id}', [OrderController::class, 'placeOrder'])
         ->name('order.store');

});

// ---------------- Cart Routes ----------------
Route::middleware('auth')->group(function () {

    Route::get('/cart', [CartController::class, 'index'])
         ->name('cart.index');

    Route::post('/cart/add/{id}', [CartController::class, 'add'])
         ->name('cart.add');

    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])
         ->name('cart.remove');

});

// ---------------- Admin Routes ----------------
Route::middleware(['auth', IsAdmin::class])->group(function () {

    // FIX 1: Change 'index' to 'dashboard' to match the AdminController method
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
         ->name('admin.dashboard');

    // FIX 2: Change method from POST to PATCH and correct the route name to match Blade
    Route::patch('/admin/order/{order}/status', [AdminController::class, 'updateStatus'])
         ->name('admin.order.update_status');

    // Food CRUD
    Route::get('/admin/food', [FoodController::class, 'adminIndex'])->name('admin.food.index');
    Route::get('/admin/food/create', [FoodController::class, 'create'])->name('admin.food.create');
    Route::post('/admin/food/store', [FoodController::class, 'store'])->name('admin.food.store');
    Route::get('/admin/food/{food}/edit', [FoodController::class, 'edit'])->name('admin.food.edit');
    // Using put/patch for updates is generally better than post
    Route::put('/admin/food/{food}', [FoodController::class, 'update'])->name('admin.food.update'); 
    Route::delete('/admin/food/{food}', [FoodController::class, 'destroy'])->name('admin.food.destroy');

});