<?php

namespace Modules\Cart\Services;

use Modules\Cart\Session\CartSession;
use Illuminate\Support\Collection;

class GetCartService
{
    public function __construct(
        private CartSession $cartSession
    ) {
    }

    public function execute(): Collection
    {
        return $this->cartSession->get();
    }
}
