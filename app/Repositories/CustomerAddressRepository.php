<?php

namespace App\Repositories;

use App\Models\CustomerAddress;
use App\Repositories\Contracts\CustomerAddressRepositoryInterface;

class CustomerAddressRepository extends BaseRepository implements CustomerAddressRepositoryInterface
{
    public function __construct(CustomerAddress $model)
    {
        parent::__construct($model);
    }

    public function forCustomer(int $customerId)
    {
        return $this->model->where('customer_id', $customerId)->latest()->get();
    }

    public function findForCustomer(int $customerId, int $addressId)
    {
        return $this->model->where('customer_id', $customerId)->find($addressId);
    }

    public function clearDefault(int $customerId): void
    {
        $this->model->where('customer_id', $customerId)->update(['is_default' => false]);
    }

    public function defaultForCustomer(int $customerId)
    {
        return $this->model->where('customer_id', $customerId)->where('is_default', true)->first();
    }
}