<?php

namespace Modules\Recommendation\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Modules\Product\Services\ProductService;
use Modules\Recommendation\Interfaces\RecommendationAIProviderInterface;

class RecommendationService
{
    private const SESSION_KEY = 'last_viewed_products';
    private const CACHE_TTL = 3600; // 1 hour

    public function __construct(
        private ProductService $productService,
        private RecommendationAIProviderInterface $aiProvider
    ) {
    }

    public function getRecommendations(?int $productId = null, ?string $query = null): Collection
    {
        $lastViewedIds = $productId ? [$productId] : Session::get(self::SESSION_KEY, []);
        
        if (!empty($query)) {
            $recommendations = $this->fetchByQuery($query);
            $this->logRecommendation(null, $query, $recommendations, 'semantic_search');
            return $recommendations;
        }

        if (empty($lastViewedIds)) {
            return $this->getRandomRecommendations();
        }

        $recommendations = Cache::remember(
            $this->getCacheKey($lastViewedIds),
            self::CACHE_TTL,
            fn() => $this->fetchFromAI($lastViewedIds)
        );

        // Log the first viewed product as the context
        $this->logRecommendation($lastViewedIds[0] ?? null, null, $recommendations, 'semantic_context');

        return $recommendations;
    }

    private function logRecommendation(?int $productId, ?string $query, Collection $recommendations, string $algorithm): void
    {
        try {
            \Modules\Recommendation\Models\RecommendationLog::create([
                'product_id' => $productId,
                'search_query' => $query,
                'suggested_product_ids' => $recommendations->pluck('id')->toArray(),
                'algorithm' => $algorithm,
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to log recommendation: " . $e->getMessage());
        }
    }

    private function fetchByQuery(string $query): Collection
    {
        return Cache::remember(
            'query_recommendations_' . md5($query),
            self::CACHE_TTL,
            fn() => $this->productService->search($query)->take(3)
        );
    }

    private function fetchFromAI(array $lastViewedIds): Collection
    {
        try {
            $recommendations = $this->productService->getRelatedProducts($lastViewedIds, 3);

            if ($recommendations->isNotEmpty()) {
                return $recommendations;
            }
        } catch (\Exception $e) {
            Log::error("Semantic Recommendation failed: " . $e->getMessage());
        }

        return $this->getFallbackRecommendations($lastViewedIds);
    }

    private function getCacheKey(array $ids): string
    {
        sort($ids);
        return 'ai_recommendations_' . md5(implode(',', $ids));
    }

    private function getRandomRecommendations(): Collection
    {
        return  $this->productService->getLimitedAvailableProducts([], 3);
    }

    private function getFallbackRecommendations(array $excludeIds): Collection
    {
        $products = $this->productService->getAllProducts()
            ->whereNotIn('id', $excludeIds);

        if ($products->count() < 3) {
            return $this->getRandomRecommendations();
        }

        return $products->random(3);
    }
}
