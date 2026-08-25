<?php

namespace App\Repositories\Contracts;

interface ReviewRepositoryInterface extends RepositoryInterface
{
    public function forProduct(int $productId, int $perPage = 15);

    public function findByProductAndCustomer(int $productId, int $customerId);

    public function averageForProduct(int $productId): float;

    public function countForProduct(int $productId): int;
}