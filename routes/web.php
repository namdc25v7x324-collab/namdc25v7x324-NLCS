<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SiteFilesController;
use App\Http\Controllers\StoreController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::pattern('id', '[1-9][0-9]{0,9}');

// Cửa hàng
Route::controller(StoreController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/catalog', 'products')->name('catalog');
    Route::get('/products/{id}', 'product')->name('products.show');
    Route::get('/faq', 'faqs')->name('faq');
    Route::get('/pages/{slug}', 'page')->name('content.page');
    Route::post('/contact', 'contact');
    Route::post('/subscribers', 'subscribe')->name('subscribe');
});

Route::view('/contact', 'store.contact')->name('contact');

// Giỏ hàng và đặt hàng
Route::controller(CartController::class)->group(function () {
    Route::get('/cart', 'show')->name('cart');
    Route::post('/cart', 'add')->middleware('auth');
    Route::patch('/cart', 'update')->middleware('auth');
    Route::delete('/cart', 'clear')->middleware('auth');
    Route::delete('/cart/{id}', 'remove')->name('cart.remove')->middleware('auth');
    Route::get('/checkout', 'checkoutPage')->name('checkout')->middleware('auth');
});

Route::post('/checkout', [OrderController::class, 'checkout'])->block(10, 10)->middleware('auth');
Route::get('/checkout/result/{id}', [OrderController::class, 'result'])->name('checkout.result')->middleware('auth');
Route::get('/orders', [OrderController::class, 'history'])->middleware('auth')->name('orders');

// Tài khoản
Route::controller(AccountController::class)->group(function () {
    Route::get('/login', 'loginPage')->name('login');
    Route::post('/login', 'login');
    Route::get('/register', 'registerPage')->name('register');
    Route::post('/register', 'register');
    Route::post('/logout', 'logout')->name('logout');
    Route::patch('/account', 'update')->middleware('auth');
});

Route::view('/account', 'account.profile')->middleware('auth')->name('account');

// Quản trị
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('/customers', 'customers')->name('customers');
        Route::get('/messages', 'messages')->name('messages');
        Route::patch('/messages/{id}', 'readMessage')->name('messages.update');
        Route::delete('/messages/{id}', 'deleteMessage');
        Route::delete('/subscribers/{id}', 'deleteSubscriber')->name('subscribers.delete');
    });

    Route::controller(AdminCategoryController::class)->group(function () {
        Route::get('/categories', 'index')->name('categories');
        Route::get('/categories/{id}/edit', 'index')->whereNumber('id')->name('categories.edit');
        Route::post('/categories', 'save')->name('categories.store');
        Route::put('/categories/{id}', 'save')->whereNumber('id')->name('categories.update');
        Route::delete('/categories/{id}', 'delete')->whereNumber('id')->name('categories.delete');
    });

    Route::controller(AdminProductController::class)->group(function () {
        Route::get('/products', 'index')->name('products');
        Route::get('/products/new', 'form')->name('products.new');
        Route::get('/products/{id}/preview', 'preview')->name('products.preview');
        Route::get('/products/{id}/edit', 'form')->name('products.edit');
        Route::post('/products', 'save');
        Route::put('/products/{id}', 'save')->name('products.save');
        Route::delete('/products/{id}', 'delete');
    });

    Route::controller(AdminOrderController::class)->group(function () {
        Route::get('/orders', 'index')->name('orders');
        Route::get('/orders/{id}', 'show')->name('orders.show');
        Route::patch('/orders/{id}', 'update');
    });

    Route::redirect('/banners', '/admin/content/banners')->name('banners');
    Route::redirect('/pages', '/admin/content/pages')->name('pages');
    Route::redirect('/faqs', '/admin/content/faqs')->name('faqs');

    Route::controller(AdminContentController::class)->group(function () {
        Route::get('/settings', 'settings')->name('settings');
        Route::put('/settings', 'saveSettings');
        Route::get('/content/{resource}/{id?}', 'content')
            ->whereIn('resource', ['banners', 'pages', 'faqs'])->name('content');

        Route::post('/banners', 'saveBanner')->name('banners.store');
        Route::put('/banners/{id}', 'saveBanner')->name('banners.update');
        Route::delete('/banners/{id}', 'deleteBanner')->name('banners.delete');

        Route::post('/pages', 'savePage')->name('pages.store');
        Route::put('/pages/{id}', 'savePage')->name('pages.update');
        Route::delete('/pages/{id}', 'deletePage')->name('pages.delete');

        Route::post('/faqs', 'saveFaq')->name('faqs.store');
        Route::put('/faqs/{id}', 'saveFaq')->name('faqs.update');
        Route::delete('/faqs/{id}', 'deleteFaq')->name('faqs.delete');
    });
});

Route::get('/assets/uploads/{name}', [SiteFilesController::class, 'upload'])
    ->where('name', '[A-Za-z0-9][A-Za-z0-9._-]*')
    ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class]);

require __DIR__.'/api.php';
