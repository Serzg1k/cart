<?php

namespace App\Listeners;

use App\Contracts\CartManagerInterface;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;

class MergeCartOnLogin
{
    public function __construct(
        protected CartManagerInterface $cartManager,
        protected Request $request
    ) {}

    public function handle(Login $event): void
    {
        $guestToken = $this->request->cookie('cart_token');

        // Merge guest cart into user's cart
        $this->cartManager->mergeUserAndGuestCarts($event->user, $guestToken);
    }
}
