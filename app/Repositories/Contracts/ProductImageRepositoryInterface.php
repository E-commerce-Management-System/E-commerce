<?php

namespace App\Repositories\Contracts;

interface ProductImageRepositoryInterface extends RepositoryInterface
{
    public function forProduct(int $productId);

    public function clearPrimary(int $productId): void;

    public function nextSortOrder(int $productId): int;
}