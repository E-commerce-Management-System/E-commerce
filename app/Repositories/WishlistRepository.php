<?php

namespace App\Repositories;

use App\Models\Wishlist;
use App\Repositories\Contracts\WishlistRepositoryInterface;

class WishlistRepository extends BaseRepository implements WishlistRepositoryInterface
{
    public function __construct(Wishlist $model)
    {
        parent::__construct($model);
    }

    public function forCustomer(int $customerId, int $perPage = 15)
    {
        return $this->model
            ->with('product.category', 'product.brand')
            ->where('customer_id', $customerId)
            ->latest()
            ->paginate($perPage);
    }

    public function exists(int $customerId, int $productId): bool
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->where('product_id', $productId)
            ->exists();
    }

    public function findByCustomerAndProduct(int $customerId, int $productId)
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->where('product_id', $productId)
            ->first();
    }
}