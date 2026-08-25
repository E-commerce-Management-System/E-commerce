<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Traits\CacheableTrait;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    use CacheableTrait;

    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug)
    {
        $key = "category:slug:{$slug}";

        return $this->cacheRemember($key, 600, function () use ($slug) {
            return $this->model->where('slug', $slug)->first();
        });
    }

    /**
     * Frequently used for public menus/filters — cached longer since categories
     * change far less often than products.
     */
    public function activeList()
    {
        return $this->cacheRemember('categories:active_list', 1800, function () {
            return $this->model->active()->orderBy('name')->get();
        });
    }

    public function search(array $filters = [], int $perPage = 15)
    {
        $query = $this->model->query();

        if (! empty($filters['keyword'])) {
            $query->where('name', 'like', "%{$filters['keyword']}%");
        }

        if (array_key_exists('status', $filters) && $filters['status'] !== null) {
            $query->where('status', filter_var($filters['status'], FILTER_VALIDATE_BOOLEAN));
        }

        $query = match ($filters['sort'] ?? 'newest') {
            'oldest'    => $query->oldest(),
            'name_asc'  => $query->orderBy('name', 'asc'),
            'name_desc' => $query->orderBy('name', 'desc'),
            default     => $query->latest(),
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
        $records = $this->model->onlyTrashed()->whereIn('id', $ids)->get(['id', 'image']);

        $this->model->onlyTrashed()->whereIn('id', $ids)->forceDelete();

        return $records->pluck('image')->filter()->values()->all();
    }
}