<?php

namespace App\Services;

use App\Repositories\Contracts\ProductImageRepositoryInterface;
use App\Traits\UploadImageTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ProductImageService extends BaseService
{
    use UploadImageTrait;

    protected ProductImageRepositoryInterface $productImageRepository;

    public function __construct(ProductImageRepositoryInterface $repository)
    {
        parent::__construct($repository);

        $this->productImageRepository = $repository;
    }

    public function listForProduct(int $productId)
    {
        return $this->productImageRepository->forProduct($productId);
    }

    /**
     * @param  UploadedFile[]  $files
     */
    public function uploadMultiple(int $productId, array $files)
    {
        $existingCount = $this->productImageRepository->forProduct($productId)->count();
        $nextOrder = $this->productImageRepository->nextSortOrder($productId);

        $created = [];

        DB::transaction(function () use ($files, $productId, $existingCount, $nextOrder, &$created) {
            foreach ($files as $index => $file) {
                $path = $this->uploadImage($file, 'products/gallery', 1200);

                $created[] = $this->productImageRepository->create([
                    'product_id' => $productId,
                    'image'      => $path,
                    'is_primary' => $existingCount === 0 && $index === 0,
                    'sort_order' => $nextOrder + $index,
                ]);
            }
        });

        return collect($created);
    }

    /**
     * Renamed from deleteImage() → removeGalleryImage() to avoid colliding with UploadImageTrait::deleteImage()
     */
    public function removeGalleryImage(int $imageId): bool
    {
        $image = $this->productImageRepository->find($imageId);

        if (! $image) {
            return false;
        }

        $wasPrimary = $image->is_primary;
        $productId = $image->product_id;

        $this->deleteImage($image->image);
        $this->productImageRepository->delete($imageId);

        if ($wasPrimary) {
            $next = $this->productImageRepository->forProduct($productId)->first();

            if ($next) {
                $this->productImageRepository->update($next->id, ['is_primary' => true]);
            }
        }

        return true;
    }

    /**
     * Renamed from replaceImage() → replaceGalleryImage() to avoid colliding with UploadImageTrait::replaceImage()
     */
    public function replaceGalleryImage(int $imageId, UploadedFile $newFile)
    {
        $image = $this->productImageRepository->find($imageId);

        if (! $image) {
            return null;
        }

        $path = $this->replaceImage($image->image, $newFile, 'products/gallery', 1200);

        return $this->productImageRepository->update($imageId, ['image' => $path]);
    }

    public function setPrimary(int $imageId)
    {
        $image = $this->productImageRepository->find($imageId);

        if (! $image) {
            return null;
        }

        $this->productImageRepository->clearPrimary($image->product_id);

        return $this->productImageRepository->update($imageId, ['is_primary' => true]);
    }
}