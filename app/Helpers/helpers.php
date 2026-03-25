<?php

use App\Services\CartService;

if (! function_exists('app_name')) {
    /**
     * Get the application name.
     */
    function app_name(): string
    {
        return config('app.name', 'Car Accessories Store');
    }
}

if (! function_exists('cart_count')) {
    /**
     * Get the total number of items in the cart.
     */
    function cart_count(): int
    {
        return app(CartService::class)->getCount();
    }
}

if (! function_exists('cart_total')) {
    /**
     * Get the cart subtotal amount.
     */
    function cart_total(): float
    {
        return app(CartService::class)->getTotal();
    }
}
