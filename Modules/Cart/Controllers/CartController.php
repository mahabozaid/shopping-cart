<?php

namespace Modules\Cart\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Cart\Requests\AddToCartRequest;
use Modules\Cart\Services\AddToCartService;
use Modules\Cart\Services\ClearCartService;
use Modules\Cart\Services\GetCartService;
use Modules\Cart\Services\GetCartTotalService;
use Modules\Cart\Services\RemoveCartItemService;
use Modules\Cart\Services\UpdateCartItemService;

class CartController extends Controller
{
    public function __construct(
        private GetCartService $getCartService,
        private AddToCartService $addToCartService,
        private UpdateCartItemService $updateCartItemService,
        private RemoveCartItemService $removeCartItemService,
        private ClearCartService $clearCartService,
        private GetCartTotalService $getCartTotalService
    ) {
    }

    public function index()
    {
        return view('cart::index', [
            'cart' => $this->getCartService->execute(),
            'total' => $this->getCartTotalService->execute(),
        ]);
    }

    public function add($productId, AddToCartRequest $request)
    {
        $quantity = $request->validated()['quantity'] ?? 1;
        $this->addToCartService->execute((int) $productId, (int) $quantity);
        return redirect()->route('cart.index')->with('success', 'Product added to cart');
    }

    public function update($productId, Request $request)
    {
        $quantity = (int) $request->input('quantity', 1);
        $this->updateCartItemService->execute((int) $productId, $quantity);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated');
    }

    public function remove($productId)
    {
        $this->removeCartItemService->execute((int) $productId);
        return redirect()->route('cart.index')->with('success', 'Product removed from cart');
    }

    public function checkout()
    {
        $this->clearCartService->execute();
        return redirect()->route('home')->with('success', 'Checkout simulated. Cart cleared.');
    }
}
