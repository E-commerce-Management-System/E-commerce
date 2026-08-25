<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BulkProductRequest;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Http\Resources\ProductListResource;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'keyword', 'category_id', 'brand_id', 'status', 'featured',
            'price_min', 'price_max', 'in_stock', 'sort',
        ]);

        $products = $this->productService->search($filters, $request->integer('per_page', 15));

        return $this->successResponse(
            ProductListResource::collection($products)->response()->getData(true),
            'Products list'
        );
    }

    public function store(StoreProductRequest $request)
    {
        $product = $this->productService->create(
            $request->safe()->except('thumbnail'),
            $request->file('thumbnail')
        );

        return $this->successResponse(new ProductResource($product->load(['category', 'brand'])), 'Product created', 201);
    }

   public function show(int $id)
    {
        $product = $this->productService->find($id, ['category', 'brand', 'images']);

        if (! $product) {
            return $this->errorResponse('Product not found', 404);
        }

        return $this->successResponse(new ProductResource($product), 'Product detail');
    }

    public function update(UpdateProductRequest $request, int $id)
    {
        $product = $this->productService->update(
            $id,
            $request->safe()->except('thumbnail'),
            $request->file('thumbnail')
        );

        return $this->successResponse(new ProductResource($product->load(['category', 'brand'])), 'Product updated');
    }

    public function destroy(int $id)
    {
        $this->productService->delete($id);

        return $this->successResponse(null, 'Product deleted');
    }

    public function trashed()
    {
        $products = $this->productService->trashed();

        return $this->successResponse(ProductListResource::collection($products), 'Trashed products');
    }

    public function restore(int $id)
    {
        $product = $this->productService->restore($id);

        return $this->successResponse(new ProductResource($product), 'Product restored');
    }

    public function forceDelete(int $id)
    {
        $this->productService->forceDelete($id);

        return $this->successResponse(null, 'Product permanently deleted');
    }

    public function uploadThumbnail(Request $request, int $id)
    {
        $request->validate([
            'thumbnail' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $product = $this->productService->uploadThumbnail($id, $request->file('thumbnail'));

        if (! $product) {
            return $this->errorResponse('Product not found', 404);
        }

        return $this->successResponse(new ProductResource($product), 'Thumbnail uploaded');
    }

    public function removeThumbnail(int $id)
    {
        $product = $this->productService->removeThumbnail($id);

        if (! $product) {
            return $this->errorResponse('Product not found', 404);
        }

        return $this->successResponse(new ProductResource($product), 'Thumbnail removed');
    }

    public function bulkDestroy(BulkProductRequest $request)
    {
        $count = $this->productService->bulkDelete($request->validated('ids'));

        return $this->successResponse(['deleted' => $count], "{$count} products deleted");
    }

    public function bulkRestore(BulkProductRequest $request)
    {
        $count = $this->productService->bulkRestore($request->validated('ids'));

        return $this->successResponse(['restored' => $count], "{$count} products restored");
    }

    public function bulkForceDelete(BulkProductRequest $request)
    {
        $count = $this->productService->bulkForceDelete($request->validated('ids'));

        return $this->successResponse(['deleted' => $count], "{$count} products permanently deleted");
    }
    
}