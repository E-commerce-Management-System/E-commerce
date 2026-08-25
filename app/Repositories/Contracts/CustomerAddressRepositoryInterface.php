<?php

namespace App\Repositories\Contracts;

interface CustomerAddressRepositoryInterface extends RepositoryInterface
{
    public function forCustomer(int $customerId);

    public function findForCustomer(int $customerId, int $addressId);

    public function clearDefault(int $customerId): void;

    public function defaultForCustomer(int $customerId);
}