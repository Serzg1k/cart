<?php

namespace App\Contracts;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;

interface CartManagerInterface
{
    public function getCurrentCart(): Cart;

    public function addProduct(Product $product, int $quantity = 1): Cart;

    public function updateItem(int $itemId, int $quantity): Cart;

    public function removeItem(int $itemId): Cart;

    public function clear(): void;

    public function attachToUser(User $user): void;

    public function mergeUserAndGuestCarts(User $user, ?string $guestToken): void;
}
