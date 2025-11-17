<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Usercontroller;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;



use App\Http\Controllers\Usercontroller\ProductsController;



Route::get('/', function () {
    return view('dashboard');
});




    Route::get('/register', [Authcontroller::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [Authcontroller::class, 'register'])->name('register.submit');
    Route::get('/login', [Authcontroller::class, 'showLoginForm'])->name('login');
    Route::post('/login', [Authcontroller::class, 'loginProcess'])->name('login.submit');
     Route::get('/dasboard', [Authcontroller::class, 'showLoginForm'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
   //  Route::get('/dashboard', [Authcontroller::class, 'loginProcess'])->name('dashboard');


// Public / User access
Route::get('/products', [ProductController::class, 'index']);

// Admin access
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products', [ProductController::class, 'store']);
Route::get('/products/{id}/edit', [ProductController::class, 'edit']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);
Route::get('/products/{id}/edit-panel', [ProductController::class, 'editPanel']);





  Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');


    Route::post('/order/place', [OrderController::class, 'placeOrder'])->name('order.place');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');


  Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');





  // Show all products to users (Frontend)
Route::get('/home', [ProductsController::class, 'index'])->name('home');
Route::post('/orders/place', [OrderController::class, 'placeOrder'])
     ->name('orders.place')->middleware('auth');
