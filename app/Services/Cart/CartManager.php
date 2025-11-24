<?php

namespace App\Services\Cart;

use App\Contracts\CartManagerInterface;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartManager implements CartManagerInterface
{
    public function __construct(
        protected Request $request,  // Access cookies and request data
        protected Guard $auth        // Access current user
    ) {}

    protected ?Cart $resolvedCart = null;

    public function getCurrentCart(): Cart
    {
        // Return cached instance if already resolved
        if ($this->resolvedCart) {
            return $this->resolvedCart;
        }

        // Try resolve cart for authenticated user first
        if ($this->auth->check()) {
            /** @var User $user */
            $user = $this->auth->user();

            $cart = Cart::active()
                ->where('user_id', $user->id)
                ->first();

            if ($cart) {
                return $this->resolvedCart = $this->touchCart($cart);
            }
        }

        // Fallback to guest cart by token
        $guestToken = $this->request->cookie('cart_token');

        if ($guestToken) {
            $cart = Cart::active()
                ->where('guest_token', $guestToken)
                ->first();

            if ($cart) {
                return $this->resolvedCart = $this->touchCart($cart);
            }
        }

        // If no cart found, create new one based on auth state
        $cart = new Cart();

        if ($this->auth->check()) {
            $cart->user_id = $this->auth->id();
        } else {
            $cart->guest_token = Str::uuid()->toString();
        }

        $cart->status = 'active';
        $cart->last_activity_at = now();
        $cart->save();

        // Cache resolved cart
        $this->resolvedCart = $cart;

        // Attach cookie for guest cart
        if (!$this->auth->check()) {
            // Cookie will be set in controller/response layer
            Cookie::queue('cart_token', $cart->guest_token, 60 * 24 * 30);
        }

        return $cart;
    }

    public function addProduct(Product $product, int $quantity = 1): Cart
    {
        $quantity = max(1, $quantity); // Ensure quantity is at least 1

        $cart = $this->getCurrentCart();

        DB::transaction(function () use ($cart, $product, $quantity) {
            // Find existing item in cart
            $item = $cart->items()
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if ($item) {
                // Increase quantity
                $item->quantity += $quantity;
                $item->save();
            } else {
                // Create new cart item
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity'   => $quantity,
                    'price'      => $product->price, // Snapshot current price
                ]);
            }

            // Update cart last activity time
            $this->touchCart($cart)->save();
        });

        return $cart->fresh('items.product');
    }

    public function updateItem(int $itemId, int $quantity): Cart
    {
        $cart = $this->getCurrentCart();

        DB::transaction(function () use ($cart, $itemId, $quantity) {
            /** @var CartItem|null $item */
            $item = $cart->items()
                ->whereKey($itemId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($quantity <= 0) {
                // Remove item if quantity is zero or negative
                $item->delete();
            } else {
                $item->quantity = $quantity;
                $item->save();
            }

            $this->touchCart($cart)->save();
        });

        return $cart->fresh('items.product');
    }

    public function removeItem(int $itemId): Cart
    {
        $cart = $this->getCurrentCart();

        DB::transaction(function () use ($cart, $itemId) {
            $cart->items()
                ->whereKey($itemId)
                ->delete();

            $this->touchCart($cart)->save();
        });

        return $cart->fresh('items.product');
    }

    public function clear(): void
    {
        $cart = $this->getCurrentCart();

        DB::transaction(function () use ($cart) {
            $cart->items()->delete();
            $this->touchCart($cart)->save();
        });
    }

    public function attachToUser(User $user): void
    {
        $cart = $this->getCurrentCart();

        if ($cart->user_id === $user->id) {
            return; // Already attached
        }

        $cart->user_id = $user->id;
        $cart->guest_token = null;
        $this->touchCart($cart)->save();
    }

    public function mergeUserAndGuestCarts(User $user, ?string $guestToken): void
    {
        if (!$guestToken) {
            return;
        }

        DB::transaction(function () use ($user, $guestToken) {
            /** @var Cart|null $guestCart */
            $guestCart = Cart::active()
                ->where('guest_token', $guestToken)
                ->lockForUpdate()
                ->first();

            if (!$guestCart) {
                return;
            }

            /** @var Cart|null $userCart */
            $userCart = Cart::active()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (!$userCart) {
                // If user has no cart, attach guest cart to user
                $guestCart->user_id = $user->id;
                $guestCart->guest_token = null;
                $this->touchCart($guestCart)->save();
                return;
            }

            // Merge items: sum quantities per product
            foreach ($guestCart->items as $guestItem) {
                /** @var CartItem|null $existing */
                $existing = $userCart->items()
                    ->where('product_id', $guestItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    $existing->quantity += $guestItem->quantity;
                    $existing->save();
                } else {
                    $userCart->items()->create([
                        'product_id' => $guestItem->product_id,
                        'quantity'   => $guestItem->quantity,
                        'price'      => $guestItem->price,
                    ]);
                }
            }

            // Mark guest cart as merged
            $guestCart->status = 'merged';
            $guestCart->save();

            $this->touchCart($userCart)->save();
        });
    }

    protected function touchCart(Cart $cart): Cart
    {
        // Update last activity timestamp
        $cart->last_activity_at = now();
        return $cart;
    }
}
