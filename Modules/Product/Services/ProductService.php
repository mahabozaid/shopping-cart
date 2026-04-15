<?php

namespace Modules\Product\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Modules\Product\DTOs\ProductDTO;
use Modules\Product\Repositories\ProductRepository;
use Modules\Recommendation\Interfaces\RecommendationAIProviderInterface;

class ProductService
{
    public function __construct(
        private ProductRepository $productRepository,
        private RecommendationAIProviderInterface $aiProvider
    ) {
    }

    public function getAllProducts(): Collection
    {
        return Cache::remember('all_products', 3600, function () {
            return $this->productRepository->all()->map(fn($p) => ProductDTO::fromModel($p));
        });
    }

    public function getProductById(int $id): ProductDTO
    {
        return Cache::remember("product_{$id}", 3600, function () use ($id) {
            $product = $this->productRepository->find($id);
            if (!$product) {
                throw new \Exception("Product not found");
            }
            return ProductDTO::fromModel($product);
        });
    }

    public function getLimitedAvailableProducts(array $excludeIds, int $limit = 20): Collection
    {
        return Cache::remember("limited_products_" . implode('_', $excludeIds) . "_{$limit}", 3600, function () use ($excludeIds, $limit) {
            return $this->productRepository->getLimitedAvailable($excludeIds, $limit)
                ->map(fn($p) => ProductDTO::fromModel($p));
        });
    }

    public function getProductsByIds(array $ids): Collection
    {
        return Cache::remember("products_" . implode('_', $ids), 3600, function () use ($ids) {
            return $this->productRepository->findMany($ids)->map(fn($p) => ProductDTO::fromModel($p));
        });
    }

    public function search(string $query): Collection
    {
        if (empty($query)) {
            return $this->getAllProducts();
        }

        return Cache::remember("search_" . md5($query), 3600, function () use ($query) {
            $queryEmbedding = $this->aiProvider->getEmbedding($query);

            if (!empty($queryEmbedding)) {
                return $this->productRepository->semanticSearch($queryEmbedding)
                    ->map(fn($p) => ProductDTO::fromModel($p));
            }

            // Fallback to traditional search if AI fails or no embeddings
            return $this->productRepository->search($query)
                ->map(fn($p) => ProductDTO::fromModel($p));
        });
    }
    public function getRelatedProducts(array $productIds, int $limit = 3): Collection
    {
        $viewedProducts = $this->productRepository->findMany($productIds)
            ->whereNotNull('embedding');

        if ($viewedProducts->isEmpty()) {
            return collect();
        }

        $queryEmbedding = $viewedProducts->last()->embedding;

        return $this->productRepository->semanticSearch($queryEmbedding, $limit + count($productIds))
            ->whereNotIn('id', $productIds)
            ->take($limit)
            ->map(fn($p) => ProductDTO::fromModel($p));
    }
}
