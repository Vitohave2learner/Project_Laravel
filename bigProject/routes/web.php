<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

// CUSTOMER CONTROLLERS
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\CustomerProductController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Customer\ProfileController;


// AUTH
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');


// ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Kategori
        Route::resource('categories', CategoryController::class);

        // Produk
        Route::resource('products', AdminProductController::class);

        // Pesanan
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])
            ->name('orders.update');

        // Pengguna
        Route::resource('users', UserController::class);
    });


// CUSTOMER
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Dashboard dan katalog
        Route::get('/dashboard', [CustomerProductController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/catalog', [CustomerProductController::class, 'index'])
            ->name('catalog.index');

        Route::get('/catalog/{id}', [CustomerProductController::class, 'show'])
            ->name('catalog.show');

        // Produk
        Route::get('/products', [CustomerProductController::class, 'index'])
            ->name('products.index');

        // Keranjang
        Route::get('/cart', [CartController::class, 'index'])
            ->name('cart.index');

        Route::post('/cart/{product}', [CartController::class, 'store'])
            ->name('cart.store');

        Route::patch('/cart/{cartItem}', [CartController::class, 'update'])
            ->name('cart.update');

        Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])
            ->name('cart.destroy');

        // Pesanan
        Route::get('/checkout', [OrderController::class, 'checkout'])
            ->name('checkout');

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::post('/orders', [OrderController::class, 'store'])
            ->name('orders.store');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])
            ->name('orders.cancel');

        // Review
        Route::get('/reviews', [ReviewController::class, 'index'])
            ->name('reviews.index');

        Route::get('/products/{product}/reviews/create', [ReviewController::class, 'create'])
            ->name('reviews.create');

        Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])
            ->name('reviews.store');

        Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])
            ->name('reviews.edit');

        Route::put('/reviews/{review}', [ReviewController::class, 'update'])
            ->name('reviews.update');

        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
            ->name('reviews.destroy');

        // Profil
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');
    });


// LOGOUT
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// HALAMAN UTAMA
Route::get('/', function () {

    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('customer.dashboard');

})->middleware('auth');
