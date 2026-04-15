<?php

namespace Modules\Cart\Services;

use Modules\Cart\Session\CartSession;

class UpdateCartItemService
{
    public function __construct(
        private CartSession $cartSession
    ) {
    }

    public function execute(int $productId, int $quantity): void
    {
        $cart = $this->cartSession->get();
        $item = $cart->firstWhere('productId', $productId);

        if ($item) {
            if ($quantity <= 0) {
                $cart = $cart->reject(fn($row) => $row->productId === $productId);
            } else {
                $item->quantity = $quantity;
            }
            $this->cartSession->save($cart);
        }
    }
}
