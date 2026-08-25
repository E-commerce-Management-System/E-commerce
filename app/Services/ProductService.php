<?php

namespace App\Services;

use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Traits\UploadImageTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use App\Traits\CacheableTrait;
use App\Traits\SanitizesInputTrait;

class ProductService extends BaseService
{
    use UploadImageTrait;
    use CacheableTrait;
    use SanitizesInputTrait;

    protected ProductRepositoryInterface $productRepository;

    public function __construct(ProductRepositoryInterface $repository)
    {
        parent::__construct($repository);

        $this->productRepository = $repository;
    }

    public function search(array $filters = [], int $perPage = 15)
    {
        return $this->productRepository->search($filters, $perPage);
    }

    public function findBySlug(string $slug)
    {
        return $this->productRepository->findBySlug($slug);
    }

    public function create(array $data, ?UploadedFile $thumbnail = null)
    {
        $data = $this->sanitizeArray($data, ['name', 'description']);

        $data['slug'] = $this->generateUniqueSlug($data['name']);
        $data['sku'] = $data['sku'] ?? generate_sku();

        if ($thumbnail) {
            $data['thumbnail'] = $this->uploadImage($thumbnail, 'products', 800);
        }

        $product = $this->productRepository->create($data);

        $this->cacheForget('products:default_listing:page_1');

        return $product;
    }

    public function update(int $id, array $data, ?UploadedFile $thumbnail = null)
    {
        $data = $this->sanitizeArray($data, ['name', 'description']);

        $existing = $this->productRepository->find($id);

        if (isset($data['name'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $id);
        }

        if ($thumbnail) {
            $data['thumbnail'] = $this->replaceImage($existing->thumbnail, $thumbnail, 'products', 800);
        }

        $product = $this->productRepository->update($id, $data);

        $this->cacheForget([
            "product:slug:{$existing->slug}",
            isset($data['slug']) ? "product:slug:{$data['slug']}" : null,
            'products:default_listing:page_1',
        ]);

        return $product;
    }

    public function uploadThumbnail(int $id, UploadedFile $thumbnail)
    {
        $product = $this->productRepository->find($id);

        if (! $product) {
            return null;
        }

        $path = $this->replaceImage($product->thumbnail, $thumbnail, 'products', 800);

        return $this->productRepository->update($id, ['thumbnail' => $path]);
    }

    public function removeThumbnail(int $id)
    {
        $product = $this->productRepository->find($id);

        if (! $product) {
            return null;
        }

        $this->deleteImage($product->thumbnail);

        return $this->productRepository->update($id, ['thumbnail' => null]);
    }

    public function delete(int $id)
    {
        $product = $this->productRepository->find($id);
        $result = $this->productRepository->delete($id);

        if ($product) {
            $this->cacheForget(["product:slug:{$product->slug}", 'products:default_listing:page_1']);
        }

        return $result;
    }

    public function trashed()
    {
        return $this->productRepository->trashed();
    }

    public function restore(int $id)
    {
        return $this->productRepository->restore($id);
    }

    public function forceDelete(int $id)
    {
        $product = $this->productRepository->find($id);

        if ($product) {
            $this->deleteImage($product->thumbnail);
        }

        return $this->productRepository->forceDelete($id);
    }

    public function bulkDelete(array $ids): int
    {
        return $this->productRepository->bulkDelete($ids);
    }

    public function bulkRestore(array $ids): int
    {
        return $this->productRepository->bulkRestore($ids);
    }

    public function bulkForceDelete(array $ids): int
    {
        $thumbnailPaths = $this->productRepository->bulkForceDelete($ids);

        foreach ($thumbnailPaths as $path) {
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
            \App\Models\Product::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }
}