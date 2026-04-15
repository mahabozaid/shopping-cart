<?php

namespace Modules\Cart\Services;

use Modules\Cart\Session\CartSession;
use Modules\Cart\DTOs\CartItemDTO;
use Modules\Product\Services\ProductService;

class AddToCartService
{
    public function __construct(
        private CartSession $cartSession,
        private ProductService $productService
    ) {
    }

    public function execute(int $productId, int $quantity = 1): void
    {
        try {
            $product = $this->productService->getProductById($productId);
        } catch (\Exception $e) {
            return;
        }

        $cart = $this->cartSession->get();

        $item = $cart->firstWhere('productId', $productId);

        if ($item) {
            $item->quantity += $quantity;
        } else {
            $cart->push(new CartItemDTO(
                productId: $product->id,
                name: $product->name,
                price: $product->price,
                quantity: $quantity,
                image: $product->image
            ));
        }

        $this->cartSession->save($cart);
    }
}
