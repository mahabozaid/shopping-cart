<?php

namespace Modules\Recommendation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Product\Models\Product;

class RecommendationLog extends Model
{
    protected $fillable = [
        'product_id',
        'search_query',
        'suggested_product_ids',
        'algorithm',
    ];

    protected $casts = [
        'suggested_product_ids' => 'array',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
