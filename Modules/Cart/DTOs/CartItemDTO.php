<?php

namespace Modules\Cart\DTOs;

class CartItemDTO
{
    public function __construct(
        public int $productId,
        public string $name,
        public float $price,
        public int $quantity,
        public ?string $image = null,
    ) {
    }

    public function subtotal(): float
    {
        return $this->price * $this->quantity;
    }
}
