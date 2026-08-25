<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\ApplyCouponRequest;
use App\Http\Resources\CartResource;
use App\Services\CouponService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CouponController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected CouponService $couponService
    ) {}

    public function apply(ApplyCouponRequest $request)
    {
        try {
            $cart = $this->couponService->applyToCart($request->user()->id, $request->validated('code'));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new CartResource($cart), 'Coupon applied');
    }

    public function remove(Request $request)
    {
        $cart = $this->couponService->removeFromCart($request->user()->id);

        return $this->successResponse(new CartResource($cart), 'Coupon removed');
    }
}