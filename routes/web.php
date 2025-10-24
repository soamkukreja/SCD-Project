<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController; // Your website controller
use App\Http\Controllers\CartController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| These routes handle your Frosty Delights website pages.
| Keep Laravel’s default auth routes (if installed) below these.
|--------------------------------------------------------------------------
*/

// 🌟 Frosty Delights Routes
Route::get('/', [PageController::class, 'home'])->name('home');             // Home page
Route::get('/menu', [PageController::class, 'menu'])->name('menu');         // Menu (6 flavors)
Route::get('/product/{slug}', [PageController::class, 'product'])->name('product.show'); // Product details
Route::get('/about', [PageController::class, 'about'])->name('about');      // About page
Route::get('/contact', [PageController::class, 'contact'])->name('contact'); // Contact page
// 🛒 Cart Routes
Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/checkout', [\App\Http\Controllers\CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');




// 🌟 (Optional) Keep default Laravel Breeze / Jetstream routes below
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
