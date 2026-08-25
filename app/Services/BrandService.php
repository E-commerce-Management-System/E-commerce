<?php

namespace App\Services;

use App\Repositories\Contracts\BrandRepositoryInterface;
use App\Traits\UploadImageTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use App\Traits\SanitizesInputTrait;

class BrandService extends BaseService
{
    use UploadImageTrait;
    use SanitizesInputTrait;

    protected BrandRepositoryInterface $brandRepository;

    public function __construct(BrandRepositoryInterface $repository)
    {
        parent::__construct($repository);

        $this->brandRepository = $repository;
    }

    public function search(array $filters = [], int $perPage = 15)
    {
        return $this->brandRepository->search($filters, $perPage);
    }

    public function findBySlug(string $slug)
    {
        return $this->brandRepository->findBySlug($slug);
    }

    public function create(array $data, ?UploadedFile $logo = null)
    {
        $data = $this->sanitizeArray($data, ['name', 'description']);

        $data['slug'] = $this->generateUniqueSlug($data['name']);

        if ($logo) {
            $data['logo'] = $this->uploadImage($logo, 'brands', 400);
        }

        return $this->brandRepository->create($data);
    }

    public function update(int $id, array $data, ?UploadedFile $logo = null)
    {
        $data = $this->sanitizeArray($data, ['name', 'description']);

        if (isset($data['name'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $id);
        }

        if ($logo) {
            $brand = $this->brandRepository->find($id);
            $data['logo'] = $this->replaceImage($brand->logo, $logo, 'brands', 400);
        }

        return $this->brandRepository->update($id, $data);
    }

    public function uploadLogo(int $id, UploadedFile $logo)
    {
        $brand = $this->brandRepository->find($id);

        if (! $brand) {
            return null;
        }

        $path = $this->replaceImage($brand->logo, $logo, 'brands', 400);

        return $this->brandRepository->update($id, ['logo' => $path]);
    }

    public function removeLogo(int $id)
    {
        $brand = $this->brandRepository->find($id);

        if (! $brand) {
            return null;
        }

        $this->deleteImage($brand->logo);

        return $this->brandRepository->update($id, ['logo' => null]);
    }

    public function delete(int $id)
    {
        return $this->brandRepository->delete($id);
    }

    public function trashed()
    {
        return $this->brandRepository->trashed();
    }

    public function restore(int $id)
    {
        return $this->brandRepository->restore($id);
    }

    public function forceDelete(int $id)
    {
        $brand = $this->brandRepository->find($id);

        if ($brand) {
            $this->deleteImage($brand->logo);
        }

        return $this->brandRepository->forceDelete($id);
    }

    public function bulkDelete(array $ids): int
    {
        return $this->brandRepository->bulkDelete($ids);
    }

    public function bulkRestore(array $ids): int
    {
        return $this->brandRepository->bulkRestore($ids);
    }

    public function bulkForceDelete(array $ids): int
    {
        $logoPaths = $this->brandRepository->bulkForceDelete($ids);

        foreach ($logoPaths as $path) {
            $this->deleteImage($path);
        }

        return count($ids);
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (
            \App\Models\Brand::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }
}