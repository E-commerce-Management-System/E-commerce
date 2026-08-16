<?php

namespace App\Services;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Traits\UploadImageTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class CategoryService extends BaseService
{
    use UploadImageTrait;

    protected CategoryRepositoryInterface $categoryRepository;

    public function __construct(CategoryRepositoryInterface $repository)
    {
        parent::__construct($repository);

        $this->categoryRepository = $repository;
    }

    public function search(array $filters = [], int $perPage = 15)
    {
        return $this->categoryRepository->search($filters, $perPage);
    }

    public function findBySlug(string $slug)
    {
        return $this->categoryRepository->findBySlug($slug);
    }

    public function create(array $data, ?UploadedFile $image = null)
    {
        $data['slug'] = $this->generateUniqueSlug($data['name']);

        if ($image) {
            $data['image'] = $this->uploadImage($image, 'categories', 600);
        }

        return $this->categoryRepository->create($data);
    }

    public function update(int $id, array $data, ?UploadedFile $image = null)
    {
        if (isset($data['name'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $id);
        }

        if ($image) {
            $category = $this->categoryRepository->find($id);
            $data['image'] = $this->replaceImage($category->image, $image, 'categories', 600);
        }

        return $this->categoryRepository->update($id, $data);
    }

    public function uploadCategoryImage(int $id, UploadedFile $image)
    {
        $category = $this->categoryRepository->find($id);

        if (! $category) {
            return null;
        }

        $path = $this->replaceImage($category->image, $image, 'categories', 600);

        return $this->categoryRepository->update($id, ['image' => $path]);
    }

    public function removeCategoryImage(int $id)
    {
        $category = $this->categoryRepository->find($id);

        if (! $category) {
            return null;
        }

        $this->deleteImage($category->image);

        return $this->categoryRepository->update($id, ['image' => null]);
    }

    public function delete(int $id)
    {
        return $this->categoryRepository->delete($id);
    }

    public function trashed()
    {
        return $this->categoryRepository->trashed();
    }

    public function restore(int $id)
    {
        return $this->categoryRepository->restore($id);
    }

    public function forceDelete(int $id)
    {
        $category = $this->categoryRepository->find($id);

        if ($category) {
            $this->deleteImage($category->image);
        }

        return $this->categoryRepository->forceDelete($id);
    }

    public function bulkDelete(array $ids): int
    {
        return $this->categoryRepository->bulkDelete($ids);
    }

    public function bulkRestore(array $ids): int
    {
        return $this->categoryRepository->bulkRestore($ids);
    }

    public function bulkForceDelete(array $ids): int
    {
        $imagePaths = $this->categoryRepository->bulkForceDelete($ids);

        foreach ($imagePaths as $path) {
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
            \App\Models\Category::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }
}