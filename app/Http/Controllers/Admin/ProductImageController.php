<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductImageResource;
use App\Services\ProductImageService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected ProductImageService $productImageService
    ) {}

    public function index(int $productId)
    {
        $images = $this->productImageService->listForProduct($productId);

        return $this->successResponse(ProductImageResource::collection($images), 'Product images');
    }

    public function upload(Request $request, int $productId)
    {
        $request->validate([
            'images'   => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $images = $this->productImageService->uploadMultiple($productId, $request->file('images'));

        return $this->successResponse(ProductImageResource::collection($images), 'Images uploaded', 201);
    }

    public function destroy(int $imageId)
    {
        $deleted = $this->productImageService->removeGalleryImage($imageId);

        if (! $deleted) {
            return $this->errorResponse('Image not found', 404);
        }

        return $this->successResponse(null, 'Image deleted');
    }

    public function replace(Request $request, int $imageId)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $image = $this->productImageService->replaceGalleryImage($imageId, $request->file('image'));

        if (! $image) {
            return $this->errorResponse('Image not found', 404);
        }

        return $this->successResponse(new ProductImageResource($image), 'Image replaced');
    }

    public function setPrimary(int $imageId)
    {
        $image = $this->productImageService->setPrimary($imageId);

        if (! $image) {
            return $this->errorResponse('Image not found', 404);
        }

        return $this->successResponse(new ProductImageResource($image), 'Primary image set');
    }
}