<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BulkCategoryRequest;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use App\Services\ActivityLogService;

class CategoryController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected CategoryService $categoryService,
        protected ActivityLogService $activityLogService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['keyword', 'status', 'sort']);

        $categories = $this->categoryService->search($filters, $request->integer('per_page', 15));

        return $this->successResponse(
            CategoryResource::collection($categories)->response()->getData(true),
            'Categories list'
        );
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = $this->categoryService->create($request->validated());

        $this->activityLogService->log('created', "Created category \"{$category->name}\"", $category);

        return $this->successResponse(new CategoryResource($category), 'Category created', 201);
    }

    public function show(int $id)
    {
        $category = $this->categoryService->find($id);

        if (! $category) {
            return $this->errorResponse('Category not found', 404);
        }

        return $this->successResponse(new CategoryResource($category), 'Category detail');
    }

    public function update(UpdateCategoryRequest $request, int $id)
    {
        $category = $this->categoryService->update($id, $request->validated());

        $this->activityLogService->log('updated', "Updated category \"{$category->name}\"", $category, $request->validated());

        return $this->successResponse(new CategoryResource($category), 'Category updated');
    }

    public function destroy(int $id)
    {
        $category = $this->categoryService->find($id);
        $this->categoryService->delete($id);

        $this->activityLogService->log('deleted', "Deleted category \"{$category->name}\"", $category);

        return $this->successResponse(null, 'Category deleted');
    }

    public function trashed()
    {
        $categories = $this->categoryService->trashed();

        return $this->successResponse(CategoryResource::collection($categories), 'Trashed categories');
    }

    public function restore(int $id)
    {
        $category = $this->categoryService->restore($id);

        return $this->successResponse(new CategoryResource($category), 'Category restored');
    }

    public function forceDelete(int $id)
    {
        $this->categoryService->forceDelete($id);

        return $this->successResponse(null, 'Category permanently deleted');
    }

    public function uploadImage(Request $request, int $id)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $category = $this->categoryService->uploadCategoryImage($id, $request->file('image'));

        if (! $category) {
            return $this->errorResponse('Category not found', 404);
        }

        return $this->successResponse(new CategoryResource($category), 'Image uploaded');
    }

    public function removeImage(int $id)
    {
        $category = $this->categoryService->removeCategoryImage($id);

        if (! $category) {
            return $this->errorResponse('Category not found', 404);
        }

        return $this->successResponse(new CategoryResource($category), 'Image removed');
    }

    public function bulkDestroy(BulkCategoryRequest $request)
    {
        $count = $this->categoryService->bulkDelete($request->validated('ids'));

        return $this->successResponse(['deleted' => $count], "{$count} categories deleted");
    }

    public function bulkRestore(BulkCategoryRequest $request)
    {
        $count = $this->categoryService->bulkRestore($request->validated('ids'));

        return $this->successResponse(['restored' => $count], "{$count} categories restored");
    }

    public function bulkForceDelete(BulkCategoryRequest $request)
    {
        $count = $this->categoryService->bulkForceDelete($request->validated('ids'));

        return $this->successResponse(['deleted' => $count], "{$count} categories permanently deleted");
    }
}