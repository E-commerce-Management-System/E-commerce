<?php

namespace App\Repositories;

use App\Models\Brand;
use App\Repositories\Contracts\BrandRepositoryInterface;

class BrandRepository extends BaseRepository implements BrandRepositoryInterface
{
    public function __construct(Brand $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->first();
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
        $records = $this->model->onlyTrashed()->whereIn('id', $ids)->get(['id', 'logo']);

        $this->model->onlyTrashed()->whereIn('id', $ids)->forceDelete();

        return $records->pluck('logo')->filter()->values()->all();
    }
}