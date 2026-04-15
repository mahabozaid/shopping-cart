<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'description', 'image', 'embedding'];

    protected $casts = [
        'embedding' => 'array'
    ];

    /**
     * Get the product image.
     */
    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ?: "https://picsum.photos/seed/{$this->id}/800/800",
        );
    }
}
