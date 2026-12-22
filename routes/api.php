<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StoreController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::prefix('api')->group(function () {
    Route::controller(StoreController::class)->withoutMiddleware([
        StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class,
    ])->group(function () {
        Route::get('health', 'health');
        Route::get('site', 'site');
        Route::get('home', 'home');
        Route::get('products', 'products');
        Route::get('products/{id}', 'product');
        Route::get('faqs', 'faqs');
        Route::get('pages/{slug}', 'page');
    });
    Route::post('contact', [StoreController::class, 'contact']);
    Route::post('subscribers', [StoreController::class, 'subscribe']);

    Route::prefix('auth')->controller(AccountController::class)->group(function () {
        Route::get('me', 'me');
        Route::post('register', 'register');
        Route::post('login', 'login');
        Route::post('logout', 'logout');
        Route::patch('me', 'update')->middleware('auth');
    });

    Route::controller(CartController::class)->group(function () {
        Route::get('cart', 'show');
        Route::get('cart/count', 'count');
        Route::post('cart', 'add')->middleware('auth');
        Route::patch('cart', 'update')->middleware('auth');
        Route::delete('cart/{id}', 'remove')->middleware('auth');
        Route::delete('cart', 'clear')->middleware('auth');
        Route::get('checkout', 'summary')->middleware('auth');
    });
    Route::post('checkout', [OrderController::class, 'checkout'])->middleware('auth')->block(10, 10);
    Route::get('checkout/result/{id}', [OrderController::class, 'result'])->middleware('auth');
    Route::get('orders', [OrderController::class, 'history'])->middleware('auth');

    Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
        Route::get('sales/categories', [AdminController::class, 'categorySales']);
        Route::get('dashboard', [AdminController::class, 'dashboard']);
        Route::get('customers', [AdminController::class, 'customers']);
        Route::get('messages', [AdminController::class, 'messages']);
        Route::patch('messages/{id}', [AdminController::class, 'readMessage']);
        Route::delete('messages/{id}', [AdminController::class, 'deleteMessage']);
        Route::delete('subscribers/{id}', [AdminController::class, 'deleteSubscriber']);

        Route::controller(AdminCategoryController::class)->group(function () {
            Route::get('categories', 'index');
            Route::post('categories', 'save')->name('api.categories.store');
            Route::put('categories/{id}', 'save')->whereNumber('id');
            Route::delete('categories/{id}', 'delete')->whereNumber('id');
        });
        Route::controller(AdminProductController::class)->group(function () {
            Route::get('products', 'index');
            Route::post('products', 'save');
            Route::put('products/{id}', 'save');
            Route::delete('products/{id}', 'delete');
        });
        Route::controller(AdminOrderController::class)->group(function () {
            Route::get('orders', 'index');
            Route::get('orders/{id}', 'show');
            Route::patch('orders/{id}', 'update');
        });
        Route::controller(AdminContentController::class)->group(function () {
            Route::get('settings', 'settings');
            Route::put('settings', 'saveSettings');
            Route::get('banners', 'banners');
            Route::post('banners', 'saveBanner');
            Route::put('banners/{id}', 'saveBanner');
            Route::delete('banners/{id}', 'deleteBanner');
            Route::get('pages', 'pages');
            Route::post('pages', 'savePage');
            Route::put('pages/{id}', 'savePage');
            Route::delete('pages/{id}', 'deletePage');
            Route::get('faqs', 'faqs');
            Route::post('faqs', 'saveFaq');
            Route::put('faqs/{id}', 'saveFaq');
            Route::delete('faqs/{id}', 'deleteFaq');
        });
    });
});
