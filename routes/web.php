<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/search', [FrontendController::class, 'search'])->name('search');
Route::get('/category/{category:slug}', [FrontendController::class, 'category'])->name('category.show');
Route::get('/city/{city:slug}', [FrontendController::class, 'city'])->name('city.show');
Route::get('/c/{city:slug}/{category:slug}', [FrontendController::class, 'cityCategory'])->name('city.category.show');
Route::get('/product/{product:slug}', [FrontendController::class, 'product'])->name('product.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');
    Route::get('/listings/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/listings', [ProductController::class, 'store'])->name('products.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::get('/products', [\App\Http\Controllers\Admin\DashboardController::class, 'products'])->name('products');
    Route::get('/products/{id}/edit', [\App\Http\Controllers\Admin\DashboardController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{id}', [\App\Http\Controllers\Admin\DashboardController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [\App\Http\Controllers\Admin\DashboardController::class, 'deleteProduct'])->name('products.delete');
    Route::post('/products/{id}/toggle', [\App\Http\Controllers\Admin\DashboardController::class, 'toggleStatus'])->name('products.toggle');

    // Users
    Route::get('/users', [\App\Http\Controllers\Admin\DashboardController::class, 'users'])->name('users');
    Route::delete('/users/{id}', [\App\Http\Controllers\Admin\DashboardController::class, 'deleteUser'])->name('users.delete');
    Route::post('/users/{id}/toggle-admin', [\App\Http\Controllers\Admin\DashboardController::class, 'toggleAdmin'])->name('users.toggle-admin');

    // Categories
    Route::get('/categories', [\App\Http\Controllers\Admin\DashboardController::class, 'categories'])->name('categories');
});

require __DIR__.'/auth.php';
