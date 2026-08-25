<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Services\ReviewService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected ReviewService $reviewService
    ) {}

    public function index(Request $request, int $productId)
    {
        $reviews = $this->reviewService->listForProduct($productId, $request->integer('per_page', 15));

        return $this->successResponse(
            ReviewResource::collection($reviews)->response()->getData(true),
            'Reviews list'
        );
    }
}