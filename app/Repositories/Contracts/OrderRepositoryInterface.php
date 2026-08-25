<?php

namespace App\Repositories\Contracts;

interface OrderRepositoryInterface extends RepositoryInterface
{
    public function forCustomer(int $customerId, int $perPage = 15, ?string $status = null);

    public function allOrders(int $perPage = 15, array $filters = []);

    public function findByOrderNumber(string $orderNumber);
}