<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceCatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('google.callback');

Route::get('/', [ProductCatalogController::class, 'index'])->name('home');
Route::get('/productos', [ProductCatalogController::class, 'index'])->name('products.index');
Route::get('/productos/{product:slug}', [ProductCatalogController::class, 'show'])->name('products.show');

Route::get('/servicios', [ServiceCatalogController::class, 'index'])->name('services.index');
Route::get('/servicios/{service:slug}', [ServiceCatalogController::class, 'show'])->name('services.show');

Route::get('/buscar/sugerencias', [SearchController::class, 'suggest'])->name('search.suggest');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/ayuda', [HelpController::class, 'index'])->name('help');

    Route::middleware('cliente')->group(function () {
        Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
        Route::post('/carrito', [CartController::class, 'store'])->name('cart.store');
        Route::patch('/carrito/{cartItem}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/carrito/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
    });

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/categorias', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categorias', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('/categorias/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categorias/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/productos', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/productos/crear', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/productos', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/productos/{product}/editar', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/productos/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/productos/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
        Route::delete('/media/{media}', [AdminProductController::class, 'destroyMedia'])->name('products.media.destroy');

        Route::get('/servicios', [AdminServiceController::class, 'index'])->name('services.index');
        Route::get('/servicios/crear', [AdminServiceController::class, 'create'])->name('services.create');
        Route::post('/servicios', [AdminServiceController::class, 'store'])->name('services.store');
        Route::get('/servicios/{service}/editar', [AdminServiceController::class, 'edit'])->name('services.edit');
        Route::put('/servicios/{service}', [AdminServiceController::class, 'update'])->name('services.update');
        Route::delete('/servicios/{service}', [AdminServiceController::class, 'destroy'])->name('services.destroy');
    });
});

require __DIR__.'/auth.php';
