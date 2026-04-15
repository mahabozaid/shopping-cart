<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    Modules\Cart\Providers\CartServiceProvider::class,
    Modules\Product\Providers\ProductServiceProvider::class,
    Modules\Recommendation\Providers\RecommendationServiceProvider::class,
    Modules\User\Providers\UserServiceProvider::class,
];
