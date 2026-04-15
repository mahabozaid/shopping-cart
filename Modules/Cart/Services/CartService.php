<?php

namespace Modules\Cart\Services;

use Illuminate\Support\Facades\Session;
use Modules\Cart\DTOs\CartItemDTO;
use Modules\Product\Services\ProductService;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'cart_items';

    public function __construct(
        private ProductService $productService
    ) {
    }

    public function getCart(): Collection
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

    public function add(int $productId, int $quantity = 1): void
    {
        $product = $this->productService->getProductById($productId);
        $cart = $this->getCart();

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

        $this->save($cart);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $cart = $this->getCart();
        $item = $cart->firstWhere('productId', $productId);

        if ($item) {
            if ($quantity <= 0) {
                $this->remove($productId);
                return;
            }
            $item->quantity = $quantity;
            $this->save($cart);
        }
    }

    public function remove(int $productId): void
    {
        $cart = $this->getCart()->reject(fn($item) => $item->productId === $productId);
        $this->save($cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function getTotal(): float
    {
        return $this->getCart()->reduce(fn($total, $item) => $total + $item->subtotal(), 0.0);
    }

    private function save(Collection $cart): void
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
}
