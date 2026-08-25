<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreReviewRequest;
use App\Http\Requests\Customer\UpdateReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Services\ReviewService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected ReviewService $reviewService
    ) {}

    public function store(StoreReviewRequest $request)
    {
        try {
            $review = $this->reviewService->createForCustomer(
                $request->user()->id,
                $request->validated(),
                $request->file('image')
            );
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new ReviewResource($review), 'Review submitted', 201);
    }

    public function update(UpdateReviewRequest $request, int $id)
    {
        try {
            $review = $this->reviewService->updateForCustomer(
                $request->user()->id,
                $id,
                $request->validated(),
                $request->file('image')
            );
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new ReviewResource($review), 'Review updated');
    }

    public function destroy(Request $request, int $id)
    {
        try {
            $this->reviewService->deleteForCustomer($request->user()->id, $id);
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(null, 'Review deleted');
    }
}