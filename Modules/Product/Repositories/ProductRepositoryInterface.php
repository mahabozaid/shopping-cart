<?php

namespace Modules\Product\Repositories;

use Illuminate\Support\Collection;
use Modules\Product\Models\Product;

interface ProductRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Product;
    public function findMany(array $ids): Collection;
    public function search(string $query): Collection;
}
