<?php

namespace Modules\Cart\Services;

use Modules\Cart\Session\CartSession;

class RemoveCartItemService
{
    public function __construct(
        private CartSession $cartSession
    ) {
    }

    public function execute(int $productId): void
    {
        $cart = $this->cartSession->get()->reject(fn($item) => $item->productId === $productId);
        $this->cartSession->save($cart);
    }
}
