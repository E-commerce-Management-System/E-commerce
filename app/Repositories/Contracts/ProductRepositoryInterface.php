<?php

namespace App\Repositories\Contracts;

interface ProductRepositoryInterface extends RepositoryInterface
{
    public function findBySlug(string $slug);

    public function search(array $filters = [], int $perPage = 15);

    public function bulkDelete(array $ids): int;

    public function bulkRestore(array $ids): int;

    public function bulkForceDelete(array $ids): array;

    public function decrementStock(int $id, int $quantity): bool;

    public function incrementStock(int $id, int $quantity): bool;

    public function decrementStockAndCheckLow(int $productId, int $quantity, int $threshold = 5);
}