<?php

namespace Modules\Recommendation\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Modules\Product\Events\ProductViewed;
use Modules\Recommendation\Listeners\TrackViewedProducts;

class RecommendationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            \Modules\Recommendation\Interfaces\RecommendationAIProviderInterface::class,
            \Modules\Recommendation\AiProviders\GeminiAIProvider::class
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'recommendation');

        Event::listen(
            ProductViewed::class,
            TrackViewedProducts::class
        );
    }
}
