<?php

namespace App\Repositories;

use App\Models\Review;
use App\Repositories\Contracts\ReviewRepositoryInterface;

class ReviewRepository extends BaseRepository implements ReviewRepositoryInterface
{
    public function __construct(Review $model)
    {
        parent::__construct($model);
    }

    public function forProduct(int $productId, int $perPage = 15)
    {
        return $this->model
            ->with('customer')
            ->where('product_id', $productId)
            ->latest()
            ->paginate($perPage);
    }

    public function findByProductAndCustomer(int $productId, int $customerId)
    {
        return $this->model
            ->where('product_id', $productId)
            ->where('customer_id', $customerId)
            ->first();
    }

    public function averageForProduct(int $productId): float
    {
        return (float) $this->model->where('product_id', $productId)->avg('rating');
    }

    public function countForProduct(int $productId): int
    {
        return $this->model->where('product_id', $productId)->count();
    }
}