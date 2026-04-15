<?php

namespace Modules\Cart\Services;

use Modules\Cart\Session\CartSession;

class GetCartTotalService
{
    public function __construct(
        private CartSession $cartSession
    ) {
    }

    public function execute(): float
    {
        return $this->cartSession->get()->reduce(fn($total, $item) => $total + $item->subtotal(), 0.0);
    }
}
