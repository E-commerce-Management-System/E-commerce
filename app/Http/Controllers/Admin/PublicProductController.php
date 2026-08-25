<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductListResource;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class PublicProductController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request)
    {
        $filters = [
            'keyword'     => $request->input('keyword'),
            'category_id' => $request->input('category_id'),
            'brand_id'    => $request->input('brand_id'),
            'status'      => true,
            'featured'    => $request->input('featured'),
            'price_min'   => $request->input('price_min'),
            'price_max'   => $request->input('price_max'),
            'in_stock'    => $request->boolean('in_stock'),
            'sort'        => $request->input('sort', 'newest'),
        ];

        $products = $this->productService->search($filters, $request->integer('per_page', 15));

        return $this->successResponse(
            ProductListResource::collection($products)->response()->getData(true),
            'Products list'
        );
    }

   public function show(string $slug)
    {
        $product = $this->productService->findBySlug($slug);

        $product?->load('images');

        if (! $product || ! $product->status) {
            return $this->errorResponse('Product not found', 404);
        }

        return $this->successResponse(new ProductResource($product), 'Product detail');
    }
}