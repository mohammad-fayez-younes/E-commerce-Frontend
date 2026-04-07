<?php

use App\Http\Controllers\auth\ForgotPasswordAuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\auth\GoogleAuthController;
use App\Http\Controllers\auth\LoginAuthController;
use App\Http\Controllers\auth\LogoutAuthController;
use App\Http\Controllers\auth\RegisterAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

//================ Admin Routes ============================
Route::middleware(['check.admin', 'check.login'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::controller(CustomersController::class)->group(function () {
        Route::get('/customers', 'index')->name('customers.index');
        Route::patch('/customers.update.role/{id}', 'updateRole')->name('customers.update.role');
    });

    Route::get('/categories-table', [CategoryController::class, 'categoriesTable'])->name('categories.table');
    Route::resource('/categories', CategoryController::class)->except(['index']);

    Route::get('/products-table', [ProductController::class, 'productsTable'])->name('products.table');
    Route::resource('/products', ProductController::class)->except(['index', 'show']);

    Route::resource('orders', OrderController::class)->only(['index', 'destroy']);

    Route::resource('/reviews', ReviewController::class)->only(['index', 'destroy']);
});

//================ Public Routes ============================
Route::controller(CategoryController::class)->group(function () {
    Route::get('/', 'allCategories')->name('welcome');
    Route::get('/shop', 'index')->name('categories.index');
});

Route::resource('/products', ProductController::class)->only(['index', 'show']);

Route::view('/404', '404')->name('404');

Route::get('test', function () {
    session()->forget(['token', 'user', 'image']);
    return back();
});

Route::fallback(function () {
    return redirect()->route('404');
});

//================ Authenticated User Routes =================
Route::middleware('check.login')->group(function () {

    Route::resource('/reviews', ReviewController::class)->only(['create', 'store']);

    Route::resource('/customers', CustomersController::class)->only(['update', 'destroy']);

    Route::resource('/orders', OrderController::class)->except(['index', 'create']);

    Route::controller(OrderController::class)->group(function () {
        Route::get('/my-orders', 'myOrders')->name('my-orders');
        Route::get('/checkout', 'create')->name('checkout');
    });

    Route::view('/profile', 'auth.profile')->name('profile');

    Route::post('/logout', LogoutAuthController::class)->name('logout');
});

//================ Guest Routes ============================
Route::middleware('check.guest')->group(function () {

    Route::controller(RegisterAuthController::class)->group(function () {
        Route::get('/register', 'showRegisterForm')->name('register.form');
        Route::post('/register', 'register')->name('register');
    });

    Route::controller(LoginAuthController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login.form');
        Route::post('/login', 'login')->name('login');
    });

    Route::controller(GoogleAuthController::class)->group(function () {
        Route::get('/auth/google', 'redirect')->name('google.redirect');
        Route::get('/auth/google/callback', 'callback')->name('google.callback');
    });

    Route::controller(ForgotPasswordAuthController::class)->group(function () {
        Route::get('/forgot-password', 'showForgotPasswordForm')->name('forgot.password.form');
        Route::post('/forgot-password', 'forgotPassword')->name('forgot.password');
    });
});

// =========================================================
