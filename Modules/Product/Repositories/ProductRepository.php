<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\Product;
use Illuminate\Support\Collection;

class ProductRepository
{
    public function all(): Collection
    {
        return Product::all();
    }

    public function find(int $id): ?Product
    {
        return Product::find($id);
    }

    public function findMany(array $ids): Collection
    {
        return Product::whereIn('id', $ids)->get();
    }

    public function search(string $query): Collection
    {
        return Product::whereFullText(['name', 'description'], $query)
            ->get();
    }

    public function semanticSearch(array $queryEmbedding, int $limit = 8): Collection
    {
        return Product::whereNotNull('embedding')
            ->get()
            ->map(function ($product) use ($queryEmbedding) {
                $product->similarity = $this->cosineSimilarity($product->embedding, $queryEmbedding);
                return $product;
            })
            ->sortByDesc('similarity')
            ->take($limit)
            ->values();
    }

    public function getLimitedAvailable(array $excludeIds, int $limit = 20): Collection
    {
        return Product::whereNotIn('id', $excludeIds)
            ->inRandomOrder()
            ->limit($limit)
            ->get(['id', 'name', 'price', 'description', 'image']);
    }

    private function cosineSimilarity(array $vec1, array $vec2): float
    {
        $dotProduct = 0;
        $normA = 0;
        $normB = 0;

        foreach ($vec1 as $i => $val) {
            $dotProduct += $val * ($vec2[$i] ?? 0);
            $normA += $val * $val;
            $normB += ($vec2[$i] ?? 0) * ($vec2[$i] ?? 0);
        }

        if ($normA == 0 || $normB == 0) return 0;

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}
