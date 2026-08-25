<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\WishlistResource;
use App\Services\WishlistService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WishlistController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected WishlistService $wishlistService
    ) {}

    public function index(Request $request)
    {
        $wishlists = $this->wishlistService->listForCustomer(
            $request->user()->id,
            $request->integer('per_page', 15)
        );

        return $this->successResponse(
            WishlistResource::collection($wishlists)->response()->getData(true),
            'Wishlist items'
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        try {
            $wishlist = $this->wishlistService->add($request->user()->id, $request->integer('product_id'));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new WishlistResource($wishlist->load('product')), 'Added to wishlist', 201);
    }

    public function destroy(Request $request, int $productId)
    {
        $removed = $this->wishlistService->remove($request->user()->id, $productId);

        if (! $removed) {
            return $this->errorResponse('Wishlist item not found', 404);
        }

        return $this->successResponse(null, 'Removed from wishlist');
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $result = $this->wishlistService->toggle($request->user()->id, $request->integer('product_id'));

        return $this->successResponse($result, $result['added'] ? 'Added to wishlist' : 'Removed from wishlist');
    }
}