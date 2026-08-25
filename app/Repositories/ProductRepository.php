<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Traits\CacheableTrait;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    use CacheableTrait;

    protected int $cacheTtl = 600;

    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

   public function findBySlug(string $slug)
    {
        $key = "product:slug:{$slug}";

        return $this->cacheRemember($key, $this->cacheTtl, function () use ($slug) {
            return $this->model->with(['category', 'brand', 'images'])->where('slug', $slug)->first();
        });
    }

    /**
     * Filters supported:
     *  - keyword   (search name/sku/description)
     *  - category_id
     *  - brand_id
     *  - status
     *  - featured
     *  - price_min / price_max
     *  - in_stock  (bool)
     *  - sort      (newest|oldest|price_asc|price_desc|popular)
     */
     public function search(array $filters = [], int $perPage = 15)
    {
        // Only cache the common "no filter" public listing (page 1, defaults) —
        // filtered/admin queries stay live to avoid stale-filter bugs.
        $isCacheableDefault = empty(array_filter($filters)) && $perPage === 15;

        if ($isCacheableDefault) {
            $key = 'products:default_listing:page_1';

            return $this->cacheRemember($key, 300, fn () => $this->runSearchQuery($filters, $perPage));
        }

        return $this->runSearchQuery($filters, $perPage);
    }

    protected function runSearchQuery(array $filters, int $perPage)
    {
        $query = $this->model->with(['category', 'brand']);

        if (! empty($filters['keyword'])) {
            $keyword = $filters['keyword'];
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }

        if (array_key_exists('status', $filters) && $filters['status'] !== null) {
            $query->where('status', filter_var($filters['status'], FILTER_VALIDATE_BOOLEAN));
        }

        if (array_key_exists('featured', $filters) && $filters['featured'] !== null) {
            $query->where('featured', filter_var($filters['featured'], FILTER_VALIDATE_BOOLEAN));
        }

        if (! empty($filters['price_min'])) {
            $query->where(fn ($q) => $q->whereRaw('COALESCE(sale_price, price) >= ?', [$filters['price_min']]));
        }

        if (! empty($filters['price_max'])) {
            $query->where(fn ($q) => $q->whereRaw('COALESCE(sale_price, price) <= ?', [$filters['price_max']]));
        }

        if (! empty($filters['in_stock'])) {
            $query->where('stock', '>', 0);
        }

        $query = match ($filters['sort'] ?? 'newest') {
            'oldest'     => $query->oldest(),
            'price_asc'  => $query->orderByRaw('COALESCE(sale_price, price) asc'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) desc'),
            'popular'    => $query->orderBy('featured', 'desc')->latest(),
            default      => $query->latest(),
        };

        return $query->paginate($perPage);
    }

    public function bulkDelete(array $ids): int
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    public function bulkRestore(array $ids): int
    {
        return $this->model->onlyTrashed()->whereIn('id', $ids)->restore();
    }

    public function bulkForceDelete(array $ids): array
    {
        $records = $this->model->onlyTrashed()->whereIn('id', $ids)->get(['id', 'thumbnail']);

        $this->model->onlyTrashed()->whereIn('id', $ids)->forceDelete();

        return $records->pluck('thumbnail')->filter()->values()->all();
    }

    public function decrementStock(int $productId, int $quantity): bool
    {
        $product = $this->model->find($productId);

        if (! $product || $product->stock < $quantity) {
            return false;
        }

        $product->decrement('stock', $quantity);

        return true;
    }

    
    public function decrementStockAndCheckLow(int $productId, int $quantity, int $threshold = 5)
    {
        $product = $this->model->find($productId);

        if (! $product || $product->stock < $quantity) {
            return false;
        }

        $product->decrement('stock', $quantity);
        $product->refresh();

        return [
            'success'   => true,
            'low_stock' => $product->stock <= $threshold,
            'stock'     => $product->stock,
        ];
    }
    public function incrementStock(int $id, int $quantity): bool
    {
        return (bool) $this->model->where('id', $id)->increment('stock', $quantity);
    }
}