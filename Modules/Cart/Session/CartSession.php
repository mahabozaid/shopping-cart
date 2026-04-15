<?php

namespace Modules\Cart\Session;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use Modules\Cart\DTOs\CartItemDTO;

class CartSession
{
    private const SESSION_KEY = 'cart_items';

    public function get(): Collection
    {
        $items = Session::get(self::SESSION_KEY, []);
        return collect($items)->map(fn($item) => new CartItemDTO(
            productId: (int) $item['productId'],
            name: $item['name'],
            price: (float) $item['price'],
            quantity: (int) $item['quantity'],
            image: $item['image'] ?? null
        ));
    }

    public function save(Collection $cart): void
    {
        $data = $cart->map(fn($item) => [
            'productId' => $item->productId,
            'name' => $item->name,
            'price' => $item->price,
            'quantity' => $item->quantity,
            'image' => $item->image,
        ])->toArray();

        Session::put(self::SESSION_KEY, $data);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }
}
