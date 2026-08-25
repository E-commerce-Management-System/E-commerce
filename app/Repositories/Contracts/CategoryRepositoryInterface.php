<?php

namespace App\Repositories\Contracts;

interface CategoryRepositoryInterface extends RepositoryInterface
{
    public function findBySlug(string $slug);

    public function activeList();

    public function search(array $filters = [], int $perPage = 15);

    public function bulkDelete(array $ids): int;

    public function bulkRestore(array $ids): int;

    public function bulkForceDelete(array $ids): array;
}