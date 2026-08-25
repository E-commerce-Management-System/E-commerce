<?php

namespace App\Repositories\Contracts;

interface WishlistRepositoryInterface extends RepositoryInterface
{
    public function forCustomer(int $customerId, int $perPage = 15);

    public function exists(int $customerId, int $productId): bool;

    public function findByCustomerAndProduct(int $customerId, int $productId);
}