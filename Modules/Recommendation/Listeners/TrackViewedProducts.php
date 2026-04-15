<?php

namespace Modules\Recommendation\Listeners;

use Modules\Product\Events\ProductViewed;
use Illuminate\Support\Facades\Session;

class TrackViewedProducts
{
    public function handle(ProductViewed $event): void
    {
        $viewed = Session::get('last_viewed_products', []);

        // Remove if exists to move to top
        if (($key = array_search($event->productId, $viewed)) !== false) {
            unset($viewed[$key]);
        }

        array_unshift($viewed, $event->productId);

        // Keep only top 3
        $viewed = array_slice($viewed, 0, 3);

        Session::put('last_viewed_products', $viewed);
    }
}
