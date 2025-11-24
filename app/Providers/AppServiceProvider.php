<?php

namespace App\Providers;

use App\Contracts\CartManagerInterface;
use App\Services\Cart\CartManager;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CartManagerInterface::class, CartManager::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share cart items count with all views
        View::composer('*', function ($view) {
            $cartCount = 0;

            try {
                /** @var CartManagerInterface $cartManager */
                $cartManager = app(CartManagerInterface::class);

                // Get current cart with items
                $cart = $cartManager->getCurrentCart()->loadMissing('items');

                // Sum quantity over all items in cart
                $cartCount = $cart->items->sum('quantity');
            } catch (\Throwable $e) {
                // In case of any error keep cartCount = 0
                $cartCount = 0;
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
