<?php

namespace App\Http\Controllers;

use App\Contracts\CartManagerInterface;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CartController extends Controller
{
    public function __construct(
        protected CartManagerInterface $cartManager
    ) {}

    public function index(Request $request): View
    {
        // Show current cart with items and products
        $cart = $this->cartManager->getCurrentCart()->load('items.product');

        return view('cart.index', [
            'cart' => $cart,
        ]);
    }

    public function store(AddToCartRequest $request): RedirectResponse|Response
    {
        $product = Product::findOrFail($request->validated('product_id'));
        $quantity = $request->validated('quantity') ?? 1;

        $cart = $this->cartManager->addProduct($product, $quantity);

        $response = redirect()
            ->back()
            ->with('success', 'Successfully added to cart.');

        // Set cookie for guest cart if needed
        $guestToken = $request->attributes->get('new_cart_guest_token');

        if ($guestToken) {
            // Attach cookie to response
            $response->cookie('cart_token', $guestToken, 60 * 24 * 30); // 30 days
        }

        return $response;
    }

    public function update(UpdateCartItemRequest $request, CartItem $item): RedirectResponse
    {
        $quantity = $request->validated('quantity');

        $this->cartManager->updateItem($item->id, $quantity);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Successfully updated item.');
    }

    public function destroy(CartItem $item): RedirectResponse
    {
        $this->cartManager->removeItem($item->id);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Successfully removed item.');
    }

    public function clear(): RedirectResponse
    {
        $this->cartManager->clear();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Successfully removed items.');
    }
}
