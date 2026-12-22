<?php

namespace App\Providers;

use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer(['store.*', 'account.*'], function ($view) {
            $site = app(StoreController::class)->site();

            // Trên thanh menu, hai chiếc vali cùng mẫu được tính là hai sản phẩm.
            $cart = session('cart', []);
            $cartCount = 0;
            foreach ($cart as $item) {
                $cartCount += $item['quantity'];
            }

            $view->with([
                'site' => $site['settings'],
                'menuPages' => $site['pages'],
                'cartCount' => $cartCount,
            ]);
        });
    }
}
