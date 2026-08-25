<?php

namespace App\Repositories;

use App\Models\ProductImage;
use App\Repositories\Contracts\ProductImageRepositoryInterface;

class ProductImageRepository extends BaseRepository implements ProductImageRepositoryInterface
{
    public function __construct(ProductImage $model)
    {
        parent::__construct($model);
    }

    public function forProduct(int $productId)
    {
        return $this->model->where('product_id', $productId)->orderBy('sort_order')->get();
    }

    public function clearPrimary(int $productId): void
    {
        $this->model->where('product_id', $productId)->update(['is_primary' => false]);
    }

    public function nextSortOrder(int $productId): int
    {
        return ($this->model->where('product_id', $productId)->max('sort_order') ?? 0) + 1;
    }
}