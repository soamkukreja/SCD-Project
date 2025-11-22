<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/product/{slug}', [PageController::class, 'product'])->name('product.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

/*
|--------------------------------------------------------------------------
| Cart Routes
|--------------------------------------------------------------------------
*/
Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});

/*
|--------------------------------------------------------------------------
| Admin Login Routes (Fixed Email & Password)
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('pages.login'); // login.blade.php
})->name('login');

Route::post('/login', function (Request $request) {
    $email = $request->input('email');
    $password = $request->input('password');

    if ($email === 'admin@example.com' && $password === '12345') {
        session(['admin_logged_in' => true]);
        return redirect()->route('admin.products.index');
    }

    return back()->with('error', 'Incorrect email or password!');
})->name('login.submit');

Route::get('/logout', function () {
    session()->forget('admin_logged_in');
    return redirect()->route('home')->with('success', 'Logged out successfully!');
})->name('logout');


/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Protected by Session)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    // Admin products list
    Route::get('/products', function () {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Please login first!');
        }
        return app(ProductController::class)->index();
    })->name('admin.products.index');

    // Create product
    Route::get('/products/create', function () {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Please login first!');
        }
        return app(ProductController::class)->create();
    })->name('admin.products.create');

    // Store product
    Route::post('/products', function (Request $request) {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Please login first!');
        }
        return app(ProductController::class)->store($request);
    })->name('admin.products.store');

    // Edit product
    Route::get('/products/{id}/edit', function ($id) {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Please login first!');
        }
        return app(ProductController::class)->edit($id);
    })->name('admin.products.edit');

    // Update product
    Route::put('/products/{id}', function (Request $request, $id) {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Please login first!');
        }
        return app(ProductController::class)->update($request, $id);
    })->name('admin.products.update');

    // Delete product
    Route::delete('/products/{id}', function ($id) {
        if (!session('admin_logged_in')) {
            return redirect()->route('login')->with('error', 'Please login first!');
        }
        return app(ProductController::class)->destroy($id);
    })->name('admin.products.destroy');

});
