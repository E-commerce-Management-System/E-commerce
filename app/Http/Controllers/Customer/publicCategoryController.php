<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class PublicCategoryController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected CategoryService $categoryService
    ) {}

    public function index(Request $request)
    {
        $filters = [
            'keyword' => $request->input('keyword'),
            'status'  => true, // public always sees active only
            'sort'    => $request->input('sort', 'newest'),
        ];

        $categories = $this->categoryService->search($filters, $request->integer('per_page', 15));

        return $this->successResponse(
            CategoryResource::collection($categories)->response()->getData(true),
            'Categories list'
        );
    }

    public function show(string $slug)
    {
        $category = $this->categoryService->findBySlug($slug);

        if (! $category || ! $category->status) {
            return $this->errorResponse('Category not found', 404);
        }

        return $this->successResponse(new CategoryResource($category), 'Category detail');
    }
    public function menu()
    {
        $categories = $this->categoryService->activeList();

        return $this->successResponse(CategoryResource::collection($categories), 'Category menu');
    }
}