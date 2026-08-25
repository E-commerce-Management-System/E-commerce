<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\BrandResource;
use App\Services\BrandService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class PublicBrandController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected BrandService $brandService
    ) {}

    public function index(Request $request)
    {
        $filters = [
            'keyword' => $request->input('keyword'),
            'status'  => true,
            'sort'    => $request->input('sort', 'newest'),
        ];

        $brands = $this->brandService->search($filters, $request->integer('per_page', 15));

        return $this->successResponse(
            BrandResource::collection($brands)->response()->getData(true),
            'Brands list'
        );
    }

    public function show(string $slug)
    {
        $brand = $this->brandService->findBySlug($slug);

        if (! $brand || ! $brand->status) {
            return $this->errorResponse('Brand not found', 404);
        }

        return $this->successResponse(new BrandResource($brand), 'Brand detail');
    }
}