<?php

namespace Modules\Cart\Services;

use Modules\Cart\Session\CartSession;

class ClearCartService
{
    public function __construct(
        private CartSession $cartSession
    ) {
    }

    public function execute(): void
    {
        $this->cartSession->clear();
    }
}
