<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BulkBrandRequest;
use App\Http\Requests\Admin\StoreBrandRequest;
use App\Http\Requests\Admin\UpdateBrandRequest;
use App\Http\Resources\BrandResource;
use App\Services\BrandService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected BrandService $brandService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['keyword', 'status', 'sort']);

        $brands = $this->brandService->search($filters, $request->integer('per_page', 15));

        return $this->successResponse(
            BrandResource::collection($brands)->response()->getData(true),
            'Brands list'
        );
    }

    public function store(StoreBrandRequest $request)
    {
        $brand = $this->brandService->create(
            $request->safe()->except('logo'),
            $request->file('logo')
        );

        return $this->successResponse(new BrandResource($brand), 'Brand created', 201);
    }

    public function show(int $id)
    {
        $brand = $this->brandService->find($id);

        if (! $brand) {
            return $this->errorResponse('Brand not found', 404);
        }

        return $this->successResponse(new BrandResource($brand), 'Brand detail');
    }

    public function update(UpdateBrandRequest $request, int $id)
    {
        $brand = $this->brandService->update(
            $id,
            $request->safe()->except('logo'),
            $request->file('logo')
        );

        return $this->successResponse(new BrandResource($brand), 'Brand updated');
    }

    public function destroy(int $id)
    {
        $this->brandService->delete($id);

        return $this->successResponse(null, 'Brand deleted');
    }

    public function trashed()
    {
        $brands = $this->brandService->trashed();

        return $this->successResponse(BrandResource::collection($brands), 'Trashed brands');
    }

    public function restore(int $id)
    {
        $brand = $this->brandService->restore($id);

        return $this->successResponse(new BrandResource($brand), 'Brand restored');
    }

    public function forceDelete(int $id)
    {
        $this->brandService->forceDelete($id);

        return $this->successResponse(null, 'Brand permanently deleted');
    }

    public function uploadLogo(Request $request, int $id)
    {
        $request->validate([
            'logo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $brand = $this->brandService->uploadLogo($id, $request->file('logo'));

        if (! $brand) {
            return $this->errorResponse('Brand not found', 404);
        }

        return $this->successResponse(new BrandResource($brand), 'Logo uploaded');
    }

    public function removeLogo(int $id)
    {
        $brand = $this->brandService->removeLogo($id);

        if (! $brand) {
            return $this->errorResponse('Brand not found', 404);
        }

        return $this->successResponse(new BrandResource($brand), 'Logo removed');
    }

    public function bulkDestroy(BulkBrandRequest $request)
    {
        $count = $this->brandService->bulkDelete($request->validated('ids'));

        return $this->successResponse(['deleted' => $count], "{$count} brands deleted");
    }

    public function bulkRestore(BulkBrandRequest $request)
    {
        $count = $this->brandService->bulkRestore($request->validated('ids'));

        return $this->successResponse(['restored' => $count], "{$count} brands restored");
    }

    public function bulkForceDelete(BulkBrandRequest $request)
    {
        $count = $this->brandService->bulkForceDelete($request->validated('ids'));

        return $this->successResponse(['deleted' => $count], "{$count} brands permanently deleted");
    }
}