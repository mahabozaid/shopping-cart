<?php

namespace Modules\Product\DTOs;

use Modules\Product\Models\Product;

class ProductDTO
{
    public function __construct(
        public int $id,
        public string $name,
        public string $description,
        public float $price,
        public ?string $image = null,
    ) {
    }

    public static function fromModel(Product $product): self
    {
        return new self(
            id: $product->id,
            name: $product->name,
            description: $product->description,
            price: (float) $product->price,
            image: $product->image,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'image' => $this->image,
        ];
    }
}
